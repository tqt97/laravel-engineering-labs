# Bulk Action có Partial Result

> Priority: **P1** · Patterns/Mechanisms: **Command, Chunking, Queue, Result Aggregation**

## 1. Bài toán thực tế

Chọn 10.000 record rồi xử lý trong một HTTP request gây timeout và khó retry.

## 2. Invariant phải bảo vệ

> Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.

## 3. Failure/code smell ban đầu

foreach 10.000 rows trong controller và một exception làm mất toàn bộ progress.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `loop-baseline` | Loop baseline |
| 2 | `batch-command` | Batch command |
| 3 | `chunked-jobs` | Chunked jobs |
| 4 | `partial-result` | Partial result |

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

## 8. Vì sao chọn Command, Chunking, Queue, Result Aggregation?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/bulk-action/loop-baseline
git diff feat/bulk-action/loop-baseline..feat/bulk-action/batch-command -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/bulk-action`
- Blade: `resources/views/bulk-action/index.blade.php`
- CSS: `resources/css/features/bulk-action.css`
- JavaScript: `resources/js/features/bulk-action.js`
- Config: `config/bulk-action.php`
- ENV prefix: `LAB_BULK_ACTION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
