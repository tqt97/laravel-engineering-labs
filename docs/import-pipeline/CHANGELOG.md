# Changelog — File Import Pipeline

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `csv-baseline`

- **Commit:** `feat(import): add synchronous CSV import baseline`
- **Requirement/Pressure:** Một file nhỏ có thể đọc tuần tự.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/import-pipeline/csv-baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `template-method`

- **Commit:** `refactor(import): extract reusable import template`
- **Requirement/Pressure:** Các import cùng lifecycle nhưng hook khác nhau.
- **Branch trước:** `feat/import-pipeline/csv-baseline`
- **Branch hiện tại:** `feat/import-pipeline/template-method`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `parser-strategy`

- **Commit:** `feat(import): support parser strategies`
- **Requirement/Pressure:** CSV/JSON/XLSX là thuật toán parse thay thế.
- **Branch trước:** `feat/import-pipeline/template-method`
- **Branch hiện tại:** `feat/import-pipeline/parser-strategy`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `processing-pipeline`

- **Commit:** `feat(import): compose validation normalization pipeline`
- **Requirement/Pressure:** Các processing step độc lập và có thứ tự.
- **Branch trước:** `feat/import-pipeline/parser-strategy`
- **Branch hiện tại:** `feat/import-pipeline/processing-pipeline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `batch-checkpoint`

- **Commit:** `feat(import): add batch checkpoint and resume model`
- **Requirement/Pressure:** File lớn cần chunk, resume và failure isolation.
- **Branch trước:** `feat/import-pipeline/processing-pipeline`
- **Branch hiện tại:** `feat/import-pipeline/batch-checkpoint`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
