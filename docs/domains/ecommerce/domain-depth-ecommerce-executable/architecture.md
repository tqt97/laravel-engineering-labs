# Architecture — E-commerce Cross-Capability System

## Boundary

Transaction chỉ bao quanh aggregate + outbox. Không gọi external provider khi DB transaction đang mở.

```mermaid
sequenceDiagram
  participant U as User/UI
  participant A as Application
  participant D as PostgreSQL
  participant O as Outbox Consumer
  participant P as Projection
  participant X as Fake Fulfillment Provider
  U->>A: command + command_key
  A->>D: BEGIN
  A->>D: write aggregate
  A->>D: append outbox
  A->>D: COMMIT
  O->>D: read pending outbox
  O->>P: apply versioned event
  O->>X: idempotent request
  X-->>O: confirmed / unknown
  O->>D: persist attempt evidence
```

### Quy tắc kiến trúc

1. `command_key` chống duplicate command ở write boundary.
2. `event_id` unique chống duplicate outbox identity.
3. Projection yêu cầu `incoming_version = last_version + 1`.
4. External request dùng `idempotency_key` riêng.
5. Timeout sau external call là `unknown`, không mặc định là failed.
6. Reconciliation là capability độc lập.
