# Database Coverage

Database trong Laravel Engineering Lab không được thêm chỉ vì “project Laravel phải có migration”. Mỗi curriculum phải trả lời trước: **state nào cần durable storage, invariant nào database nên bảo vệ, và query path nào thực sự cần index**.

## Tổng quan

- **54 curriculum** hiện tại.
- **44 curriculum** có relational persistence/migration trên branch cuối.
- **10 curriculum** chủ đích không tạo relational table ở core flow vì state phù hợp với Redis/cache/external source hoặc bài toán là pure/application behavior.
- Tất cả branch cuối đều có `docs/<feature>/database.md`, kể cả trường hợp không dùng relational DB.

## Các nhóm database quan trọng

### Transaction & concurrency

`booking`, `inventory`, `form-draft`, `unique-slug`, `order-number`, `checkout` và `payment` cần xem database như một concurrency boundary. Application check không thay thế được unique/exclusion/version constraint.

### Idempotency & async delivery

`notification`, `webhook-ingestion`, `outbound-webhook`, `order-events`, `distributed-order`, `subscription-renewal` và `bulk-action` cần identity/idempotency key hoặc durable processing state để retry không nhân đôi side effect.

### Security & lifecycle

`password-otp`, `email-verification`, `session-device`, `soft-delete-lifecycle`, `data-retention` và `document-access` cần expiry/revocation/restore/retention semantics được biểu diễn thành state rõ ràng.

### Money

`shopping-cart`, `promotion`, `pricing`, `invoice`, `checkout`, `payment` và các flow billing lưu tiền bằng **integer minor units**, không dùng binary floating point.

## Các curriculum không tạo relational table riêng

- `money-value-object`: Value Object/pure domain calculation.
- `shipping-fee`: Core calculator stateless; quote persistence là optional requirement.
- `federated-search`: Dữ liệu thuộc các search source/index khác nhau.
- `api-retry`: Retry/circuit state phù hợp Redis/cache với TTL.
- `scheduler-coordination`: Lease/distributed lock phù hợp shared lock store.
- `api-versioning`: Contract transformation không sở hữu durable state.
- `cache`: Cache là derived state, database truth thuộc domain khác.
- `external-api`: Circuit/rate-limit state là operational state.
- `validation-pipeline`: Pure/application validation behavior.
- `high-scale`: Architecture decision lab không có một schema duy nhất.

## Gate cho database lesson

Một database section đạt yêu cầu khi trả lời được:

1. Table nào sở hữu state và lifecycle nào?
2. Business key/unique key thực sự là gì?
3. Race condition nào cần database guarantee?
4. Transaction bắt đầu/kết thúc ở đâu?
5. Query path nào cần index?
6. Index đó tăng write cost ra sao?
7. Delete/restore/retention semantics là gì?
8. Async consumer có idempotency key ở đâu?
9. Migration có rollback/expand-contract strategy không?
10. Test nào chứng minh invariant dưới concurrent execution?
