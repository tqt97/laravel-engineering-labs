# Changelog — Booking & Concurrency

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(booking): add naive booking baseline`
- **Requirement/Pressure:** Đọc available rồi ghi là đủ ở single request nhưng sai khi concurrency.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/booking/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `transaction`

- **Commit:** `refactor(booking): wrap reservation in database transaction`
- **Requirement/Pressure:** Transaction gom read/write nhưng chưa tự ngăn lost update.
- **Branch trước:** `feat/booking/baseline`
- **Branch hiện tại:** `feat/booking/transaction`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `pessimistic-lock`

- **Commit:** `feat(booking): serialize competing reservations with row lock`
- **Requirement/Pressure:** lockForUpdate bảo vệ tài nguyên nóng trong transaction ngắn.
- **Branch trước:** `feat/booking/transaction`
- **Branch hiện tại:** `feat/booking/pessimistic-lock`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `optimistic-constraint`

- **Commit:** `feat(booking): add optimistic version and database invariant`
- **Requirement/Pressure:** Version/constraint đưa correctness xuống DB thay vì chỉ application check.
- **Branch trước:** `feat/booking/pessimistic-lock`
- **Branch hiện tại:** `feat/booking/optimistic-constraint`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `contention-observability`

- **Commit:** `feat(booking): expose contention and retry evidence`
- **Requirement/Pressure:** Production cần biết lock wait, conflict và retry thay vì chỉ thấy 409.
- **Branch trước:** `feat/booking/optimistic-constraint`
- **Branch hiện tại:** `feat/booking/contention-observability`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
