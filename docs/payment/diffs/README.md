# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/payment/vnpay-baseline`

- Patch: `01-vnpay-baseline.diff`
- Command: `git diff main..feat/payment/vnpay-baseline`

## 2. `feat/payment/vnpay-baseline` → `feat/payment/gateway-strategy`

- Patch: `02-gateway-strategy.diff`
- Command: `git diff feat/payment/vnpay-baseline..feat/payment/gateway-strategy`

## 3. `feat/payment/gateway-strategy` → `feat/payment/state-machine`

- Patch: `03-state-machine.diff`
- Command: `git diff feat/payment/gateway-strategy..feat/payment/state-machine`

## 4. `feat/payment/state-machine` → `feat/payment/idempotent-webhook`

- Patch: `04-idempotent-webhook.diff`
- Command: `git diff feat/payment/state-machine..feat/payment/idempotent-webhook`

## 5. `feat/payment/idempotent-webhook` → `feat/payment/reconciliation`

- Patch: `05-reconciliation.diff`
- Command: `git diff feat/payment/idempotent-webhook..feat/payment/reconciliation`

