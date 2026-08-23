# Notification Digest & Batching

> **Curriculum:** `notification-digest` · **Phase:** `Window policy` · **Branch:** `feat/notification-digest/window-policy`

README này chỉ mô tả bài toán **Notification Digest & Batching**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Gửi từng email cho mọi event gây spam; digest phải gom đúng window và không gửi trùng.

## Invariant

> Một item thuộc tối đa một digest delivery cho cùng policy/window.

## Pattern/mechanism

**Collector, Strategy, Scheduler, Idempotency**

## Điều hướng

- Phase trước: `feat/notification-digest/digest-collector`.
- Phase tiếp theo: `feat/notification-digest/idempotent-batch`.

## Tài liệu

- Full feature guide: [`docs/notification-digest/README.md`](docs/notification-digest/README.md).
- Changelog: [`docs/notification-digest/CHANGELOG.md`](docs/notification-digest/CHANGELOG.md).

## Diff

```bash
git diff feat/notification-digest/digest-collector..feat/notification-digest/window-policy -- app tests database
```

## Test

```bash
php artisan test --filter=NotificationDigest
```


## Chạy branch hiện tại

```bash
git checkout feat/notification-digest/window-policy
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/notification-digest`
- Docs: `docs/notification-digest/README.md`
- Implementation: `docs/notification-digest/implementation-guide.md`
- Database: `docs/notification-digest/database.md`
- Deployment: `docs/notification-digest/deployment-guide.md`
- Review: `docs/notification-digest/review-checklist.md`
