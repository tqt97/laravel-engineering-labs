# Booking & Concurrency — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/booking/baseline`

**Commit:** `feat(booking): add naive booking baseline`

**Pressure:** Đọc available rồi ghi là đủ ở single request nhưng sai khi concurrency.

```bash
git checkout feat/booking/baseline
git diff main..feat/booking/baseline --stat
git diff main..feat/booking/baseline
```

## 2. `feat/booking/transaction`

**Commit:** `refactor(booking): wrap reservation in database transaction`

**Pressure:** Transaction gom read/write nhưng chưa tự ngăn lost update.

```bash
git checkout feat/booking/transaction
git diff feat/booking/baseline..feat/booking/transaction --stat
git diff feat/booking/baseline..feat/booking/transaction
```

## 3. `feat/booking/pessimistic-lock`

**Commit:** `feat(booking): serialize competing reservations with row lock`

**Pressure:** lockForUpdate bảo vệ tài nguyên nóng trong transaction ngắn.

```bash
git checkout feat/booking/pessimistic-lock
git diff feat/booking/transaction..feat/booking/pessimistic-lock --stat
git diff feat/booking/transaction..feat/booking/pessimistic-lock
```

## 4. `feat/booking/optimistic-constraint`

**Commit:** `feat(booking): add optimistic version and database invariant`

**Pressure:** Version/constraint đưa correctness xuống DB thay vì chỉ application check.

```bash
git checkout feat/booking/optimistic-constraint
git diff feat/booking/pessimistic-lock..feat/booking/optimistic-constraint --stat
git diff feat/booking/pessimistic-lock..feat/booking/optimistic-constraint
```

## 5. `feat/booking/contention-observability`

**Commit:** `feat(booking): expose contention and retry evidence`

**Pressure:** Production cần biết lock wait, conflict và retry thay vì chỉ thấy 409.

```bash
git checkout feat/booking/contention-observability
git diff feat/booking/optimistic-constraint..feat/booking/contention-observability --stat
git diff feat/booking/optimistic-constraint..feat/booking/contention-observability
```

## Cách review history

```bash
git log --oneline --reverse main..feat/booking/contention-observability
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
