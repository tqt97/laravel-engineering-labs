# Database — Marketplace Cross-Capability System

## Tables

### `dd_exec_marketplace_orders`

- `business_key UNIQUE`: business identity.
- `command_key UNIQUE`: command idempotency.
- `amount_minor`: tiền ở integer minor units.
- `version`: optimistic/domain version.
- `snapshot`: input đã xác nhận.

### `dd_exec_marketplace_outbox`

- `event_id UNIQUE`.
- `aggregate_key`, `aggregate_version`.
- `status`, `published_at`.

### `dd_exec_marketplace_seller_projection`

- `aggregate_key UNIQUE`.
- `last_version`.
- `last_event_id UNIQUE` để dedupe.

### `dd_exec_marketplace_payout_attempts`

- `idempotency_key UNIQUE`.
- `provider_reference UNIQUE`.
- `status = confirmed|unknown|failed`.
- `attempt_count`, `reconciled_at`.

```mermaid
erDiagram
  AGGREGATE ||--o{ OUTBOX : emits
  AGGREGATE ||--o| PROJECTION : projects
  AGGREGATE ||--o| EXTERNAL_ATTEMPT : triggers
```

## Transaction boundary

Chỉ aggregate + outbox phải atomic. Projection và provider nằm ngoài transaction và phải retry/idempotent.

## Index review

Các access path chính có index trên correlation, aggregate key, status và business identity. Khi có PostgreSQL runtime, dùng `EXPLAIN (ANALYZE, BUFFERS)` để xác nhận query thật trước production.
