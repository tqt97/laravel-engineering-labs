# Diff guide — Outbound Webhook Delivery

- `01-direct-call-to-signed-payload.diff`: `feat/outbound-webhook/direct-call` → `feat/outbound-webhook/signed-payload`.
- `02-signed-payload-to-delivery-outbox.diff`: `feat/outbound-webhook/signed-payload` → `feat/outbound-webhook/delivery-outbox`.
- `03-delivery-outbox-to-retry-policy.diff`: `feat/outbound-webhook/delivery-outbox` → `feat/outbound-webhook/retry-policy`.

## Cách tự xem

```bash
git diff feat/outbound-webhook/direct-call..feat/outbound-webhook/signed-payload -- app tests database
```
