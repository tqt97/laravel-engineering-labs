# Changelog — Bulk Action có Partial Result

## Phase 1 — `feat/bulk-action/loop-baseline`

- Requirement: Loop baseline.
- Invariant: Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.
- Code: `app/Labs/BulkAction`.
- Test: `tests/Unit/Labs/BulkAction`.

