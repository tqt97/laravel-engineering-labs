# Changelog — Cache & Stampede

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(cache): add uncached product read baseline`
- **Requirement/Pressure:** Đọc DB trực tiếp là baseline để đo.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/cache/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `decorator`

- **Commit:** `refactor(cache): add cached repository decorator`
- **Requirement/Pressure:** Decorator thêm cache mà không đổi consumer.
- **Branch trước:** `feat/cache/baseline`
- **Branch hiện tại:** `feat/cache/decorator`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `cache-aside`

- **Commit:** `feat(cache): define cache aside invalidation policy`
- **Requirement/Pressure:** Cache hit/miss/invalidation phải explicit.
- **Branch trước:** `feat/cache/decorator`
- **Branch hiện tại:** `feat/cache/cache-aside`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `stampede-lock`

- **Commit:** `feat(cache): prevent cache stampede with single flight lock`
- **Requirement/Pressure:** Nhiều miss đồng thời không được dội xuống DB.
- **Branch trước:** `feat/cache/cache-aside`
- **Branch hiện tại:** `feat/cache/stampede-lock`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `stale-while-revalidate`

- **Commit:** `feat(cache): serve stale data while refreshing asynchronously`
- **Requirement/Pressure:** Trade latency/consistency được model rõ.
- **Branch trước:** `feat/cache/stampede-lock`
- **Branch hiện tại:** `feat/cache/stale-while-revalidate`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
