# Laravel Engineering Lab

> Học Design Pattern, Reliability và System Architecture bằng **bài toán Laravel thực tế có thể chạy**, theo chuỗi: **requirement → pressure → invariant → failure → evidence → design decision → trade-off**.

Laravel Engineering Lab là repository training dành cho developer PHP/Laravel từ Middle đến Senior/Tech Lead. Repo không tổ chức theo kiểu “một folder Strategy, một folder Factory”. Mỗi curriculum bắt đầu từ một business problem dễ hiểu, có baseline đơn giản, rồi tăng pressure để pattern và kiến trúc xuất hiện đúng lúc.

`main` hiện đồng thời là **Integrated Lab Portal**. Các branch `feat/*` vẫn giữ lịch sử evolution để checkout/diff khi training.

## Hai cách sử dụng repo

```text
                    Laravel Engineering Lab
                              │
              ┌───────────────┴───────────────┐
              │                               │
            main                           feat/*
              │                               │
     Runnable Lab Portal              Curriculum history
              │                               │
   final modules đã chọn lọc      baseline → pressure → final
              │                               │
 UI + evidence + reset/run              git diff / review
```

### 1. Muốn demo nhanh

```bash
git checkout main
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Mở:

```text
http://localhost:8000
```

Portal tự discover các executable intermediate labs và nhóm theo category.

### 2. Muốn training theo evolution

Ví dụ Coupon Concurrency:

```bash
git checkout feat/coupon-concurrency/baseline

git diff \
  feat/coupon-concurrency/baseline..feat/coupon-concurrency/invariant-safe \
  -- app tests config database

git checkout feat/coupon-concurrency/final
```

Mỗi final branch có README riêng, run guide, database guide, changelog và patch transition.

## Công nghệ

- Laravel `^13.8`.
- PHP `^8.3`.
- PHPUnit 12.
- Vite 8 + `laravel-vite-plugin` 3.x.
- SQLite cho demo local tối thiểu.
- PostgreSQL được khuyến nghị cho concurrency/locking/exclusion/index lab.
- Redis/Queue dùng khi curriculum cần async/cache/distributed coordination.
- Mermaid cho flow, UML, sequence, state và ERD.

## Shared Lab Portal

Main sử dụng một layout/runner chung:

```text
ExecutableLab
    ↑
AbstractIntermediateLab
    ↑
<Feature>Lab
       │
       ▼
LabRegistry (auto discover)
       │
       ▼
IntermediateLabController
       │
       ▼
Shared Blade + Shared JS Evidence Renderer
```

Feature mới **không cần copy controller, route, layout hay JavaScript**. Chỉ cần tuân theo merge contract:

```text
app/Labs/Intermediate/<Feature>Lab.php
config/lab-<feature>.php
database/migrations/...          # nếu cần relational state
tests/Feature/Intermediate/...
docs/intermediate/<feature>/...
```

Chi tiết: [`docs/intermediate/merge-contract.md`](docs/intermediate/merge-contract.md).

## 30 Intermediate Executable Labs mới

| # | Bài toán | Final branch | UI |
|---:|---|---|---|
| 1 | Giữ chỗ tồn kho có thời hạn | `feat/stock-reservation/final` | `/labs/intermediate/stock-reservation` |
| 2 | Đặt lịch tránh trùng slot | `feat/appointment-conflict/final` | `/labs/intermediate/appointment-conflict` |
| 3 | Upload file lớn resumable | `feat/resumable-upload/final` | `/labs/intermediate/resumable-upload` |
| 4 | Import có preview trước commit | `feat/import-preview/final` | `/labs/intermediate/import-preview` |
| 5 | Đổi email tài khoản an toàn | `feat/email-change/final` | `/labs/intermediate/email-change` |
| 6 | Login lockout chống brute force | `feat/login-lockout/final` | `/labs/intermediate/login-lockout` |
| 7 | Giỏ hàng hết hạn | `feat/cart-expiry/final` | `/labs/intermediate/cart-expiry` |
| 8 | Coupon usage limit dưới concurrency | `feat/coupon-concurrency/final` | `/labs/intermediate/coupon-concurrency` |
| 9 | Webhook replay & out-of-order | `feat/webhook-ordering/final` | `/labs/intermediate/webhook-ordering` |
| 10 | Gửi email tránh duplicate | `feat/email-deduplication/final` | `/labs/intermediate/email-deduplication` |
| 11 | Job progress theo phần trăm | `feat/job-progress/final` | `/labs/intermediate/job-progress` |
| 12 | Cancel long-running job | `feat/job-cancellation/final` | `/labs/intermediate/job-cancellation` |
| 13 | Search autocomplete | `feat/autocomplete/final` | `/labs/intermediate/autocomplete` |
| 14 | Recent activity / timeline | `feat/activity-timeline/final` | `/labs/intermediate/activity-timeline` |
| 15 | Unread counter nhiều thiết bị | `feat/unread-counter/final` | `/labs/intermediate/unread-counter` |
| 16 | API request deduplication | `feat/api-deduplication/final` | `/labs/intermediate/api-deduplication` |
| 17 | Optimistic edit conflict | `feat/optimistic-edit/final` | `/labs/intermediate/optimistic-edit` |
| 18 | Temporary private download URL | `feat/temporary-download/final` | `/labs/intermediate/temporary-download` |
| 19 | Role/permission inheritance | `feat/permission-inheritance/final` | `/labs/intermediate/permission-inheritance` |
| 20 | Timezone booking & DST | `feat/timezone-booking/final` | `/labs/intermediate/timezone-booking` |
| 21 | Search indexing async | `feat/async-search-index/final` | `/labs/intermediate/async-search-index` |
| 22 | Read replica lag | `feat/read-replica-lag/final` | `/labs/intermediate/read-replica-lag` |
| 23 | Cache invalidation | `feat/cache-invalidation/final` | `/labs/intermediate/cache-invalidation` |
| 24 | Config rollout theo tenant | `feat/tenant-config-rollout/final` | `/labs/intermediate/tenant-config-rollout` |
| 25 | CSV export dữ liệu nhạy cảm | `feat/sensitive-export/final` | `/labs/intermediate/sensitive-export` |
| 26 | Bulk delete có undo window | `feat/bulk-delete-undo/final` | `/labs/intermediate/bulk-delete-undo` |
| 27 | Approval delegation | `feat/approval-delegation/final` | `/labs/intermediate/approval-delegation` |
| 28 | Payment reconciliation | `feat/payment-reconciliation/final` | `/labs/intermediate/payment-reconciliation` |
| 29 | Inventory transfer giữa kho | `feat/inventory-transfer/final` | `/labs/intermediate/inventory-transfer` |
| 30 | Notification preference inheritance | `feat/notification-preference/final` | `/labs/intermediate/notification-preference` |

Danh sách chi tiết và kiến thức chính: [`docs/intermediate/README.md`](docs/intermediate/README.md).

## Các curriculum đã có trước đó

Repo vẫn giữ các nhóm Everyday Laravel, Reliability và Architecture đã triển khai trước: Notification, Payment, Booking/Concurrency, Pricing, Approval, Import Pipeline, Cache, External API, Inventory, Outbox, Modular Monolith, Saga, High-scale; cùng các case report export, upload, search/filter, permission, cart, promotion, shipping, API sync, CSV import, large export, feature flag, audit log, rate limit, invoice, onboarding, OTP, Money, pagination, webhook ingestion, zero-downtime migration, multi-tenant, autosave, subscription renewal và nhiều case khác.

Tổng hợp toàn bộ curriculum cũ nằm tại [`docs/curriculum-index.md`](docs/curriculum-index.md).

## Cấu trúc tài liệu của một Intermediate Lab

```text
docs/intermediate/<feature>/
├── README.md                  # bài học đầy đủ
├── implementation-guide.md   # cài đặt/chạy/debug
├── database.md               # schema/constraint/index/ERD
├── CHANGELOG.md
├── diff-guide.md
├── phases/
│   ├── 01-baseline.md
│   └── 02-invariant-safe.md
└── diffs/
    ├── 01-baseline-to-invariant.diff
    ├── 02-invariant-to-final.diff
    └── README.md
```

## Database Philosophy

Repo không tạo table chỉ để “trông giống enterprise”. Database được thêm khi persistence tham gia correctness.

Ví dụ:

- Stock reservation: identity + quantity + expiry.
- Appointment: resource + time range; PostgreSQL exclusion constraint khi cần chống overlap thật.
- Coupon: redemption identity + atomic usage guard.
- Webhook: inbox `UNIQUE(provider,event_id)` + version watermark.
- API dedupe: `UNIQUE(scope,idempotency_key)` + request hash.
- Optimistic edit: `version` compare-and-swap.
- Payment reconciliation: provider reference unique + integer minor money.
- Inventory transfer: transfer identity + ledger/compensation semantics.

Application validation giúp UX; database constraint mới là lớp bảo vệ cuối dưới concurrency.

## Failure Evidence

Mọi executable lab trả về cấu trúc thống nhất:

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

UI dùng evidence này để giải thích **vì sao** request thành công/thất bại, thay vì chỉ hiển thị toast.

## Branch Strategy

`main` = runnable integrated portal.

`feat/<problem>/*` = curriculum evolution.

Một curriculum trung cấp mới dùng:

```text
main portal base
     │
     └── feat/<problem>/baseline
               ↓
         feat/<problem>/invariant-safe
               ↓
         feat/<problem>/final
```

Không merge cơ học toàn bộ branch chain vào main. Chỉ tích hợp final module theo convention để giữ Git history dễ đọc và hạn chế conflict.

## Commit Convention

```text
feat(coupon-concurrency): add naive executable baseline
refactor(coupon-concurrency): enforce domain invariant with evidence
docs(coupon-concurrency): complete runnable curriculum guide
docs(coupon-concurrency): add branch transition patches
refactor(coupon-concurrency): model domain-specific persistence contract
```

Commit phải trả lời được **thay đổi gì và pressure nào khiến thay đổi đó cần thiết**.

## Verification

Static verification cho 30 intermediate labs:

```bash
bash scripts/verify-intermediate-labs.sh
```

Sau khi có dependency:

```bash
composer install
npm install
php artisan migrate:fresh
php artisan test
./vendor/bin/pint --test
npm run build
```

Concurrency/locking lab nên chạy trên PostgreSQL + nhiều worker; `php artisan serve` có thể serialize request và che race condition.

## Contributing

Contribution được chào đón với tinh thần **cùng học, cùng review, cùng giải thích reasoning**.

Một bài mới nên:

1. Bắt đầu từ business problem gần gũi.
2. Viết invariant trước pattern.
3. Có baseline đủ đơn giản để nhìn thấy pressure.
4. Có failure path/evidence.
5. Chỉ thêm abstraction khi có lý do.
6. Có README tiếng Việt tự đủ, run guide, database decision và test.
7. Dùng namespace riêng để final module merge-safe với portal.
8. Nêu trade-off và trường hợp **không nên dùng** giải pháp.

Nếu repo hữu ích cho việc học hoặc training team, hãy **Star repository**, mở Issue, gửi Pull Request hoặc bổ sung production incident/case study để mọi người cùng học.

## Tác giả

**TuanTQ**  
Email: `quoctuanit2018@gmail.com`

Repo ưu tiên correctness, reasoning và khả năng vận hành; pattern là công cụ, không phải mục tiêu để khoe abstraction.

## License

MIT.
