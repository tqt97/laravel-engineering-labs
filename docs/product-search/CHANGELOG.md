# Changelog — Search + Filter sản phẩm

## Phase 1 — `product-search/query-baseline`

### Requirement

Controller ghép điều kiện filter trực tiếp.

### Decision

Áp dụng **Query baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `product-search/specifications`

### Requirement

Mỗi điều kiện lọc thành specification độc lập.

### Decision

Áp dụng **Specifications** để xử lý pressure của phase này mà vẫn giữ invariant: Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `product-search/query-builder`

### Requirement

Builder ghép specification và sort theo một contract.

### Decision

Áp dụng **Query Builder** để xử lý pressure của phase này mà vẫn giữ invariant: Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `product-search/pagination-indexing`

### Requirement

Bổ sung cursor/pagination budget và metadata cho index-aware query.

### Decision

Áp dụng **Pagination & Indexing** để xử lý pressure của phase này mà vẫn giữ invariant: Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
