# Diff guide — Autosave Form Draft & Optimistic Concurrency

- `01-autosave-baseline-to-version-column.diff`: `feat/form-draft/autosave-baseline` → `feat/form-draft/version-column`.
- `02-version-column-to-optimistic-lock.diff`: `feat/form-draft/version-column` → `feat/form-draft/optimistic-lock`.
- `03-optimistic-lock-to-conflict-policy.diff`: `feat/form-draft/optimistic-lock` → `feat/form-draft/conflict-policy`.

## Cách tự xem

```bash
git diff feat/form-draft/autosave-baseline..feat/form-draft/version-column -- app tests database
```
