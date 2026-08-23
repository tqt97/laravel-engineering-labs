# Outbound Webhook Delivery

> Priority: **P2** · Patterns/Mechanisms: **Outbox, Signature, Retry, Circuit Breaker**

## 1. Bài toán thực tế

Gọi webhook client trong transaction làm request chậm và mất event khi endpoint lỗi.

## 2. Invariant phải bảo vệ

> Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.

## 3. Failure/code smell ban đầu

HTTP call trực tiếp sau save model.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `direct-call` | Direct call |
| 2 | `signed-payload` | Signed payload |
| 3 | `delivery-outbox` | Delivery outbox |
| 4 | `retry-policy` | Retry policy |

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

## 8. Vì sao chọn Outbox, Signature, Retry, Circuit Breaker?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/outbound-webhook/direct-call
git diff feat/outbound-webhook/direct-call..feat/outbound-webhook/signed-payload -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/outbound-webhook`
- Blade: `resources/views/outbound-webhook/index.blade.php`
- CSS: `resources/css/features/outbound-webhook.css`
- JavaScript: `resources/js/features/outbound-webhook.js`
- Config: `config/outbound-webhook.php`
- ENV prefix: `LAB_OUTBOUND_WEBHOOK_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
