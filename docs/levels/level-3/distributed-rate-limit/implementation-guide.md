# Hướng dẫn triển khai — Distributed rate limit

## Structure

- `app/Labs/Level3/DistributedRateLimitLab.php`: executable domain scenario.
- `config/lab-distributed-rate-limit.php`: feature config.
- `tests/Feature/Levels/Level3/DistributedRateLimitLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/distributed-rate-limit.blade.php`, `resources/css/features/distributed-rate-limit.css`, `resources/js/features/distributed-rate-limit.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_DISTRIBUTED_RATE_LIMIT_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=DistributedRateLimitLabTest
npm run dev
php artisan serve
```

## Review checklist

- [ ] Business invariant được viết rõ.
- [ ] Config/secret không leak ra browser.
- [ ] Database constraint/index khớp access pattern nếu có DB.
- [ ] Retry/queue có bounded attempts và idempotency khi cần.
- [ ] UI evidence phân biệt warning/failure/success.
- [ ] Test chứng minh safe path, không chỉ constructor/syntax.
