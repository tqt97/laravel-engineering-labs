# Low-stock Alert chống spam

> **Curriculum:** `stock-alert` · **Phase:** `Debounce state` · **Branch:** `feat/stock-alert/debounce-state`

README này chỉ mô tả bài toán **Low-stock Alert chống spam**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Mỗi lần stock thay đổi dưới threshold đều gửi alert làm spam hàng loạt.

## Invariant

> Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.

## Pattern/mechanism

**Observer, Debounce, Idempotency**

## Điều hướng

- Phase trước: `feat/stock-alert/threshold-event`.
- Phase tiếp theo: `feat/stock-alert/recovery-reset`.

## Tài liệu

- Full feature guide: [`docs/stock-alert/README.md`](docs/stock-alert/README.md).
- Changelog: [`docs/stock-alert/CHANGELOG.md`](docs/stock-alert/CHANGELOG.md).

## Diff

```bash
git diff feat/stock-alert/threshold-event..feat/stock-alert/debounce-state -- app tests database
```

## Test

```bash
php artisan test --filter=StockAlert
```
