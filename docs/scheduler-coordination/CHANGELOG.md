# Changelog — Scheduler Coordination & Distributed Lock

## Phase 1 — `feat/scheduler-coordination/single-node-baseline`

- Requirement: Single-node baseline.
- Invariant: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
- Code: `app/Labs/SchedulerCoordination`.
- Test: `tests/Unit/Labs/SchedulerCoordination`.

## Phase 2 — `feat/scheduler-coordination/without-overlap`

- Requirement: Without overlap.
- Invariant: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
- Code: `app/Labs/SchedulerCoordination`.
- Test: `tests/Unit/Labs/SchedulerCoordination`.

## Phase 3 — `feat/scheduler-coordination/distributed-lease`

- Requirement: Distributed lease.
- Invariant: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
- Code: `app/Labs/SchedulerCoordination`.
- Test: `tests/Unit/Labs/SchedulerCoordination`.

## Phase 4 — `feat/scheduler-coordination/failure-recovery`

- Requirement: Lease recovery.
- Invariant: Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.
- Code: `app/Labs/SchedulerCoordination`.
- Test: `tests/Unit/Labs/SchedulerCoordination`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
