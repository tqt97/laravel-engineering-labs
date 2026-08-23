# Curriculum Index

## Tổng quan

- **84 curriculum**.
- 20 Everyday Laravel Patterns.
- 14 Reliability/Architecture curricula.
- 20 Practical Production Cases.
- 30 Intermediate Executable Labs.
- Mỗi feature branch có README/run/database/deployment/review docs; final branch có database fixture khi feature sở hữu relational state.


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
