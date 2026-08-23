# Changelog — Webhook Ingestion an toàn

## Phase 1 — `feat/webhook-ingestion/endpoint-baseline`

- Requirement: Endpoint baseline.
- Invariant: Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.
- Code: `app/Labs/WebhookIngestion`.
- Test: `tests/Unit/Labs/WebhookIngestion`.

## Phase 2 — `feat/webhook-ingestion/signature-verification`

- Requirement: Signature verification.
- Invariant: Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.
- Code: `app/Labs/WebhookIngestion`.
- Test: `tests/Unit/Labs/WebhookIngestion`.

## Phase 3 — `feat/webhook-ingestion/idempotent-inbox`

- Requirement: Idempotent inbox.
- Invariant: Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.
- Code: `app/Labs/WebhookIngestion`.
- Test: `tests/Unit/Labs/WebhookIngestion`.

## Phase 4 — `feat/webhook-ingestion/async-processing`

- Requirement: Async processing.
- Invariant: Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.
- Code: `app/Labs/WebhookIngestion`.
- Test: `tests/Unit/Labs/WebhookIngestion`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
