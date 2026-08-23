# Autosave Form Draft & Optimistic Concurrency

> **Curriculum:** `form-draft` · **Phase:** `Version column` · **Branch:** `feat/form-draft/version-column`

README này chỉ mô tả bài toán **Autosave Form Draft & Optimistic Concurrency**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Hai tab autosave cùng form có thể ghi đè dữ liệu mới bằng payload cũ.

## Invariant

> Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.

## Pattern/mechanism

**Optimistic Lock, Version, Merge Policy**

## Điều hướng

- Phase trước: `feat/form-draft/autosave-baseline`.
- Phase tiếp theo: `feat/form-draft/optimistic-lock`.

## Tài liệu

- Full feature guide: [`docs/form-draft/README.md`](docs/form-draft/README.md).
- Changelog: [`docs/form-draft/CHANGELOG.md`](docs/form-draft/CHANGELOG.md).

## Diff

```bash
git diff feat/form-draft/autosave-baseline..feat/form-draft/version-column -- app tests database
```

## Test

```bash
php artisan test --filter=FormDraft
```


## Chạy branch hiện tại

```bash
git checkout feat/form-draft/version-column
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/form-draft`
- Docs: `docs/form-draft/README.md`
- Implementation: `docs/form-draft/implementation-guide.md`
- Database: `docs/form-draft/database.md`
- Deployment: `docs/form-draft/deployment-guide.md`
- Review: `docs/form-draft/review-checklist.md`
