# Verification — Marketplace Executable Domain Depth

## Static gates

- PASS — branch kế thừa từ `main`.
- PASS — PHP syntax cho toàn bộ file thay đổi của nhánh.
- PASS — JavaScript syntax cho feature asset.
- PASS — `git diff --check main..HEAD`.
- PASS — migration + Model + Factory + Seeder.
- PASS — transactional Outbox + projection + external attempt persistence.
- PASS — queue job + fake provider + reconciliation service.
- PASS — Blade/CSS/JS extension cho Lab Portal.
- PASS — README, architecture, implementation, database, configuration, queue/reconciliation, deployment, failure playbook, training và review checklist.

## Runtime gates

Môi trường tạo artifact hiện không có Composer executable, `vendor/` và `node_modules/`. Vì vậy các bước sau **BLOCKED** và không được ghi nhận là PASS:

```bash
composer install
php artisan migrate:fresh --seed
php artisan test
./vendor/bin/pint --test
npm install
npm run build
```

## Production-like verification cần chạy

1. PostgreSQL thật cho transaction, unique constraint và projection query.
2. Redis queue cho at-least-once redelivery.
3. Multi-worker để test duplicate/race.
4. Fake provider timeout để kiểm tra unknown outcome + reconciliation.
5. Kiểm tra `retry_after > job timeout`.
6. Quan sát correlation ID xuyên command → outbox → consumer → provider attempt.
