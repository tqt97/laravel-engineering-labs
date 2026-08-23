# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/approval/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/approval/baseline`

## 2. `feat/approval/baseline` → `feat/approval/approval-chain`

- Patch: `02-approval-chain.diff`
- Command: `git diff feat/approval/baseline..feat/approval/approval-chain`

## 3. `feat/approval/approval-chain` → `feat/approval/state-machine`

- Patch: `03-state-machine.diff`
- Command: `git diff feat/approval/approval-chain..feat/approval/state-machine`

## 4. `feat/approval/state-machine` → `feat/approval/audit-trail`

- Patch: `04-audit-trail.diff`
- Command: `git diff feat/approval/state-machine..feat/approval/audit-trail`

## 5. `feat/approval/audit-trail` → `feat/approval/escalation`

- Patch: `05-escalation.diff`
- Command: `git diff feat/approval/audit-trail..feat/approval/escalation`

