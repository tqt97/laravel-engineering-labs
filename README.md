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


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/subscription-renewal`.

- Controller: `app/Http/Controllers/Labs/SubscriptionRenewalDemoController.php`
- View: `resources/views/subscription-renewal/index.blade.php`
- CSS: `resources/css/features/subscription-renewal.css`
- JavaScript: `resources/js/features/subscription-renewal.js`
- Config: `config/subscription-renewal.php`
- ENV prefix: `LAB_SUBSCRIPTION_RENEWAL_*`
- Database: `docs/subscription-renewal/database.md`
- Hướng dẫn triển khai: `docs/subscription-renewal/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/subscription-renewal/dunning-policy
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
