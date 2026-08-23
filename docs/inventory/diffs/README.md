# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/inventory/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/inventory/baseline`

## 2. `feat/inventory/baseline` → `feat/inventory/repository-boundary`

- Patch: `02-repository-boundary.diff`
- Command: `git diff feat/inventory/baseline..feat/inventory/repository-boundary`

## 3. `feat/inventory/repository-boundary` → `feat/inventory/specification`

- Patch: `03-specification.diff`
- Command: `git diff feat/inventory/repository-boundary..feat/inventory/specification`

## 4. `feat/inventory/specification` → `feat/inventory/reservation`

- Patch: `04-reservation.diff`
- Command: `git diff feat/inventory/specification..feat/inventory/reservation`

## 5. `feat/inventory/reservation` → `feat/inventory/concurrency-control`

- Patch: `05-concurrency-control.diff`
- Command: `git diff feat/inventory/reservation..feat/inventory/concurrency-control`

