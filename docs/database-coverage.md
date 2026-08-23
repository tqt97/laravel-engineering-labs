# Database Coverage

Database trong Laravel Engineering Lab không được thêm chỉ vì “project Laravel phải có migration”. Mỗi curriculum phải trả lời trước: **state nào cần durable storage, invariant nào database nên bảo vệ, query path nào cần index, và state nào thực chất thuộc cache/queue/external system**.

## Tổng quan hiện tại

- **166 curriculum**.
- **132 final curriculum** có migration thuộc ownership của chính feature.
- **34 final curriculum** chủ đích không sở hữu relational schema riêng ở core flow.
- **576 feature branches** đều có `database.md`; phase chưa dùng DB phải ghi rõ vì sao và phase nào mới đưa persistence vào.
- Branch có feature-owned migration phải có fixture model, Factory và Seeder phục vụ workshop/test.
- Shared portal tables không được tính là schema của feature con.

## 16 curriculum không sở hữu relational schema riêng ở final core flow

- `activity-timeline`: timeline có thể đọc từ event/audit store đã tồn tại; lab tập trung cursor/order semantics.
- `api-retry`: retry/circuit state là operational state, phù hợp cache/Redis có TTL.
- `api-versioning`: contract transformation không sở hữu durable business state.
- `autocomplete`: derived/search state, source of truth nằm ở search/index/domain khác.
- `cache`: cache là derived state, không phải database truth.
- `external-api`: circuit/rate-limit state là operational state.
- `federated-search`: dữ liệu thuộc các source/index khác nhau.
- `high-scale`: architecture decision lab không có một schema duy nhất.
- `money-value-object`: Value Object/pure deterministic calculation.
- `permission-inheritance`: lab tập trung resolution policy; ACL storage phụ thuộc host domain.
- `scheduler-coordination`: lease/distributed lock phù hợp shared lock store.
- `sensitive-export`: export pipeline đọc source data nhưng không cần table riêng cho core policy.
- `shipping-fee`: calculator core stateless; quote persistence là requirement tùy hệ thống.
- `tenant-config-rollout`: lab tập trung evaluation/rollout semantics; config source có thể là config service/cache.
- `timezone-booking`: lab tập trung normalization/DST semantics; booking persistence thuộc host booking domain.
- `validation-pipeline`: pure/application validation behavior.

## Feature-owned schema vs shared portal infrastructure

Các branch Intermediate kế thừa một số migration của Integrated Lab Portal để chạy Failure Labs. Ví dụ `create_failure_lab_tables.php` có thể xuất hiện trên branch con nhưng **không tự động đồng nghĩa feature đó sở hữu các table này**.

Quy tắc ownership:

1. Migration business-state phải thuộc namespace/tên feature hoặc được database guide tuyên bố rõ ownership.
2. Factory/Seeder của shared portal được coi là infrastructure fixture, không phải domain fixture của feature.
3. `docs/<feature>/database.md` hoặc `docs/intermediate/<feature>/database.md` là nơi giải thích ranh giới này.

## Các nhóm database quan trọng

### Transaction & concurrency

`booking`, `inventory`, `form-draft`, `unique-slug`, `order-number`, `checkout`, `coupon-concurrency`, `appointment-conflict`, `stock-reservation` và `payment` cần xem database như concurrency boundary. Application check không thay unique/exclusion/version/conditional-update guarantee.

### Idempotency & async delivery

`notification`, `webhook-ingestion`, `outbound-webhook`, `order-events`, `distributed-order`, `subscription-renewal`, `api-deduplication`, `email-deduplication` và `bulk-action` cần identity/idempotency key hoặc durable processing state để retry không nhân đôi side effect.

### Security & lifecycle

`password-otp`, `email-verification`, `session-device`, `soft-delete-lifecycle`, `data-retention`, `email-change` và `document-access` cần expiry/revocation/restore/retention semantics rõ ràng.

### Money

`shopping-cart`, `promotion`, `pricing`, `invoice`, `checkout`, `payment`, `payment-reconciliation` và các flow billing lưu tiền bằng **integer minor units**, không dùng binary floating point.

## Factory & Seeder contract

Factory/Seeder tồn tại để tạo deterministic workshop fixture, không phải để che thiếu migration hoặc domain invariant.

```bash
php artisan migrate:fresh --seed
```

Quy tắc:

- Có feature-owned migration → có Factory + Seeder tương ứng.
- Không có feature-owned migration → không tạo Eloquent factory giả; có thể có `database/factories/README.md` giải thích N/A.
- Seeder không được chứa production backfill logic.
- Foreign key fixture phải seed theo dependency order hoặc dùng nested factory relation.
- Unique key trong factory phải dùng dữ liệu unique/deterministic phù hợp.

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
10. Factory/Seeder có tái lập được scenario cần test không?
11. Test nào chứng minh invariant dưới concurrent execution?
12. Shared portal table có bị nhận nhầm thành feature-owned table không?
## Level 1–4 roadmap additions

- **82** case mới.
- **64** case có feature-owned relational schema + Model/Factory/Seeder fixture.
- **18** case chủ đích stateless/policy/cache/external-boundary ở core demo.
- Seeder tổng: `Database\Seeders\RoadmapLevelSeeder`.

Mỗi case có quyết định chi tiết tại `docs/levels/level-<n>/<feature>/database.md`.

## Domain Case Expansion

48 domain case mới bổ sung **46 curriculum có relational persistence** và **2 curriculum ephemeral/stateless** (`presence-room`, `typing-indicator`). Schema trong lab là schema huấn luyện tối thiểu; tài liệu từng feature ghi rõ constraint/index và production boundary cần nâng cấp theo invariant domain.
