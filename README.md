# Outbound Webhook Delivery

> **Curriculum:** `outbound-webhook` · **Phase:** `Delivery outbox` · **Branch:** `feat/outbound-webhook/delivery-outbox`

README này chỉ mô tả bài toán **Outbound Webhook Delivery**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Gọi webhook client trong transaction làm request chậm và mất event khi endpoint lỗi.

## Invariant

> Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.

## Pattern/mechanism

**Outbox, Signature, Retry, Circuit Breaker**

## Điều hướng

- Phase trước: `feat/outbound-webhook/signed-payload`.
- Phase tiếp theo: `feat/outbound-webhook/retry-policy`.

## Tài liệu

- Full feature guide: [`docs/outbound-webhook/README.md`](docs/outbound-webhook/README.md).
- Changelog: [`docs/outbound-webhook/CHANGELOG.md`](docs/outbound-webhook/CHANGELOG.md).

## Diff

```bash
git diff feat/outbound-webhook/signed-payload..feat/outbound-webhook/delivery-outbox -- app tests database
```

## Test

```bash
php artisan test --filter=OutboundWebhook
```
