# Diff guide — Webhook Ingestion an toàn

- `01-endpoint-baseline-to-signature-verification.diff`: `feat/webhook-ingestion/endpoint-baseline` → `feat/webhook-ingestion/signature-verification`.
- `02-signature-verification-to-idempotent-inbox.diff`: `feat/webhook-ingestion/signature-verification` → `feat/webhook-ingestion/idempotent-inbox`.
- `03-idempotent-inbox-to-async-processing.diff`: `feat/webhook-ingestion/idempotent-inbox` → `feat/webhook-ingestion/async-processing`.

## Cách tự xem

```bash
git diff feat/webhook-ingestion/endpoint-baseline..feat/webhook-ingestion/signature-verification -- app tests database
```
