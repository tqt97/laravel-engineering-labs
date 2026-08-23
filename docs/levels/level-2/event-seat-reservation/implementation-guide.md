# Hướng dẫn triển khai — Event seat reservation

## Structure

- `app/Labs/Level2/EventSeatReservationLab.php`: executable domain scenario.
- `config/lab-event-seat-reservation.php`: feature config.
- `tests/Feature/Levels/Level2/EventSeatReservationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/event-seat-reservation.blade.php`, `resources/css/features/event-seat-reservation.css`, `resources/js/features/event-seat-reservation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_EVENT_SEAT_RESERVATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=EventSeatReservationLabTest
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
