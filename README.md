# Soft Delete, Restore & Retention

> **Curriculum:** `soft-delete-lifecycle` · **Phase:** `Retention purge` · **Branch:** `feat/soft-delete-lifecycle/retention-purge`

README này chỉ mô tả bài toán **Soft Delete, Restore & Retention**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Soft delete tưởng đơn giản nhưng restore có thể đụng unique key và retention phải có lifecycle rõ.

## Invariant

> Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.

## Pattern/mechanism

**State, Policy, Database Constraint**

## Điều hướng

- Phase trước: `feat/soft-delete-lifecycle/restore-conflict`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/soft-delete-lifecycle/README.md`](docs/soft-delete-lifecycle/README.md).
- Changelog: [`docs/soft-delete-lifecycle/CHANGELOG.md`](docs/soft-delete-lifecycle/CHANGELOG.md).
- Database: [`docs/soft-delete-lifecycle/database.md`](docs/soft-delete-lifecycle/database.md)

## Diff

```bash
git diff feat/soft-delete-lifecycle/restore-conflict..feat/soft-delete-lifecycle/retention-purge -- app tests database
```

## Test

```bash
php artisan test --filter=SoftDeleteLifecycle
```

## Ví dụ domain ở final phase

- `RestorePolicy`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/SoftDeleteLifecycle/RestorePolicyTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/soft-delete-lifecycle`.

- Controller: `app/Http/Controllers/Labs/SoftDeleteLifecycleDemoController.php`
- View: `resources/views/soft-delete-lifecycle/index.blade.php`
- CSS: `resources/css/features/soft-delete-lifecycle.css`
- JavaScript: `resources/js/features/soft-delete-lifecycle.js`
- Config: `config/soft-delete-lifecycle.php`
- ENV prefix: `LAB_SOFT_DELETE_LIFECYCLE_*`
- Database: `docs/soft-delete-lifecycle/database.md`
- Hướng dẫn triển khai: `docs/soft-delete-lifecycle/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/soft-delete-lifecycle/retention-purge
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/soft-delete-lifecycle`
- Docs: `docs/soft-delete-lifecycle/README.md`
- Implementation: `docs/soft-delete-lifecycle/implementation-guide.md`
- Database: `docs/soft-delete-lifecycle/database.md`
- Deployment: `docs/soft-delete-lifecycle/deployment-guide.md`
- Review: `docs/soft-delete-lifecycle/review-checklist.md`
