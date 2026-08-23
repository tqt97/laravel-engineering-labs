# Zero-downtime Database Migration

> **Curriculum:** `zero-downtime-migration` · **Phase:** `Contract schema` · **Branch:** `feat/zero-downtime-migration/contract-schema`

README này chỉ mô tả bài toán **Zero-downtime Database Migration**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Rename/drop column trực tiếp có thể làm old code và new code chạy đồng thời bị lỗi.

## Invariant

> Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.

## Pattern/mechanism

**Expand-Contract, Backfill, Compatibility Layer**

## Điều hướng

- Phase trước: `feat/zero-downtime-migration/backfill`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/zero-downtime-migration/README.md`](docs/zero-downtime-migration/README.md).
- Changelog: [`docs/zero-downtime-migration/CHANGELOG.md`](docs/zero-downtime-migration/CHANGELOG.md).
- Database: [`docs/zero-downtime-migration/database.md`](docs/zero-downtime-migration/database.md)

## Diff

```bash
git diff feat/zero-downtime-migration/backfill..feat/zero-downtime-migration/contract-schema -- app tests database
```

## Test

```bash
php artisan test --filter=ZeroDowntimeMigration
```

## Ví dụ domain ở final phase

- `CompatibleCustomerName`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/ZeroDowntimeMigration/CompatibleCustomerNameTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/zero-downtime-migration`.

- Controller: `app/Http/Controllers/Labs/ZeroDowntimeMigrationDemoController.php`
- View: `resources/views/zero-downtime-migration/index.blade.php`
- CSS: `resources/css/features/zero-downtime-migration.css`
- JavaScript: `resources/js/features/zero-downtime-migration.js`
- Config: `config/zero-downtime-migration.php`
- ENV prefix: `LAB_ZERO_DOWNTIME_MIGRATION_*`
- Database: `docs/zero-downtime-migration/database.md`
- Hướng dẫn triển khai: `docs/zero-downtime-migration/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/zero-downtime-migration/contract-schema
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/zero-downtime-migration`
- Docs: `docs/zero-downtime-migration/README.md`
- Implementation: `docs/zero-downtime-migration/implementation-guide.md`
- Database: `docs/zero-downtime-migration/database.md`
- Deployment: `docs/zero-downtime-migration/deployment-guide.md`
- Review: `docs/zero-downtime-migration/review-checklist.md`
