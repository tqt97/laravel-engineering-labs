# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/external-api/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/external-api/baseline`

## 2. `feat/external-api/baseline` → `feat/external-api/adapter`

- Patch: `02-adapter.diff`
- Command: `git diff feat/external-api/baseline..feat/external-api/adapter`

## 3. `feat/external-api/adapter` → `feat/external-api/retry-backoff`

- Patch: `03-retry-backoff.diff`
- Command: `git diff feat/external-api/adapter..feat/external-api/retry-backoff`

## 4. `feat/external-api/retry-backoff` → `feat/external-api/circuit-breaker`

- Patch: `04-circuit-breaker.diff`
- Command: `git diff feat/external-api/retry-backoff..feat/external-api/circuit-breaker`

## 5. `feat/external-api/circuit-breaker` → `feat/external-api/rate-limit-observability`

- Patch: `05-rate-limit-observability.diff`
- Command: `git diff feat/external-api/circuit-breaker..feat/external-api/rate-limit-observability`

