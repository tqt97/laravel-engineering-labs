# Changelog — Subscription Renewal & Dunning

## Phase 1 — `feat/subscription-renewal/cron-baseline`

- Requirement: Cron baseline.
- Invariant: Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.
- Code: `app/Labs/SubscriptionRenewal`.
- Test: `tests/Unit/Labs/SubscriptionRenewal`.

