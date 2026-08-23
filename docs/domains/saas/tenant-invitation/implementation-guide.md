# Hướng dẫn triển khai — Tenant Invitation

## 1. Đọc trước khi chạy

- Bài toán: Mời user vào workspace bằng token.
- Invariant: Token single-use, có expiry và gắn tenant/email.
- Cơ chế final: hashed token + scoped invitation state.

## 2. Cấu trúc

```text
app/Labs/Domains/Saas/TenantInvitationLab.php
config/lab-tenant-invitation.php
resources/views/labs/intermediate/features/tenant-invitation.blade.php
resources/css/features/tenant-invitation.css
resources/js/features/tenant-invitation.js
tests/Feature/Domains/Saas/TenantInvitationLabTest.php
docs/domains/saas/tenant-invitation/
```

## 3. Config/ENV

```dotenv
LAB_TENANT_INVITATION_ENABLED=true
LAB_TENANT_INVITATION_MODE=safe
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
php artisan test --filter=TenantInvitationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
