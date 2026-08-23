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
