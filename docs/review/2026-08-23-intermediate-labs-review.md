# Review — 30 Intermediate Executable Labs

Ngày review: 23/08/2026.

## Scope

- 30 curriculum trong `docs/failure-labs/next-intermediate-cases.md`.
- Shared Lab Portal trên `main`.
- Branch evolution `baseline → invariant-safe → final`.
- Config/ENV, PHP code, database migration, tests, docs, run guide, diff patches.

## Kết quả static verification

- 30/30 executable lab class có mặt trên `main`.
- 30/30 final branch tồn tại.
- 30/30 chain giữ linear ancestry từ shared portal base.
- 30/30 final branch có `README.md`, `implementation-guide.md`, `database.md`, `CHANGELOG.md`, `diff-guide.md`.
- 143 PHP files trong `app/config/database/routes/tests` lint PASS.
- `resources/js/app.js` syntax PASS.
- `vite.config.js` syntax PASS.
- `git diff --check` PASS.
- Working tree clean tại thời điểm review.

## Database review

Các final branch đã thay migration khung chung bằng schema gần domain hơn ở feature có relational state. Constraint/index quan trọng được ghi trong `database.md` từng bài. Những bài policy/derived-only giải thích rõ vì sao core flow không bắt buộc table riêng.

Điểm cần nhớ: migration trong lab là teaching schema, không được xem là production schema hoàn chỉnh nếu chưa có workload/query plan thật. Với PostgreSQL concurrency/index lesson cần bổ sung integration evidence bằng `EXPLAIN (ANALYZE, BUFFERS)`, lock wait và multi-worker test.

## Merge safety

`main` không cần sửa central route/controller mỗi khi thêm final module. `LabRegistry` discover class theo convention và tôn trọng `config/lab-<key>.enabled`.

Điều này giảm conflict khi tích hợp nhiều curriculum và giữ shared UI/JS chỉ làm transport + evidence rendering.

## Runtime checks bị BLOCKED

Môi trường hiện không có Composer executable, `vendor/` và `node_modules/`. Vì vậy chưa chạy được:

```bash
composer install
php artisan migrate:fresh
php artisan test
./vendor/bin/pint --test
npm run build
```

Các mục này phải được chạy trên máy có dependency trước khi coi release runtime là PASS.

## Hướng hardening tiếp theo

1. Chạy PostgreSQL + Redis + nhiều PHP-FPM worker bằng Sail để tái hiện concurrency thật.
2. Bổ sung browser smoke test cho Lab Portal và 30 route.
3. Nâng các simulator quan trọng (coupon, appointment, idempotency, optimistic edit) sang database-backed scenario thật trên integration profile.
4. Thêm fake provider dùng chung cho timeout/429/5xx/out-of-order.
5. Thu thập evidence query plan/lock wait thay vì chỉ structured application evidence.
