# Changelog — Booking & Concurrency

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(booking): add naive booking baseline`
- **Requirement/Pressure:** Đọc available rồi ghi là đủ ở single request nhưng sai khi concurrency.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/booking/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.
