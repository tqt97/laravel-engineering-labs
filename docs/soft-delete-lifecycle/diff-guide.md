# Diff guide — Soft Delete, Restore & Retention

- `01-delete-baseline-to-soft-delete-state.diff`: `feat/soft-delete-lifecycle/delete-baseline` → `feat/soft-delete-lifecycle/soft-delete-state`.
- `02-soft-delete-state-to-restore-conflict.diff`: `feat/soft-delete-lifecycle/soft-delete-state` → `feat/soft-delete-lifecycle/restore-conflict`.
- `03-restore-conflict-to-retention-purge.diff`: `feat/soft-delete-lifecycle/restore-conflict` → `feat/soft-delete-lifecycle/retention-purge`.

## Cách tự xem

```bash
git diff feat/soft-delete-lifecycle/delete-baseline..feat/soft-delete-lifecycle/soft-delete-state -- app tests database
```
