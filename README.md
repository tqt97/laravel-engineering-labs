# Subscription Renewal & Dunning

> **Curriculum:** `subscription-renewal` · **Phase:** `Dunning policy` · **Branch:** `feat/subscription-renewal/dunning-policy`

README này chỉ mô tả bài toán **Subscription Renewal & Dunning**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Recurring billing có retry, card fail, grace period và duplicate scheduler execution.

## Invariant

> Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.

## Pattern/mechanism

**State, Strategy, Idempotency, Scheduler**

## Điều hướng

- Phase trước: `feat/subscription-renewal/idempotent-charge`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/subscription-renewal/README.md`](docs/subscription-renewal/README.md).
- Changelog: [`docs/subscription-renewal/CHANGELOG.md`](docs/subscription-renewal/CHANGELOG.md).
- Database: [`docs/subscription-renewal/database.md`](docs/subscription-renewal/database.md)

## Diff

```bash
git diff feat/subscription-renewal/idempotent-charge..feat/subscription-renewal/dunning-policy -- app tests database
```

## Test

```bash
php artisan test --filter=SubscriptionRenewal
```

## Ví dụ domain ở final phase

- `RenewalAttemptPolicy`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/SubscriptionRenewal/RenewalAttemptPolicyTest.php`.
