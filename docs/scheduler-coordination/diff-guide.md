# Diff guide — Scheduler Coordination & Distributed Lock

- `01-single-node-baseline-to-without-overlap.diff`: `feat/scheduler-coordination/single-node-baseline` → `feat/scheduler-coordination/without-overlap`.
- `02-without-overlap-to-distributed-lease.diff`: `feat/scheduler-coordination/without-overlap` → `feat/scheduler-coordination/distributed-lease`.
- `03-distributed-lease-to-failure-recovery.diff`: `feat/scheduler-coordination/distributed-lease` → `feat/scheduler-coordination/failure-recovery`.

## Cách tự xem

```bash
git diff feat/scheduler-coordination/single-node-baseline..feat/scheduler-coordination/without-overlap -- app tests database
```
