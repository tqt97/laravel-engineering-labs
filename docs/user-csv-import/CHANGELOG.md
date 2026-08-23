# Changelog — Import user từ CSV

## Phase 1 — `user-csv-import/csv-baseline`

### Requirement

Đọc CSV và tạo user trực tiếp.

### Decision

Áp dụng **CSV baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `user-csv-import/template-method`

### Requirement

Chuẩn hóa lifecycle import.

### Decision

Áp dụng **Template Method** để xử lý pressure của phase này mà vẫn giữ invariant: Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `user-csv-import/parser-strategy`

### Requirement

Cho phép CSV/delimiter/parser khác nhau.

### Decision

Áp dụng **Parser Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `user-csv-import/row-pipeline`

### Requirement

Validate → normalize → map → persist theo pipeline.

### Decision

Áp dụng **Row Pipeline** để xử lý pressure của phase này mà vẫn giữ invariant: Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
