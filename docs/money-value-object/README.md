# Money & Rounding an toàn

> Priority: **P0** · Patterns/Mechanisms: **Value Object, Strategy, Policy**

## 1. Bài toán thực tế

Float, rounding và currency mismatch tạo sai số tiền khó phát hiện.

## 2. Invariant phải bảo vệ

> Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.

## 3. Failure/code smell ban đầu

Dùng float, round rải rác và implicit currency.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `float-baseline` | Float baseline |
| 2 | `money-value-object` | Money Value Object |
| 3 | `rounding-policy` | Rounding Policy |
| 4 | `currency-invariant` | Currency invariant |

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

## 8. Vì sao chọn Value Object, Strategy, Policy?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/money-value-object/float-baseline
git diff feat/money-value-object/float-baseline..feat/money-value-object/money-value-object -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/money-value-object`
- Blade: `resources/views/money-value-object/index.blade.php`
- CSS: `resources/css/features/money-value-object.css`
- JavaScript: `resources/js/features/money-value-object.js`
- Config: `config/money-value-object.php`
- ENV prefix: `LAB_MONEY_VALUE_OBJECT_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
