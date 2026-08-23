# Low-stock Alert chống spam

> Priority: **P1** · Patterns/Mechanisms: **Observer, Debounce, Idempotency**

## 1. Bài toán thực tế

Mỗi lần stock thay đổi dưới threshold đều gửi alert làm spam hàng loạt.

## 2. Invariant phải bảo vệ

> Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.

## 3. Failure/code smell ban đầu

if stock < threshold then notify ở mọi update.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `inline-baseline` | Inline baseline |
| 2 | `threshold-event` | Threshold event |
| 3 | `debounce-state` | Debounce state |
| 4 | `recovery-reset` | Recovery reset |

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

## 8. Vì sao chọn Observer, Debounce, Idempotency?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/stock-alert/inline-baseline
git diff feat/stock-alert/inline-baseline..feat/stock-alert/threshold-event -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/stock-alert`
- Blade: `resources/views/stock-alert/index.blade.php`
- CSS: `resources/css/features/stock-alert.css`
- JavaScript: `resources/js/features/stock-alert.js`
- Config: `config/stock-alert.php`
- ENV prefix: `LAB_STOCK_ALERT_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
