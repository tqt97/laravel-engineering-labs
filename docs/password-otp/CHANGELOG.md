# Changelog — Password Reset / OTP

## Phase 1 — `password-otp/email-baseline`

### Requirement

Gửi OTP email đơn giản.

### Decision

Áp dụng **Email baseline** để xử lý pressure của phase này mà vẫn giữ invariant: OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `password-otp/delivery-strategy`

### Requirement

Email/SMS qua contract.

### Decision

Áp dụng **Delivery Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `password-otp/otp-state`

### Requirement

Issued → verified/expired/locked.

### Decision

Áp dụng **OTP State** để xử lý pressure của phase này mà vẫn giữ invariant: OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `password-otp/attempt-rate-limit`

### Requirement

Giới hạn resend/verify và consume atomically.

### Decision

Áp dụng **Attempt Rate Limit** để xử lý pressure của phase này mà vẫn giữ invariant: OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
