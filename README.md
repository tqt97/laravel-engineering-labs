# Webhook Ingestion an toàn

> **Curriculum:** `webhook-ingestion` · **Phase:** `Async processing` · **Branch:** `feat/webhook-ingestion/async-processing`

README này chỉ mô tả bài toán **Webhook Ingestion an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Webhook có thể duplicate, forged, out-of-order và provider retry bất kỳ lúc nào.

## Invariant

> Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.

## Pattern/mechanism

**Adapter, Inbox, Idempotency, Queue**

## Điều hướng

- Phase trước: `feat/webhook-ingestion/idempotent-inbox`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/webhook-ingestion/README.md`](docs/webhook-ingestion/README.md).
- Changelog: [`docs/webhook-ingestion/CHANGELOG.md`](docs/webhook-ingestion/CHANGELOG.md).
- Database: [`docs/webhook-ingestion/database.md`](docs/webhook-ingestion/database.md)

## Diff

```bash
git diff feat/webhook-ingestion/idempotent-inbox..feat/webhook-ingestion/async-processing -- app tests database
```

## Test

```bash
php artisan test --filter=WebhookIngestion
```

## Ví dụ domain ở final phase

- `WebhookSignature`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/WebhookIngestion/WebhookSignatureTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/webhook-ingestion`.

- Controller: `app/Http/Controllers/Labs/WebhookIngestionDemoController.php`
- View: `resources/views/webhook-ingestion/index.blade.php`
- CSS: `resources/css/features/webhook-ingestion.css`
- JavaScript: `resources/js/features/webhook-ingestion.js`
- Config: `config/webhook-ingestion.php`
- ENV prefix: `LAB_WEBHOOK_INGESTION_*`
- Database: `docs/webhook-ingestion/database.md`
- Hướng dẫn triển khai: `docs/webhook-ingestion/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/webhook-ingestion/async-processing
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/webhook-ingestion`
- Docs: `docs/webhook-ingestion/README.md`
- Implementation: `docs/webhook-ingestion/implementation-guide.md`
- Database: `docs/webhook-ingestion/database.md`
- Deployment: `docs/webhook-ingestion/deployment-guide.md`
- Review: `docs/webhook-ingestion/review-checklist.md`
