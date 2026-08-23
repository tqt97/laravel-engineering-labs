# Database — API request deduplication

## 1. Storage boundary

**`lab_idempotency_records`**

Lab chỉ persist state khi persistence trực tiếp tham gia bảo vệ invariant. Policy/derived computation không bị ép vào relational DB.

## 2. Schema chính

- `string('scope')->index()`
- `string('idempotency_key')`
- `string('request_hash',64)`
- `string('status')->index()`
- `unsignedSmallInteger('response_code')->nullable()`
- `json('response_body')->nullable()`
- `unique(['scope','idempotency_key'])`

## 3. Constraint và index quan trọng

UNIQUE(scope,idempotency_key); same key + different request_hash => conflict

Các constraint trên là correctness/performance contract, không phải phần trang trí schema. Application validation vẫn hữu ích cho UX nhưng không thay database guarantee dưới concurrency.

## 4. ERD / quan hệ khái niệm

```mermaid
erDiagram
    Request ||--|| IdempotencyRecord : claims
```

## 5. Transaction boundary

- Transaction chỉ bao quanh state database cần atomic.
- Không giữ transaction mở khi gọi HTTP, gửi mail, upload object storage hoặc chờ user.
- Nếu có external side effect, dùng outbox/idempotency/process state phù hợp thay vì kỳ vọng `DB::transaction()` rollback được provider.

## 6. Concurrency

- Unique/conditional update/version/exclusion constraint được ưu tiên tùy invariant.
- `SELECT rồi INSERT/UPDATE` không phải guarantee nếu có request cạnh tranh.
- Production concurrency lab nên chạy PostgreSQL nhiều worker để thấy lock/constraint thật.

## 7. Query & index review

Trước release, chạy `EXPLAIN (ANALYZE, BUFFERS)` cho query nóng. Index phải theo predicate/order/join thật, không thêm hàng loạt index theo cảm tính.

## 8. Retention

Các table evidence/audit/inbox cần retention policy rõ. Idempotency/webhook record không nên xóa sớm hơn retry/replay window mà business/provider cho phép.


## Factory & Seeder

Final branch có factory/seeder để tái lập dữ liệu demo. Chạy `php artisan migrate:fresh --seed` trước workshop. Seeder được thiết kế idempotent ở mức bootstrap (bỏ qua table đã có dữ liệu); production seeding không được dùng thay migration/backfill.
