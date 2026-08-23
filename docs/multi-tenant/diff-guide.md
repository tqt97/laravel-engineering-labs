# Diff guide — Multi-tenant Data Isolation

- `01-manual-filter-to-tenant-scope.diff`: `feat/multi-tenant/manual-filter` → `feat/multi-tenant/tenant-scope`.
- `02-tenant-scope-to-composite-constraint.diff`: `feat/multi-tenant/tenant-scope` → `feat/multi-tenant/composite-constraint`.
- `03-composite-constraint-to-boundary-test.diff`: `feat/multi-tenant/composite-constraint` → `feat/multi-tenant/boundary-test`.

## Cách tự xem

```bash
git diff feat/multi-tenant/manual-filter..feat/multi-tenant/tenant-scope -- app tests database
```
