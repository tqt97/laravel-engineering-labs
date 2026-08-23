# Changelog — Scheduler Coordination & Distributed Lock

## Phase 1 — `feat/scheduler-coordination/single-node-baseline`

- Requirement: Single-node baseline.
- Invariant: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
- Code: `app/Labs/SchedulerCoordination`.
- Test: `tests/Unit/Labs/SchedulerCoordination`.

