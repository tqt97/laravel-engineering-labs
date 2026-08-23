# Modular Monolith — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/modular-monolith/baseline`

**Commit:** `feat(modular): add layered monolith coupling example`

**Pressure:** Technical folders dễ tạo cross-domain import khi hệ thống lớn.

```bash
git checkout feat/modular-monolith/baseline
git diff main..feat/modular-monolith/baseline --stat
git diff main..feat/modular-monolith/baseline
```

## 2. `feat/modular-monolith/business-modules`

**Commit:** `refactor(modular): organize code around business modules`

**Pressure:** Order/Payment/Inventory trở thành unit ownership.

```bash
git checkout feat/modular-monolith/business-modules
git diff feat/modular-monolith/baseline..feat/modular-monolith/business-modules --stat
git diff feat/modular-monolith/baseline..feat/modular-monolith/business-modules
```

## 3. `feat/modular-monolith/ports-adapters`

**Commit:** `refactor(modular): expose module ports and adapters`

**Pressure:** Module phụ thuộc contract thay vì internals.

```bash
git checkout feat/modular-monolith/ports-adapters
git diff feat/modular-monolith/business-modules..feat/modular-monolith/ports-adapters --stat
git diff feat/modular-monolith/business-modules..feat/modular-monolith/ports-adapters
```

## 4. `feat/modular-monolith/domain-events`

**Commit:** `feat(modular): communicate modules through explicit events`

**Pressure:** Giảm direct module dependency.

```bash
git checkout feat/modular-monolith/domain-events
git diff feat/modular-monolith/ports-adapters..feat/modular-monolith/domain-events --stat
git diff feat/modular-monolith/ports-adapters..feat/modular-monolith/domain-events
```

## 5. `feat/modular-monolith/boundary-tests`

**Commit:** `test(modular): enforce module dependency boundaries`

**Pressure:** Architecture rule phải được test, không chỉ viết docs.

```bash
git checkout feat/modular-monolith/boundary-tests
git diff feat/modular-monolith/domain-events..feat/modular-monolith/boundary-tests --stat
git diff feat/modular-monolith/domain-events..feat/modular-monolith/boundary-tests
```

## Cách review history

```bash
git log --oneline --reverse main..feat/modular-monolith/boundary-tests
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
