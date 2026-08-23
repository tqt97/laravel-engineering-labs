# Zero-downtime Database Migration

> **Curriculum:** `zero-downtime-migration` · **Phase:** `Expand schema` · **Branch:** `feat/zero-downtime-migration/expand-schema`

README này chỉ mô tả bài toán **Zero-downtime Database Migration**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Rename/drop column trực tiếp có thể làm old code và new code chạy đồng thời bị lỗi.

## Invariant

> Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.

## Pattern/mechanism

**Expand-Contract, Backfill, Compatibility Layer**

## Điều hướng

- Phase trước: `feat/zero-downtime-migration/blocking-change`.
- Phase tiếp theo: `feat/zero-downtime-migration/backfill`.

## Tài liệu

- Full feature guide: [`docs/zero-downtime-migration/README.md`](docs/zero-downtime-migration/README.md).
- Changelog: [`docs/zero-downtime-migration/CHANGELOG.md`](docs/zero-downtime-migration/CHANGELOG.md).

## Diff

```bash
git diff feat/zero-downtime-migration/blocking-change..feat/zero-downtime-migration/expand-schema -- app tests database
```

## Test

```bash
php artisan test --filter=ZeroDowntimeMigration
```


## Chạy branch hiện tại

```bash
git checkout feat/zero-downtime-migration/expand-schema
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
