# Config rollout theo tenant

> Curriculum trung cấp · `feat/tenant-config-rollout/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Thay config cho tất cả tenant cùng lúc tăng blast radius.

## Invariant

**Một tenant luôn nhận cùng version trong rollout và có rollback path.**

## Mục tiêu phase

Thay config cho tất cả tenant cùng lúc tăng blast radius.

## Kiến thức chính

Versioned config, deterministic rollout.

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

Mở `http://localhost:8000/labs/intermediate/tenant-config-rollout`.

## Theo dõi evolution

- Branch hiện tại: `feat/tenant-config-rollout/invariant-safe`
- Branch trước: `feat/tenant-config-rollout/baseline`
- Branch sau: `feat/tenant-config-rollout/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/tenant-config-rollout/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/tenant-config-rollout/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/tenant-config-rollout`
- Docs: `docs/intermediate/tenant-config-rollout/README.md`
- Implementation: `docs/intermediate/tenant-config-rollout/implementation-guide.md`
- Database: `docs/intermediate/tenant-config-rollout/database.md`
- Deployment: `docs/intermediate/tenant-config-rollout/deployment-guide.md`
- Review: `docs/intermediate/tenant-config-rollout/review-checklist.md`
