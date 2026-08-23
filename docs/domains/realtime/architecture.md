# Realtime / Collaboration — Architecture Map

## Capability map

```mermaid
flowchart LR
 C1[Realtime Presence Room]
 C2[Typing Indicator]
 C3[Chat Message Delivery]
 C4[Collaborative Edit Conflict]
 C1 --> C2
 C2 --> C3
 C3 --> C4
```

## Boundary rule

- HTTP/UI là adapter, không sở hữu invariant.
- Application layer điều phối use case.
- Domain/database giữ deterministic invariant.
- Queue/external integration có retry + idempotency + evidence.
- Projection phục vụ read model, không trở thành source of truth ngầm.

## Architecture evolution

```text
CRUD baseline
  ↓ pressure
Explicit invariant
  ↓ concurrency/retry
Transactional + idempotent boundary
  ↓ async/external
Outbox / queue / reconciliation
  ↓ scale/ownership pressure
Module boundary / projection / service split khi thực sự cần
```
