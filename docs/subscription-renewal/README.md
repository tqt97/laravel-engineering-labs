# Subscription Renewal & Dunning

> Priority: **P2** · Patterns/Mechanisms: **State, Strategy, Idempotency, Scheduler**

## 1. Bài toán thực tế

Recurring billing có retry, card fail, grace period và duplicate scheduler execution.

## 2. Invariant phải bảo vệ

> Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.

## 3. Failure/code smell ban đầu

Cron charge tất cả subscription mỗi ngày.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `cron-baseline` | Cron baseline |
| 2 | `renewal-state` | Renewal state |
| 3 | `idempotent-charge` | Idempotent charge |
| 4 | `dunning-policy` | Dunning policy |

## 5. Flow học

```mermaid
flowchart LR
    A[Baseline] --> B[Explicit abstraction]
    B --> C[Invariant / failure handling]
    C --> D[Production boundary]
```

## 6. UML

```mermaid
classDiagram
    class ApplicationService {
      +execute(context) Result
    }
    class DomainPolicy {
      <<interface>>
      +evaluate(context) Decision
    }
    class PersistenceBoundary {
      +save(state)
    }
    ApplicationService --> DomainPolicy
    ApplicationService --> PersistenceBoundary
```

## 7. Runtime sequence

```mermaid
sequenceDiagram
    participant C as Caller
    participant A as Application
    participant P as Policy/Pattern
    participant S as Storage/IO
    C->>A: command/request
    A->>P: evaluate invariant
    P-->>A: decision
    A->>S: bounded side effect
    S-->>A: evidence/result
    A-->>C: canonical result
```

## 8. Vì sao chọn State, Strategy, Idempotency, Scheduler?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/subscription-renewal/cron-baseline
git diff feat/subscription-renewal/cron-baseline..feat/subscription-renewal/renewal-state -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/subscription-renewal`
- Blade: `resources/views/subscription-renewal/index.blade.php`
- CSS: `resources/css/features/subscription-renewal.css`
- JavaScript: `resources/js/features/subscription-renewal.js`
- Config: `config/subscription-renewal.php`
- ENV prefix: `LAB_SUBSCRIPTION_RENEWAL_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
