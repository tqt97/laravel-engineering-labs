# Sinh mã đơn hàng an toàn

> **Curriculum:** `order-number` · **Phase:** `Format strategy` · **Branch:** `feat/order-number/format-strategy`

README này chỉ mô tả bài toán **Sinh mã đơn hàng an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

COUNT(*) + 1 hoặc max(id)+1 tạo duplicate dưới concurrency.

## Invariant

> Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.

## Pattern/mechanism

**Sequence, Database Lock, Formatting Strategy**

## Điều hướng

- Phase trước: `feat/order-number/atomic-allocation`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/order-number/README.md`](docs/order-number/README.md).
- Changelog: [`docs/order-number/CHANGELOG.md`](docs/order-number/CHANGELOG.md).
- Database: [`docs/order-number/database.md`](docs/order-number/database.md)

## Diff

```bash
git diff feat/order-number/atomic-allocation..feat/order-number/format-strategy -- app tests database
```

## Test

```bash
php artisan test --filter=OrderNumber
```

## Ví dụ domain ở final phase

- `OrderNumberFormatter`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/OrderNumber/OrderNumberFormatterTest.php`.
