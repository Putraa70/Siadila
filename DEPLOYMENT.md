# SIADILA Deployment Guide

## Server Requirement

- Linux server 4 vCPU, 8 GB RAM minimum; 8 vCPU, 16 GB RAM recommended.
- Docker Engine 27+ and Docker Compose v2.
- PHP runtime in container: PHP 8.3 FPM.
- MySQL 8.x.
- Redis 7.x.
- OpenSearch 2.x.
- Nginx reverse proxy with HTTPS certificate.
- Persistent volumes for MySQL, Redis, OpenSearch, and Laravel storage.

## Installation

1. Clone repository to the deployment server.
2. Copy `.env.example` to `.env`.
3. Set production values:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://your-domain`
   - `SESSION_SECURE_COOKIE=true`
   - `DB_*`
   - `REDIS_*`
   - `OPENSEARCH_HOST`
   - `BACKUP_ARCHIVE_PASSWORD`
4. Build and start services:

```bash
docker compose build
docker compose up -d
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

## Environment Setup

Production session and cache should use Redis or database-backed storage:

```env
APP_ENV=production
APP_DEBUG=false
QUEUE_CONNECTION=redis
CACHE_STORE=redis
SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
ACTIVITY_LOGGER_TABLE_NAME=audit_logs
```

## Queue Setup

Docker Compose runs `queue-worker` with queues:

```text
default,ocr,indexing,notifications,reports
```

For non-Docker deployments, install `docker/supervisor/siadila-worker.conf` into Supervisor and reload:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status
```

## OpenSearch Setup

Set:

```env
OPENSEARCH_HOST=http://opensearch:9200
```

For secured OpenSearch, set `OPENSEARCH_USERNAME` and `OPENSEARCH_PASSWORD`, then update search client integration to use those credentials.

## Redis Setup

Redis is required for cache, queue, and rate limiting:

```env
REDIS_CLIENT=predis
REDIS_HOST=redis
REDIS_PORT=6379
QUEUE_CONNECTION=redis
CACHE_STORE=redis
```

## Backup Setup

`spatie/laravel-backup` is configured in `config/backup.php`.

Schedules:

- Daily database backup: 01:00.
- Weekly file backup: Monday 02:00.
- Monthly full backup: day 1 at 03:00.
- Daily cleanup: 04:00.
- Hourly backup monitor.

Run manual backup:

```bash
docker compose exec app php artisan backup:run
docker compose exec app php artisan backup:monitor
```

## Scheduler Setup

Docker Compose runs `scheduler` using:

```bash
php artisan schedule:work
```

Traditional cron alternative:

```cron
* * * * * cd /var/www/html && php artisan schedule:run >> /dev/null 2>&1
```

## Health Check

Endpoint:

```text
GET /health
```

Returns `UP`, `DEGRADED`, or `DOWN` for database, Redis, queue, OpenSearch, and storage.
