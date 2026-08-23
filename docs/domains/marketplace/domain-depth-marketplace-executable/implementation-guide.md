# Implementation Guide

## 1. Checkout branch

```bash
git checkout feat/domain-depth/marketplace-executable
```

## 2. Runtime

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## 3. Queue mode

Lab chạy processor đồng bộ để evidence deterministic. Để mô phỏng production, dispatch `PublishMarketplaceOutboxJob` vào Redis queue và chạy worker/Horizon. Giữ `retry_after > timeout` và consumer idempotent.

## 4. Failure walkthrough

- `timeout_after_commit`: quan sát aggregate/outbox đã tồn tại; retry command không insert lần hai.
- `duplicate_event`: consumer lần hai trả `duplicate`.
- `provider_timeout`: attempt chuyển `unknown`, sau đó reconciler xác nhận external truth.
- `projection_gap`: projection không advance khi version bị hổng.

## 5. Production adaptation

Thay fake provider bằng adapter thật, giữ nguyên canonical result/idempotency contract. Không nhét SDK response trực tiếp vào domain model.
