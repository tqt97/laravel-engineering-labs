# Changelog — Đồng bộ dữ liệu API bên thứ ba

## Phase 1 — `third-party-sync/raw-api`

### Requirement

Application dùng payload vendor trực tiếp.

### Decision

Áp dụng **Raw API** để xử lý pressure của phase này mà vẫn giữ invariant: Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.
