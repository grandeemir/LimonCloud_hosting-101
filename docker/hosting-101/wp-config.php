<?php
/**
 * WordPress Configuration for hosting-101.com
 * Architected for AWS ECS Fargate + ALB + CloudFront + Amazon RDS (MariaDB) + Amazon ElastiCache (Memcached) + Amazon EFS.
 *
 * All sensitive credentials, salts, and cluster endpoints are injected via environment variables
 * (compatible with AWS Secrets Manager + ECS Task Definitions).
 *
 * @package Hosting101
 */

declare(strict_types=1);

/**
 * Helper to fetch environment variables cleanly across PHP-FPM, Docker, and ECS.
 */
if (!function_exists('h101_env')) {
    function h101_env(string $key, ?string $default = null): ?string {
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($val === false || $val === null || $val === '') {
            return $default;
        }
        return (string) $val;
    }
}

if (!function_exists('h101_env_bool')) {
    function h101_env_bool(string $key, bool $default = false): bool {
        $val = h101_env($key);
        if ($val === null) {
            return $default;
        }
        return in_array(strtolower(trim($val)), ['1', 'true', 'yes', 'on'], true);
    }
}

// -----------------------------------------------------------------------------
// 1. Reverse Proxy HTTPS & Client IP Handling (CloudFront + AWS ALB)
// -----------------------------------------------------------------------------
$forwarded_proto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
$cloudfront_proto = strtolower((string) ($_SERVER['HTTP_CLOUDFRONT_FORWARDED_PROTO'] ?? ''));

if ($forwarded_proto === 'https' || $cloudfront_proto === 'https') {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}

if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ips = array_map('trim', explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']));
    $client_ip = $ips[0] ?? '';
    if (filter_var($client_ip, FILTER_VALIDATE_IP)) {
        $_SERVER['REMOTE_ADDR'] = $client_ip;
    }
}

// Strict canonical URLs from environment to prevent mixed-content asset URLs
$wp_home    = rtrim((string) h101_env('WP_HOME', 'https://hosting-101.com'), '/');
$wp_siteurl = rtrim((string) h101_env('WP_SITEURL', $wp_home), '/');

define('WP_HOME', $wp_home);
define('WP_SITEURL', $wp_siteurl);
define('FORCE_SSL_ADMIN', str_starts_with($wp_home, 'https://'));

// Optional dedicated CloudFront + S3 Static Asset Origin URL (leave empty for same-domain CloudFront path routing)
define('H101_STATIC_CDN_URL', rtrim((string) h101_env('STATIC_CDN_URL', ''), '/'));

// -----------------------------------------------------------------------------
// 2. Environment Classification
// -----------------------------------------------------------------------------
$wp_env = strtolower((string) h101_env('WP_ENV', 'production'));
define('WP_ENVIRONMENT_TYPE', in_array($wp_env, ['local', 'development', 'staging', 'production'], true) ? $wp_env : 'production');

// -----------------------------------------------------------------------------
// 3. Database Configuration (Amazon RDS for MariaDB with Optional SSL/TLS)
// -----------------------------------------------------------------------------
define('DB_NAME', (string) h101_env('DB_NAME', 'hosting101'));
define('DB_USER', (string) h101_env('DB_USER', 'hosting101_user'));
define('DB_PASSWORD', (string) h101_env('DB_PASSWORD', ''));
define('DB_HOST', (string) h101_env('DB_HOST', 'mariadb:3306'));
define('DB_CHARSET', (string) h101_env('DB_CHARSET', 'utf8mb4'));
define('DB_COLLATE', (string) h101_env('DB_COLLATE', 'utf8mb4_unicode_520_ci'));

// Enable TLS encryption to Amazon RDS for MariaDB when DB_SSL=true
if (h101_env_bool('DB_SSL', false)) {
    define('MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL);
    $ssl_ca = h101_env('DB_SSL_CA');
    if ($ssl_ca && is_readable($ssl_ca)) {
        define('MYSQL_SSL_CA', $ssl_ca);
    }
}

$table_prefix = (string) h101_env('DB_TABLE_PREFIX', 'h101_');

// -----------------------------------------------------------------------------
// 4. Persistent Object Cache (Amazon ElastiCache for Memcached)
// -----------------------------------------------------------------------------
define('WP_CACHE', h101_env_bool('WP_CACHE', true));
define('WP_CACHE_KEY_SALT', (string) h101_env('WP_CACHE_KEY_SALT', 'hosting101_2027_'));

$memcached_host = (string) h101_env('MEMCACHED_HOST', 'memcached');
$memcached_port = (int) h101_env('MEMCACHED_PORT', '11211');

$memcached_servers = [];
foreach (array_filter(array_map('trim', explode(',', $memcached_host))) as $node) {
    if (str_contains($node, ':')) {
        [$host, $port] = explode(':', $node, 2);
        $memcached_servers[] = [trim($host), (int) $port];
    } else {
        $memcached_servers[] = [$node, $memcached_port];
    }
}
$GLOBALS['memcached_servers'] = $memcached_servers;

// -----------------------------------------------------------------------------
// 5. Authentication Unique Keys & Salts (Injected via AWS Secrets Manager)
// -----------------------------------------------------------------------------
define('AUTH_KEY',         (string) h101_env('AUTH_KEY',         'h101-change-me-auth-key-secrets-manager'));
define('SECURE_AUTH_KEY',  (string) h101_env('SECURE_AUTH_KEY',  'h101-change-me-secure-auth-key-secrets-manager'));
define('LOGGED_IN_KEY',    (string) h101_env('LOGGED_IN_KEY',    'h101-change-me-logged-in-key-secrets-manager'));
define('NONCE_KEY',        (string) h101_env('NONCE_KEY',        'h101-change-me-nonce-key-secrets-manager'));
define('AUTH_SALT',        (string) h101_env('AUTH_SALT',        'h101-change-me-auth-salt-secrets-manager'));
define('SECURE_AUTH_SALT', (string) h101_env('SECURE_AUTH_SALT', 'h101-change-me-secure-auth-salt-secrets-manager'));
define('LOGGED_IN_SALT',   (string) h101_env('LOGGED_IN_SALT',   'h101-change-me-logged-in-salt-secrets-manager'));
define('NONCE_SALT',       (string) h101_env('NONCE_SALT',       'h101-change-me-nonce-salt-secrets-manager'));

// -----------------------------------------------------------------------------
// 6. Stateless ECS Fargate Hardening & CloudWatch Logging
// -----------------------------------------------------------------------------
$is_production = (WP_ENVIRONMENT_TYPE === 'production');

// Disable built-in pseudo-cron; trigger wp-cron via AWS EventBridge Scheduled Task
define('DISABLE_WP_CRON', h101_env_bool('DISABLE_WP_CRON', true));

// Prevent runtime plugin/theme edits inside ephemeral immutable containers in production
define('DISALLOW_FILE_MODS', h101_env_bool('DISALLOW_FILE_MODS', $is_production));
define('DISALLOW_FILE_EDIT', true);
define('AUTOMATIC_UPDATER_DISABLED', true);

// Performance & Revision limits
define('WP_POST_REVISIONS', 5);
define('EMPTY_TRASH_DAYS', 14);
define('WP_MEMORY_LIMIT', '128M');
define('WP_MAX_MEMORY_LIMIT', '256M');
define('WP_DEFAULT_THEME', 'hosting-101');

// Logging to stderr for AWS CloudWatch Logs
$wp_debug = h101_env_bool('WP_DEBUG', false);
define('WP_DEBUG', $wp_debug);
define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', '/dev/stderr');

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

require_once ABSPATH . 'wp-settings.php';
