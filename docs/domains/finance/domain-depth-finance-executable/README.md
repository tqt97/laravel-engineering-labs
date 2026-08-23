# Finance Cross-Capability System

## Mục tiêu

Đây là nhánh Domain Depth executable của **Finance**. Bài nối nhiều capability thành một flow có persistence thật, transactional outbox, projection/read model, fake external provider và reconciliation.

## Invariant

> Mỗi transfer reference chỉ được ghi nhận một lần; tiền dùng integer minor units; ledger/projection không lùi version; bank timeout phải reconcile thay vì charge lại mù quáng.

## Product journey

```mermaid
flowchart LR
  UI[Lab Portal] --> CMD[transfer command]
  CMD --> TX[(DB transaction)]
  TX --> AGG[Transfer aggregate]
  TX --> OUT[Transactional Outbox]
  OUT --> Q[Queue / Publisher]
  Q --> P[Projection]
  Q --> X[Fake Bank Provider]
  X --> R[Reconciliation]
  P --> UI
  R --> UI
```

## Failure injection

| Scenario | Điều cần chứng minh |
|---|---|
| Timeout sau commit | Retry không tạo aggregate/outbox thứ hai |
| Duplicate event | Projection dedupe bằng event identity |
| Provider timeout | Unknown outcome được reconcile, không retry side effect mù quáng |
| Projection gap | Version gap bị phát hiện thay vì apply sai |

## Cách chạy

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở Lab Portal, tìm **Finance Cross-Capability System** rồi lần lượt chạy 5 scenario.

## Files trọng tâm

- `app/Labs/DomainDepth/Executable/FinanceExecutableLab.php`
- `app/DomainDepth/Finance/FinanceOutboxProcessor.php`
- `app/DomainDepth/Finance/FakeBankProvider.php`
- `app/Jobs/DomainDepth/Finance/PublishFinanceOutboxJob.php`
- `database/migrations/2026_08_23_23004_create_domain_depth_finance_executable_tables.php`
- `tests/Feature/DomainDepth/Executable/FinanceExecutableLabTest.php`

Xem thêm `architecture.md`, `implementation-guide.md`, `database.md`, `failure-playbook.md`, `training-guide.md`.

## Tài liệu vận hành

- `configuration.md` — ENV/config.
- `queue-and-reconciliation.md` — queue, retry, unknown outcome.
- `deployment-guide.md` — deploy/rollback/monitoring.
- `review-checklist.md` — quality gate.
