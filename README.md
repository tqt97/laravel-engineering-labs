# API Versioning & Backward Compatibility

> **Curriculum:** `api-versioning` · **Phase:** `Response contract` · **Branch:** `feat/api-versioning/response-contract`

README này chỉ mô tả bài toán **API Versioning & Backward Compatibility**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Thay response shape trực tiếp làm mobile/client cũ hỏng.

## Invariant

> Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.

## Pattern/mechanism

**Adapter, DTO, Facade**

## Điều hướng

- Phase trước: `feat/api-versioning/v1-baseline`.
- Phase tiếp theo: `feat/api-versioning/v2-adapter`.

## Tài liệu

- Full feature guide: [`docs/api-versioning/README.md`](docs/api-versioning/README.md).
- Changelog: [`docs/api-versioning/CHANGELOG.md`](docs/api-versioning/CHANGELOG.md).

## Diff

```bash
git diff feat/api-versioning/v1-baseline..feat/api-versioning/response-contract -- app tests database
```

## Test

```bash
php artisan test --filter=ApiVersioning
```


## Chạy branch hiện tại

```bash
git checkout feat/api-versioning/response-contract
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/api-versioning`
- Docs: `docs/api-versioning/README.md`
- Implementation: `docs/api-versioning/implementation-guide.md`
- Database: `docs/api-versioning/database.md`
- Deployment: `docs/api-versioning/deployment-guide.md`
- Review: `docs/api-versioning/review-checklist.md`
