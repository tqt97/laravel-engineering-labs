# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/distributed-order/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/distributed-order/baseline`

## 2. `feat/distributed-order/baseline` → `feat/distributed-order/saga-steps`

- Patch: `02-saga-steps.diff`
- Command: `git diff feat/distributed-order/baseline..feat/distributed-order/saga-steps`

## 3. `feat/distributed-order/saga-steps` → `feat/distributed-order/compensation`

- Patch: `03-compensation.diff`
- Command: `git diff feat/distributed-order/saga-steps..feat/distributed-order/compensation`

## 4. `feat/distributed-order/compensation` → `feat/distributed-order/process-manager`

- Patch: `04-process-manager.diff`
- Command: `git diff feat/distributed-order/compensation..feat/distributed-order/process-manager`

## 5. `feat/distributed-order/process-manager` → `feat/distributed-order/idempotent-messages`

- Patch: `05-idempotent-messages.diff`
- Command: `git diff feat/distributed-order/process-manager..feat/distributed-order/idempotent-messages`

