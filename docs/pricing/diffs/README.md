# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/pricing/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/pricing/baseline`

## 2. `feat/pricing/baseline` → `feat/pricing/discount-strategy`

- Patch: `02-discount-strategy.diff`
- Command: `git diff feat/pricing/baseline..feat/pricing/discount-strategy`

## 3. `feat/pricing/discount-strategy` → `feat/pricing/specification`

- Patch: `03-specification.diff`
- Command: `git diff feat/pricing/discount-strategy..feat/pricing/specification`

## 4. `feat/pricing/specification` → `feat/pricing/rule-chain`

- Patch: `04-rule-chain.diff`
- Command: `git diff feat/pricing/specification..feat/pricing/rule-chain`

## 5. `feat/pricing/rule-chain` → `feat/pricing/audit-breakdown`

- Patch: `05-audit-breakdown.diff`
- Command: `git diff feat/pricing/rule-chain..feat/pricing/audit-breakdown`

