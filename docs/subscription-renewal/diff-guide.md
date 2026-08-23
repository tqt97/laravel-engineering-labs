# Diff guide — Subscription Renewal & Dunning

- `01-cron-baseline-to-renewal-state.diff`: `feat/subscription-renewal/cron-baseline` → `feat/subscription-renewal/renewal-state`.
- `02-renewal-state-to-idempotent-charge.diff`: `feat/subscription-renewal/renewal-state` → `feat/subscription-renewal/idempotent-charge`.
- `03-idempotent-charge-to-dunning-policy.diff`: `feat/subscription-renewal/idempotent-charge` → `feat/subscription-renewal/dunning-policy`.

## Cách tự xem

```bash
git diff feat/subscription-renewal/cron-baseline..feat/subscription-renewal/renewal-state -- app tests database
```
