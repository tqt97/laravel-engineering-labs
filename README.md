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


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/money-value-object`.

- Controller: `app/Http/Controllers/Labs/MoneyValueObjectDemoController.php`
- View: `resources/views/money-value-object/index.blade.php`
- CSS: `resources/css/features/money-value-object.css`
- JavaScript: `resources/js/features/money-value-object.js`
- Config: `config/money-value-object.php`
- ENV prefix: `LAB_MONEY_VALUE_OBJECT_*`
- Database: `docs/money-value-object/database.md`
- Hướng dẫn triển khai: `docs/money-value-object/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/money-value-object/currency-invariant
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/money-value-object`
- Docs: `docs/money-value-object/README.md`
- Implementation: `docs/money-value-object/implementation-guide.md`
- Database: `docs/money-value-object/database.md`
- Deployment: `docs/money-value-object/deployment-guide.md`
- Review: `docs/money-value-object/review-checklist.md`
