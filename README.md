# Circuit half-open — invariant-safe

> **Level 3** · branch `feat/circuit-half-open/invariant-safe`

## Bài toán

provider hồi phục

## Trọng tâm

probe policy, state machine

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/circuit-half-open/baseline`
- Next: `feat/circuit-half-open/final`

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

Mở `http://localhost:8000/labs/intermediate/circuit-half-open`.

## Tài liệu

- `docs/levels/level-3/circuit-half-open/README.md`
- `docs/levels/level-3/circuit-half-open/implementation-guide.md`
- `docs/levels/level-3/circuit-half-open/database.md`
- `docs/levels/level-3/circuit-half-open/deployment-guide.md`
- `docs/levels/level-3/circuit-half-open/review-checklist.md`

## Diff

```bash
git diff feat/circuit-half-open/baseline..feat/circuit-half-open/invariant-safe -- app config database tests resources
git diff feat/circuit-half-open/invariant-safe..feat/circuit-half-open/final -- app config database tests resources docs
```
