# README — Booking / Concurrency

> **Curriculum:** `booking` · **Phase hiện tại:** `contention-observability` · **Branch:** `feat/booking/contention-observability`

README này thuộc riêng bài toán hiện tại. README tổng quan toàn repository chỉ nằm ở branch `main`.

## Điều hướng Git của phase hiện tại

- Phase trước: `feat/booking/optimistic-constraint`.
- Đây là phase cuối hiện tại của curriculum.

```bash
git diff feat/booking/optimistic-constraint..feat/booking/contention-observability -- app tests database
```

---
> README độc lập của curriculum. Checkout branch cuối: `feat/booking/contention-observability`.

## Cách học bằng Git

```bash
git checkout feat/booking/contention-observability
```

Xem `diff-guide.md`, `phases/` và `diffs/` để theo evolution. README này được đặt ngay trong feature để người học không cần quay về root README.

---

## Tài liệu thiết kế đầy đủ

# Booking & Concurrency — Tài liệu training đầy đủ

## 1. Mục tiêu

Từ đặt chỗ đơn giản đến bảo vệ invariant khi nhiều request cạnh tranh cùng tài nguyên.

Đây không phải ví dụ nhằm “nhét pattern vào code”. Curriculum luôn đi theo chuỗi:

```text
Business requirement
    ↓
Naive implementation
    ↓
Pressure / failure
    ↓
Invariant cần bảo vệ
    ↓
Design decision
    ↓
Pattern / mechanism
    ↓
Trade-off
    ↓
Evidence để vận hành production
```

**Pattern trọng tâm:** State, Specification, Strategy  
**System architecture:** Transaction, pessimistic lock, optimistic concurrency, database constraint

## 2. Invariant và câu hỏi kiến trúc

Trước khi chọn pattern, trainer phải buộc người học trả lời:

- State nào là nguồn sự thật?
- Side effect nào có thể chạy lặp?
- Failure xảy ra trước/sau commit thì state còn hợp lệ không?
- Boundary nào cần atomic, boundary nào chỉ eventual consistency?
- Rule nào phải được database bảo vệ thay vì `if` trong PHP?
- Retry unit là request, command, record hay external side effect?
- Evidence nào giúp chứng minh hệ thống đã làm đúng?

## 3. Flow tổng thể

```mermaid
flowchart LR
    A[Business request] --> B[Application service]
    B --> C[Domain policy / pattern]
    C --> D[Infrastructure boundary]
    D --> E[Database / Queue / External API]
    E --> F[Result / Evidence]
```

Flow domain rút gọn:

```text
Request A & Request B --> BookingService --> DB Transaction --> Resource Row Lock --> Reservation
```

## 4. UML lớp

```mermaid
classDiagram
    class ApplicationService
    class DomainPolicy
    class InfrastructurePort
    class InfrastructureAdapter
    ApplicationService --> DomainPolicy
    ApplicationService --> InfrastructurePort
    InfrastructurePort <|.. InfrastructureAdapter
```

Các class quan trọng của case:

```text
- BookingService
- BookingRequest
- BookingStatus
- AvailabilitySpecification
- LockedBookingService
- OptimisticBookingService
- BookingConflict
```

## 5. Sequence diagram

```mermaid
sequenceDiagram
    actor U as Caller
    participant A as Application
    participant D as Domain/Policy
    participant I as Infrastructure
    participant S as State Store
    U->>A: Command / Request
    A->>D: Validate invariant / select behavior
    D-->>A: Decision
    A->>I: Execute side effect
    I-->>A: Result / failure evidence
    A->>S: Persist resulting state
    A-->>U: Stable result
```

## 6. State model

```text
PENDING --> CONFIRMED --> CHECKED_IN --> COMPLETED; PENDING --> CANCELLED; CONFIRMED --> CANCELLED
```

State transition phải được xem như business rule có test, không phải chuỗi string rải rác trong controller/service.

## 7. Các mốc tiến hóa

1. **`baseline`** — Đọc available rồi ghi là đủ ở single request nhưng sai khi concurrency.
2. **`transaction`** — Transaction gom read/write nhưng chưa tự ngăn lost update.
3. **`pessimistic-lock`** — lockForUpdate bảo vệ tài nguyên nóng trong transaction ngắn.
4. **`optimistic-constraint`** — Version/constraint đưa correctness xuống DB thay vì chỉ application check.
5. **`contention-observability`** — Production cần biết lock wait, conflict và retry thay vì chỉ thấy 409.

Branches:

```text
feat/booking/baseline
feat/booking/transaction
feat/booking/pessimistic-lock
feat/booking/optimistic-constraint
feat/booking/contention-observability
```

Mỗi branch được tạo từ branch ngay trước đó. Vì vậy:

```bash
git diff feat/booking/baseline..feat/booking/transaction
```

sẽ thể hiện đúng pressure dẫn tới quyết định kiến trúc tiếp theo.

## 8. Decision table

| Tình huống | Cách giải quyết ưu tiên | Vì sao |
|---|---|---|
| Ít contention | Optimistic concurrency | Không giữ lock khi đa số không xung đột. |
| Tài nguyên nóng | Pessimistic lock | Serialize cạnh tranh trên row cụ thể. |
| Invariant biểu diễn được ở DB | Constraint/unique index | DB là tuyến phòng thủ cuối. |
| Workflow dài | Không giữ transaction lâu | Tách reservation/expiry. |

## 9. Pattern được dùng như thế nào

### Pattern là phương tiện, không phải mục tiêu

Một abstraction chỉ được giữ lại nếu nó làm một trong các việc sau:

1. Bảo vệ invariant.
2. Cô lập axis of change.
3. Làm failure boundary rõ hơn.
4. Làm side effect/retry/idempotency dễ reasoning hơn.
5. Tạo seam đủ giá trị cho testing hoặc module boundary.

Nếu abstraction chỉ đổi `Model::find()` thành `$repository->find()` nhưng không tạo boundary có ý nghĩa thì đó là ceremony.

## 10. Failure model

Trainer cần walkthrough ít nhất các tình huống:

- Request chạy hai lần.
- Process chết sau external side effect nhưng trước khi persist local state.
- Hai worker xử lý cùng logical work.
- External dependency timeout/429/5xx.
- Database transaction rollback.
- Message/event đến lặp hoặc lệch thứ tự nếu case có async processing.
- State trong DB hợp lệ nhưng derived/cache/read model chưa cập nhật.

Không tuyên bố “exactly once” nếu boundary external không cung cấp cơ chế idempotency tương ứng.

## 11. Testing strategy

Mỗi phase phải có test gần invariant nhất:

```text
Unit
 ├── policy / state transition
 ├── strategy selection
 └── pure calculation

Integration
 ├── database constraint
 ├── transaction / lock
 ├── queue dispatch
 └── adapter contract

Failure tests
 ├── retry
 ├── duplicate
 ├── timeout
 └── partial state
```

Test không chỉ xác nhận happy path. Một curriculum architecture mà không có test cho failure path chỉ mới mô tả ý tưởng.

## 12. Trade-off và khi KHÔNG dùng

- Không tạo interface chỉ vì “best practice”.
- Không đưa Queue vào nếu caller thực sự cần synchronous result.
- Không dùng lock diện rộng khi atomic update/constraint giải quyết được tốt hơn.
- Không retry permanent error.
- Không cache dữ liệu chưa có invalidation/staleness contract.
- Không tách microservice chỉ vì codebase lớn; xem ownership, scaling và deployment pressure trước.

## 13. Cách thuyết trình

Mỗi mốc nên trình bày theo 7 câu hỏi:

1. Requirement mới là gì?
2. Code hiện tại sai hoặc khó ở đâu?
3. Invariant/failure nào xuất hiện?
4. Vì sao solution đơn giản cũ không đủ?
5. Pattern/mechanism mới chịu trách nhiệm gì?
6. Nó mang lại lợi ích gì và thêm complexity gì?
7. Test/evidence nào chứng minh quyết định đúng?

## 14. Bài tập cho người học

- Checkout branch trước khi refactor và tự đề xuất solution.
- Viết failure test trước khi xem branch tiếp theo.
- So sánh `git diff` rồi giải thích từng class mới có responsibility gì.
- Đưa ra một solution đơn giản hơn và nói khi nào solution đó đủ tốt.
- Thêm một requirement mới mà không phá invariant hiện có.

## 15. Tiêu chí hoàn thành

Người học không cần nhớ tên pattern. Người học phải có khả năng nhìn requirement/failure và nói được:

> “Axis of change nằm ở đâu, state owner là ai, invariant nào phải được bảo vệ, failure boundary ở đâu, và abstraction nào là nhỏ nhất nhưng đủ để giải quyết nó.”

## 16. Verification trên branch cuối

```bash
git checkout feat/booking/contention-observability
find app/Labs tests/Unit/Labs -name '*.php' -print0 | xargs -0 -n1 php -l
composer install
php artisan test
./vendor/bin/pint --test
```

Nếu môi trường không có `vendor/`, chỉ được đánh dấu runtime test là **BLOCKED**, không được ghi PASS.

## Database của curriculum

- Thiết kế persistence: [`docs/booking/database.md`](docs/booking/database.md).
- Branch cuối có migration minh họa trong `database/migrations/`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/booking`.

- Controller: `app/Http/Controllers/Labs/BookingDemoController.php`
- View: `resources/views/booking/index.blade.php`
- CSS: `resources/css/features/booking.css`
- JavaScript: `resources/js/features/booking.js`
- Config: `config/booking.php`
- ENV prefix: `LAB_BOOKING_*`
- Database: `docs/booking/database.md`
- Hướng dẫn triển khai: `docs/booking/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/booking/contention-observability
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/booking`
- Docs: `docs/booking/README.md`
- Implementation: `docs/booking/implementation-guide.md`
- Database: `docs/booking/database.md`
- Deployment: `docs/booking/deployment-guide.md`
- Review: `docs/booking/review-checklist.md`
