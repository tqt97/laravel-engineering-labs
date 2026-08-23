# Inventory Consistency — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/inventory/baseline`

**Commit:** `feat(inventory): add naive stock decrement baseline`

**Pressure:** Đọc rồi decrement dễ oversell dưới concurrency.

```bash
git checkout feat/inventory/baseline
git diff main..feat/inventory/baseline --stat
git diff main..feat/inventory/baseline
```

## 2. `feat/inventory/repository-boundary`

**Commit:** `refactor(inventory): introduce inventory persistence boundary`

**Pressure:** Repository chỉ xuất hiện khi persistence boundary thực sự cần thay thế/test.

```bash
git checkout feat/inventory/repository-boundary
git diff feat/inventory/baseline..feat/inventory/repository-boundary --stat
git diff feat/inventory/baseline..feat/inventory/repository-boundary
```

## 3. `feat/inventory/specification`

**Commit:** `feat(inventory): model reservable stock specification`

**Pressure:** Rule đủ hàng/được phép reserve trở thành domain predicate.

```bash
git checkout feat/inventory/specification
git diff feat/inventory/repository-boundary..feat/inventory/specification --stat
git diff feat/inventory/repository-boundary..feat/inventory/specification
```

## 4. `feat/inventory/reservation`

**Commit:** `feat(inventory): separate reservation from final stock deduction`

**Pressure:** Reservation giảm thời gian giữ transaction và model pending stock.

```bash
git checkout feat/inventory/reservation
git diff feat/inventory/specification..feat/inventory/reservation --stat
git diff feat/inventory/specification..feat/inventory/reservation
```

## 5. `feat/inventory/concurrency-control`

**Commit:** `feat(inventory): enforce stock concurrency invariant`

**Pressure:** Atomic update/version/constraint bảo vệ oversell.

```bash
git checkout feat/inventory/concurrency-control
git diff feat/inventory/reservation..feat/inventory/concurrency-control --stat
git diff feat/inventory/reservation..feat/inventory/concurrency-control
```

## Cách review history

```bash
git log --oneline --reverse main..feat/inventory/concurrency-control
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
