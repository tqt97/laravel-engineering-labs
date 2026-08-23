# Changelog — Export dữ liệu dung lượng lớn

## Phase 1 — `large-export/all-baseline`

### Requirement

Load toàn bộ records.

### Decision

Áp dụng **Load-all baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `large-export/generator-stream`

### Requirement

Yield từng record.

### Decision

Áp dụng **Generator Stream** để xử lý pressure của phase này mà vẫn giữ invariant: Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `large-export/chunking`

### Requirement

Đọc theo batch ổn định.

### Decision

Áp dụng **Chunking** để xử lý pressure của phase này mà vẫn giữ invariant: Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `large-export/queued-parts`

### Requirement

Chia export thành part jobs và manifest hợp nhất.

### Decision

Áp dụng **Queued Parts** để xử lý pressure của phase này mà vẫn giữ invariant: Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
