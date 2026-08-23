# Money & Rounding an toàn

> **Curriculum:** `money-value-object` · **Phase:** `Currency invariant` · **Branch:** `feat/money-value-object/currency-invariant`

README này chỉ mô tả bài toán **Money & Rounding an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Float, rounding và currency mismatch tạo sai số tiền khó phát hiện.

## Invariant

> Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.

## Pattern/mechanism

**Value Object, Strategy, Policy**

## Điều hướng

- Phase trước: `feat/money-value-object/rounding-policy`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/money-value-object/README.md`](docs/money-value-object/README.md).
- Changelog: [`docs/money-value-object/CHANGELOG.md`](docs/money-value-object/CHANGELOG.md).
- Database: [`docs/money-value-object/database.md`](docs/money-value-object/database.md)

## Diff

```bash
git diff feat/money-value-object/rounding-policy..feat/money-value-object/currency-invariant -- app tests database
```

## Test

```bash
php artisan test --filter=MoneyValueObject
```

## Ví dụ domain ở final phase

- `Money`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/MoneyValueObject/MoneyTest.php`.
