# Soft Delete, Restore & Retention

> **Curriculum:** `soft-delete-lifecycle` · **Phase:** `Restore conflict policy` · **Branch:** `feat/soft-delete-lifecycle/restore-conflict`

README này chỉ mô tả bài toán **Soft Delete, Restore & Retention**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Soft delete tưởng đơn giản nhưng restore có thể đụng unique key và retention phải có lifecycle rõ.

## Invariant

> Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.

## Pattern/mechanism

**State, Policy, Database Constraint**

## Điều hướng

- Phase trước: `feat/soft-delete-lifecycle/soft-delete-state`.
- Phase tiếp theo: `feat/soft-delete-lifecycle/retention-purge`.

## Tài liệu

- Full feature guide: [`docs/soft-delete-lifecycle/README.md`](docs/soft-delete-lifecycle/README.md).
- Changelog: [`docs/soft-delete-lifecycle/CHANGELOG.md`](docs/soft-delete-lifecycle/CHANGELOG.md).

## Diff

```bash
git diff feat/soft-delete-lifecycle/soft-delete-state..feat/soft-delete-lifecycle/restore-conflict -- app tests database
```

## Test

```bash
php artisan test --filter=SoftDeleteLifecycle
```


## Chạy branch hiện tại

```bash
git checkout feat/soft-delete-lifecycle/restore-conflict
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
