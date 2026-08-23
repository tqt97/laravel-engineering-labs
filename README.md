# Low-stock Alert chống spam

> **Curriculum:** `stock-alert` · **Phase:** `Threshold event` · **Branch:** `feat/stock-alert/threshold-event`

README này chỉ mô tả bài toán **Low-stock Alert chống spam**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Mỗi lần stock thay đổi dưới threshold đều gửi alert làm spam hàng loạt.

## Invariant

> Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.

## Pattern/mechanism

**Observer, Debounce, Idempotency**

## Điều hướng

- Phase trước: `feat/stock-alert/inline-baseline`.
- Phase tiếp theo: `feat/stock-alert/debounce-state`.

## Tài liệu

- Full feature guide: [`docs/stock-alert/README.md`](docs/stock-alert/README.md).
- Changelog: [`docs/stock-alert/CHANGELOG.md`](docs/stock-alert/CHANGELOG.md).

## Diff

```bash
git diff feat/stock-alert/inline-baseline..feat/stock-alert/threshold-event -- app tests database
```

## Test

```bash
php artisan test --filter=StockAlert
```


## Chạy branch hiện tại

```bash
git checkout feat/stock-alert/threshold-event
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
