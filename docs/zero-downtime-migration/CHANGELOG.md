# Changelog — Zero-downtime Database Migration

## Phase 1 — `feat/zero-downtime-migration/blocking-change`

- Requirement: Blocking change.
- Invariant: Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.
- Code: `app/Labs/ZeroDowntimeMigration`.
- Test: `tests/Unit/Labs/ZeroDowntimeMigration`.

## Phase 2 — `feat/zero-downtime-migration/expand-schema`

- Requirement: Expand schema.
- Invariant: Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.
- Code: `app/Labs/ZeroDowntimeMigration`.
- Test: `tests/Unit/Labs/ZeroDowntimeMigration`.

## Phase 3 — `feat/zero-downtime-migration/backfill`

- Requirement: Online backfill.
- Invariant: Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.
- Code: `app/Labs/ZeroDowntimeMigration`.
- Test: `tests/Unit/Labs/ZeroDowntimeMigration`.

## Phase 4 — `feat/zero-downtime-migration/contract-schema`

- Requirement: Contract schema.
- Invariant: Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.
- Code: `app/Labs/ZeroDowntimeMigration`.
- Test: `tests/Unit/Labs/ZeroDowntimeMigration`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
