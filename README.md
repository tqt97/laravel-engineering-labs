# Laravel Engineering Lab

> Học Design Pattern, Reliability và System Architecture bằng **bài toán Laravel thực tế có code, database, UI, failure evidence và Git evolution**, theo chuỗi: **requirement → pressure → invariant → failure → evidence → design decision → trade-off**.

Laravel Engineering Lab là repository training dành cho PHP/Laravel developer từ Middle đến Senior/Tech Lead. Repo không tổ chức theo kiểu “một folder Strategy, một folder Factory”. Mỗi curriculum bắt đầu từ một bài toán gần với công việc, giữ baseline đủ đơn giản để thấy pain point, rồi tiến hóa qua các branch khi requirement và failure pressure tăng lên.

**Tác giả:** TuanTQ
**Email:** `quoctuanit2018@gmail.com`

Nếu repo hữu ích cho việc học hoặc training team, hãy **Star**, mở Issue, gửi Pull Request hoặc chia sẻ production case để cùng review reasoning.

## Trạng thái repository

- **214 curriculum**.
- **720 feature branches** + `main` (**721 branches** tổng cộng).
- **178 final curriculum** có feature-owned relational migration.
- **36 final curriculum** chủ đích stateless/cache/external-policy ở core flow.
- Toàn bộ 720 feature branch có README, config/env, Vite, route, view, CSS/JS, tests, feature docs, implementation/database/deployment guide và changelog.
- Branch có relational schema có Factory/Seeder fixture; branch không sở hữu DB phải giải thích rõ storage boundary thay vì tạo table giả.
- `main` là **Integrated Lab Portal** có shared layout, theme, mobile navigation, evidence renderer và feature auto-loader.

Chi tiết database: [`docs/database-coverage.md`](docs/database-coverage.md).
Chuẩn full-stack: [`docs/full-stack-feature-standard.md`](docs/full-stack-feature-standard.md).
Layout inheritance: [`docs/ui-layout-inheritance.md`](docs/ui-layout-inheritance.md).

## Hai cách học

```text
                    Laravel Engineering Lab
                              │
              ┌───────────────┴───────────────┐
              │                               │
            main                           feat/*
              │                               │
     Runnable Lab Portal              Curriculum history
              │                               │
 final modules đã tích hợp        baseline → pressure → final
              │                               │
 UI + evidence + reset/run           checkout / git diff
```

### 1. Demo nhanh trên `main`

```bash
git checkout main
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở:

```text
http://localhost:8000
```

Portal tự discover executable labs và dùng chung UI/evidence contract.

### 2. Training theo Git evolution

Ví dụ Coupon Concurrency:

```bash
git checkout feat/coupon-concurrency/baseline

# Đọc README của chính branch rồi chạy code.
php artisan migrate:fresh --seed
php artisan test
npm run dev

# Quan sát thay đổi vì invariant/concurrency pressure.
git diff \
  feat/coupon-concurrency/baseline..feat/coupon-concurrency/invariant-safe \
  -- app database tests config resources

# Xem final solution.
git checkout feat/coupon-concurrency/final
```

Branch trước không bị “backport” giải pháp của branch sau. Runtime/docs surface được chuẩn hóa, nhưng domain abstraction và database constraint vẫn xuất hiện đúng phase.

## Domain Case Studies — 48 bài mới

Repo bổ sung một learning map theo **lĩnh vực sản phẩm** để developer có thể chọn case gần với công việc: E-commerce, Blog/CMS, Realtime, Sportsbook, SaaS, Marketplace, Logistics, Healthcare, Education, Social, Finance và Media. Mỗi domain có case Level 1 → 4, không học pattern tách rời khỏi business invariant.

Xem danh sách đầy đủ tại [`docs/domains/README.md`](docs/domains/README.md).

## Learning map — 214 curriculum

### A. Everyday Laravel Patterns — 20 bài

Các case dễ hiểu để học pattern qua code hằng ngày:

- Report export CSV/Excel/PDF.
- Media upload & processing.
- Product search/filter.
- Document access control.
- Shopping cart.
- Coupon/promotion.
- Shipping fee calculator.
- Third-party data sync.
- CSV user import.
- Large export.
- Federated search.
- Feature flag.
- Audit log.
- Plan-based rate limit.
- External API retry.
- Invoice generation.
- User onboarding.
- Password/OTP.
- Checkout orchestration.
- Validation pipeline.

### B. Reliability & Architecture — 14 bài

- Multi-channel Notification.
- Payment Processing.
- Booking / Concurrency.
- Order Workflow.
- Pricing Engine.
- Approval Workflow.
- Import Pipeline.
- Cache & Stampede.
- External API Resilience.
- Inventory Consistency.
- Order Events & Transactional Outbox.
- Modular Monolith.
- Distributed Order / Saga.
- High-scale Architecture Evolution.

### C. Practical Production Cases — 20 bài

- Money & rounding.
- Stable pagination.
- Soft delete lifecycle.
- Webhook ingestion.
- Scheduler coordination.
- File deduplication.
- API versioning.
- Zero-downtime migration.
- Unique slug under concurrency.
- Multi-tenant isolation.
- Bulk action.
- Email verification.
- Session/device security.
- Data retention.
- Order number allocation.
- Notification digest.
- Form draft/autosave conflict.
- Low-stock alert.
- Subscription renewal/dunning.
- Outbound webhook.

### D. Intermediate Executable Labs — 30 bài

- Stock reservation TTL.
- Appointment conflict.
- Resumable upload.
- Import preview.
- Safe email change.
- Login lockout.
- Cart expiry.
- Coupon concurrency.
- Webhook replay/out-of-order.
- Email deduplication.
- Job progress.
- Job cancellation.
- Autocomplete.
- Activity timeline.
- Unread counter.
- API deduplication.
- Optimistic edit conflict.
- Temporary private download.
- Permission inheritance.
- Timezone booking/DST.
- Async search index.
- Read replica lag.
- Cache invalidation.
- Tenant config rollout.
- Sensitive CSV export.
- Bulk delete + undo.
- Approval delegation.
- Payment reconciliation.
- Inventory transfer.
- Notification preference inheritance.


### E. Level-based Learning Path — 82 bài mới

Đây là learning ladder mới để phân biệt độ khó rõ ràng. Mỗi case có `baseline → invariant-safe → final`, executable UI trên `main`, docs và database decision riêng.

#### Level 1 — Cơ bản, dễ demo (12 bài)

- **Hồ sơ + avatar** — Form Request, storage, transaction boundary.
- **Sổ địa chỉ** — aggregate rule, unique/default invariant.
- **Wishlist** — composite unique, toggle command.
- **Recently viewed** — ordered set, retention.
- **Contact form anti-spam** — throttle, honeypot, idempotency.
- **Draft/Publish bài viết** — State, policy, scheduled publish.
- **Tagging bài viết** — many-to-many, unique pivot.
- **Category tree** — tree invariant, recursive query.
- **User locale** — Strategy/config fallback.
- **Maintenance banner** — Feature flag, time window.
- **Download one-time token** — signed token, expiry, consume-once.
- **Referral code** — unique identity, immutable attribution.

#### Level 2 — Trung cấp, rất thường gặp (30 bài)

- **Guest cart → user cart** — merge policy, conflict resolution.
- **Abandoned cart reminder** — scheduler, idempotency, notification.
- **Order cancellation window** — State, Specification, policy.
- **Return/refund workflow** — State machine, money, idempotency.
- **Gift card balance** — ledger, locking, integer money.
- **Store credit** — append-only ledger, reconciliation.
- **Loyalty points** — ledger, expiry policy.
- **Flash sale stock** — atomic update, lock, contention.
- **Event seat reservation** — reservation, unique/expiry.
- **Warehouse allocation** — Strategy, Specification.
- **Split shipment** — aggregate decomposition, state.
- **Tax calculation** — Strategy, Specification.
- **Credit note** — immutable accounting document.
- **Refund idempotency** — idempotency key, reconciliation.
- **Image processing jobs** — Pipeline, job chain, failure isolation.
- **Virus scan quarantine** — State, Adapter, quarantine.
- **Export job + signed link** — Queue, object storage, signed URL.
- **Magic link login** — token, expiry, replay prevention.
- **TOTP MFA** — Strategy, secret protection.
- **Recovery codes** — hashing, atomic consume.
- **API token scopes** — capability/policy, rotation.
- **API key rotation** — key lifecycle, grace window.
- **Comment moderation** — State, Policy, audit.
- **Mention notifications** — parsing, dedupe, events.
- **Scheduled publish** — scheduler idempotency.
- **Queue priority** — queue partitioning, fairness.
- **Scheduled job dedupe** — lock, idempotent command.
- **Per-tenant invoice number** — sequence, composite unique.
- **Data masking** — Decorator, policy.
- **Secret/PII encryption** — encryption boundary, versioned key.

#### Level 3 — Senior / Reliability (24 bài)

- **Deadlock reproduction** — lock ordering, deadlock retry.
- **Lock timeout** — timeout budget, rollback.
- **SKIP LOCKED worker** — queue table, work stealing.
- **Optimistic vs pessimistic** — versioning, lock trade-off.
- **Poison queue message** — bounded retry, DLQ/failed_jobs.
- **Retry storm** — jitter, backoff, circuit breaker.
- **Circuit half-open** — probe policy, state machine.
- **Bulkhead isolation** — concurrency pool isolation.
- **Adaptive backpressure** — admission control, concurrency limit.
- **Cache versioning** — namespace/version key.
- **Stale-while-revalidate** — stale serving, async refresh.
- **Read-your-writes** — primary stickiness, consistency policy.
- **Webhook key rotation** — multiple key verification window.
- **Event schema versioning** — envelope/version/upcaster.
- **Outbox cleanup** — retention, partition/archival.
- **Saga timeout** — timeout, compensation.
- **Compensation failure** — retry/reconcile/manual intervention.
- **Tamper-evident audit** — hash chain, append-only policy.
- **GDPR erase vs legal hold** — retention policy, anonymization.
- **Multi-tenant noisy neighbor** — quota, queue/db isolation.
- **Distributed rate limit** — Redis atomic algorithm.
- **Lease + fencing token** — fencing token.
- **Multipart object upload** — object storage multipart.
- **CDN signed URL rotation** — key version/grace period.

#### Level 4 — Architecture / System Design (16 bài)

- **Cross-module transaction** — module API, transaction ownership.
- **Anti-corruption layer** — Adapter, Mapper, ACL.
- **BFF cho web/mobile** — API composition, boundary.
- **CQRS read model** — projection, eventual consistency.
- **Search projection** — Outbox, projection/rebuild.
- **Event-driven reservation** — events, idempotent consumer.
- **Workflow process manager** — durable state machine.
- **Canary config rollout** — feature flag, observability.
- **Zero-downtime index** — concurrent index/build strategy.
- **Feature flag lifecycle** — ownership, expiry, cleanup.
- **Secret rotation platform** — versioning, distribution.
- **Trace propagation** — correlation/trace context.
- **SLO/Error budget** — SLI, SLO, shedding.
- **Data partitioning** — partition key, hot partition.
- **Tenant sharding** — routing, migration, operational cost.
- **UUIDv7/Snowflake IDs** — ordering, uniqueness, DB index.

Catalog đầy đủ, branch và docs: [`docs/case-catalog.md`](docs/case-catalog.md).

Danh sách branch cuối và README của toàn bộ curriculum: [`docs/curriculum-index.md`](docs/curriculum-index.md).

## Công nghệ

- Laravel `^13.8`.
- PHP `^8.3`.
- PHPUnit 12.
- Vite 8 + `laravel-vite-plugin` 3.x.
- SQLite cho local demo tối thiểu.
- PostgreSQL khuyến nghị cho concurrency, locking, exclusion constraint, isolation và query-plan labs.
- Redis/Queue/Horizon phù hợp với async, retry, cache, lease và distributed coordination labs.
- Blade + JavaScript modules + CSS tokens cho training UI.
- Mermaid cho flow, UML, sequence, state và ERD trong docs.

## Shared Lab Portal

`main` dùng một layout/runner chung:

```text
layouts.lab-portal
    │
    ├── app.css
    │   └── tokens → base → layout → components → responsive
    │
    └── app.js
        ├── layout/theme/mobile nav
        ├── HTTP + CSRF
        ├── evidence/metrics renderer
        ├── portal search
        ├── scenario runners
        └── feature-loader
```

Executable Lab contract:

```text
ExecutableLab
    ↑
AbstractIntermediateLab
    ↑
<Feature>Lab
       │
       ▼
LabRegistry
       │
       ▼
IntermediateLabController
       │
       ▼
Shared Blade + Evidence UI
```

Feature final không cần copy topbar/sidebar/theme/fetch/evidence code. Asset riêng được auto-load qua convention:

```text
resources/views/labs/intermediate/features/<key>.blade.php   # optional
resources/css/features/<key>.css                              # optional
resources/js/features/<key>.js                               # optional
```

Chi tiết: [`docs/ui-layout-inheritance.md`](docs/ui-layout-inheritance.md) và [`docs/intermediate/merge-contract.md`](docs/intermediate/merge-contract.md).

## Full-stack contract của mỗi feature branch

Mỗi branch phải có đủ bề mặt để đọc/chạy phase độc lập:

```text
README.md
.env.example
composer.json
package.json
vite.config.js
config/<feature>.php hoặc config/lab-<feature>.php
app/
routes/web.php
resources/views/
resources/css/
resources/js/
tests/
docs/<feature>/README.md
docs/<feature>/implementation-guide.md
docs/<feature>/database.md
docs/<feature>/deployment-guide.md
docs/<feature>/review-checklist.md
docs/<feature>/CHANGELOG.md
```

Nếu phase có feature-owned relational state:

```text
database/migrations/
app/Models/TrainingFixtures/ hoặc app/Models/Labs/
database/factories/
database/seeders/
```

Factory/Seeder chỉ tạo workshop fixture. **Migration, constraint, transaction và domain rule mới bảo vệ correctness.**

## Database philosophy

Một table chỉ được thêm khi persistence tham gia vào business state hoặc operational guarantee.

Ưu tiên:

```text
Application validation
        +
Domain invariant
        +
Database guarantee khi có thể
```

Ví dụ:

- Booking/appointment: exclusion/unique/lock/version tùy invariant.
- Coupon/stock: conditional update hoặc unique redemption identity.
- Webhook/API dedupe: unique event/idempotency key.
- Form autosave: optimistic version compare-and-swap.
- Notification/payment: durable delivery/attempt/idempotency state.
- Money: integer minor units, không binary floating point.

Shared portal table không được nhận nhầm thành schema của feature con.

## Failure evidence contract

Executable labs trả về format thống nhất:

```json
{
  "outcome": "conflict",
  "metrics": {},
  "evidence": [
    {
      "step": "compare-version",
      "status": "conflict",
      "message": "Stale client",
      "context": {}
    }
  ]
}
```

UI phải giải thích **vì sao** thành công/thất bại, không chỉ hiện toast.

## Branch strategy

```text
feat/<problem>/<phase-1>
        ↓
feat/<problem>/<phase-2>
        ↓
...
        ↓
feat/<problem>/<final-phase>
```

`main` không merge cơ học toàn bộ history. Final module được tích hợp chọn lọc theo merge contract để Git history vẫn dùng làm giáo trình.

## Commit convention

Ví dụ:

```text
feat(notification): add baseline Slack delivery
refactor(notification): extract channel strategy contract
feat(notification): persist partial delivery state
test(notification): cover duplicate delivery retry
docs(notification): document idempotency failure window
```

Commit phải trả lời được **thay đổi gì** và **pressure nào khiến thay đổi đó cần thiết**.

## Verification

Static review trên `main`:

```bash
bash scripts/review-repository.sh
```

Các kiểm tra riêng:

```bash
bash scripts/verify-php-syntax.sh
bash scripts/verify-main-layout.sh
python scripts/verify-database-fixtures.py
bash scripts/verify-intermediate-labs.sh
```

Sau khi cài dependency:

```bash
composer install
npm install
php artisan migrate:fresh --seed
php artisan test
./vendor/bin/pint --test
npm run build
```

Concurrency/locking labs nên chạy PostgreSQL + nhiều worker. `php artisan serve` có thể serialize request và che race condition.

## Cách review một curriculum

1. Đọc README branch hiện tại.
2. Xác định invariant trước khi nhìn pattern.
3. Chạy migration/seed/test.
4. Reproduce failure ở baseline nếu bài cho phép.
5. `git diff` sang phase kế tiếp.
6. Đọc database guide và failure semantics.
7. Review trade-off và “khi nào không dùng”.
8. Chỉ sau đó checkout final branch.

## Contributing

Contribution được chào đón với tinh thần **cùng học, cùng review, cùng giải thích reasoning**.

Một bài mới nên:

1. Bắt đầu từ business problem gần gũi.
2. Viết invariant trước pattern.
3. Có baseline đủ đơn giản để nhìn thấy pressure.
4. Có failure path/evidence.
5. Chỉ thêm abstraction khi có lý do.
6. Có README tiếng Việt tự đủ, run guide, database decision, deployment note và test.
7. Có Factory/Seeder khi feature thực sự sở hữu relational state.
8. Dùng namespace riêng để final module merge-safe với portal.
9. Nêu trade-off và trường hợp **không nên dùng** giải pháp.
10. Không báo PASS cho test chưa thực sự chạy.

Nếu repo hữu ích, hãy **Star repository**, mở Issue, gửi Pull Request hoặc bổ sung incident/case study thực tế để mọi người cùng học.

## Tác giả

**TuanTQ**
Email: `quoctuanit2018@gmail.com`

## License

MIT.


## Executable Domain Depth

Bốn nhánh chuyên sâu nối nhiều capability thành transaction/outbox/projection/external-provider flow thật:

- `feat/domain-depth/ecommerce-executable`
- `feat/domain-depth/realtime-executable`
- `feat/domain-depth/marketplace-executable`
- `feat/domain-depth/finance-executable`

Xem `docs/domains/executable-depth/README.md`.

Xem trạng thái 4 nhánh tại `docs/domains/executable-depth/branch-status.md`.

## Domain Depth — học cách kết hợp capability

Ngoài các case độc lập, repo có tầng **Domain Depth** để ghép nhiều bài thành product journey thực tế. Mỗi domain có architecture map, integration guide và trainer guide; mục tiêu là học ownership, transaction boundary, event/outbox, idempotency, projection, reconciliation và failure evidence xuyên nhiều capability.

| Domain | Journey guide |
|---|---|
| E-commerce | `docs/domains/ecommerce/integration-guide.md` |
| Blog/CMS | `docs/domains/blog/integration-guide.md` |
| Realtime | `docs/domains/realtime/integration-guide.md` |
| Sportsbook | `docs/domains/sportsbook/integration-guide.md` |
| SaaS | `docs/domains/saas/integration-guide.md` |
| Marketplace | `docs/domains/marketplace/integration-guide.md` |
| Logistics | `docs/domains/logistics/integration-guide.md` |
| Healthcare | `docs/domains/healthcare/integration-guide.md` |
| Education | `docs/domains/education/integration-guide.md` |
| Social | `docs/domains/social/integration-guide.md` |
| Finance | `docs/domains/finance/integration-guide.md` |
| Media/Streaming | `docs/domains/media/integration-guide.md` |

Bắt đầu tại `docs/domains/domain-depth-guide.md`. Các `DomainDepth/*JourneyLab` trên `main` cung cấp failure injection ở cấp journey để dùng khi thuyết trình; chúng không thay thế integration test thật của từng capability.
