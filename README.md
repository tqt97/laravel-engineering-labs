# Sinh Slug duy nhất dưới concurrency

> **Curriculum:** `unique-slug` · **Phase:** `Deterministic suffix` · **Branch:** `feat/unique-slug/deterministic-suffix`

README này chỉ mô tả bài toán **Sinh Slug duy nhất dưới concurrency**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Check slug tồn tại rồi insert vẫn race khi hai request chạy cùng lúc.

## Invariant

> Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.

## Pattern/mechanism

**Database Constraint, Retry, Deterministic Policy**

## Điều hướng

- Phase trước: `feat/unique-slug/conflict-retry`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/unique-slug/README.md`](docs/unique-slug/README.md).
- Changelog: [`docs/unique-slug/CHANGELOG.md`](docs/unique-slug/CHANGELOG.md).
- Database: [`docs/unique-slug/database.md`](docs/unique-slug/database.md)

## Diff

```bash
git diff feat/unique-slug/conflict-retry..feat/unique-slug/deterministic-suffix -- app tests database
```

## Test

```bash
php artisan test --filter=UniqueSlug
```

## Ví dụ domain ở final phase

- `SlugCandidates`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/UniqueSlug/SlugCandidatesTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/unique-slug`.

- Controller: `app/Http/Controllers/Labs/UniqueSlugDemoController.php`
- View: `resources/views/unique-slug/index.blade.php`
- CSS: `resources/css/features/unique-slug.css`
- JavaScript: `resources/js/features/unique-slug.js`
- Config: `config/unique-slug.php`
- ENV prefix: `LAB_UNIQUE_SLUG_*`
- Database: `docs/unique-slug/database.md`
- Hướng dẫn triển khai: `docs/unique-slug/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/unique-slug/deterministic-suffix
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/unique-slug`
- Docs: `docs/unique-slug/README.md`
- Implementation: `docs/unique-slug/implementation-guide.md`
- Database: `docs/unique-slug/database.md`
- Deployment: `docs/unique-slug/deployment-guide.md`
- Review: `docs/unique-slug/review-checklist.md`
