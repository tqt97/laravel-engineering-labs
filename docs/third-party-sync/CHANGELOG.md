# Changelog — Đồng bộ dữ liệu API bên thứ ba

## Phase 1 — `third-party-sync/raw-api`

### Requirement

Application dùng payload vendor trực tiếp.

### Decision

Áp dụng **Raw API** để xử lý pressure của phase này mà vẫn giữ invariant: Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `third-party-sync/vendor-adapter`

### Requirement

Ẩn transport/API specifics.

### Decision

Áp dụng **Vendor Adapter** để xử lý pressure của phase này mà vẫn giữ invariant: Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `third-party-sync/domain-mapper`

### Requirement

Map vendor DTO sang canonical model.

### Decision

Áp dụng **Domain Mapper** để xử lý pressure của phase này mà vẫn giữ invariant: Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `third-party-sync/anti-corruption-layer`

### Requirement

Cô lập translation, versioning và error vocabulary.

### Decision

Áp dụng **Anti-Corruption Layer** để xử lý pressure của phase này mà vẫn giữ invariant: Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
