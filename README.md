# Đổi email tài khoản an toàn

> Curriculum trung cấp · `feat/email-change/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Đổi email trực tiếp có thể chiếm tài khoản hoặc va chạm unique email.

## Invariant

**Email hiện tại chỉ thay sau khi email mới được verify và vẫn unique.**

## Mục tiêu phase

Đổi email trực tiếp có thể chiếm tài khoản hoặc va chạm unique email.

## Kiến thức chính

State, token lifecycle, uniqueness.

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

Mở `http://localhost:8000/labs/intermediate/email-change`.

## Theo dõi evolution

- Branch hiện tại: `feat/email-change/invariant-safe`
- Branch trước: `feat/email-change/baseline`
- Branch sau: `feat/email-change/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/email-change/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/email-change/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/email-change`
- Docs: `docs/intermediate/email-change/README.md`
- Implementation: `docs/intermediate/email-change/implementation-guide.md`
- Database: `docs/intermediate/email-change/database.md`
- Deployment: `docs/intermediate/email-change/deployment-guide.md`
- Review: `docs/intermediate/email-change/review-checklist.md`
