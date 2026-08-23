# Sinh mã đơn hàng an toàn

> Priority: **P0** · Patterns/Mechanisms: **Sequence, Database Lock, Formatting Strategy**

## 1. Bài toán thực tế

COUNT(*) + 1 hoặc max(id)+1 tạo duplicate dưới concurrency.

## 2. Invariant phải bảo vệ

> Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.

## 3. Failure/code smell ban đầu

Dùng số lượng row hiện tại để sinh số đơn tiếp theo.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `count-baseline` | Count baseline |
| 2 | `sequence-row` | Sequence row |
| 3 | `atomic-allocation` | Atomic allocation |
| 4 | `format-strategy` | Format strategy |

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

## 8. Vì sao chọn Sequence, Database Lock, Formatting Strategy?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/order-number/count-baseline
git diff feat/order-number/count-baseline..feat/order-number/sequence-row -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/order-number`
- Blade: `resources/views/order-number/index.blade.php`
- CSS: `resources/css/features/order-number.css`
- JavaScript: `resources/js/features/order-number.js`
- Config: `config/order-number.php`
- ENV prefix: `LAB_ORDER_NUMBER_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
