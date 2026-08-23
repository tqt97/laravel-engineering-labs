# CDN signed URL rotation — invariant-safe

> **Level 3** · branch `feat/cdn-signed-url-rotation/invariant-safe`

## Bài toán

key đổi nhưng link cũ còn hiệu lực

## Trọng tâm

key version/grace period

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/cdn-signed-url-rotation/baseline`
- Next: `feat/cdn-signed-url-rotation/final`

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

Mở `http://localhost:8000/labs/intermediate/cdn-signed-url-rotation`.

## Tài liệu

- `docs/levels/level-3/cdn-signed-url-rotation/README.md`
- `docs/levels/level-3/cdn-signed-url-rotation/implementation-guide.md`
- `docs/levels/level-3/cdn-signed-url-rotation/database.md`
- `docs/levels/level-3/cdn-signed-url-rotation/deployment-guide.md`
- `docs/levels/level-3/cdn-signed-url-rotation/review-checklist.md`

## Diff

```bash
git diff feat/cdn-signed-url-rotation/baseline..feat/cdn-signed-url-rotation/invariant-safe -- app config database tests resources
git diff feat/cdn-signed-url-rotation/invariant-safe..feat/cdn-signed-url-rotation/final -- app config database tests resources docs
```
