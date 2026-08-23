# Subscription Renewal & Dunning

> **Curriculum:** `subscription-renewal` · **Phase:** `Idempotent charge` · **Branch:** `feat/subscription-renewal/idempotent-charge`

README này chỉ mô tả bài toán **Subscription Renewal & Dunning**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Recurring billing có retry, card fail, grace period và duplicate scheduler execution.

## Invariant

> Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.

## Pattern/mechanism

**State, Strategy, Idempotency, Scheduler**

## Điều hướng

- Phase trước: `feat/subscription-renewal/renewal-state`.
- Phase tiếp theo: `feat/subscription-renewal/dunning-policy`.

## Tài liệu

- Full feature guide: [`docs/subscription-renewal/README.md`](docs/subscription-renewal/README.md).
- Changelog: [`docs/subscription-renewal/CHANGELOG.md`](docs/subscription-renewal/CHANGELOG.md).

## Diff

```bash
git diff feat/subscription-renewal/renewal-state..feat/subscription-renewal/idempotent-charge -- app tests database
```

## Test

```bash
php artisan test --filter=SubscriptionRenewal
```
