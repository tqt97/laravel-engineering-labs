# Database — Collaborative Edit Conflict

## Ownership

Feature sở hữu `lab_domain_collaborative_edit_conflict` cho state minh họa của curriculum.

## Schema

| Cột | Vai trò |
|---|---|
| `business_key` | Identity nghiệp vụ, UNIQUE để chống duplicate |
| `state` | Trạng thái canonical |
| `version` | Optimistic/version evidence |
| `context` | Metadata minh họa; production nên tách field cần query |
| `effective_at` | Thời điểm hiệu lực / ordering |

## Constraint và index

- `UNIQUE(business_key)` bảo vệ identity.
- Index `(state, effective_at)` phục vụ worker/state scan.
- Domain production cần thay schema minh họa bằng constraint đặc thù cho invariant: **Không silently overwrite revision mới hơn**.

## Transaction / concurrency boundary

Cơ chế chính: **optimistic version + conflict evidence**. Lock/transaction chỉ bao quanh mutation DB ngắn; network side effect phải ở ngoài transaction và được nối bằng outbox/idempotency/reconciliation khi cần.

## ERD

```mermaid
erDiagram
    LAB_DOMAIN_COLLABORATIVE_EDIT_CONFLICT {
      bigint id PK
      string business_key UK
      string state
      bigint version
      json context
      timestamp effective_at
    }
```

## Fixture

```bash
php artisan db:seed --class='Database\Seeders\Domains\Realtime\CollaborativeEditConflictRecordSeeder'
```
