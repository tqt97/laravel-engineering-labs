# Diff guide — Data Retention & Purge

- `01-hard-delete-baseline-to-retention-policy.diff`: `feat/data-retention/hard-delete-baseline` → `feat/data-retention/retention-policy`.
- `02-retention-policy-to-legal-hold.diff`: `feat/data-retention/retention-policy` → `feat/data-retention/legal-hold`.
- `03-legal-hold-to-audited-purge.diff`: `feat/data-retention/legal-hold` → `feat/data-retention/audited-purge`.

## Cách tự xem

```bash
git diff feat/data-retention/hard-delete-baseline..feat/data-retention/retention-policy -- app tests database
```
