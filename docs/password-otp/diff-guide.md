# Diff Guide — Password Reset / OTP

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. email-baseline → delivery-strategy

```bash
git diff feat/password-otp/email-baseline..feat/password-otp/delivery-strategy
```

## 2. delivery-strategy → otp-state

```bash
git diff feat/password-otp/delivery-strategy..feat/password-otp/otp-state
```

## 3. otp-state → attempt-rate-limit

```bash
git diff feat/password-otp/otp-state..feat/password-otp/attempt-rate-limit
```
