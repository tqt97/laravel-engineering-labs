# Review Full-stack Curriculum — 2026-08-23

## Phạm vi

Review 54 curriculum final branch theo vertical slice: config/env → route/controller → domain code → database/storage → Blade → CSS → JavaScript → tests → docs/changelog.

## Kết quả

- 54/54 final branch có `config/<feature>.php`.
- 54/54 có ENV prefix `LAB_<FEATURE>_*`.
- 54/54 có controller + route `/labs/<feature>`.
- 54/54 có Blade riêng.
- 54/54 có CSS riêng và JS riêng.
- 54/54 Vite config build shell + asset riêng của feature.
- 54/54 có `docs/<feature>/database.md`.
- 54/54 có `docs/<feature>/implementation-guide.md`.
- 54/54 có README/CHANGELOG feature-level.
- Static lint: 270 PHP files + 162 JS/Vite files, không phát hiện syntax error.
- Git curriculum structure: 54 curricula / 240 feature branches PASS.

## Những điểm đã sửa

### 1. UI thiếu runtime surface

Trước đây curriculum chủ yếu dừng ở backend/domain docs. Final branch nay có UI demo riêng để người học nhìn flow từ request đến application boundary.

### 2. Asset pipeline chưa tồn tại

Bổ sung Vite + package frontend. Vite entrypoints gồm shell và CSS/JS riêng của feature; tránh tình trạng Blade gọi asset nhưng manifest không có file.

### 3. README final branch chưa chỉ rõ UI/config

README final branch nay có mục runtime UI; docs feature có implementation guide từ cấu trúc tới checklist production.

### 4. ENV/config boundary

Mỗi feature có prefix env riêng. `ENABLED` dùng boolean parsing thay vì cast chuỗi PHP gây lỗi `"false" => true`.

### 5. Business rule không đưa sang client

JavaScript chỉ mô phỏng interaction/training flow. Domain correctness vẫn phải nằm ở PHP/application/database.

## Database review

Database vẫn theo rule cũ: feature có durable state phải mô tả schema/index/constraint/transaction; feature stateless phải giải thích vì sao không tạo table. UI không được tạo persistence chỉ để phục vụ demo.

Các bài concurrency/idempotency cần ưu tiên integration test PostgreSQL sau khi runtime dependency sẵn sàng, đặc biệt Booking, Inventory, Unique Slug, Form Draft, Order Number, Webhook, Payment và Outbox.

## Runtime check còn BLOCKED

Môi trường review có PHP và Node/npm nhưng chưa có `vendor/` và `node_modules`.

Chưa được phép ghi PASS cho:

```bash
composer install
php artisan test
./vendor/bin/pint --test
npm install
npm run build
```

Static validation không thay thế runtime test.

## Đề xuất vòng tiếp theo

### P0 — Executable failure labs

Biến các curriculum quan trọng thành lab tái hiện lỗi thật: race condition, duplicate webhook, timeout, 429/503, stale write, deadlock, cache stampede.

### P0 — UI state fidelity

Nâng demo UI từ control-flow simulator sang các màn state riêng: idle/loading/success/partial/failed/retrying/conflict. Mỗi feature cần hiển thị evidence thực tế thay vì chỉ message tổng quát.

### P0 — PostgreSQL/Redis/Sail runtime profile

Bổ sung Docker/Sail profile chuẩn để team có thể chạy lab concurrency/queue/cache bằng một command và có fixtures deterministic.

### P1 — Browser smoke test

Thêm Playwright hoặc Laravel Dusk cho navigation, responsive, form state và JS behavior của một nhóm representative features; không cần 54 suite giống nhau.

### P1 — Architecture decision records

Với các bài nâng cao, thêm ADR ngắn ghi Context / Decision / Alternatives / Consequences để training Tech Lead review decision thay vì chỉ review code.

### P1 — Failure injection toolkit

Tạo fake provider có thể cấu hình latency/status/duplicate/out-of-order để dùng lại cho Payment, Notification, Webhook, External API, Shipping và Sync.

## Kết luận

Repo hiện đã có full-stack surface nhất quán cho toàn bộ final curriculum. Giá trị cao nhất tiếp theo không phải thêm nhiều class/pattern mà là làm cho failure và concurrency có thể tái hiện bằng runtime thật, sau đó gắn evidence vào UI training.
