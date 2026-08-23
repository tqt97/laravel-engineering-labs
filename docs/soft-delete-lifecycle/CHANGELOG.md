# Changelog — Soft Delete, Restore & Retention

## Phase 1 — `feat/soft-delete-lifecycle/delete-baseline`

- Requirement: Delete baseline.
- Invariant: Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.
- Code: `app/Labs/SoftDeleteLifecycle`.
- Test: `tests/Unit/Labs/SoftDeleteLifecycle`.

