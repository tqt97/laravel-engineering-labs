# Anti-corruption layer — invariant-safe

> **Level 4** · branch `feat/anti-corruption-layer/invariant-safe`

## Bài toán

legacy/external model khác domain

## Trọng tâm

Adapter, Mapper, ACL

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/anti-corruption-layer/baseline`
- Next: `feat/anti-corruption-layer/final`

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

Mở `http://localhost:8000/labs/intermediate/anti-corruption-layer`.

## Tài liệu

- `docs/levels/level-4/anti-corruption-layer/README.md`
- `docs/levels/level-4/anti-corruption-layer/implementation-guide.md`
- `docs/levels/level-4/anti-corruption-layer/database.md`
- `docs/levels/level-4/anti-corruption-layer/deployment-guide.md`
- `docs/levels/level-4/anti-corruption-layer/review-checklist.md`

## Diff

```bash
git diff feat/anti-corruption-layer/baseline..feat/anti-corruption-layer/invariant-safe -- app config database tests resources
git diff feat/anti-corruption-layer/invariant-safe..feat/anti-corruption-layer/final -- app config database tests resources docs
```
