# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/booking/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/booking/baseline`

## 2. `feat/booking/baseline` → `feat/booking/transaction`

- Patch: `02-transaction.diff`
- Command: `git diff feat/booking/baseline..feat/booking/transaction`

## 3. `feat/booking/transaction` → `feat/booking/pessimistic-lock`

- Patch: `03-pessimistic-lock.diff`
- Command: `git diff feat/booking/transaction..feat/booking/pessimistic-lock`

## 4. `feat/booking/pessimistic-lock` → `feat/booking/optimistic-constraint`

- Patch: `04-optimistic-constraint.diff`
- Command: `git diff feat/booking/pessimistic-lock..feat/booking/optimistic-constraint`

## 5. `feat/booking/optimistic-constraint` → `feat/booking/contention-observability`

- Patch: `05-contention-observability.diff`
- Command: `git diff feat/booking/optimistic-constraint..feat/booking/contention-observability`

