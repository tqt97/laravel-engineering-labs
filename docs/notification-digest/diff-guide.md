# Diff guide — Notification Digest & Batching

- `01-immediate-baseline-to-digest-collector.diff`: `feat/notification-digest/immediate-baseline` → `feat/notification-digest/digest-collector`.
- `02-digest-collector-to-window-policy.diff`: `feat/notification-digest/digest-collector` → `feat/notification-digest/window-policy`.
- `03-window-policy-to-idempotent-batch.diff`: `feat/notification-digest/window-policy` → `feat/notification-digest/idempotent-batch`.

## Cách tự xem

```bash
git diff feat/notification-digest/immediate-baseline..feat/notification-digest/digest-collector -- app tests database
```
