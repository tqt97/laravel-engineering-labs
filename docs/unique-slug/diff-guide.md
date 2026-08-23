# Diff guide — Sinh Slug duy nhất dưới concurrency

- `01-exists-check-baseline-to-unique-constraint.diff`: `feat/unique-slug/exists-check-baseline` → `feat/unique-slug/unique-constraint`.
- `02-unique-constraint-to-conflict-retry.diff`: `feat/unique-slug/unique-constraint` → `feat/unique-slug/conflict-retry`.
- `03-conflict-retry-to-deterministic-suffix.diff`: `feat/unique-slug/conflict-retry` → `feat/unique-slug/deterministic-suffix`.

## Cách tự xem

```bash
git diff feat/unique-slug/exists-check-baseline..feat/unique-slug/unique-constraint -- app tests database
```
