# Payment Processing — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/payment/vnpay-baseline`

**Commit:** `feat(payment): add VNPay baseline payment service`

**Pressure:** Một provider duy nhất chưa cần pattern.

```bash
git checkout feat/payment/vnpay-baseline
git diff main..feat/payment/vnpay-baseline --stat
git diff main..feat/payment/vnpay-baseline
```

## 2. `feat/payment/gateway-strategy`

**Commit:** `refactor(payment): extract payment gateway strategy`

**Pressure:** Nhiều gateway tạo behavior variation; Strategy cô lập từng provider.

```bash
git checkout feat/payment/gateway-strategy
git diff feat/payment/vnpay-baseline..feat/payment/gateway-strategy --stat
git diff feat/payment/vnpay-baseline..feat/payment/gateway-strategy
```

## 3. `feat/payment/state-machine`

**Commit:** `feat(payment): enforce payment state transitions`

**Pressure:** Payment có lifecycle và invariant; State Machine ngăn transition sai.

```bash
git checkout feat/payment/state-machine
git diff feat/payment/gateway-strategy..feat/payment/state-machine --stat
git diff feat/payment/gateway-strategy..feat/payment/state-machine
```

## 4. `feat/payment/idempotent-webhook`

**Commit:** `feat(payment): handle provider webhook idempotently`

**Pressure:** Webhook có thể duplicate/out-of-order; idempotency bảo vệ side effect.

```bash
git checkout feat/payment/idempotent-webhook
git diff feat/payment/state-machine..feat/payment/idempotent-webhook --stat
git diff feat/payment/state-machine..feat/payment/idempotent-webhook
```

## 5. `feat/payment/reconciliation`

**Commit:** `feat(payment): add payment reconciliation workflow`

**Pressure:** Provider và local state có thể lệch; reconciliation phát hiện và sửa sai lệch.

```bash
git checkout feat/payment/reconciliation
git diff feat/payment/idempotent-webhook..feat/payment/reconciliation --stat
git diff feat/payment/idempotent-webhook..feat/payment/reconciliation
```

## Cách review history

```bash
git log --oneline --reverse main..feat/payment/reconciliation
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
