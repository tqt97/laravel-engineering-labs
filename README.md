# Low-stock Alert chống spam

> **Curriculum:** `stock-alert` · **Phase:** `Recovery reset` · **Branch:** `feat/stock-alert/recovery-reset`

README này chỉ mô tả bài toán **Low-stock Alert chống spam**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Mỗi lần stock thay đổi dưới threshold đều gửi alert làm spam hàng loạt.

## Invariant

> Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.

## Pattern/mechanism

**Observer, Debounce, Idempotency**

## Điều hướng

- Phase trước: `feat/stock-alert/debounce-state`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/stock-alert/README.md`](docs/stock-alert/README.md).
- Changelog: [`docs/stock-alert/CHANGELOG.md`](docs/stock-alert/CHANGELOG.md).
- Database: [`docs/stock-alert/database.md`](docs/stock-alert/database.md)

## Diff

```bash
git diff feat/stock-alert/debounce-state..feat/stock-alert/recovery-reset -- app tests database
```

## Test

```bash
php artisan test --filter=StockAlert
```

## Ví dụ domain ở final phase

- `LowStockState`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/StockAlert/LowStockStateTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/stock-alert`.

- Controller: `app/Http/Controllers/Labs/StockAlertDemoController.php`
- View: `resources/views/stock-alert/index.blade.php`
- CSS: `resources/css/features/stock-alert.css`
- JavaScript: `resources/js/features/stock-alert.js`
- Config: `config/stock-alert.php`
- ENV prefix: `LAB_STOCK_ALERT_*`
- Database: `docs/stock-alert/database.md`
- Hướng dẫn triển khai: `docs/stock-alert/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/stock-alert/recovery-reset
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/stock-alert`
- Docs: `docs/stock-alert/README.md`
- Implementation: `docs/stock-alert/implementation-guide.md`
- Database: `docs/stock-alert/database.md`
- Deployment: `docs/stock-alert/deployment-guide.md`
- Review: `docs/stock-alert/review-checklist.md`
