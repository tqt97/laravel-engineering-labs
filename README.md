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


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/order-number`.

- Controller: `app/Http/Controllers/Labs/OrderNumberDemoController.php`
- View: `resources/views/order-number/index.blade.php`
- CSS: `resources/css/features/order-number.css`
- JavaScript: `resources/js/features/order-number.js`
- Config: `config/order-number.php`
- ENV prefix: `LAB_ORDER_NUMBER_*`
- Database: `docs/order-number/database.md`
- Hướng dẫn triển khai: `docs/order-number/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/order-number/format-strategy
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/order-number`
- Docs: `docs/order-number/README.md`
- Implementation: `docs/order-number/implementation-guide.md`
- Database: `docs/order-number/database.md`
- Deployment: `docs/order-number/deployment-guide.md`
- Review: `docs/order-number/review-checklist.md`
