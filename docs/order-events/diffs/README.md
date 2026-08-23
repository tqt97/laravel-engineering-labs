# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/order-events/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/order-events/baseline`

## 2. `feat/order-events/baseline` → `feat/order-events/domain-events`

- Patch: `02-domain-events.diff`
- Command: `git diff feat/order-events/baseline..feat/order-events/domain-events`

## 3. `feat/order-events/domain-events` → `feat/order-events/queued-listeners`

- Patch: `03-queued-listeners.diff`
- Command: `git diff feat/order-events/domain-events..feat/order-events/queued-listeners`

## 4. `feat/order-events/queued-listeners` → `feat/order-events/transactional-outbox`

- Patch: `04-transactional-outbox.diff`
- Command: `git diff feat/order-events/queued-listeners..feat/order-events/transactional-outbox`

## 5. `feat/order-events/transactional-outbox` → `feat/order-events/idempotent-consumer`

- Patch: `05-idempotent-consumer.diff`
- Command: `git diff feat/order-events/transactional-outbox..feat/order-events/idempotent-consumer`

