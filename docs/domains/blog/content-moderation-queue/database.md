# Database — Content Moderation Queue

## Ownership

Feature sở hữu `lab_domain_content_moderation_queue` cho state minh họa của curriculum.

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
- Domain production cần thay schema minh họa bằng constraint đặc thù cho invariant: **Một item không bị hai moderator xử lý trái ngược**.

## Transaction / concurrency boundary

Cơ chế chính: **claim lease + moderation state machine**. Lock/transaction chỉ bao quanh mutation DB ngắn; network side effect phải ở ngoài transaction và được nối bằng outbox/idempotency/reconciliation khi cần.

## ERD

```mermaid
erDiagram
    LAB_DOMAIN_CONTENT_MODERATION_QUEUE {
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
php artisan db:seed --class='Database\Seeders\Domains\Blog\ContentModerationQueueRecordSeeder'
```
