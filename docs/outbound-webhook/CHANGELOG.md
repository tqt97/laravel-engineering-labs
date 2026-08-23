# Changelog — Outbound Webhook Delivery

## Phase 1 — `feat/outbound-webhook/direct-call`

- Requirement: Direct call.
- Invariant: Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.
- Code: `app/Labs/OutboundWebhook`.
- Test: `tests/Unit/Labs/OutboundWebhook`.

## Phase 2 — `feat/outbound-webhook/signed-payload`

- Requirement: Signed payload.
- Invariant: Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.
- Code: `app/Labs/OutboundWebhook`.
- Test: `tests/Unit/Labs/OutboundWebhook`.

## Phase 3 — `feat/outbound-webhook/delivery-outbox`

- Requirement: Delivery outbox.
- Invariant: Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.
- Code: `app/Labs/OutboundWebhook`.
- Test: `tests/Unit/Labs/OutboundWebhook`.

## Phase 4 — `feat/outbound-webhook/retry-policy`

- Requirement: Retry policy.
- Invariant: Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.
- Code: `app/Labs/OutboundWebhook`.
- Test: `tests/Unit/Labs/OutboundWebhook`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
