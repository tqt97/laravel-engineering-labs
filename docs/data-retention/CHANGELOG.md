# Changelog — Data Retention & Purge

## Phase 1 — `feat/data-retention/hard-delete-baseline`

- Requirement: Hard delete baseline.
- Invariant: Chỉ record vượt retention window và không có legal hold mới được purge.
- Code: `app/Labs/DataRetention`.
- Test: `tests/Unit/Labs/DataRetention`.

## Phase 2 — `feat/data-retention/retention-policy`

- Requirement: Retention policy.
- Invariant: Chỉ record vượt retention window và không có legal hold mới được purge.
- Code: `app/Labs/DataRetention`.
- Test: `tests/Unit/Labs/DataRetention`.

## Phase 3 — `feat/data-retention/legal-hold`

- Requirement: Legal hold.
- Invariant: Chỉ record vượt retention window và không có legal hold mới được purge.
- Code: `app/Labs/DataRetention`.
- Test: `tests/Unit/Labs/DataRetention`.

## Phase 4 — `feat/data-retention/audited-purge`

- Requirement: Audited purge.
- Invariant: Chỉ record vượt retention window và không có legal hold mới được purge.
- Code: `app/Labs/DataRetention`.
- Test: `tests/Unit/Labs/DataRetention`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
