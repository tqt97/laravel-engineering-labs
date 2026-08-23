# Hướng dẫn triển khai — Playback Progress

## 1. Đọc trước khi chạy

- Bài toán: Lưu vị trí xem trên nhiều thiết bị.
- Invariant: Progress không lùi do event cũ đến trễ.
- Cơ chế final: monotonic timestamp/version merge.

## 2. Cấu trúc

```text
app/Labs/Domains/Media/PlaybackProgressLab.php
config/lab-playback-progress.php
resources/views/labs/intermediate/features/playback-progress.blade.php
resources/css/features/playback-progress.css
resources/js/features/playback-progress.js
tests/Feature/Domains/Media/PlaybackProgressLabTest.php
docs/domains/media/playback-progress/
```

## 3. Config/ENV

```dotenv
LAB_PLAYBACK_PROGRESS_ENABLED=true
LAB_PLAYBACK_PROGRESS_MODE=safe
```

## 4. Chạy

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## 5. Test và review

```bash
php artisan test --filter=PlaybackProgressLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
