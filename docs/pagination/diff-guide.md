# Diff guide — Pagination ổn định cho dữ liệu lớn

- `01-offset-baseline-to-cursor-pagination.diff`: `feat/pagination/offset-baseline` → `feat/pagination/cursor-pagination`.
- `02-cursor-pagination-to-stable-order.diff`: `feat/pagination/cursor-pagination` → `feat/pagination/stable-order`.
- `03-stable-order-to-index-aware-query.diff`: `feat/pagination/stable-order` → `feat/pagination/index-aware-query`.

## Cách tự xem

```bash
git diff feat/pagination/offset-baseline..feat/pagination/cursor-pagination -- app tests database
```
