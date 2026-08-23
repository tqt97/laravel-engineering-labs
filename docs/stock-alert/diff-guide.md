# Diff guide — Low-stock Alert chống spam

- `01-inline-baseline-to-threshold-event.diff`: `feat/stock-alert/inline-baseline` → `feat/stock-alert/threshold-event`.
- `02-threshold-event-to-debounce-state.diff`: `feat/stock-alert/threshold-event` → `feat/stock-alert/debounce-state`.
- `03-debounce-state-to-recovery-reset.diff`: `feat/stock-alert/debounce-state` → `feat/stock-alert/recovery-reset`.

## Cách tự xem

```bash
git diff feat/stock-alert/inline-baseline..feat/stock-alert/threshold-event -- app tests database
```
