# Diff guide — Zero-downtime Database Migration

- `01-blocking-change-to-expand-schema.diff`: `feat/zero-downtime-migration/blocking-change` → `feat/zero-downtime-migration/expand-schema`.
- `02-expand-schema-to-backfill.diff`: `feat/zero-downtime-migration/expand-schema` → `feat/zero-downtime-migration/backfill`.
- `03-backfill-to-contract-schema.diff`: `feat/zero-downtime-migration/backfill` → `feat/zero-downtime-migration/contract-schema`.

## Cách tự xem

```bash
git diff feat/zero-downtime-migration/blocking-change..feat/zero-downtime-migration/expand-schema -- app tests database
```
