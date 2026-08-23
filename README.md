# Money & Rounding an toàn

> **Curriculum:** `money-value-object` · **Phase:** `Money Value Object` · **Branch:** `feat/money-value-object/money-value-object`

README này chỉ mô tả bài toán **Money & Rounding an toàn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Float, rounding và currency mismatch tạo sai số tiền khó phát hiện.

## Invariant

> Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.

## Pattern/mechanism

**Value Object, Strategy, Policy**

## Điều hướng

- Phase trước: `feat/money-value-object/float-baseline`.
- Phase tiếp theo: `feat/money-value-object/rounding-policy`.

## Tài liệu

- Full feature guide: [`docs/money-value-object/README.md`](docs/money-value-object/README.md).
- Changelog: [`docs/money-value-object/CHANGELOG.md`](docs/money-value-object/CHANGELOG.md).

## Diff

```bash
git diff feat/money-value-object/float-baseline..feat/money-value-object/money-value-object -- app tests database
```

## Test

```bash
php artisan test --filter=MoneyValueObject
```


## Chạy branch hiện tại

```bash
git checkout feat/money-value-object/money-value-object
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
