# Patch artifacts — federated-search

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-single-source-to-source-adapters.diff`: `feat/federated-search/single-source` → `feat/federated-search/source-adapters`
- `02-source-adapters-to-composite-search.diff`: `feat/federated-search/source-adapters` → `feat/federated-search/composite-search`
- `03-composite-search-to-ranking-strategy.diff`: `feat/federated-search/composite-search` → `feat/federated-search/ranking-strategy`
