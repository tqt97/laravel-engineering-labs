# Hướng dẫn chạy — Notification preference inheritance

## Yêu cầu

- PHP 8.3+
- Composer
- Node.js/npm
- Laravel 13.x
- SQLite cho demo local; PostgreSQL khuyến nghị khi học lock/constraint/concurrency.

## Cài đặt

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/notification-preference`.

## Reset scenario

Nhấn **Reset** trên UI. Shared runner gọi `POST /labs/intermediate/notification-preference/reset`.

## Chạy bằng HTTP

```bash
curl -X POST http://localhost:8000/labs/intermediate/notification-preference/run \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -d '{}'
```

Trong browser cần CSRF token; curl production nên đi qua API route/auth phù hợp thay vì tắt CSRF.

## Đọc code

1. `app/Labs/Intermediate/NotificationPreferenceLab.php` — domain scenario.
2. `app/Labs/Contracts/ExecutableLab.php` — contract merge-safe.
3. `app/Labs/Support/LabRegistry.php` — convention-based discovery.
4. `app/Http/Controllers/Labs/IntermediateLabController.php` — transport boundary.
5. `resources/views/labs/intermediate/show.blade.php` — shared view.
6. `resources/js/app.js` — generic evidence runner.
7. `docs/intermediate/notification-preference/database.md` — persistence/invariant notes.

## Production checklist

- Không log secret/token/plain credential.
- Mọi write quan trọng phải có business key/idempotency/version phù hợp.
- Queue consumer giả định at-least-once.
- Timeout phải ngắn hơn worker timeout; retry phải bounded.
- DB index phải bám theo query/constraint thật, không tạo index theo cảm tính.
- Metrics/evidence phải có correlation id/business key để trace.


## Database fixture & seed data

Final branch có fixture layer chuẩn Laravel để tái lập demo/test:

```bash
php artisan migrate:fresh --seed
```

- Models: `app/Models/TrainingFixtures/`
- Factories: `database/factories/TrainingFixtures/`
- Seeders: `database/seeders/TrainingFixtures/`
- Root seeder: `database/seeders/DatabaseSeeder.php`

Factory/seeder chỉ phục vụ fixture và scenario bootstrap; invariant vẫn phải được bảo vệ ở domain/database constraint, không được suy ra correctness từ seed data.
