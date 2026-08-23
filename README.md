# Quản lý Session & Thiết bị đăng nhập

> **Curriculum:** `session-device` · **Phase:** `Targeted revoke` · **Branch:** `feat/session-device/targeted-revoke`

README này chỉ mô tả bài toán **Quản lý Session & Thiết bị đăng nhập**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

User muốn xem thiết bị, logout một thiết bị hoặc revoke tất cả session khác.

## Invariant

> Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.

## Pattern/mechanism

**Repository, Policy, Revocation**

## Điều hướng

- Phase trước: `feat/session-device/device-registry`.
- Phase tiếp theo: `feat/session-device/security-rotation`.

## Tài liệu

- Full feature guide: [`docs/session-device/README.md`](docs/session-device/README.md).
- Changelog: [`docs/session-device/CHANGELOG.md`](docs/session-device/CHANGELOG.md).

## Diff

```bash
git diff feat/session-device/device-registry..feat/session-device/targeted-revoke -- app tests database
```

## Test

```bash
php artisan test --filter=SessionDevice
```


## Chạy branch hiện tại

```bash
git checkout feat/session-device/targeted-revoke
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/session-device`
- Docs: `docs/session-device/README.md`
- Implementation: `docs/session-device/implementation-guide.md`
- Database: `docs/session-device/database.md`
- Deployment: `docs/session-device/deployment-guide.md`
- Review: `docs/session-device/review-checklist.md`
