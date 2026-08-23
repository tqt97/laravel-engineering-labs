# Deployment Guide

## Pre-deploy

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan optimize
```

## Queue

- Restart worker/Horizon sau deploy để nạp code mới.
- Kiểm tra `retry_after > timeout`.
- Monitor pending outbox, unknown provider attempts và reconciliation lag.

## Rollback

Không rollback schema bằng cách xóa dữ liệu đã phát sinh. Với production, dùng expand/contract migration và backward-compatible deploy.

## Health/evidence

Theo dõi: pending outbox age, projection lag, duplicate count, provider unknown count, reconciliation success/failure và p95 latency.
