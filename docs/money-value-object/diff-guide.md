# Diff guide — Money & Rounding an toàn

- `01-float-baseline-to-money-value-object.diff`: `feat/money-value-object/float-baseline` → `feat/money-value-object/money-value-object`.
- `02-money-value-object-to-rounding-policy.diff`: `feat/money-value-object/money-value-object` → `feat/money-value-object/rounding-policy`.
- `03-rounding-policy-to-currency-invariant.diff`: `feat/money-value-object/rounding-policy` → `feat/money-value-object/currency-invariant`.

## Cách tự xem

```bash
git diff feat/money-value-object/float-baseline..feat/money-value-object/money-value-object -- app tests database
```
