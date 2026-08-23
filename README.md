# README — Payment Processing

> **Curriculum:** `payment` · **Phase hiện tại:** `reconciliation` · **Branch:** `feat/payment/reconciliation`

README này thuộc riêng bài toán hiện tại. README tổng quan toàn repository chỉ nằm ở branch `main`.

## Điều hướng Git của phase hiện tại

- Phase trước: `feat/payment/idempotent-webhook`.
- Đây là phase cuối hiện tại của curriculum.

```bash
git diff feat/payment/idempotent-webhook..feat/payment/reconciliation -- app tests database
```

---
> README độc lập của curriculum. Checkout branch cuối: `feat/payment/reconciliation`.

## Cách học bằng Git

```bash
git checkout feat/payment/reconciliation
```

Xem `diff-guide.md`, `phases/` và `diffs/` để theo evolution. README này được đặt ngay trong feature để người học không cần quay về root README.

---

## Tài liệu thiết kế đầy đủ

# Payment Processing — Tài liệu training đầy đủ

## 1. Mục tiêu

Từ một cổng thanh toán duy nhất đến kiến trúc payment có state machine, webhook idempotent và reconciliation.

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

**Pattern trọng tâm:** Strategy, Factory, Adapter, State  
**System architecture:** Idempotency, webhook, reconciliation, eventual consistency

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
Checkout --> PaymentService --> PaymentGatewayFactory --> PaymentGateway --> Provider API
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
- PaymentService
- PaymentGateway
- VNPayGateway
- MoMoGateway
- PaymentGatewayFactory
- PaymentStateMachine
- PaymentWebhookHandler
- PaymentReconciler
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
CREATED --> PENDING --> AUTHORIZED --> CAPTURED --> REFUNDED; PENDING --> FAILED
```

State transition phải được xem như business rule có test, không phải chuỗi string rải rác trong controller/service.

## 7. Các mốc tiến hóa

1. **`vnpay-baseline`** — Một provider duy nhất chưa cần pattern.
2. **`gateway-strategy`** — Nhiều gateway tạo behavior variation; Strategy cô lập từng provider.
3. **`state-machine`** — Payment có lifecycle và invariant; State Machine ngăn transition sai.
4. **`idempotent-webhook`** — Webhook có thể duplicate/out-of-order; idempotency bảo vệ side effect.
5. **`reconciliation`** — Provider và local state có thể lệch; reconciliation phát hiện và sửa sai lệch.

Branches:

```text
feat/payment/vnpay-baseline
feat/payment/gateway-strategy
feat/payment/state-machine
feat/payment/idempotent-webhook
feat/payment/reconciliation
```

Mỗi branch được tạo từ branch ngay trước đó. Vì vậy:

```bash
git diff feat/payment/vnpay-baseline..feat/payment/gateway-strategy
```

sẽ thể hiện đúng pressure dẫn tới quyết định kiến trúc tiếp theo.

## 8. Decision table

| Tình huống | Cách giải quyết ưu tiên | Vì sao |
|---|---|---|
| 1 gateway cố định | Service trực tiếp | Đơn giản nhất; chưa có variation. |
| Nhiều gateway | Strategy + Factory | Tách behavior và selection. |
| Callback bất đồng bộ | Idempotent webhook | Chịu duplicate/retry. |
| State local lệch provider | Reconciliation | Không giả định webhook luôn đến đúng. |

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
git checkout feat/payment/reconciliation
find app/Labs tests/Unit/Labs -name '*.php' -print0 | xargs -0 -n1 php -l
composer install
php artisan test
./vendor/bin/pint --test
```

Nếu môi trường không có `vendor/`, chỉ được đánh dấu runtime test là **BLOCKED**, không được ghi PASS.

## Database của curriculum

- Thiết kế persistence: [`docs/payment/database.md`](docs/payment/database.md).
- Branch cuối có migration minh họa trong `database/migrations/`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/payment`.

- Controller: `app/Http/Controllers/Labs/PaymentDemoController.php`
- View: `resources/views/payment/index.blade.php`
- CSS: `resources/css/features/payment.css`
- JavaScript: `resources/js/features/payment.js`
- Config: `config/payment.php`
- ENV prefix: `LAB_PAYMENT_*`
- Database: `docs/payment/database.md`
- Hướng dẫn triển khai: `docs/payment/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/payment/reconciliation
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/payment`
- Docs: `docs/payment/README.md`
- Implementation: `docs/payment/implementation-guide.md`
- Database: `docs/payment/database.md`
- Deployment: `docs/payment/deployment-guide.md`
- Review: `docs/payment/review-checklist.md`
