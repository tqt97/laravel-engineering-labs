# Webhook Ingestion an toàn

> **Curriculum:** `webhook-ingestion` · **Phase:** `Signature verification` · **Branch:** `feat/webhook-ingestion/signature-verification`

README này chỉ mô tả bài toán **Webhook Ingestion an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Webhook có thể duplicate, forged, out-of-order và provider retry bất kỳ lúc nào.

## Invariant

> Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.

## Pattern/mechanism

**Adapter, Inbox, Idempotency, Queue**

## Điều hướng

- Phase trước: `feat/webhook-ingestion/endpoint-baseline`.
- Phase tiếp theo: `feat/webhook-ingestion/idempotent-inbox`.

## Tài liệu

- Full feature guide: [`docs/webhook-ingestion/README.md`](docs/webhook-ingestion/README.md).
- Changelog: [`docs/webhook-ingestion/CHANGELOG.md`](docs/webhook-ingestion/CHANGELOG.md).

## Diff

```bash
git diff feat/webhook-ingestion/endpoint-baseline..feat/webhook-ingestion/signature-verification -- app tests database
```

## Test

```bash
php artisan test --filter=WebhookIngestion
```
