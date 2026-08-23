# Hướng dẫn triển khai — Event-driven reservation

## Structure

- `app/Labs/Level4/EventDrivenReservationLab.php`: executable domain scenario.
- `config/lab-event-driven-reservation.php`: feature config.
- `tests/Feature/Levels/Level4/EventDrivenReservationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/event-driven-reservation.blade.php`, `resources/css/features/event-driven-reservation.css`, `resources/js/features/event-driven-reservation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_EVENT_DRIVEN_RESERVATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=EventDrivenReservationLabTest
npm run dev
php artisan serve
```

## Review checklist

- [ ] Business invariant được viết rõ.
- [ ] Config/secret không leak ra browser.
- [ ] Database constraint/index khớp access pattern nếu có DB.
- [ ] Retry/queue có bounded attempts và idempotency khi cần.
- [ ] UI evidence phân biệt warning/failure/success.
- [ ] Test chứng minh safe path, không chỉ constructor/syntax.
