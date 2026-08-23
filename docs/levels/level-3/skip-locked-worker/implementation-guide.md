# Hướng dẫn triển khai — SKIP LOCKED worker

## Structure

- `app/Labs/Level3/SkipLockedWorkerLab.php`: executable domain scenario.
- `config/lab-skip-locked-worker.php`: feature config.
- `tests/Feature/Levels/Level3/SkipLockedWorkerLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/skip-locked-worker.blade.php`, `resources/css/features/skip-locked-worker.css`, `resources/js/features/skip-locked-worker.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SKIP_LOCKED_WORKER_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SkipLockedWorkerLabTest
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
