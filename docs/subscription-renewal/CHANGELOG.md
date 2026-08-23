# Changelog — Subscription Renewal & Dunning

## Phase 1 — `feat/subscription-renewal/cron-baseline`

- Requirement: Cron baseline.
- Invariant: Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.
- Code: `app/Labs/SubscriptionRenewal`.
- Test: `tests/Unit/Labs/SubscriptionRenewal`.

## Phase 2 — `feat/subscription-renewal/renewal-state`

- Requirement: Renewal state.
- Invariant: Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.
- Code: `app/Labs/SubscriptionRenewal`.
- Test: `tests/Unit/Labs/SubscriptionRenewal`.

## Phase 3 — `feat/subscription-renewal/idempotent-charge`

- Requirement: Idempotent charge.
- Invariant: Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.
- Code: `app/Labs/SubscriptionRenewal`.
- Test: `tests/Unit/Labs/SubscriptionRenewal`.

## Phase 4 — `feat/subscription-renewal/dunning-policy`

- Requirement: Dunning policy.
- Invariant: Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.
- Code: `app/Labs/SubscriptionRenewal`.
- Test: `tests/Unit/Labs/SubscriptionRenewal`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
