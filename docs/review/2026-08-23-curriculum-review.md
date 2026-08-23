# Review tổng thể — Laravel Engineering Lab

## Kết luận hiện tại

Repository đã đi từ “pattern samples” sang hướng **engineering curriculum** rõ hơn: mỗi bài toán có branch evolution, root README riêng, feature docs, changelog, database contract và failure/invariant focus.

## Những điểm đã siết

- Root README của feature branch không còn dùng chung README tổng quan của `main`.
- Mỗi final curriculum có `docs/<feature>/database.md`.
- Database chỉ được thêm khi có durable state; Redis/cache-first case được ghi rõ thay vì tạo table giả.
- 20 practical case mới tập trung vào lỗi rất thường gặp: pagination drift, restore conflict, webhook duplicate, scheduler overlap, tenant leakage, optimistic autosave conflict, token lifecycle, retention/legal hold và duplicate recurring billing.
- Final code của 20 case mới có domain invariant cụ thể thay vì chỉ class pattern chung.

## P0 — Nên làm tiếp

### 1. Runtime integration test với PostgreSQL thật

Ưu tiên: `booking`, `unique-slug`, `multi-tenant`, `form-draft`, `inventory`, `payment`, `webhook-ingestion`.

Cần chứng minh unique/exclusion/version constraints thật sự hoạt động dưới concurrent connection; unit test không đủ.

### 2. Reproducible Docker/Sail training environment

Một lệnh nên dựng được PHP 8.4 + PostgreSQL + Redis + queue worker để trainer không phải chuẩn bị thủ công.

### 3. Concurrency harness

Thêm script tạo N process/request đồng thời cho Booking, Slug, Inventory, Order Number và Autosave để người học **nhìn thấy failure trước khi xem solution**.

### 4. Failure injection

Fake external endpoints nên mô phỏng `429`, `500`, timeout, slow response, duplicate webhook và out-of-order events cho các bài retry/webhook/payment.

## P1 — Nâng chất lượng training

### 5. ADR theo design decision lớn

Không cần ADR cho mọi class. Chỉ cần cho các quyết định có trade-off như Outbox, Saga, pessimistic vs optimistic lock, cursor pagination và Redis lease.

### 6. Database query evidence

Thêm `EXPLAIN (ANALYZE, BUFFERS)` fixture cho Product Search, Pagination và high-volume list để pattern/index không chỉ được nói bằng lý thuyết.

### 7. Architecture fitness tests

Modular Monolith và Multi-tenant nên có test boundary tự động để phát hiện dependency/import/query vượt module hoặc tenant scope.

### 8. Trainer mode

Mỗi phase có thể thêm 3 mục: “Câu hỏi trước khi reveal”, “Sai lầm thường gặp”, “Expected reasoning”. Điều này giúp tài liệu dùng thẳng cho workshop.

## P2 — Sau khi runtime gate ổn định

- CI matrix cho PHP 8.3/8.4/8.5 và Laravel 13.x.
- Mutation/property-based tests cho Money, Pricing, State Machine.
- Benchmark nhỏ cho cursor vs offset, cache stampede và chunk export.
- Security abuse cases cho OTP, webhook signature, session revoke và document access.
- Automatic branch-map/diff regeneration để docs không drift khi rewrite history.
