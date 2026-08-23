# Quản lý Session & Thiết bị đăng nhập

> **Curriculum:** `session-device` · **Phase:** `Session baseline` · **Branch:** `feat/session-device/session-baseline`

README này chỉ mô tả bài toán **Quản lý Session & Thiết bị đăng nhập**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

User muốn xem thiết bị, logout một thiết bị hoặc revoke tất cả session khác.

## Invariant

> Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.

## Pattern/mechanism

**Repository, Policy, Revocation**

## Điều hướng

- Đây là baseline.
- Phase tiếp theo: `feat/session-device/device-registry`.

## Tài liệu

- Full feature guide: [`docs/session-device/README.md`](docs/session-device/README.md).
- Changelog: [`docs/session-device/CHANGELOG.md`](docs/session-device/CHANGELOG.md).

## Diff

```bash
git diff feat/session-device/session-baseline..feat/session-device/device-registry -- app tests database
```

## Test

```bash
php artisan test --filter=SessionDevice
```
