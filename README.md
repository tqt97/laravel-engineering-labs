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
