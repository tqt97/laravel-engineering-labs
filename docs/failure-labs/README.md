# Executable Failure Labs

Tài liệu này mô tả bốn lab đầu tiên được tích hợp trực tiếp vào `main` để người học **tạo lỗi, quan sát evidence và chạy lại giải pháp** thay vì chỉ đọc code hoặc diagram.

## Vì sao có Lab Portal trên `main`?

Các branch `feat/*` vẫn giữ vai trò curriculum: mỗi branch thể hiện một bước tiến hóa nhỏ và rất phù hợp để `git diff`. Tuy nhiên, nếu muốn thuyết trình hoặc workshop, việc checkout liên tục làm mất nhịp học. Vì vậy `main` có thêm một lớp thứ hai: **Integrated Lab Portal**.

```text
Feature branches                 main
─────────────────────            ─────────────────────────
Lịch sử reasoning                Bản final đã chọn lọc
Naive → pressure → fix     →     Chạy scenario trực tiếp
Dùng để git diff                 Dùng để demo / workshop
Không cần coexist                Các module coexist có namespace
```

Không nên merge cơ học toàn bộ branch vào `main`. Thay vào đó, một implementation chỉ được đưa vào portal sau khi final branch đã ổn định và module có namespace/config/route/database riêng.

## Lab 1 — Concurrency

### Failure cần tái hiện

Stock còn `1`, nhiều request cùng đọc giá trị `1`, cùng quyết định rằng mình được phép reserve.

```text
Request A     read available=1 ─── delay ─── write 0
Request B     read available=1 ─── delay ─── write 0
Request C     read available=1 ─── delay ─── write 0

Business outcome: 3 request đều báo reserved
Database outcome: available = 0
=> invariant bị phá dù counter không âm.
```

UI bắn tám request bằng `Promise.all()`. `naive` mode cố tình tạo race window. `atomic` mode dùng một statement có điều kiện:

```sql
UPDATE lab_stock_items
SET available = available - 1,
    version = version + 1
WHERE sku = ?
  AND available > 0;
```

Evidence quan trọng là **số request báo reserved**, không chỉ số stock cuối.

> Lưu ý: PHP built-in server có thể serialize request. Để tái hiện concurrency thật, dùng PHP-FPM/Sail/Nginx hoặc test harness nhiều process.

## Lab 2 — Retry

Retry policy phân biệt:

- `429`, timeout, `5xx`: transient/retryable.
- `422`: permanent business/input failure, phải fail fast.

Scenario UI:

```text
429 → 429 → 200
503 → 503 → 200
Timeout → 200
422 → stop ngay attempt 1
```

Mỗi attempt trả evidence gồm HTTP status, retryability và retry-after.

## Lab 3 — Idempotency

UI gửi tám request có cùng idempotency key. Database dùng:

```sql
UNIQUE(idempotency_key)
```

Request thắng race tạo `response_id`. Các request sau replay đúng response đó. Nếu hai request cùng không nhìn thấy record rồi cùng insert, database unique constraint quyết định winner cuối cùng.

Invariant:

```text
N duplicate requests
→ 1 business side effect
→ 1 canonical response identity
```

Lab này cố ý không tuyên bố exactly-once với external side effect. Nếu side effect nằm ngoài transaction và provider không hỗ trợ idempotency key thì vẫn tồn tại crash window.

## Lab 4 — External API / Circuit Breaker

Provider simulator trả `503`. Sau ba transient failures, circuit chuyển `OPEN` trong 10 giây.

```text
CLOSED
  │ failure
  │ failure
  │ failure
  ▼
OPEN
  │
  ├── request mới → short circuit
  │                  không gọi provider
  ▼
after timeout → cho phép probe ở phiên bản tiếp theo
```

Bản lab đầu tiên tập trung chứng minh OPEN/short-circuit. Half-open probe và rolling failure window là bước nâng cấp tiếp theo.

## Chạy lab

Sau khi cài dependency:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Mở:

```text
http://localhost:8000/labs/failure
```

Nếu cần tái hiện concurrency, ưu tiên Sail/PHP-FPM thay cho single-process dev server.

## File chính

```text
app/Labs/FailureLab/
├── ConcurrencyLab.php
├── RetryLab.php
├── IdempotencyLab.php
├── CircuitBreakerLab.php
├── SimulatedProvider.php
├── ProviderScenario.php
└── Evidence.php

app/Http/Controllers/Labs/FailureLabController.php
resources/views/labs/failure/index.blade.php
resources/css/app.css
resources/js/app.js
database/migrations/*_create_failure_lab_tables.php
```

## Quy tắc evidence

UI không chỉ hiển thị `success`/`failed`. Mỗi lab phải trả evidence đủ để trả lời:

1. Request nào chạy?
2. State trước là gì?
3. Cơ chế nào quyết định kết quả?
4. Database/provider trả gì?
5. Invariant giữ hay bị phá?
6. Có retry/replay/short-circuit không?

Đây là tiêu chí bắt buộc khi thêm failure lab mới.
