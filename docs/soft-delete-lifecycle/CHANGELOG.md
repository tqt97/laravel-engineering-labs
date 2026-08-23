# Changelog — Soft Delete, Restore & Retention

## Phase 1 — `feat/soft-delete-lifecycle/delete-baseline`

- Requirement: Delete baseline.
- Invariant: Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.
- Code: `app/Labs/SoftDeleteLifecycle`.
- Test: `tests/Unit/Labs/SoftDeleteLifecycle`.

## Phase 2 — `feat/soft-delete-lifecycle/soft-delete-state`

- Requirement: Soft delete state.
- Invariant: Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.
- Code: `app/Labs/SoftDeleteLifecycle`.
- Test: `tests/Unit/Labs/SoftDeleteLifecycle`.

## Phase 3 — `feat/soft-delete-lifecycle/restore-conflict`

- Requirement: Restore conflict policy.
- Invariant: Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.
- Code: `app/Labs/SoftDeleteLifecycle`.
- Test: `tests/Unit/Labs/SoftDeleteLifecycle`.

## Phase 4 — `feat/soft-delete-lifecycle/retention-purge`

- Requirement: Retention purge.
- Invariant: Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.
- Code: `app/Labs/SoftDeleteLifecycle`.
- Test: `tests/Unit/Labs/SoftDeleteLifecycle`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
