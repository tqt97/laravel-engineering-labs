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


## Chạy branch hiện tại

```bash
git checkout feat/subscription-renewal/idempotent-charge
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/subscription-renewal`
- Docs: `docs/subscription-renewal/README.md`
- Implementation: `docs/subscription-renewal/implementation-guide.md`
- Database: `docs/subscription-renewal/database.md`
- Deployment: `docs/subscription-renewal/deployment-guide.md`
- Review: `docs/subscription-renewal/review-checklist.md`
