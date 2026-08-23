# API Versioning & Backward Compatibility

> **Curriculum:** `api-versioning` · **Phase:** `Deprecation policy` · **Branch:** `feat/api-versioning/deprecation-policy`

README này chỉ mô tả bài toán **API Versioning & Backward Compatibility**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Thay response shape trực tiếp làm mobile/client cũ hỏng.

## Invariant

> Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.

## Pattern/mechanism

**Adapter, DTO, Facade**

## Điều hướng

- Phase trước: `feat/api-versioning/v2-adapter`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/api-versioning/README.md`](docs/api-versioning/README.md).
- Changelog: [`docs/api-versioning/CHANGELOG.md`](docs/api-versioning/CHANGELOG.md).
- Database: [`docs/api-versioning/database.md`](docs/api-versioning/database.md)

## Diff

```bash
git diff feat/api-versioning/v2-adapter..feat/api-versioning/deprecation-policy -- app tests database
```

## Test

```bash
php artisan test --filter=ApiVersioning
```

## Ví dụ domain ở final phase

- `UserResponseTransformer`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/ApiVersioning/UserResponseTransformerTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/api-versioning`.

- Controller: `app/Http/Controllers/Labs/ApiVersioningDemoController.php`
- View: `resources/views/api-versioning/index.blade.php`
- CSS: `resources/css/features/api-versioning.css`
- JavaScript: `resources/js/features/api-versioning.js`
- Config: `config/api-versioning.php`
- ENV prefix: `LAB_API_VERSIONING_*`
- Database: `docs/api-versioning/database.md`
- Hướng dẫn triển khai: `docs/api-versioning/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```
