# API Versioning & Backward Compatibility

> **Curriculum:** `api-versioning` · **Phase:** `V2 adapter` · **Branch:** `feat/api-versioning/v2-adapter`

README này chỉ mô tả bài toán **API Versioning & Backward Compatibility**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Thay response shape trực tiếp làm mobile/client cũ hỏng.

## Invariant

> Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.

## Pattern/mechanism

**Adapter, DTO, Facade**

## Điều hướng

- Phase trước: `feat/api-versioning/response-contract`.
- Phase tiếp theo: `feat/api-versioning/deprecation-policy`.

## Tài liệu

- Full feature guide: [`docs/api-versioning/README.md`](docs/api-versioning/README.md).
- Changelog: [`docs/api-versioning/CHANGELOG.md`](docs/api-versioning/CHANGELOG.md).

## Diff

```bash
git diff feat/api-versioning/response-contract..feat/api-versioning/v2-adapter -- app tests database
```

## Test

```bash
php artisan test --filter=ApiVersioning
```
