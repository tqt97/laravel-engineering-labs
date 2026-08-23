# Order Events & Transactional Outbox — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/order-events/baseline`

**Commit:** `feat(order-events): add direct post order side effects`

**Pressure:** Order service gọi mail/inventory/analytics trực tiếp gây coupling.

```bash
git checkout feat/order-events/baseline
git diff main..feat/order-events/baseline --stat
git diff main..feat/order-events/baseline
```

## 2. `feat/order-events/domain-events`

**Commit:** `refactor(order-events): publish order placed domain event`

**Pressure:** Observer tách side effects khỏi use case chính.

```bash
git checkout feat/order-events/domain-events
git diff feat/order-events/baseline..feat/order-events/domain-events --stat
git diff feat/order-events/baseline..feat/order-events/domain-events
```

## 3. `feat/order-events/queued-listeners`

**Commit:** `feat(order-events): move event consumers to queue`

**Pressure:** Async giảm request latency nhưng thêm delivery semantics.

```bash
git checkout feat/order-events/queued-listeners
git diff feat/order-events/domain-events..feat/order-events/queued-listeners --stat
git diff feat/order-events/domain-events..feat/order-events/queued-listeners
```

## 4. `feat/order-events/transactional-outbox`

**Commit:** `feat(order-events): persist outbox message with order transaction`

**Pressure:** Outbox đóng atomicity gap DB commit vs publish.

```bash
git checkout feat/order-events/transactional-outbox
git diff feat/order-events/queued-listeners..feat/order-events/transactional-outbox --stat
git diff feat/order-events/queued-listeners..feat/order-events/transactional-outbox
```

## 5. `feat/order-events/idempotent-consumer`

**Commit:** `feat(order-events): add idempotent outbox consumer contract`

**Pressure:** At-least-once yêu cầu consumer dedupe.

```bash
git checkout feat/order-events/idempotent-consumer
git diff feat/order-events/transactional-outbox..feat/order-events/idempotent-consumer --stat
git diff feat/order-events/transactional-outbox..feat/order-events/idempotent-consumer
```

## Cách review history

```bash
git log --oneline --reverse main..feat/order-events/idempotent-consumer
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
