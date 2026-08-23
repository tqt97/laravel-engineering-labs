# Hướng dẫn triển khai — Scheduler Coordination

## Scope

- Branch: `feat/scheduler-coordination/single-node-baseline`
- Phase: `single-node-baseline`
- Laravel `^13.8`, PHP `^8.3`.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## Cấu trúc đọc code

`config/` → `routes/` → `app/` → `database/` → `resources/` → `tests/` → docs.

## Config/ENV

Prefix `LAB_SCHEDULER_COORDINATION_*`. Secret provider thật chỉ nằm server-side.

## Database/fixtures

Nếu migration tồn tại, dùng `php artisan migrate:fresh --seed`; factory/seeder chỉ bootstrap workshop, không thay constraint/invariant.

## Production checklist

- Server validation + authorization.
- Unique/FK/check/index ở database khi phù hợp.
- Timeout + failure classification cho external IO.
- Queue consumer giả định at-least-once; side effect phải idempotent khi cần.
- Không log secret/PII.
- Money dùng integer minor unit khi phù hợp.
