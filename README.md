# Sinh mã đơn hàng an toàn

> **Curriculum:** `order-number` · **Phase:** `Sequence row` · **Branch:** `feat/order-number/sequence-row`

README này chỉ mô tả bài toán **Sinh mã đơn hàng an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

COUNT(*) + 1 hoặc max(id)+1 tạo duplicate dưới concurrency.

## Invariant

> Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.

## Pattern/mechanism

**Sequence, Database Lock, Formatting Strategy**

## Điều hướng

- Phase trước: `feat/order-number/count-baseline`.
- Phase tiếp theo: `feat/order-number/atomic-allocation`.

## Tài liệu

- Full feature guide: [`docs/order-number/README.md`](docs/order-number/README.md).
- Changelog: [`docs/order-number/CHANGELOG.md`](docs/order-number/CHANGELOG.md).

## Diff

```bash
git diff feat/order-number/count-baseline..feat/order-number/sequence-row -- app tests database
```

## Test

```bash
php artisan test --filter=OrderNumber
```
