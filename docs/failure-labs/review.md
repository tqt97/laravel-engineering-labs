# Review Executable Failure Labs

## Kết quả review

### Concurrency

- PASS: naive mode có race window có chủ ý `read → delay → write`.
- PASS: atomic mode dùng conditional update, check và mutation nằm trong cùng statement.
- PASS: UI hiển thị số request báo `reserved`, tránh hiểu nhầm rằng stock cuối bằng `0` đồng nghĩa invariant đúng.
- Cần runtime verify: nhiều request phải được xử lý đồng thời; PHP built-in single worker có thể không tái hiện race.

### Retry

- PASS: `429`, timeout và `5xx` được phân loại transient.
- PASS: `422` fail fast, không retry mù.
- PASS: mỗi attempt có structured evidence.
- Nâng cấp tiếp: exponential backoff + jitter và Retry-After theo absolute/date header.

### Idempotency

- PASS: database UNIQUE constraint là arbiter cuối khi request chạy đồng thời.
- PASS: duplicate request replay cùng `response_id`.
- PASS: docs không hứa exactly-once cho external side effect.
- Nâng cấp tiếp: request fingerprint để reject cùng key nhưng payload khác; processing lease cho long-running side effect.

### Circuit Breaker

- PASS: chỉ transient/network/server failure mới tăng circuit failure count.
- PASS: permanent `4xx` không làm mở circuit.
- PASS: OPEN state chặn call provider và trả evidence.
- Nâng cấp tiếp: HALF_OPEN, rolling window, success threshold và per-provider circuit key.

## Release gate tiếp theo

Trước khi coi runtime PASS cần thực thi:

```bash
composer install
npm install
php artisan migrate:fresh
php artisan test
./vendor/bin/pint --test
npm run build
```

Concurrency lab cần thêm một lần chạy dưới PHP-FPM/Sail và PostgreSQL với ít nhất 20 concurrent requests.
