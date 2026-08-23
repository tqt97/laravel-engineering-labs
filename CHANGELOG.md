## 2026-08-23 — Four executable domain-depth branches

- Hoàn tất E-commerce, Realtime, Marketplace và Finance trên bốn nhánh chuyên sâu độc lập.
- Mỗi nhánh có transaction/outbox/projection/fake provider/reconciliation, failure injection, persistence fixtures, UI extension, tests và full operational docs.
- Static verification PASS; framework/runtime tests vẫn BLOCKED do môi trường build artifact thiếu Composer/vendor/node_modules.


## 2026-08-23 — E-commerce Cross-Capability System executable depth

- Cross-capability transaction + Outbox + Projection + fake Fulfillment provider + reconciliation.
- Failure injection cho timeout/duplicate/provider unknown/projection gap.


## 2026-08-23 — Executable Domain Depth foundation

- Định nghĩa contract cho E-commerce, Realtime, Marketplace và Finance cross-capability labs.
- Chốt aggregate + transactional outbox + projection + external attempt + reconciliation làm evidence model chung.
- Giữ bốn implementation trên bốn nhánh độc lập để dễ training/diff.


## 2026-08-23 — Four-level curriculum expansion

- Thêm **82 case** theo 4 level và **246 feature branches** (`baseline`, `invariant-safe`, `final`).
- Tích hợp 82 executable modules vào `main` qua recursive `LabRegistry`.
- Thêm 64 relational demo schemas với Model/Factory/Seeder và `RoadmapLevelSeeder`; 18 case ghi rõ no-relational-storage decision.
- Thêm feature view/CSS/JS extension, config/env, tests, README/runbook/database/deployment/review docs cho từng case.
- Thêm `docs/case-catalog.md` và tổ chức lại README theo Level 1 → Level 4.
# Changelog

Tất cả thay đổi đáng chú ý của Laravel Engineering Lab được ghi tại đây.

## Unreleased

### Repository-wide quality hardening — 2026-08-23

- Audit và harden toàn bộ 330 feature branch thuộc 84 curriculum.
- Chuẩn hóa README theo đúng feature/phase; bổ sung config/env/Vite/route/view/CSS/JS/test/runbook/deployment/review docs trên mọi branch.
- Phân biệt feature-owned database với shared Lab Portal infrastructure; final coverage hiện là 68 curriculum có relational schema riêng và 16 curriculum stateless/cache/external-policy có chủ đích.
- Bổ sung Factory/Seeder contract cho branch có feature-owned migration; không tạo persistence giả cho branch stateless.
- Harden shared Lab Portal layout: theme system/light/dark, mobile navigation, accessibility focus/skip link, CSS tokens và merge-safe extension points.
- Thêm reusable quality gates cho all-branch contract, main layout, database fixtures và static repository review.
- Bổ sung full repository audit và roadmap case thực tế theo bốn cấp độ.


### Added

- Chuẩn hóa README root thành curriculum map toàn repository.
- Bổ sung 20 Everyday Laravel Pattern curricula với branch evolution, code, tests, feature README, phase notes, changelog và diff artifacts.
- Chuẩn hóa README riêng cho 14 curriculum đã có.

### Improved

- Sửa root `README.md` trên toàn bộ feature branch để phản ánh đúng curriculum/phase thay vì kế thừa README tổng quan của `main`.
- Bổ sung database contract cho toàn bộ 54 curriculum; 44 curriculum có migration minh họa, 10 curriculum giải thích rõ vì sao core flow không cần relational persistence.
- Bổ sung 20 practical curricula về Money, Pagination, Soft Delete, Webhook, Scheduler Lock, File Deduplication, API Versioning, Zero-downtime Migration, Unique Slug, Multi-tenant, Bulk Action, Email Verification, Session/Device, Retention, Order Number, Notification Digest, Form Draft, Stock Alert, Subscription Renewal và Outbound Webhook.
- Thêm script verify curriculum structure/PHP syntax và review roadmap cho runtime/concurrency/DB evidence.

### Documentation

- Bổ sung hướng dẫn checkout, compare branch, contribution và author metadata.
- Bổ sung curriculum index theo cấp độ P0/P1/P2 và nhóm nâng cao.

## 2026-08-23 — Practical case expansion

- Bổ sung 20 curriculum thực tế: money-value-object, pagination, soft-delete-lifecycle, webhook-ingestion, scheduler-coordination, file-deduplication, api-versioning, zero-downtime-migration, unique-slug, multi-tenant, bulk-action, email-verification, session-device, data-retention, order-number, notification-digest, form-draft, stock-alert, subscription-renewal, outbound-webhook.
- Chuẩn hóa README riêng, database contract và code-only diff guide cho từng curriculum mới.

## 2026-08-23 — Full-stack curriculum hardening

- Bổ sung chuẩn full-stack cho 54 final curriculum: route/controller/config/env/Blade/CSS/JavaScript/test/implementation guide.
- Mỗi final branch có UI demo riêng dưới `/labs/<feature>` và asset Vite riêng.
- Bổ sung `scripts/verify-full-stack-surfaces.sh` để kiểm tra completeness xuyên toàn repo.
- Siết boundary: business truth ở server/domain, secret không được expose sang Blade/JS, database invariant phải được document rõ.

## 2026-08-23 — Integrated Executable Failure Labs

### Added

- Tích hợp `main` thành runnable Lab Portal mà không merge cơ học toàn bộ curriculum branches.
- Thêm executable Concurrency Lab với naive read-then-write và atomic conditional update.
- Thêm Retry Lab với evidence từng attempt cho 429/5xx/timeout/permanent failure.
- Thêm Idempotency Lab dùng database UNIQUE key để replay canonical response.
- Thêm External API Circuit Breaker Lab với provider simulator, OPEN state và short-circuit evidence.
- Thêm Blade UI, CSS, JavaScript và Vite entrypoint cho Failure Labs.
- Thêm migration riêng cho lab stock và idempotency receipt.
- Thêm runtime config/env cho concurrency và circuit breaker.
- Thêm unit/feature test fixtures cho retry, atomic reservation và idempotent replay.
- Thêm `docs/failure-labs/README.md`, integration strategy và backlog case trung cấp tiếp theo.

### Architecture decision

- Giữ `feat/*` làm curriculum/history để checkout và `git diff`.
- `main` chỉ tích hợp final module đã review dưới namespace `/labs/*`.
- Không dùng hundreds-of-branches merge graph làm cấu trúc runtime của main.

## 2026-08-23 — Intermediate Executable Labs

- Thêm 30 curriculum trung cấp, mỗi curriculum có `baseline → invariant-safe → final`.
- Tích hợp final modules vào `main` bằng convention-based `LabRegistry`, không merge cơ học toàn bộ branch history.
- Thêm shared Lab Portal, sidebar/search, form runner, reset action, metrics và structured evidence renderer.
- Thêm config/ENV/test/run guide/database guide/changelog/diff patches cho từng case.
- Harden database contract theo domain cho các case persistence: reservation, appointment, upload chunk, import staging, email change, coupon redemption, webhook inbox, idempotency, optimistic edit, outbox, reconciliation, inventory transfer và các case liên quan.
- Bổ sung `docs/intermediate/merge-contract.md` và `scripts/verify-intermediate-labs.sh` để feature final merge-safe với portal.

## Domain expansion — 48 case studies
- Thêm 12 domain phổ biến, mỗi domain 4 case từ cơ bản đến kiến trúc/reliability.
- Mỗi case có executable lab, UI, config/env, test, docs và database decision.

## Domain expansion — 48 case studies
- Thêm 12 domain phổ biến, mỗi domain 4 case từ cơ bản đến kiến trúc/reliability.
- Mỗi case có executable lab, UI, config/env, test, docs và database decision.

## Domain expansion — 48 case studies
- Thêm 12 domain phổ biến, mỗi domain 4 case từ cơ bản đến kiến trúc/reliability.
- Mỗi case có executable lab, UI, config/env, test, docs và database decision.

## Domain expansion — 48 case studies
- Thêm 12 domain phổ biến, mỗi domain 4 case từ cơ bản đến kiến trúc/reliability.
- Mỗi case có executable lab, UI, config/env, test, docs và database decision.

## 2026-08-23 — Domain Depth Integration

- Thêm Domain Depth cho 12 domain với architecture map, integration guide và trainer guide.
- Thêm 12 executable journey labs để minh họa duplicate, timeout-after-commit, out-of-order và concurrent command xuyên capability.
- Chuẩn hóa quy tắc kết hợp: application contract, outbox/queue, idempotent consumer, read projection, reconciliation và correlation evidence.
- Bổ sung hướng dẫn workshop, transaction/data ownership, merge-to-main và production review cho từng domain.
