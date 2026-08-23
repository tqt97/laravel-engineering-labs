# Notification preference inheritance

> Curriculum trung cấp · `feat/notification-preference/baseline` · Phase **Baseline**

## Bài toán

Org/team/user override nhau làm routing khó đoán.

## Invariant

**Precedence phải deterministic và explicit disable không bị override ngược.**

## Mục tiêu phase

Org/team/user override nhau làm routing khó đoán.

## Kiến thức chính

Configuration precedence, specification.

## Chạy UI

Sau khi cài dependency và migrate:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/notification-preference`.

## Theo dõi evolution

- Branch hiện tại: `feat/notification-preference/baseline`
- Branch trước: `main shared portal base`
- Branch sau: `feat/notification-preference/invariant-safe`

Đọc tài liệu đầy đủ tại `docs/intermediate/notification-preference/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
