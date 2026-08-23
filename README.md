# Notification Digest & Batching

> **Curriculum:** `notification-digest` · **Phase:** `Idempotent batch` · **Branch:** `feat/notification-digest/idempotent-batch`

README này chỉ mô tả bài toán **Notification Digest & Batching**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Gửi từng email cho mọi event gây spam; digest phải gom đúng window và không gửi trùng.

## Invariant

> Một item thuộc tối đa một digest delivery cho cùng policy/window.

## Pattern/mechanism

**Collector, Strategy, Scheduler, Idempotency**

## Điều hướng

- Phase trước: `feat/notification-digest/window-policy`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/notification-digest/README.md`](docs/notification-digest/README.md).
- Changelog: [`docs/notification-digest/CHANGELOG.md`](docs/notification-digest/CHANGELOG.md).
- Database: [`docs/notification-digest/database.md`](docs/notification-digest/database.md)

## Diff

```bash
git diff feat/notification-digest/window-policy..feat/notification-digest/idempotent-batch -- app tests database
```

## Test

```bash
php artisan test --filter=NotificationDigest
```

## Ví dụ domain ở final phase

- `DigestWindow`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/NotificationDigest/DigestWindowTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/notification-digest`.

- Controller: `app/Http/Controllers/Labs/NotificationDigestDemoController.php`
- View: `resources/views/notification-digest/index.blade.php`
- CSS: `resources/css/features/notification-digest.css`
- JavaScript: `resources/js/features/notification-digest.js`
- Config: `config/notification-digest.php`
- ENV prefix: `LAB_NOTIFICATION_DIGEST_*`
- Database: `docs/notification-digest/database.md`
- Hướng dẫn triển khai: `docs/notification-digest/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/notification-digest/idempotent-batch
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
