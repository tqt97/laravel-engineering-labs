# Webhook Ingestion an toàn

> Priority: **P0** · Patterns/Mechanisms: **Adapter, Inbox, Idempotency, Queue**

## 1. Bài toán thực tế

Webhook có thể duplicate, forged, out-of-order và provider retry bất kỳ lúc nào.

## 2. Invariant phải bảo vệ

> Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.

## 3. Failure/code smell ban đầu

Controller parse payload rồi update DB trực tiếp.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `endpoint-baseline` | Endpoint baseline |
| 2 | `signature-verification` | Signature verification |
| 3 | `idempotent-inbox` | Idempotent inbox |
| 4 | `async-processing` | Async processing |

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

## 8. Vì sao chọn Adapter, Inbox, Idempotency, Queue?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/webhook-ingestion/endpoint-baseline
git diff feat/webhook-ingestion/endpoint-baseline..feat/webhook-ingestion/signature-verification -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/webhook-ingestion`
- Blade: `resources/views/webhook-ingestion/index.blade.php`
- CSS: `resources/css/features/webhook-ingestion.css`
- JavaScript: `resources/js/features/webhook-ingestion.js`
- Config: `config/webhook-ingestion.php`
- ENV prefix: `LAB_WEBHOOK_INGESTION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
