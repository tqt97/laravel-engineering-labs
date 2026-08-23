# Notification preference inheritance

> Curriculum trung cấp · `feat/notification-preference/invariant-safe` · Phase **Invariant-safe**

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

- Branch hiện tại: `feat/notification-preference/invariant-safe`
- Branch trước: `feat/notification-preference/baseline`
- Branch sau: `feat/notification-preference/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/notification-preference/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/notification-preference/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/notification-preference`
- Docs: `docs/intermediate/notification-preference/README.md`
- Implementation: `docs/intermediate/notification-preference/implementation-guide.md`
- Database: `docs/intermediate/notification-preference/database.md`
- Deployment: `docs/intermediate/notification-preference/deployment-guide.md`
- Review: `docs/intermediate/notification-preference/review-checklist.md`
