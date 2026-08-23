# Outbound Webhook Delivery

> **Curriculum:** `outbound-webhook` · **Phase:** `Retry policy` · **Branch:** `feat/outbound-webhook/retry-policy`

README này chỉ mô tả bài toán **Outbound Webhook Delivery**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Gọi webhook client trong transaction làm request chậm và mất event khi endpoint lỗi.

## Invariant

> Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.

## Pattern/mechanism

**Outbox, Signature, Retry, Circuit Breaker**

## Điều hướng

- Phase trước: `feat/outbound-webhook/delivery-outbox`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/outbound-webhook/README.md`](docs/outbound-webhook/README.md).
- Changelog: [`docs/outbound-webhook/CHANGELOG.md`](docs/outbound-webhook/CHANGELOG.md).
- Database: [`docs/outbound-webhook/database.md`](docs/outbound-webhook/database.md)

## Diff

```bash
git diff feat/outbound-webhook/delivery-outbox..feat/outbound-webhook/retry-policy -- app tests database
```

## Test

```bash
php artisan test --filter=OutboundWebhook
```

## Ví dụ domain ở final phase

- `WebhookDeliveryPolicy`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/OutboundWebhook/WebhookDeliveryPolicyTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/outbound-webhook`.

- Controller: `app/Http/Controllers/Labs/OutboundWebhookDemoController.php`
- View: `resources/views/outbound-webhook/index.blade.php`
- CSS: `resources/css/features/outbound-webhook.css`
- JavaScript: `resources/js/features/outbound-webhook.js`
- Config: `config/outbound-webhook.php`
- ENV prefix: `LAB_OUTBOUND_WEBHOOK_*`
- Database: `docs/outbound-webhook/database.md`
- Hướng dẫn triển khai: `docs/outbound-webhook/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/outbound-webhook/retry-policy
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/outbound-webhook`
- Docs: `docs/outbound-webhook/README.md`
- Implementation: `docs/outbound-webhook/implementation-guide.md`
- Database: `docs/outbound-webhook/database.md`
- Deployment: `docs/outbound-webhook/deployment-guide.md`
- Review: `docs/outbound-webhook/review-checklist.md`
