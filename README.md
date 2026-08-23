# Quản lý Session & Thiết bị đăng nhập

> **Curriculum:** `session-device` · **Phase:** `Security rotation` · **Branch:** `feat/session-device/security-rotation`

README này chỉ mô tả bài toán **Quản lý Session & Thiết bị đăng nhập**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

User muốn xem thiết bị, logout một thiết bị hoặc revoke tất cả session khác.

## Invariant

> Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.

## Pattern/mechanism

**Repository, Policy, Revocation**

## Điều hướng

- Phase trước: `feat/session-device/targeted-revoke`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/session-device/README.md`](docs/session-device/README.md).
- Changelog: [`docs/session-device/CHANGELOG.md`](docs/session-device/CHANGELOG.md).
- Database: [`docs/session-device/database.md`](docs/session-device/database.md)

## Diff

```bash
git diff feat/session-device/targeted-revoke..feat/session-device/security-rotation -- app tests database
```

## Test

```bash
php artisan test --filter=SessionDevice
```

## Ví dụ domain ở final phase

- `SessionRevocationPolicy`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/SessionDevice/SessionRevocationPolicyTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/session-device`.

- Controller: `app/Http/Controllers/Labs/SessionDeviceDemoController.php`
- View: `resources/views/session-device/index.blade.php`
- CSS: `resources/css/features/session-device.css`
- JavaScript: `resources/js/features/session-device.js`
- Config: `config/session-device.php`
- ENV prefix: `LAB_SESSION_DEVICE_*`
- Database: `docs/session-device/database.md`
- Hướng dẫn triển khai: `docs/session-device/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/session-device/security-rotation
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
