# 30 Intermediate Laravel Labs

| Bài toán | Final branch | UI | Kiến thức |
|---|---|---|---|
| Giữ chỗ tồn kho có thời hạn | `feat/stock-reservation/final` | `/labs/intermediate/stock-reservation` | `Reservation, TTL, state, scheduler` |
| Đặt lịch tránh trùng slot | `feat/appointment-conflict/final` | `/labs/intermediate/appointment-conflict` | `Transaction, unique/exclusion constraint` |
| Upload file lớn resumable | `feat/resumable-upload/final` | `/labs/intermediate/resumable-upload` | `Chunking, checksum, resume, cleanup` |
| Import có preview trước commit | `feat/import-preview/final` | `/labs/intermediate/import-preview` | `Staging, validation pipeline, transaction` |
| Đổi email tài khoản an toàn | `feat/email-change/final` | `/labs/intermediate/email-change` | `State, token lifecycle, uniqueness` |
| Login lockout chống brute force | `feat/login-lockout/final` | `/labs/intermediate/login-lockout` | `Rate limit, sliding window, audit` |
| Giỏ hàng hết hạn | `feat/cart-expiry/final` | `/labs/intermediate/cart-expiry` | `Expiry policy, recalculation, snapshot` |
| Coupon usage limit dưới concurrency | `feat/coupon-concurrency/final` | `/labs/intermediate/coupon-concurrency` | `Atomic counter, unique redemption` |
| Webhook replay & out-of-order | `feat/webhook-ordering/final` | `/labs/intermediate/webhook-ordering` | `Inbox, dedupe, ordering policy` |
| Gửi email tránh duplicate | `feat/email-deduplication/final` | `/labs/intermediate/email-deduplication` | `Delivery key, idempotency, outbox` |
| Job progress theo phần trăm | `feat/job-progress/final` | `/labs/intermediate/job-progress` | `Progress store, polling, checkpoints` |
| Cancel long-running job | `feat/job-cancellation/final` | `/labs/intermediate/job-cancellation` | `Cooperative cancellation, checkpoint` |
| Search autocomplete hiệu quả | `feat/autocomplete/final` | `/labs/intermediate/autocomplete` | `Debounce, cache, prefix index` |
| Recent activity / timeline ổn định | `feat/activity-timeline/final` | `/labs/intermediate/activity-timeline` | `Cursor pagination, stable ordering` |
| Unread counter nhiều thiết bị | `feat/unread-counter/final` | `/labs/intermediate/unread-counter` | `Materialized counter, reconciliation` |
| API request deduplication | `feat/api-deduplication/final` | `/labs/intermediate/api-deduplication` | `Idempotency middleware, fingerprint` |
| Optimistic edit conflict | `feat/optimistic-edit/final` | `/labs/intermediate/optimistic-edit` | `Version column, 409 conflict, merge policy` |
| Temporary private download URL | `feat/temporary-download/final` | `/labs/intermediate/temporary-download` | `Signed URL, authorization, expiry` |
| Role/permission inheritance | `feat/permission-inheritance/final` | `/labs/intermediate/permission-inheritance` | `Policy composition, deny precedence` |
| Timezone booking & DST | `feat/timezone-booking/final` | `/labs/intermediate/timezone-booking` | `UTC storage, local display, DST` |
| Search indexing async | `feat/async-search-index/final` | `/labs/intermediate/async-search-index` | `Outbox, eventual consistency, reindex` |
| Read replica lag | `feat/read-replica-lag/final` | `/labs/intermediate/read-replica-lag` | `Sticky read, LSN/version token` |
| Cache invalidation theo dependency | `feat/cache-invalidation/final` | `/labs/intermediate/cache-invalidation` | `Version keys, tags, dependency` |
| Config rollout theo tenant | `feat/tenant-config-rollout/final` | `/labs/intermediate/tenant-config-rollout` | `Versioned config, deterministic rollout` |
| CSV export bảo vệ dữ liệu nhạy cảm | `feat/sensitive-export/final` | `/labs/intermediate/sensitive-export` | `Projection policy, masking, audit` |
| Bulk delete có undo window | `feat/bulk-delete-undo/final` | `/labs/intermediate/bulk-delete-undo` | `Soft delete batch, undo token, expiry` |
| Approval có delegation | `feat/approval-delegation/final` | `/labs/intermediate/approval-delegation` | `Chain, delegation window, audit` |
| Payment reconciliation | `feat/payment-reconciliation/final` | `/labs/intermediate/payment-reconciliation` | `Matching policy, exception queue` |
| Inventory transfer giữa kho | `feat/inventory-transfer/final` | `/labs/intermediate/inventory-transfer` | `State machine, ledger, compensation` |
| Notification preference inheritance | `feat/notification-preference/final` | `/labs/intermediate/notification-preference` | `Configuration precedence, specification` |
