# Changelog — Upload & xử lý ảnh / file

## Phase 1 — `media-upload/local-baseline`

### Requirement

Upload trực tiếp vào local storage.

### Decision

Áp dụng **Local baseline** để xử lý pressure của phase này mà vẫn giữ invariant: File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `media-upload/storage-strategy`

### Requirement

Tách nơi lưu file khỏi orchestration.

### Decision

Áp dụng **Storage Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `media-upload/processing-pipeline`

### Requirement

Tách validate, normalize, thumbnail thành các bước độc lập.

### Decision

Áp dụng **Processing Pipeline** để xử lý pressure của phase này mà vẫn giữ invariant: File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `media-upload/cloud-adapter`

### Requirement

Chuẩn hóa API cloud storage qua adapter.

### Decision

Áp dụng **Cloud Adapter** để xử lý pressure của phase này mà vẫn giữ invariant: File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
