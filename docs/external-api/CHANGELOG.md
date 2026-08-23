# Changelog — External API Resilience

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(integration): add direct shipping API baseline`
- **Requirement/Pressure:** Direct HTTP phù hợp một provider nhỏ.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/external-api/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `adapter`

- **Commit:** `refactor(integration): normalize providers behind shipping adapter`
- **Requirement/Pressure:** Adapter chống rò schema/provider vào application.
- **Branch trước:** `feat/external-api/baseline`
- **Branch hiện tại:** `feat/external-api/adapter`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `retry-backoff`

- **Commit:** `feat(integration): add bounded retry and backoff policy`
- **Requirement/Pressure:** Chỉ retry transient failure, luôn bounded.
- **Branch trước:** `feat/external-api/adapter`
- **Branch hiện tại:** `feat/external-api/retry-backoff`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `circuit-breaker`

- **Commit:** `feat(integration): add circuit breaker state machine`
- **Requirement/Pressure:** Provider lỗi kéo dài phải fail-fast thay vì khuếch đại.
- **Branch trước:** `feat/external-api/retry-backoff`
- **Branch hiện tại:** `feat/external-api/circuit-breaker`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `rate-limit-observability`

- **Commit:** `feat(integration): add rate budget and provider evidence`
- **Requirement/Pressure:** 429, latency, circuit state cần đo được.
- **Branch trước:** `feat/external-api/circuit-breaker`
- **Branch hiện tại:** `feat/external-api/rate-limit-observability`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
