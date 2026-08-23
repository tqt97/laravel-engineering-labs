# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/modular-monolith/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/modular-monolith/baseline`

## 2. `feat/modular-monolith/baseline` → `feat/modular-monolith/business-modules`

- Patch: `02-business-modules.diff`
- Command: `git diff feat/modular-monolith/baseline..feat/modular-monolith/business-modules`

## 3. `feat/modular-monolith/business-modules` → `feat/modular-monolith/ports-adapters`

- Patch: `03-ports-adapters.diff`
- Command: `git diff feat/modular-monolith/business-modules..feat/modular-monolith/ports-adapters`

## 4. `feat/modular-monolith/ports-adapters` → `feat/modular-monolith/domain-events`

- Patch: `04-domain-events.diff`
- Command: `git diff feat/modular-monolith/ports-adapters..feat/modular-monolith/domain-events`

## 5. `feat/modular-monolith/domain-events` → `feat/modular-monolith/boundary-tests`

- Patch: `05-boundary-tests.diff`
- Command: `git diff feat/modular-monolith/domain-events..feat/modular-monolith/boundary-tests`

