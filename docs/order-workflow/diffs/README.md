# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/order-workflow/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/order-workflow/baseline`

## 2. `feat/order-workflow/baseline` → `feat/order-workflow/state-machine`

- Patch: `02-state-machine.diff`
- Command: `git diff feat/order-workflow/baseline..feat/order-workflow/state-machine`

## 3. `feat/order-workflow/state-machine` → `feat/order-workflow/commands`

- Patch: `03-commands.diff`
- Command: `git diff feat/order-workflow/state-machine..feat/order-workflow/commands`

## 4. `feat/order-workflow/commands` → `feat/order-workflow/domain-events`

- Patch: `04-domain-events.diff`
- Command: `git diff feat/order-workflow/commands..feat/order-workflow/domain-events`

## 5. `feat/order-workflow/domain-events` → `feat/order-workflow/orchestration`

- Patch: `05-orchestration.diff`
- Command: `git diff feat/order-workflow/domain-events..feat/order-workflow/orchestration`

