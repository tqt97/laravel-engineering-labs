# Hướng dẫn triển khai — Media Entitlement

## 1. Đọc trước khi chạy

- Bài toán: Nội dung premium chỉ phát cho user đủ quyền.
- Invariant: Authorization kiểm tra entitlement server-side và expiry.
- Cơ chế final: policy + entitlement snapshot/cache.

## 2. Cấu trúc

```text
app/Labs/Domains/Media/MediaEntitlementLab.php
config/lab-media-entitlement.php
resources/views/labs/intermediate/features/media-entitlement.blade.php
resources/css/features/media-entitlement.css
resources/js/features/media-entitlement.js
tests/Feature/Domains/Media/MediaEntitlementLabTest.php
docs/domains/media/media-entitlement/
```

## 3. Config/ENV

```dotenv
LAB_MEDIA_ENTITLEMENT_ENABLED=true
LAB_MEDIA_ENTITLEMENT_MODE=safe
```

## 4. Chạy

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## 5. Test và review

```bash
php artisan test --filter=MediaEntitlementLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
