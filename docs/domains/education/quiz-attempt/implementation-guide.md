# Hướng dẫn triển khai — Quiz Attempt State

## 1. Đọc trước khi chạy

- Bài toán: Quiz có giới hạn attempt và thời gian.
- Invariant: Attempt có start/end immutable và không submit hai lần.
- Cơ chế final: attempt state machine + deadline.

## 2. Cấu trúc

```text
app/Labs/Domains/Education/QuizAttemptLab.php
config/lab-quiz-attempt.php
resources/views/labs/intermediate/features/quiz-attempt.blade.php
resources/css/features/quiz-attempt.css
resources/js/features/quiz-attempt.js
tests/Feature/Domains/Education/QuizAttemptLabTest.php
docs/domains/education/quiz-attempt/
```

## 3. Config/ENV

```dotenv
LAB_QUIZ_ATTEMPT_ENABLED=true
LAB_QUIZ_ATTEMPT_MODE=safe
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
php artisan test --filter=QuizAttemptLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
