# Laravel Engineering Lab

> Học Design Pattern và System Architecture bằng các bài toán Laravel thực tế, theo đúng quá trình **requirement → pressure → design decision → implementation → failure → trade-off**.

Laravel Engineering Lab là repository training dành cho developer PHP/Laravel muốn đi từ cách viết code chạy được đến khả năng **giải thích vì sao kiến trúc phải thay đổi**. Repo không tổ chức theo kiểu một folder `Strategy`, một folder `Factory`. Mỗi curriculum bắt đầu bằng một bài toán gần gũi, có implementation đơn giản, rồi tăng requirement để pattern và kiến trúc xuất hiện đúng lúc.

## Mục tiêu

- Hiểu pattern qua pressure thật thay vì học định nghĩa thuộc lòng.
- Biết khi nào **không** nên thêm abstraction.
- Học cách bảo vệ invariant, transaction boundary, async semantics và failure modes.
- Dùng Git branch/commit/diff như một phần của giáo trình.
- Có thể checkout từng mốc để thuyết trình, pair-review hoặc tự học.
- Xây tư duy từ Everyday Laravel → Design Pattern → Reliability → System Architecture → Distributed Systems.

## Công nghệ

- Laravel `^13.0`.
- PHP `^8.3`.
- PHPUnit 12 cho test.
- PostgreSQL/Redis/Queue được dùng ở curriculum cần database, locking, cache hoặc async.
- Mermaid trong Markdown cho flow, UML/class, sequence và state diagram.

Laravel 13 hỗ trợ PHP 8.3–8.5. Repo cố tình dùng constraint `^13.0` để nhận minor/patch compatible trong major 13.

## Cách học một curriculum

```text
1. Checkout branch baseline
        ↓
2. Đọc README của feature
        ↓
3. Chạy test / đọc invariant
        ↓
4. Quan sát code smell hoặc failure
        ↓
5. Checkout branch kế tiếp
        ↓
6. git diff branch-trước..branch-sau
        ↓
7. Đọc phase note + changelog
        ↓
8. Tự trả lời trade-off / when-not-to-use
```

Ví dụ:

```bash
git checkout feat/shipping-fee/single-provider

git diff   feat/shipping-fee/single-provider..feat/shipping-fee/provider-strategy
```

Mỗi feature có tài liệu tại `docs/<feature>/README.md` và diff guide riêng.

## Curriculum Map

| Level | Bài toán | Branch cuối | Tài liệu |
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

## Nhóm học đề xuất

### 1. Everyday Laravel Patterns

Bắt đầu với những bài dev gặp thường xuyên: report export, upload, search/filter, permission, cart, promotion, shipping, sync API, import/export, feature flag, audit log, rate limit, retry, invoice, onboarding, OTP và checkout.

### 2. Reliability & State

Tiếp tục với Notification, Payment, Booking, Cache, Inventory và Order Events để học retry, idempotency, concurrency, partial failure, cache stampede và transactional outbox.

### 3. Architecture

Cuối cùng học Modular Monolith, Saga và High-scale Architecture để hiểu module boundary, eventual consistency, compensation và scaling dựa trên evidence.

## Case thực tế bổ sung

| Level | Bài toán | Branch cuối |
|---|---|---|
| P0 | **Money & Rounding an toàn** | `feat/money-value-object/currency-invariant` |
| P0 | **Pagination ổn định cho dữ liệu lớn** | `feat/pagination/index-aware-query` |
| P0 | **Soft Delete, Restore & Retention** | `feat/soft-delete-lifecycle/retention-purge` |
| P0 | **Webhook Ingestion an toàn** | `feat/webhook-ingestion/async-processing` |
| P0 | **Scheduler Coordination & Distributed Lock** | `feat/scheduler-coordination/failure-recovery` |
| P0 | **File Deduplication & Content Addressing** | `feat/file-deduplication/reference-counting` |
| P0 | **API Versioning & Backward Compatibility** | `feat/api-versioning/deprecation-policy` |
| P1 | **Zero-downtime Database Migration** | `feat/zero-downtime-migration/contract-schema` |
| P0 | **Sinh Slug duy nhất dưới concurrency** | `feat/unique-slug/deterministic-suffix` |
| P1 | **Multi-tenant Data Isolation** | `feat/multi-tenant/boundary-test` |
| P1 | **Bulk Action có Partial Result** | `feat/bulk-action/partial-result` |
| P0 | **Email Verification Token Lifecycle** | `feat/email-verification/single-consume` |
| P1 | **Quản lý Session & Thiết bị đăng nhập** | `feat/session-device/security-rotation` |
| P1 | **Data Retention & Purge** | `feat/data-retention/audited-purge` |
| P0 | **Sinh mã đơn hàng an toàn** | `feat/order-number/format-strategy` |
| P1 | **Notification Digest & Batching** | `feat/notification-digest/idempotent-batch` |
| P1 | **Autosave Form Draft & Optimistic Concurrency** | `feat/form-draft/conflict-policy` |
| P1 | **Low-stock Alert chống spam** | `feat/stock-alert/recovery-reset` |
| P2 | **Subscription Renewal & Dunning** | `feat/subscription-renewal/dunning-policy` |
| P2 | **Outbound Webhook Delivery** | `feat/outbound-webhook/retry-policy` |

Các case này ưu tiên lỗi vận hành và invariant rất thường gặp trong dự án Laravel thực tế: race condition, duplicate side effect, token lifecycle, data isolation, pagination drift, zero-downtime schema change và scheduled-job coordination.

## Quy mô curriculum hiện tại

- **54 bài toán/curriculum** độc lập.
- Mỗi feature branch có root `README.md` riêng theo đúng domain và phase hiện tại.
- Branch cuối của mỗi curriculum có `docs/<feature>/database.md`; nếu có relational state thì kèm migration minh họa, nếu không có thì giải thích rõ storage boundary.
- Các bài ưu tiên invariant, failure semantics và trade-off trước pattern name.

## Branch Strategy

`main` là **documentation/index branch**. Mỗi bài toán có namespace riêng và chuỗi branch tuyến tính:

```text
main
 ├── feat/report-export/*
 ├── feat/media-upload/*
 ├── feat/product-search/*
 ├── feat/shipping-fee/*
 ├── feat/payment/*
 ├── feat/booking/*
 └── ...
```

Không merge toàn bộ final implementations về `main`; làm như vậy sẽ khiến các lab phụ thuộc/chồng chéo nhau và phá mục tiêu checkout độc lập.

## Commit Convention

Sử dụng Conventional Commits và scope theo curriculum:

```text
feat(shipping-fee): add single-provider baseline
refactor(shipping-fee): extract provider strategy
refactor(shipping-fee): centralize provider resolution in factory
feat(shipping-fee): add provider selection policy

docs(shipping-fee): document branch evolution and trade-offs
test(shipping-fee): cover provider selection invariant
```

Một commit tốt phải trả lời được **thay đổi gì và vì pressure nào**, không gom nhiều quyết định kiến trúc không liên quan.

## Test & Verification

Sau khi cài dependency:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan test
./vendor/bin/pint --test
```

Các curriculum ưu tiên test invariant và failure semantics hơn test getter/setter.

## Changelog

- Changelog toàn repo: [`CHANGELOG.md`](CHANGELOG.md).
- Changelog từng curriculum: `docs/<feature>/CHANGELOG.md`.
- Mỗi phase ghi requirement mới, pressure, design decision, trade-off và branch tương ứng.

## Contributing

Đóng góp được chào đón với tinh thần **cùng học, cùng review, cùng giải thích reasoning**.

Một contribution tốt nên:

1. Bắt đầu từ một business problem cụ thể.
2. Có baseline đơn giản trước khi thêm pattern.
3. Chỉ thêm abstraction khi có pressure rõ.
4. Có invariant/failure model và test chứng minh.
5. Có README tiếng Việt tự đủ, diagram và diff guide.
6. Commit nhỏ, message rõ, không trộn refactor không liên quan.
7. Nêu trade-off và trường hợp **không nên dùng** giải pháp.

Nếu bạn thấy repo hữu ích cho việc học hoặc training team, hãy **Star repository** và chia sẻ case study của bạn. Pull Request, issue, phản biện kiến trúc và ví dụ production đều rất được hoan nghênh.

## Tác giả

**TuanTQ**  
Email: `quoctuanit2018@gmail.com`

Repo được xây dựng với mục tiêu tạo một không gian học kỹ thuật thực tế: không khoe pattern, không over-engineer, ưu tiên correctness, reasoning và khả năng vận hành.

## License

MIT.

## Full-stack Training Surface

Từ vòng nâng cấp full-stack, **final branch của mỗi curriculum** có một trang demo Blade riêng, CSS/JavaScript riêng, config/env riêng và implementation guide riêng. Mục tiêu là để người học có thể theo một feature xuyên suốt từ UI đến domain/database thay vì chỉ đọc backend class.

Sau khi checkout final branch:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run dev
php artisan serve
```

Sau đó mở URL được ghi trong `docs/<feature>/implementation-guide.md`, ví dụ:

```text
/labs/shipping-fee
/labs/payment
/labs/booking
```

Chuẩn bắt buộc cho mọi curriculum được mô tả tại [`docs/full-stack-feature-standard.md`](docs/full-stack-feature-standard.md).

Kiểm tra completeness của toàn bộ final curriculum:

```bash
bash scripts/verify-full-stack-surfaces.sh
```

## Integrated Lab Portal trên `main`

`main` hiện có thêm lớp **runnable showcase** cho các failure lab quan trọng. Các branch `feat/*` vẫn được giữ nguyên làm curriculum tuyến tính để học bằng `git diff`; `main` chỉ tích hợp bản final đã chọn lọc dưới namespace riêng.

```text
Curriculum branch                         main portal
──────────────────────────                ─────────────────────────
feat/booking/*                            /labs/failure
feat/api-retry/*                 →        Concurrency / Retry
feat/webhook-ingestion/*                  Idempotency
feat/external-api/*                       Circuit Breaker
```

Không nên merge cơ học toàn bộ feature branch vào `main`. Xem quyết định và tiêu chí integration tại `docs/failure-labs/main-integration-strategy.md`.

### Chạy Failure Labs

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/failure`.

Bốn lab đầu tiên:

- **Concurrency:** bắn nhiều request song song để quan sát race window của read-then-write và so sánh với conditional atomic update.
- **Retry:** quan sát từng attempt với `429`, `503`, timeout và permanent `422`.
- **Idempotency:** gửi nhiều request cùng key, dùng UNIQUE constraint để chứng minh một canonical side effect/response.
- **External API / Circuit Breaker:** làm provider lỗi liên tiếp cho tới khi circuit OPEN và request mới bị short-circuit.

Tài liệu: `docs/failure-labs/README.md`.

## Backlog bài toán trung cấp tiếp theo

Danh sách đầy đủ tại `docs/failure-labs/next-intermediate-cases.md`. Các bài nên ưu tiên tiếp theo là **coupon usage concurrency, appointment conflict, job progress/cancellation, double-submit idempotency, optimistic edit conflict, webhook out-of-order, read-replica lag và cache invalidation** vì đều gần gũi, dễ tái hiện bằng UI và tạo bridge rất tốt từ Laravel application code sang reliability engineering.
