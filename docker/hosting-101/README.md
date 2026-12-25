# hosting-101.com — Custom WordPress Theme & Stateless AWS ECS Fargate Runtime

Production-ready custom WordPress theme (`hosting-101`) paired with a stateless, horizontally scalable AWS container runtime engineered for **Amazon ECS Fargate + ALB + CloudFront + WAFv2 + Amazon RDS (MariaDB) + Amazon ElastiCache (Memcached) + Amazon EFS**.

## Architecture Highlights
- **Runtime:** Multi-stage `Dockerfile` running **PHP 8.4-FPM** (OPcache + Tracing JIT + `memcached`, `mysqli`, `gd`, `imagick`, `intl`, `zip`, `exif`) + **Nginx** + **Supervisor** on port `8080`, streaming JSON access logs and PHP errors to `stdout`/`stderr` for **CloudWatch Logs**.
- **Stateless Scaling:** WordPress core, theme, and `object-cache.php` are baked immutably into the container image; only `/var/www/html/wp-content/uploads` mounts to **Amazon EFS**. `DISALLOW_FILE_MODS` and `DISABLE_WP_CRON` are enforced in production.
- **Persistent Object Cache:** Native PHP `Memcached` drop-in (`wp-content/object-cache.php`) configured via `MEMCACHED_HOST`, `MEMCACHED_PORT`, and `WP_CACHE_KEY_SALT`, with consistent hashing, group generation flushing, and graceful in-memory fallback.
- **Health Endpoints:**
  - `GET /health` — Zero-DB Nginx liveness `200 OK` JSON (recommended for ALB Target Group health checks).
  - `GET /wp-json/hosting101/v1/health` — Lightweight PHP/WP liveness (0 DB queries); append `?deep=1` for MariaDB + Memcached readiness diagnostics.
- **Design System:** Modern Luxury White (`#FFFFFF` / `#F8FAFC`, Obsidian `#0F172A`, Midnight Navy `#1E293B`, Frosted Evergreen `#0F5132`) with a single-toggle **New Year 2027 Champagne Gold Holiday Edition** in `Appearance -> Customize -> Hosting 101 Theme Settings -> New Year 2027 Holiday Theme`.

---

## Local Development (AWS-Parity Stack)

```bash
cp .env.example .env
# Keep WP_ENV=development and WP_HOME=http://localhost:8080 for local runs
docker compose up --build -d
```

1. Open `http://localhost:8080` and complete the 1-minute WordPress install.
2. Activate **Hosting 101** in `Appearance -> Themes` — the idempotent seeder (`inc/seeder.php`) automatically creates all 8 hosting providers, 6 multi-region benchmark runs, 6 editorial 101 guides, core pages (`Compare`, `Benchmarks`, `Deals`, `Guides`, `About`, `Contact`), and assigns the static homepage.
3. Verify health endpoints:
   - `curl http://localhost:8080/health`
   - `curl "http://localhost:8080/wp-json/hosting101/v1/health?deep=1"`

---

## AWS Production Deployment Checklist

### 1. Build & Push Immutable Image to Amazon ECR
```bash
AWS_REGION=us-east-1
ACCOUNT_ID=$(aws sts get-caller-identity --query Account --output text)
REPO_URI="${ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com/hosting-101-wp"

aws ecr create-repository --repository-name hosting-101-wp --region "$AWS_REGION" || true
aws ecr get-login-password --region "$AWS_REGION" | docker login --username AWS --password-stdin "${ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com"

docker build --platform linux/amd64 -t "${REPO_URI}:2.0.27" -t "${REPO_URI}:latest" .
docker push "${REPO_URI}:2.0.27"
docker push "${REPO_URI}:latest"
```

### 2. Provision Managed AWS Backing Services
- **Amazon RDS for MariaDB (11.4+):** Deploy in private subnets (Multi-AZ), set parameter group `character_set_server=utf8mb4` and `collation_server=utf8mb4_unicode_520_ci`, enforce TLS (`DB_SSL=true`), and allow TCP `3306` only from the ECS Task Security Group.
- **Amazon ElastiCache for Memcached:** Deploy in private subnets; allow TCP `11211` only from the ECS Task Security Group. Pass node endpoints in `MEMCACHED_HOST`.
- **Amazon EFS:** Create an encrypted EFS filesystem with Access Point `/uploads` (POSIX UID/GID `82:82` for Alpine `www-data`), mount to container path `/var/www/html/wp-content/uploads`.
- **AWS Secrets Manager:** Store `DB_PASSWORD` and all 8 WordPress auth keys/salts (`AUTH_KEY`, `SECURE_AUTH_KEY`, `LOGGED_IN_KEY`, `NONCE_KEY`, `AUTH_SALT`, `SECURE_AUTH_SALT`, `LOGGED_IN_SALT`, `NONCE_SALT`) as secret JSON keys.

### 3. Wire ECS Fargate Task Definition
- **Container Port:** `8080` (HTTP behind ALB).
- **Environment Variables:** `WP_ENV=production`, `WP_HOME=https://hosting-101.com`, `WP_SITEURL=https://hosting-101.com`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_SSL=true`, `MEMCACHED_HOST`, `MEMCACHED_PORT=11211`, `WP_CACHE=true`, `WP_CACHE_KEY_SALT=hosting101_prod_2027_`, `DISABLE_WP_CRON=true`, `DISALLOW_FILE_MODS=true`.
- **Secrets (`valueFrom`):** Map `DB_PASSWORD` and all 8 WordPress salt ARNs from Secrets Manager; grant `secretsmanager:GetSecretValue` to the ECS Task Execution Role.
- **Logging:** Configure `awslogs` log driver pointing to `/ecs/hosting-101-wp` for CloudWatch Logs Insights on Nginx JSON & PHP `stderr`.
- **EventBridge WP-Cron:** Create an EventBridge Scheduler rule (every 5 minutes) invoking an ECS RunTask or authenticated `wp-cron.php` trigger since `DISABLE_WP_CRON=true`.

### 4. Verify ALB, CloudFront & AWS WAFv2
- **ALB Target Group:** Target type `ip`, protocol `HTTP:8080`, health check path `/health`, healthy threshold `2`, interval `15s`, matcher `200`.
- **ALB Listener:** Terminate ACM TLS on port `443` and forward `X-Forwarded-Proto: https` to the Fargate target group.
- **CloudFront + WAFv2:**
  - Attach ACM cert for `hosting-101.com` and AWS WAFv2 Web ACL.
  - Configure Cache Behaviors:
    - `/wp-admin/*`, `/wp-login.php`, `/wp-json/*` -> `CachingDisabled`, forward all headers/cookies/query strings.
    - `/wp-content/*`, `/wp-includes/*` -> `CachingOptimized` (respects `Cache-Control: public, max-age=31536000, immutable` and `?ver=<hash>`).
    - Default (`*`) -> Respect origin `Cache-Control` and bypass cache when `wordpress_logged_in_*` cookies exist.
- **Post-Deploy Verification:**
  1. `curl -I https://hosting-101.com/health` -> `HTTP/2 200` + `{"status":"ok","service":"hosting-101","layer":"nginx"}`
  2. `curl -s "https://hosting-101.com/wp-json/hosting101/v1/health?deep=1"` -> verify `"mariadb":"up"` and `"memcached":"up"`
  3. Confirm zero mixed-content warnings in browser DevTools and verify Customizer toggle (`Enable New Year 2027 Holiday Theme`) switches holiday chrome cleanly on/off.
