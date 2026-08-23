# Changelog — Outbound Webhook Delivery

## Phase 1 — `feat/outbound-webhook/direct-call`

- Requirement: Direct call.
- Invariant: Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.
- Code: `app/Labs/OutboundWebhook`.
- Test: `tests/Unit/Labs/OutboundWebhook`.

