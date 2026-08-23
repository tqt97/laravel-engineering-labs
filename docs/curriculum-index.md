# Curriculum Index

## Tổng quan

- **166 curriculum**.
- 20 Everyday Laravel Patterns.
- 14 Reliability/Architecture curricula.
- 20 Practical Production Cases.
- 30 Intermediate Executable Labs.
- Mỗi feature branch có README/run/database/deployment/review docs; final branch có database fixture khi feature sở hữu relational state.
- 82 curriculum Level 1–4 mới có 246 branch (`baseline`, `invariant-safe`, `final`).


Bản đồ đầy đủ các curriculum trong Laravel Engineering Lab. Mỗi dòng trỏ tới branch cuối và README riêng.

| Priority | Curriculum | Final branch | README |
|---|---|---|---|
| P0 | **Xuất báo cáo CSV / Excel / PDF** | `feat/report-export/template-method` | `docs/report-export/README.md` |
| P0 | **Upload & xử lý ảnh / file** | `feat/media-upload/cloud-adapter` | `docs/media-upload/README.md` |
| P0 | **Search + Filter sản phẩm** | `feat/product-search/pagination-indexing` | `docs/product-search/README.md` |
| P0 | **Phân quyền tài liệu** | `feat/document-access/decision-chain` | `docs/document-access/README.md` |
| P0 | **Giỏ hàng** | `feat/shopping-cart/pricing-rules` | `docs/shopping-cart/README.md` |
| P0 | **Coupon / Promotion** | `feat/promotion/promotion-chain` | `docs/promotion/README.md` |
| P0 | **Shipping Fee Calculator** | `feat/shipping-fee/selection-policy` | `docs/shipping-fee/README.md` |
| P0 | **Đồng bộ dữ liệu API bên thứ ba** | `feat/third-party-sync/anti-corruption-layer` | `docs/third-party-sync/README.md` |
| P1 | **Import user từ CSV** | `feat/user-csv-import/row-pipeline` | `docs/user-csv-import/README.md` |
| P1 | **Export dữ liệu dung lượng lớn** | `feat/large-export/queued-parts` | `docs/large-export/README.md` |
| P1 | **Search nhiều nguồn** | `feat/federated-search/ranking-strategy` | `docs/federated-search/README.md` |
| P1 | **Feature Flag** | `feat/feature-flag/percentage-rollout` | `docs/feature-flag/README.md` |
| P1 | **Audit Log** | `feat/audit-log/correlation-context` | `docs/audit-log/README.md` |
| P1 | **Rate Limit theo gói user** | `feat/plan-rate-limit/distributed-limit` | `docs/plan-rate-limit/README.md` |
| P1 | **Retry External API** | `feat/api-retry/circuit-breaker` | `docs/api-retry/README.md` |
| P1 | **Generate Invoice** | `feat/invoice/issued-snapshot` | `docs/invoice/README.md` |
| P2 | **User Onboarding nhiều bước** | `feat/user-onboarding/resume-checkpoint` | `docs/user-onboarding/README.md` |
| P2 | **Password Reset / OTP** | `feat/password-otp/attempt-rate-limit` | `docs/password-otp/README.md` |
| P2 | **Shopping Cart Checkout** | `feat/checkout/transaction-boundary` | `docs/checkout/README.md` |
| P2 | **Data Validation nhiều bước** | `feat/validation-pipeline/error-aggregation` | `docs/validation-pipeline/README.md` |
| Nâng cao | **Multi-channel Notification** | `feat/notification/final` | `docs/notification/README.md` |
| Nâng cao | **Payment Processing** | `feat/payment/reconciliation` | `docs/payment/README.md` |
| Nâng cao | **Booking / Concurrency** | `feat/booking/contention-observability` | `docs/booking/README.md` |
| Nâng cao | **Order Workflow** | `feat/order-workflow/orchestration` | `docs/order-workflow/README.md` |
| Nâng cao | **Pricing Engine** | `feat/pricing/audit-breakdown` | `docs/pricing/README.md` |
| Nâng cao | **Approval Workflow** | `feat/approval/escalation` | `docs/approval/README.md` |
| Nâng cao | **Import Pipeline** | `feat/import-pipeline/batch-checkpoint` | `docs/import-pipeline/README.md` |
| Nâng cao | **Cache & Stampede** | `feat/cache/stale-while-revalidate` | `docs/cache/README.md` |
| Nâng cao | **External API Resilience** | `feat/external-api/rate-limit-observability` | `docs/external-api/README.md` |
| Nâng cao | **Inventory Consistency** | `feat/inventory/concurrency-control` | `docs/inventory/README.md` |
| Nâng cao | **Order Events & Outbox** | `feat/order-events/idempotent-consumer` | `docs/order-events/README.md` |
| Nâng cao | **Modular Monolith** | `feat/modular-monolith/boundary-tests` | `docs/modular-monolith/README.md` |
| Nâng cao | **Distributed Order / Saga** | `feat/distributed-order/idempotent-messages` | `docs/distributed-order/README.md` |
| Nâng cao | **High-scale Architecture** | `feat/high-scale/architecture-decision` | `docs/high-scale/README.md` |

## Practical Laravel Cases mở rộng

Các bài dưới đây tập trung những lỗi production rất gần với công việc hằng ngày. Checkout branch cuối để đọc README riêng, hoặc bắt đầu từ baseline để follow Git evolution.

| Priority | Curriculum | Final branch | README sau khi checkout |
|---|---|---|---|
| P0 | **Money & Rounding an toàn** | `feat/money-value-object/currency-invariant` | `docs/money-value-object/README.md` |
| P0 | **Pagination ổn định cho dữ liệu lớn** | `feat/pagination/index-aware-query` | `docs/pagination/README.md` |
| P0 | **Soft Delete, Restore & Retention** | `feat/soft-delete-lifecycle/retention-purge` | `docs/soft-delete-lifecycle/README.md` |
| P0 | **Webhook Ingestion an toàn** | `feat/webhook-ingestion/async-processing` | `docs/webhook-ingestion/README.md` |
| P0 | **Scheduler Coordination & Distributed Lock** | `feat/scheduler-coordination/failure-recovery` | `docs/scheduler-coordination/README.md` |
| P0 | **File Deduplication & Content Addressing** | `feat/file-deduplication/reference-counting` | `docs/file-deduplication/README.md` |
| P0 | **API Versioning & Backward Compatibility** | `feat/api-versioning/deprecation-policy` | `docs/api-versioning/README.md` |
| P1 | **Zero-downtime Database Migration** | `feat/zero-downtime-migration/contract-schema` | `docs/zero-downtime-migration/README.md` |
| P0 | **Sinh Slug duy nhất dưới concurrency** | `feat/unique-slug/deterministic-suffix` | `docs/unique-slug/README.md` |
| P1 | **Multi-tenant Data Isolation** | `feat/multi-tenant/boundary-test` | `docs/multi-tenant/README.md` |
| P1 | **Bulk Action có Partial Result** | `feat/bulk-action/partial-result` | `docs/bulk-action/README.md` |
| P0 | **Email Verification Token Lifecycle** | `feat/email-verification/single-consume` | `docs/email-verification/README.md` |
| P1 | **Quản lý Session & Thiết bị đăng nhập** | `feat/session-device/security-rotation` | `docs/session-device/README.md` |
| P1 | **Data Retention & Purge** | `feat/data-retention/audited-purge` | `docs/data-retention/README.md` |
| P0 | **Sinh mã đơn hàng an toàn** | `feat/order-number/format-strategy` | `docs/order-number/README.md` |
| P1 | **Notification Digest & Batching** | `feat/notification-digest/idempotent-batch` | `docs/notification-digest/README.md` |
| P1 | **Autosave Form Draft & Optimistic Concurrency** | `feat/form-draft/conflict-policy` | `docs/form-draft/README.md` |
| P1 | **Low-stock Alert chống spam** | `feat/stock-alert/recovery-reset` | `docs/stock-alert/README.md` |
| P2 | **Subscription Renewal & Dunning** | `feat/subscription-renewal/dunning-policy` | `docs/subscription-renewal/README.md` |
| P2 | **Outbound Webhook Delivery** | `feat/outbound-webhook/retry-policy` | `docs/outbound-webhook/README.md` |


## Intermediate Executable Labs — 30 case

Toàn bộ backlog trong `docs/failure-labs/next-intermediate-cases.md` đã được triển khai. Final branch và UI URL nằm tại `docs/intermediate/README.md`.

Kiến trúc integration dùng `ExecutableLab → LabRegistry → Shared Portal`, vì vậy final module không cần thêm route/controller/view riêng khi được đưa vào `main`.
## Level-based curriculum — 82 case mới

### Level 1 — Cơ bản

| Curriculum | Final branch | README |
|---|---|---|
| **Hồ sơ + avatar** | `feat/ho-so-plus-avatar/final` | `docs/levels/level-1/ho-so-plus-avatar/README.md` |
| **Sổ địa chỉ** | `feat/so-ia-chi/final` | `docs/levels/level-1/so-ia-chi/README.md` |
| **Wishlist** | `feat/wishlist/final` | `docs/levels/level-1/wishlist/README.md` |
| **Recently viewed** | `feat/recently-viewed/final` | `docs/levels/level-1/recently-viewed/README.md` |
| **Contact form anti-spam** | `feat/contact-form-anti-spam/final` | `docs/levels/level-1/contact-form-anti-spam/README.md` |
| **Draft/Publish bài viết** | `feat/draft-publish-bai-viet/final` | `docs/levels/level-1/draft-publish-bai-viet/README.md` |
| **Tagging bài viết** | `feat/tagging-bai-viet/final` | `docs/levels/level-1/tagging-bai-viet/README.md` |
| **Category tree** | `feat/category-tree/final` | `docs/levels/level-1/category-tree/README.md` |
| **User locale** | `feat/user-locale/final` | `docs/levels/level-1/user-locale/README.md` |
| **Maintenance banner** | `feat/maintenance-banner/final` | `docs/levels/level-1/maintenance-banner/README.md` |
| **Download one-time token** | `feat/download-one-time-token/final` | `docs/levels/level-1/download-one-time-token/README.md` |
| **Referral code** | `feat/referral-code/final` | `docs/levels/level-1/referral-code/README.md` |

### Level 2 — Trung cấp

| Curriculum | Final branch | README |
|---|---|---|
| **Guest cart → user cart** | `feat/guest-cart-user-cart/final` | `docs/levels/level-2/guest-cart-user-cart/README.md` |
| **Abandoned cart reminder** | `feat/abandoned-cart-reminder/final` | `docs/levels/level-2/abandoned-cart-reminder/README.md` |
| **Order cancellation window** | `feat/order-cancellation-window/final` | `docs/levels/level-2/order-cancellation-window/README.md` |
| **Return/refund workflow** | `feat/return-refund-workflow/final` | `docs/levels/level-2/return-refund-workflow/README.md` |
| **Gift card balance** | `feat/gift-card-balance/final` | `docs/levels/level-2/gift-card-balance/README.md` |
| **Store credit** | `feat/store-credit/final` | `docs/levels/level-2/store-credit/README.md` |
| **Loyalty points** | `feat/loyalty-points/final` | `docs/levels/level-2/loyalty-points/README.md` |
| **Flash sale stock** | `feat/flash-sale-stock/final` | `docs/levels/level-2/flash-sale-stock/README.md` |
| **Event seat reservation** | `feat/event-seat-reservation/final` | `docs/levels/level-2/event-seat-reservation/README.md` |
| **Warehouse allocation** | `feat/warehouse-allocation/final` | `docs/levels/level-2/warehouse-allocation/README.md` |
| **Split shipment** | `feat/split-shipment/final` | `docs/levels/level-2/split-shipment/README.md` |
| **Tax calculation** | `feat/tax-calculation/final` | `docs/levels/level-2/tax-calculation/README.md` |
| **Credit note** | `feat/credit-note/final` | `docs/levels/level-2/credit-note/README.md` |
| **Refund idempotency** | `feat/refund-idempotency/final` | `docs/levels/level-2/refund-idempotency/README.md` |
| **Image processing jobs** | `feat/image-processing-jobs/final` | `docs/levels/level-2/image-processing-jobs/README.md` |
| **Virus scan quarantine** | `feat/virus-scan-quarantine/final` | `docs/levels/level-2/virus-scan-quarantine/README.md` |
| **Export job + signed link** | `feat/export-job-plus-signed-link/final` | `docs/levels/level-2/export-job-plus-signed-link/README.md` |
| **Magic link login** | `feat/magic-link-login/final` | `docs/levels/level-2/magic-link-login/README.md` |
| **TOTP MFA** | `feat/totp-mfa/final` | `docs/levels/level-2/totp-mfa/README.md` |
| **Recovery codes** | `feat/recovery-codes/final` | `docs/levels/level-2/recovery-codes/README.md` |
| **API token scopes** | `feat/api-token-scopes/final` | `docs/levels/level-2/api-token-scopes/README.md` |
| **API key rotation** | `feat/api-key-rotation/final` | `docs/levels/level-2/api-key-rotation/README.md` |
| **Comment moderation** | `feat/comment-moderation/final` | `docs/levels/level-2/comment-moderation/README.md` |
| **Mention notifications** | `feat/mention-notifications/final` | `docs/levels/level-2/mention-notifications/README.md` |
| **Scheduled publish** | `feat/scheduled-publish/final` | `docs/levels/level-2/scheduled-publish/README.md` |
| **Queue priority** | `feat/queue-priority/final` | `docs/levels/level-2/queue-priority/README.md` |
| **Scheduled job dedupe** | `feat/scheduled-job-dedupe/final` | `docs/levels/level-2/scheduled-job-dedupe/README.md` |
| **Per-tenant invoice number** | `feat/per-tenant-invoice-number/final` | `docs/levels/level-2/per-tenant-invoice-number/README.md` |
| **Data masking** | `feat/data-masking/final` | `docs/levels/level-2/data-masking/README.md` |
| **Secret/PII encryption** | `feat/secret-pii-encryption/final` | `docs/levels/level-2/secret-pii-encryption/README.md` |

### Level 3 — Senior / Reliability

| Curriculum | Final branch | README |
|---|---|---|
| **Deadlock reproduction** | `feat/deadlock-reproduction/final` | `docs/levels/level-3/deadlock-reproduction/README.md` |
| **Lock timeout** | `feat/lock-timeout/final` | `docs/levels/level-3/lock-timeout/README.md` |
| **SKIP LOCKED worker** | `feat/skip-locked-worker/final` | `docs/levels/level-3/skip-locked-worker/README.md` |
| **Optimistic vs pessimistic** | `feat/optimistic-vs-pessimistic/final` | `docs/levels/level-3/optimistic-vs-pessimistic/README.md` |
| **Poison queue message** | `feat/poison-queue-message/final` | `docs/levels/level-3/poison-queue-message/README.md` |
| **Retry storm** | `feat/retry-storm/final` | `docs/levels/level-3/retry-storm/README.md` |
| **Circuit half-open** | `feat/circuit-half-open/final` | `docs/levels/level-3/circuit-half-open/README.md` |
| **Bulkhead isolation** | `feat/bulkhead-isolation/final` | `docs/levels/level-3/bulkhead-isolation/README.md` |
| **Adaptive backpressure** | `feat/adaptive-backpressure/final` | `docs/levels/level-3/adaptive-backpressure/README.md` |
| **Cache versioning** | `feat/cache-versioning/final` | `docs/levels/level-3/cache-versioning/README.md` |
| **Stale-while-revalidate** | `feat/stale-while-revalidate/final` | `docs/levels/level-3/stale-while-revalidate/README.md` |
| **Read-your-writes** | `feat/read-your-writes/final` | `docs/levels/level-3/read-your-writes/README.md` |
| **Webhook key rotation** | `feat/webhook-key-rotation/final` | `docs/levels/level-3/webhook-key-rotation/README.md` |
| **Event schema versioning** | `feat/event-schema-versioning/final` | `docs/levels/level-3/event-schema-versioning/README.md` |
| **Outbox cleanup** | `feat/outbox-cleanup/final` | `docs/levels/level-3/outbox-cleanup/README.md` |
| **Saga timeout** | `feat/saga-timeout/final` | `docs/levels/level-3/saga-timeout/README.md` |
| **Compensation failure** | `feat/compensation-failure/final` | `docs/levels/level-3/compensation-failure/README.md` |
| **Tamper-evident audit** | `feat/tamper-evident-audit/final` | `docs/levels/level-3/tamper-evident-audit/README.md` |
| **GDPR erase vs legal hold** | `feat/gdpr-erase-vs-legal-hold/final` | `docs/levels/level-3/gdpr-erase-vs-legal-hold/README.md` |
| **Multi-tenant noisy neighbor** | `feat/multi-tenant-noisy-neighbor/final` | `docs/levels/level-3/multi-tenant-noisy-neighbor/README.md` |
| **Distributed rate limit** | `feat/distributed-rate-limit/final` | `docs/levels/level-3/distributed-rate-limit/README.md` |
| **Lease + fencing token** | `feat/lease-plus-fencing-token/final` | `docs/levels/level-3/lease-plus-fencing-token/README.md` |
| **Multipart object upload** | `feat/multipart-object-upload/final` | `docs/levels/level-3/multipart-object-upload/README.md` |
| **CDN signed URL rotation** | `feat/cdn-signed-url-rotation/final` | `docs/levels/level-3/cdn-signed-url-rotation/README.md` |

### Level 4 — Architecture / System Design

| Curriculum | Final branch | README |
|---|---|---|
| **Cross-module transaction** | `feat/cross-module-transaction/final` | `docs/levels/level-4/cross-module-transaction/README.md` |
| **Anti-corruption layer** | `feat/anti-corruption-layer/final` | `docs/levels/level-4/anti-corruption-layer/README.md` |
| **BFF cho web/mobile** | `feat/bff-cho-web-mobile/final` | `docs/levels/level-4/bff-cho-web-mobile/README.md` |
| **CQRS read model** | `feat/cqrs-read-model/final` | `docs/levels/level-4/cqrs-read-model/README.md` |
| **Search projection** | `feat/search-projection/final` | `docs/levels/level-4/search-projection/README.md` |
| **Event-driven reservation** | `feat/event-driven-reservation/final` | `docs/levels/level-4/event-driven-reservation/README.md` |
| **Workflow process manager** | `feat/workflow-process-manager/final` | `docs/levels/level-4/workflow-process-manager/README.md` |
| **Canary config rollout** | `feat/canary-config-rollout/final` | `docs/levels/level-4/canary-config-rollout/README.md` |
| **Zero-downtime index** | `feat/zero-downtime-index/final` | `docs/levels/level-4/zero-downtime-index/README.md` |
| **Feature flag lifecycle** | `feat/feature-flag-lifecycle/final` | `docs/levels/level-4/feature-flag-lifecycle/README.md` |
| **Secret rotation platform** | `feat/secret-rotation-platform/final` | `docs/levels/level-4/secret-rotation-platform/README.md` |
| **Trace propagation** | `feat/trace-propagation/final` | `docs/levels/level-4/trace-propagation/README.md` |
| **SLO/Error budget** | `feat/slo-error-budget/final` | `docs/levels/level-4/slo-error-budget/README.md` |
| **Data partitioning** | `feat/data-partitioning/final` | `docs/levels/level-4/data-partitioning/README.md` |
| **Tenant sharding** | `feat/tenant-sharding/final` | `docs/levels/level-4/tenant-sharding/README.md` |
| **UUIDv7/Snowflake IDs** | `feat/uuidv7-snowflake-ids/final` | `docs/levels/level-4/uuidv7-snowflake-ids/README.md` |
