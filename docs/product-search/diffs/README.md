# Patch artifacts — product-search

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-query-baseline-to-specifications.diff`: `feat/product-search/query-baseline` → `feat/product-search/specifications`
- `02-specifications-to-query-builder.diff`: `feat/product-search/specifications` → `feat/product-search/query-builder`
- `03-query-builder-to-pagination-indexing.diff`: `feat/product-search/query-builder` → `feat/product-search/pagination-indexing`
