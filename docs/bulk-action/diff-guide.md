# Diff guide — Bulk Action có Partial Result

- `01-loop-baseline-to-batch-command.diff`: `feat/bulk-action/loop-baseline` → `feat/bulk-action/batch-command`.
- `02-batch-command-to-chunked-jobs.diff`: `feat/bulk-action/batch-command` → `feat/bulk-action/chunked-jobs`.
- `03-chunked-jobs-to-partial-result.diff`: `feat/bulk-action/chunked-jobs` → `feat/bulk-action/partial-result`.

## Cách tự xem

```bash
git diff feat/bulk-action/loop-baseline..feat/bulk-action/batch-command -- app tests database
```
