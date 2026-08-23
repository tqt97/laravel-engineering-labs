# Distributed Order Saga — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/distributed-order/baseline`

**Commit:** `feat(saga): add synchronous distributed checkout baseline`

**Pressure:** Không thể DB rollback qua nhiều service.

```bash
git checkout feat/distributed-order/baseline
git diff main..feat/distributed-order/baseline --stat
git diff main..feat/distributed-order/baseline
```

## 2. `feat/distributed-order/saga-steps`

**Commit:** `refactor(saga): model checkout as explicit saga steps`

**Pressure:** Mỗi step có forward action và compensation.

```bash
git checkout feat/distributed-order/saga-steps
git diff feat/distributed-order/baseline..feat/distributed-order/saga-steps --stat
git diff feat/distributed-order/baseline..feat/distributed-order/saga-steps
```

## 3. `feat/distributed-order/compensation`

**Commit:** `feat(saga): add compensation path for failed checkout`

**Pressure:** Failure sau một phần thành công cần semantic undo.

```bash
git checkout feat/distributed-order/compensation
git diff feat/distributed-order/saga-steps..feat/distributed-order/compensation --stat
git diff feat/distributed-order/saga-steps..feat/distributed-order/compensation
```

## 4. `feat/distributed-order/process-manager`

**Commit:** `feat(saga): persist saga process manager state`

**Pressure:** Workflow dài cần durable state và correlation id.

```bash
git checkout feat/distributed-order/process-manager
git diff feat/distributed-order/compensation..feat/distributed-order/process-manager --stat
git diff feat/distributed-order/compensation..feat/distributed-order/process-manager
```

## 5. `feat/distributed-order/idempotent-messages`

**Commit:** `feat(saga): make saga message handling idempotent`

**Pressure:** Message duplicate/out-of-order không được tạo side effect lặp.

```bash
git checkout feat/distributed-order/idempotent-messages
git diff feat/distributed-order/process-manager..feat/distributed-order/idempotent-messages --stat
git diff feat/distributed-order/process-manager..feat/distributed-order/idempotent-messages
```

## Cách review history

```bash
git log --oneline --reverse main..feat/distributed-order/idempotent-messages
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
