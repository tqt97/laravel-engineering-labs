# Changelog — Inventory Consistency

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(inventory): add naive stock decrement baseline`
- **Requirement/Pressure:** Đọc rồi decrement dễ oversell dưới concurrency.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/inventory/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.
