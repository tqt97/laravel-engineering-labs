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
