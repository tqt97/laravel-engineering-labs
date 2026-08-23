# Diff guide — Sinh mã đơn hàng an toàn

- `01-count-baseline-to-sequence-row.diff`: `feat/order-number/count-baseline` → `feat/order-number/sequence-row`.
- `02-sequence-row-to-atomic-allocation.diff`: `feat/order-number/sequence-row` → `feat/order-number/atomic-allocation`.
- `03-atomic-allocation-to-format-strategy.diff`: `feat/order-number/atomic-allocation` → `feat/order-number/format-strategy`.

## Cách tự xem

```bash
git diff feat/order-number/count-baseline..feat/order-number/sequence-row -- app tests database
```
