# Order cancellation window — invariant-safe

> **Level 2** · branch `feat/order-cancellation-window/invariant-safe`

## Bài toán

chỉ hủy trong N phút/trạng thái

## Trọng tâm

State, Specification, policy

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/order-cancellation-window/baseline`
- Next: `feat/order-cancellation-window/final`

## Chạy

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/order-cancellation-window`.

## Tài liệu

- `docs/levels/level-2/order-cancellation-window/README.md`
- `docs/levels/level-2/order-cancellation-window/implementation-guide.md`
- `docs/levels/level-2/order-cancellation-window/database.md`
- `docs/levels/level-2/order-cancellation-window/deployment-guide.md`
- `docs/levels/level-2/order-cancellation-window/review-checklist.md`

## Diff

```bash
git diff feat/order-cancellation-window/baseline..feat/order-cancellation-window/invariant-safe -- app config database tests resources
git diff feat/order-cancellation-window/invariant-safe..feat/order-cancellation-window/final -- app config database tests resources docs
```
