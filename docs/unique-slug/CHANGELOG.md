# Changelog — Sinh Slug duy nhất dưới concurrency

## Phase 1 — `feat/unique-slug/exists-check-baseline`

- Requirement: Exists check baseline.
- Invariant: Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.
- Code: `app/Labs/UniqueSlug`.
- Test: `tests/Unit/Labs/UniqueSlug`.

## Phase 2 — `feat/unique-slug/unique-constraint`

- Requirement: Unique constraint.
- Invariant: Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.
- Code: `app/Labs/UniqueSlug`.
- Test: `tests/Unit/Labs/UniqueSlug`.

## Phase 3 — `feat/unique-slug/conflict-retry`

- Requirement: Conflict retry.
- Invariant: Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.
- Code: `app/Labs/UniqueSlug`.
- Test: `tests/Unit/Labs/UniqueSlug`.

## Phase 4 — `feat/unique-slug/deterministic-suffix`

- Requirement: Deterministic suffix.
- Invariant: Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.
- Code: `app/Labs/UniqueSlug`.
- Test: `tests/Unit/Labs/UniqueSlug`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
