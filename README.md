# Sinh mã đơn hàng an toàn

> **Curriculum:** `order-number` · **Phase:** `Atomic allocation` · **Branch:** `feat/order-number/atomic-allocation`

README này chỉ mô tả bài toán **Sinh mã đơn hàng an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

COUNT(*) + 1 hoặc max(id)+1 tạo duplicate dưới concurrency.

## Invariant

> Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.

## Pattern/mechanism

**Sequence, Database Lock, Formatting Strategy**

## Điều hướng

- Phase trước: `feat/order-number/sequence-row`.
- Phase tiếp theo: `feat/order-number/format-strategy`.

## Tài liệu

- Full feature guide: [`docs/order-number/README.md`](docs/order-number/README.md).
- Changelog: [`docs/order-number/CHANGELOG.md`](docs/order-number/CHANGELOG.md).

## Diff

```bash
git diff feat/order-number/sequence-row..feat/order-number/atomic-allocation -- app tests database
```

## Test

```bash
php artisan test --filter=OrderNumber
```
