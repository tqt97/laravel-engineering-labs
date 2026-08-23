# Deployment / Workshop Runbook — Notification Preference

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan test
php artisan serve
```

Dùng PostgreSQL cho locking/isolation/exclusion labs; Redis/worker thật cho queue/retry/distributed coordination. Không dùng `migrate:fresh --seed` trên production.
