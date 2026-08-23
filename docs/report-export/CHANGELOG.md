# Changelog — Xuất báo cáo CSV / Excel / PDF

## Phase 1 — `report-export/csv-baseline`

### Requirement

Một service xuất CSV trực tiếp.

### Decision

Áp dụng **CSV baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `report-export/format-strategy`

### Requirement

Tách thuật toán render theo format.

### Decision

Áp dụng **Format Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `report-export/exporter-factory`

### Requirement

Resolve exporter theo format tại runtime.

### Decision

Áp dụng **Exporter Factory** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `report-export/template-method`

### Requirement

Chuẩn hóa lifecycle prepare → render → finalize mà vẫn cho từng format tùy biến.

### Decision

Áp dụng **Template Method** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
