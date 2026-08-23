# Money & Rounding an toàn

> **Curriculum:** `money-value-object` · **Phase:** `Rounding Policy` · **Branch:** `feat/money-value-object/rounding-policy`

README này chỉ mô tả bài toán **Money & Rounding an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Float, rounding và currency mismatch tạo sai số tiền khó phát hiện.

## Invariant

> Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.

## Pattern/mechanism

**Value Object, Strategy, Policy**

## Điều hướng

- Phase trước: `feat/money-value-object/money-value-object`.
- Phase tiếp theo: `feat/money-value-object/currency-invariant`.

## Tài liệu

- Full feature guide: [`docs/money-value-object/README.md`](docs/money-value-object/README.md).
- Changelog: [`docs/money-value-object/CHANGELOG.md`](docs/money-value-object/CHANGELOG.md).

## Diff

```bash
git diff feat/money-value-object/money-value-object..feat/money-value-object/rounding-policy -- app tests database
```

## Test

```bash
php artisan test --filter=MoneyValueObject
```
