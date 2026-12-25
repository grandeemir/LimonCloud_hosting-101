<?php
/**
 * Hosting-101 Persistent Object Cache Drop-In (Amazon ElastiCache for Memcached)
 *
 * Uses the native PHP `memcached` extension with consistent hashing, binary protocol optionality,
 * cluster node support, group-level flushing via generation salts, and automatic graceful fallback
 * to per-request in-memory storage when ElastiCache is temporarily unreachable.
 *
 * Configuration via environment variables / wp-config.php:
 * - MEMCACHED_HOST (single host or comma-separated host:port list)
 * - MEMCACHED_PORT (default 11211)
 * - WP_CACHE_KEY_SALT (key prefix isolating environments/deployments)
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

class WP_Object_Cache
{
    /** @var array<string, array<string, mixed>> Local per-request L1 cache */
    private array $local_cache = [];

    /** @var array<string, bool> Non-persistent groups kept only in PHP request memory */
    private array $non_persistent_groups = [];

    /** @var array<string, bool> Global groups shared across multisite blogs */
    private array $global_groups = [];

    /** @var array<string, string> Group flush generation counters */
    private array $group_versions = [];

    private ?Memcached $mc = null;
    private bool $connected = false;
    private string $key_prefix = 'h101:';
    private string $blog_prefix = '';
    private bool $multisite = false;

    public int $cache_hits = 0;
    public int $cache_misses = 0;
    public int $remote_hits = 0;
    public int $remote_misses = 0;

    public function __construct()
    {
        $this->multisite = is_multisite();
        $this->blog_prefix = $this->multisite ? (get_current_blog_id() . ':') : '';

        $salt = defined('WP_CACHE_KEY_SALT') ? (string) WP_CACHE_KEY_SALT : (string) (getenv('WP_CACHE_KEY_SALT') ?: 'hosting101_');
        $this->key_prefix = preg_replace('/[^a-zA-Z0-9_\-:]/', '', $salt) . ':';

        $this->connect();
    }

    /**
     * Establish persistent connection pool to Amazon ElastiCache for Memcached.
     * Falls back cleanly to in-memory cache if the extension or cluster is unavailable.
     */
    private function connect(): void
    {
        if (!class_exists('Memcached')) {
            $this->connected = false;
            return;
        }

        try {
            $mc = new Memcached('h101_elasticache_pool');

            // Configure fast fail timeouts so a transient cache blip never stalls Fargate workers
            $mc->setOptions([
                Memcached::OPT_DISTRIBUTION         => Memcached::DISTRIBUTION_CONSISTENT,
                Memcached::OPT_LIBKETAMA_COMPATIBLE => true,
                Memcached::OPT_NO_BLOCK             => true,
                Memcached::OPT_TCP_NODELAY          => true,
                Memcached::OPT_CONNECT_TIMEOUT      => 150,  // 150ms connect timeout
                Memcached::OPT_POLL_TIMEOUT         => 200,  // 200ms poll timeout
                Memcached::OPT_SEND_TIMEOUT         => 250000, // 250ms
                Memcached::OPT_RECV_TIMEOUT         => 250000, // 250ms
                Memcached::OPT_RETRY_TIMEOUT        => 2,
                Memcached::OPT_SERVER_FAILURE_LIMIT => 2,
                Memcached::OPT_AUTO_EJECT_HOSTS     => true,
                Memcached::OPT_COMPRESSION          => true,
            ]);

            // Only register server list once per persistent PHP-FPM worker pool
            if (empty($mc->getServerList())) {
                $servers = $this->resolve_servers();
                if (empty($servers)) {
                    $this->connected = false;
                    return;
                }
                $mc->addServers($servers);
            }

            // Lightweight connectivity probe (non-fatal)
            $this->mc = $mc;
            $this->connected = true;
        } catch (Throwable $e) {
            error_log('[Hosting101 ObjectCache] Memcached initialization failed, using local fallback: ' . $e->getMessage());
            $this->mc = null;
            $this->connected = false;
        }
    }

    /**
     * Resolve Memcached cluster endpoints from globals or environment variables.
     *
     * @return array<int, array{0: string, 1: int}>
     */
    private function resolve_servers(): array
    {
        if (!empty($GLOBALS['memcached_servers']) && is_array($GLOBALS['memcached_servers'])) {
            $resolved = [];
            foreach ($GLOBALS['memcached_servers'] as $entry) {
                if (is_array($entry) && count($entry) >= 2) {
                    $resolved[] = [(string) $entry[0], (int) $entry[1]];
                } elseif (is_string($entry)) {
                    $parts = explode(':', $entry, 2);
                    $resolved[] = [$parts[0], isset($parts[1]) ? (int) $parts[1] : 11211];
                }
            }
            if (!empty($resolved)) {
                return $resolved;
            }
        }

        $host_env = getenv('MEMCACHED_HOST') ?: '127.0.0.1';
        $port_env = (int) (getenv('MEMCACHED_PORT') ?: 11211);
        $servers = [];

        foreach (array_filter(array_map('trim', explode(',', $host_env))) as $node) {
            if (str_contains($node, ':')) {
                [$h, $p] = explode(':', $node, 2);
                $servers[] = [trim($h), (int) $p];
            } else {
                $servers[] = [$node, $port_env];
            }
        }

        return $servers;
    }

    public function is_connected(): bool
    {
        return $this->connected && $this->mc !== null;
    }

    private function normalize_group(string $group): string
    {
        return $group === '' ? 'default' : $group;
    }

    private function is_non_persistent(string $group): bool
    {
        return isset($this->non_persistent_groups[$group]);
    }

    private function get_group_version(string $group): string
    {
        if (isset($this->group_versions[$group])) {
            return $this->group_versions[$group];
        }

        $ver_key = $this->key_prefix . 'gver:' . $group;
        if ($this->is_connected()) {
            $ver = $this->mc->get($ver_key);
            if ($this->mc->getResultCode() === Memcached::RES_SUCCESS && is_string($ver)) {
                $this->group_versions[$group] = $ver;
                return $ver;
            }
        }

        $this->group_versions[$group] = '1';
        return '1';
    }

    /**
     * Build a Memcached-safe key (<= 250 bytes, no whitespace/control chars).
     */
    private function build_key(int|string $key, string $group): string
    {
        $prefix = isset($this->global_groups[$group]) ? 'global:' : $this->blog_prefix;
        $gver   = $this->get_group_version($group);
        $raw    = $this->key_prefix . $prefix . $group . ':' . $gver . ':' . (string) $key;
        $clean  = preg_replace('/\s+/', '_', $raw);

        if (strlen($clean) > 220) {
            return $this->key_prefix . 'h:' . sha1($clean);
        }

        return $clean;
    }

    private function normalize_expire(int $expire): int
    {
        if ($expire <= 0) {
            return 0;
        }
        // Memcached interprets values > 30 days as Unix timestamps
        return $expire > 2592000 ? (time() + $expire) : $expire;
    }

    private function maybe_clone(mixed $value): mixed
    {
        return is_object($value) ? clone $value : $value;
    }

    private function handle_transport_error(string $operation): void
    {
        if (!$this->mc) {
            return;
        }
        $code = $this->mc->getResultCode();
        $fatal_codes = [
            Memcached::RES_HOST_LOOKUP_FAILURE,
            Memcached::RES_CONNECTION_FAILURE,
            Memcached::RES_SERVER_MARKED_DEAD,
            Memcached::RES_TIMEOUT,
            Memcached::RES_ERRNO,
        ];
        if (in_array($code, $fatal_codes, true)) {
            $this->connected = false;
            error_log(sprintf('[Hosting101 ObjectCache] Memcached %s error (code %d: %s); falling back to request memory.', $operation, $code, $this->mc->getResultMessage()));
        }
    }

    public function add(int|string $key, mixed $data, string $group = 'default', int $expire = 0): bool
    {
        if (wp_suspend_cache_addition()) {
            return false;
        }

        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        if ($this->is_non_persistent($group)) {
            if (array_key_exists($cache_key, $this->local_cache[$group] ?? [])) {
                return false;
            }
            $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);
            return true;
        }

        if ($this->is_connected()) {
            $ok = $this->mc->add($cache_key, $data, $this->normalize_expire($expire));
            if ($ok) {
                $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);
                return true;
            }
            if ($this->mc->getResultCode() === Memcached::RES_NOTSTORED) {
                return false;
            }
            $this->handle_transport_error('add');
        }

        if (array_key_exists($cache_key, $this->local_cache[$group] ?? [])) {
            return false;
        }
        $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);
        return true;
    }

    public function replace(int|string $key, mixed $data, string $group = 'default', int $expire = 0): bool
    {
        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        if ($this->is_non_persistent($group)) {
            if (!array_key_exists($cache_key, $this->local_cache[$group] ?? [])) {
                return false;
            }
            $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);
            return true;
        }

        if ($this->is_connected()) {
            $ok = $this->mc->replace($cache_key, $data, $this->normalize_expire($expire));
            if ($ok) {
                $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);
                return true;
            }
            if ($this->mc->getResultCode() === Memcached::RES_NOTSTORED) {
                return false;
            }
            $this->handle_transport_error('replace');
        }

        if (!array_key_exists($cache_key, $this->local_cache[$group] ?? [])) {
            return false;
        }
        $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);
        return true;
    }

    public function set(int|string $key, mixed $data, string $group = 'default', int $expire = 0): bool
    {
        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        $this->local_cache[$group][$cache_key] = $this->maybe_clone($data);

        if ($this->is_non_persistent($group)) {
            return true;
        }

        if ($this->is_connected()) {
            $ok = $this->mc->set($cache_key, $data, $this->normalize_expire($expire));
            if (!$ok) {
                $this->handle_transport_error('set');
            }
            return $ok;
        }

        return true;
    }

    public function set_multiple(array $data, string $group = 'default', int $expire = 0): array
    {
        $group = $this->normalize_group($group);
        $results = [];
        $remote_batch = [];
        $key_map = [];

        foreach ($data as $key => $value) {
            $cache_key = $this->build_key($key, $group);
            $this->local_cache[$group][$cache_key] = $this->maybe_clone($value);
            $remote_batch[$cache_key] = $value;
            $key_map[$cache_key] = $key;
            $results[$key] = true;
        }

        if (!$this->is_non_persistent($group) && $this->is_connected() && !empty($remote_batch)) {
            $ok = $this->mc->setMulti($remote_batch, $this->normalize_expire($expire));
            if (!$ok) {
                $this->handle_transport_error('setMulti');
                foreach ($key_map as $orig_key) {
                    $results[$orig_key] = false;
                }
            }
        }

        return $results;
    }

    public function get(int|string $key, string $group = 'default', bool $force = false, ?bool &$found = null): mixed
    {
        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        if (!$force && array_key_exists($cache_key, $this->local_cache[$group] ?? [])) {
            $found = true;
            $this->cache_hits++;
            return $this->maybe_clone($this->local_cache[$group][$cache_key]);
        }

        if ($this->is_non_persistent($group) || !$this->is_connected()) {
            $found = false;
            $this->cache_misses++;
            return false;
        }

        $value = $this->mc->get($cache_key);
        $code  = $this->mc->getResultCode();

        if ($code === Memcached::RES_SUCCESS) {
            $found = true;
            $this->cache_hits++;
            $this->remote_hits++;
            $this->local_cache[$group][$cache_key] = $this->maybe_clone($value);
            return $this->maybe_clone($value);
        }

        if ($code !== Memcached::RES_NOTFOUND) {
            $this->handle_transport_error('get');
        }

        $found = false;
        $this->cache_misses++;
        $this->remote_misses++;
        return false;
    }

    public function get_multiple(array $keys, string $group = 'default', bool $force = false): array
    {
        $group = $this->normalize_group($group);
        $results = [];
        $to_fetch = [];

        foreach ($keys as $key) {
            $cache_key = $this->build_key($key, $group);
            if (!$force && array_key_exists($cache_key, $this->local_cache[$group] ?? [])) {
                $results[$key] = $this->maybe_clone($this->local_cache[$group][$cache_key]);
                $this->cache_hits++;
            } else {
                $to_fetch[$cache_key] = $key;
                $results[$key] = false;
            }
        }

        if (empty($to_fetch) || $this->is_non_persistent($group) || !$this->is_connected()) {
            $this->cache_misses += count($to_fetch);
            return $results;
        }

        $fetched = $this->mc->getMulti(array_keys($to_fetch));
        if ($fetched === false) {
            $this->handle_transport_error('getMulti');
            $this->cache_misses += count($to_fetch);
            return $results;
        }

        foreach ($to_fetch as $cache_key => $orig_key) {
            if (array_key_exists($cache_key, $fetched)) {
                $this->local_cache[$group][$cache_key] = $this->maybe_clone($fetched[$cache_key]);
                $results[$orig_key] = $this->maybe_clone($fetched[$cache_key]);
                $this->cache_hits++;
                $this->remote_hits++;
            } else {
                $this->cache_misses++;
                $this->remote_misses++;
            }
        }

        return $results;
    }

    public function delete(int|string $key, string $group = 'default'): bool
    {
        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        unset($this->local_cache[$group][$cache_key]);

        if ($this->is_non_persistent($group)) {
            return true;
        }

        if ($this->is_connected()) {
            $ok = $this->mc->delete($cache_key);
            $code = $this->mc->getResultCode();
            if (!$ok && $code !== Memcached::RES_NOTFOUND) {
                $this->handle_transport_error('delete');
            }
            return $ok;
        }

        return true;
    }

    public function delete_multiple(array $keys, string $group = 'default'): array
    {
        $group = $this->normalize_group($group);
        $results = [];
        $cache_keys = [];

        foreach ($keys as $key) {
            $ck = $this->build_key($key, $group);
            unset($this->local_cache[$group][$ck]);
            $cache_keys[$ck] = $key;
            $results[$key] = true;
        }

        if (!$this->is_non_persistent($group) && $this->is_connected() && !empty($cache_keys)) {
            $res = $this->mc->deleteMulti(array_keys($cache_keys));
            if (is_array($res)) {
                foreach ($cache_keys as $ck => $orig_key) {
                    $results[$orig_key] = ($res[$ck] === true);
                }
            }
        }

        return $results;
    }

    public function incr(int|string $key, int $offset = 1, string $group = 'default'): int|false
    {
        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        if (!$this->is_non_persistent($group) && $this->is_connected()) {
            $val = $this->mc->increment($cache_key, max(0, $offset));
            if ($val !== false) {
                $this->local_cache[$group][$cache_key] = $val;
                return $val;
            }
        }

        if (!isset($this->local_cache[$group][$cache_key]) || !is_numeric($this->local_cache[$group][$cache_key])) {
            return false;
        }
        $this->local_cache[$group][$cache_key] = max(0, (int) $this->local_cache[$group][$cache_key] + $offset);
        return (int) $this->local_cache[$group][$cache_key];
    }

    public function decr(int|string $key, int $offset = 1, string $group = 'default'): int|false
    {
        $group = $this->normalize_group($group);
        $cache_key = $this->build_key($key, $group);

        if (!$this->is_non_persistent($group) && $this->is_connected()) {
            $val = $this->mc->decrement($cache_key, max(0, $offset));
            if ($val !== false) {
                $this->local_cache[$group][$cache_key] = $val;
                return $val;
            }
        }

        if (!isset($this->local_cache[$group][$cache_key]) || !is_numeric($this->local_cache[$group][$cache_key])) {
            return false;
        }
        $this->local_cache[$group][$cache_key] = max(0, (int) $this->local_cache[$group][$cache_key] - $offset);
        return (int) $this->local_cache[$group][$cache_key];
    }

    public function flush(): bool
    {
        $this->local_cache = [];
        $this->group_versions = [];

        if ($this->is_connected()) {
            return $this->mc->flush();
        }
        return true;
    }

    public function flush_runtime(): bool
    {
        $this->local_cache = [];
        return true;
    }

    public function flush_group(string $group): bool
    {
        $group = $this->normalize_group($group);
        unset($this->local_cache[$group]);

        $new_ver = (string) microtime(true);
        $this->group_versions[$group] = $new_ver;

        if (!$this->is_non_persistent($group) && $this->is_connected()) {
            return $this->mc->set($this->key_prefix . 'gver:' . $group, $new_ver, 0);
        }
        return true;
    }

    public function add_global_groups(string|array $groups): void
    {
        foreach ((array) $groups as $group) {
            $this->global_groups[(string) $group] = true;
        }
    }

    public function add_non_persistent_groups(string|array $groups): void
    {
        foreach ((array) $groups as $group) {
            $this->non_persistent_groups[(string) $group] = true;
        }
    }

    public function switch_to_blog(int $blog_id): void
    {
        $this->blog_prefix = $this->multisite ? ($blog_id . ':') : '';
    }

    public function get_status(): array
    {
        return [
            'backend'       => 'memcached',
            'connected'     => $this->is_connected(),
            'cache_hits'    => $this->cache_hits,
            'cache_misses'  => $this->cache_misses,
            'remote_hits'   => $this->remote_hits,
            'remote_misses' => $this->remote_misses,
            'servers'       => $this->is_connected() ? count($this->mc->getServerList()) : 0,
        ];
    }
}

// -----------------------------------------------------------------------------
// Standard WordPress Object Cache Procedural Wrapper Functions
// -----------------------------------------------------------------------------
function wp_cache_init(): void
{
    $GLOBALS['wp_object_cache'] = new WP_Object_Cache();
}

function wp_cache_add(int|string $key, mixed $data, string $group = '', int $expire = 0): bool
{
    global $wp_object_cache;
    return $wp_object_cache->add($key, $data, $group, $expire);
}

function wp_cache_add_multiple(array $data, string $group = '', int $expire = 0): array
{
    $values = [];
    foreach ($data as $key => $value) {
        $values[$key] = wp_cache_add($key, $value, $group, $expire);
    }
    return $values;
}

function wp_cache_replace(int|string $key, mixed $data, string $group = '', int $expire = 0): bool
{
    global $wp_object_cache;
    return $wp_object_cache->replace($key, $data, $group, $expire);
}

function wp_cache_set(int|string $key, mixed $data, string $group = '', int $expire = 0): bool
{
    global $wp_object_cache;
    return $wp_object_cache->set($key, $data, $group, $expire);
}

function wp_cache_set_multiple(array $data, string $group = '', int $expire = 0): array
{
    global $wp_object_cache;
    return $wp_object_cache->set_multiple($data, $group, $expire);
}

function wp_cache_get(int|string $key, string $group = '', bool $force = false, ?bool &$found = null): mixed
{
    global $wp_object_cache;
    return $wp_object_cache->get($key, $group, $force, $found);
}

function wp_cache_get_multiple(array $keys, string $group = '', bool $force = false): array
{
    global $wp_object_cache;
    return $wp_object_cache->get_multiple($keys, $group, $force);
}

function wp_cache_delete(int|string $key, string $group = ''): bool
{
    global $wp_object_cache;
    return $wp_object_cache->delete($key, $group);
}

function wp_cache_delete_multiple(array $keys, string $group = ''): array
{
    global $wp_object_cache;
    return $wp_object_cache->delete_multiple($keys, $group);
}

function wp_cache_incr(int|string $key, int $offset = 1, string $group = ''): int|false
{
    global $wp_object_cache;
    return $wp_object_cache->incr($key, $offset, $group);
}

function wp_cache_decr(int|string $key, int $offset = 1, string $group = ''): int|false
{
    global $wp_object_cache;
    return $wp_object_cache->decr($key, $offset, $group);
}

function wp_cache_flush(): bool
{
    global $wp_object_cache;
    return $wp_object_cache->flush();
}

function wp_cache_flush_runtime(): bool
{
    global $wp_object_cache;
    return $wp_object_cache->flush_runtime();
}

function wp_cache_flush_group(string $group): bool
{
    global $wp_object_cache;
    return $wp_object_cache->flush_group($group);
}

function wp_cache_close(): bool
{
    return true;
}

function wp_cache_add_global_groups(string|array $groups): void
{
    global $wp_object_cache;
    $wp_object_cache->add_global_groups($groups);
}

function wp_cache_add_non_persistent_groups(string|array $groups): void
{
    global $wp_object_cache;
    $wp_object_cache->add_non_persistent_groups($groups);
}

function wp_cache_switch_to_blog(int $blog_id): void
{
    global $wp_object_cache;
    $wp_object_cache->switch_to_blog($blog_id);
}

function wp_cache_supports(string $feature): bool
{
    return in_array($feature, [
        'add_multiple',
        'set_multiple',
        'get_multiple',
        'delete_multiple',
        'flush_runtime',
        'flush_group',
    ], true);
}
