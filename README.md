# Zero-downtime Database Migration

> **Curriculum:** `zero-downtime-migration` · **Phase:** `Online backfill` · **Branch:** `feat/zero-downtime-migration/backfill`

README này chỉ mô tả bài toán **Zero-downtime Database Migration**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Rename/drop column trực tiếp có thể làm old code và new code chạy đồng thời bị lỗi.

## Invariant

> Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.

## Pattern/mechanism

**Expand-Contract, Backfill, Compatibility Layer**

## Điều hướng

- Phase trước: `feat/zero-downtime-migration/expand-schema`.
- Phase tiếp theo: `feat/zero-downtime-migration/contract-schema`.

## Tài liệu

- Full feature guide: [`docs/zero-downtime-migration/README.md`](docs/zero-downtime-migration/README.md).
- Changelog: [`docs/zero-downtime-migration/CHANGELOG.md`](docs/zero-downtime-migration/CHANGELOG.md).

## Diff

```bash
git diff feat/zero-downtime-migration/expand-schema..feat/zero-downtime-migration/backfill -- app tests database
```

## Test

```bash
php artisan test --filter=ZeroDowntimeMigration
```
