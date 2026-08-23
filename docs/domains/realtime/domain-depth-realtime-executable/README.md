# Realtime Cross-Capability System

## Mục tiêu

Đây là nhánh Domain Depth executable của **Realtime**. Bài nối nhiều capability thành một flow có persistence thật, transactional outbox, projection/read model, fake external provider và reconciliation.

## Invariant

> Một client_message_id chỉ tạo một message; room sequence tăng đơn điệu; duplicate/out-of-order không làm projection lùi; push retry không nhân đôi message.

## Product journey

```mermaid
flowchart LR
  UI[Lab Portal] --> CMD[send-message command]
  CMD --> TX[(DB transaction)]
  TX --> AGG[Message aggregate]
  TX --> OUT[Transactional Outbox]
  OUT --> Q[Queue / Publisher]
  Q --> P[Projection]
  Q --> X[Fake Push Provider]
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

Mở Lab Portal, tìm **Realtime Cross-Capability System** rồi lần lượt chạy 5 scenario.

## Files trọng tâm

- `app/Labs/DomainDepth/Executable/RealtimeExecutableLab.php`
- `app/DomainDepth/Realtime/RealtimeOutboxProcessor.php`
- `app/DomainDepth/Realtime/FakePushProvider.php`
- `app/Jobs/DomainDepth/Realtime/PublishRealtimeOutboxJob.php`
- `database/migrations/2026_08_23_23002_create_domain_depth_realtime_executable_tables.php`
- `tests/Feature/DomainDepth/Executable/RealtimeExecutableLabTest.php`

Xem thêm `architecture.md`, `implementation-guide.md`, `database.md`, `failure-playbook.md`, `training-guide.md`.

## Tài liệu vận hành

- `configuration.md` — ENV/config.
- `queue-and-reconciliation.md` — queue, retry, unknown outcome.
- `deployment-guide.md` — deploy/rollback/monitoring.
- `review-checklist.md` — quality gate.
