# Pagination ổn định cho dữ liệu lớn

> Priority: **P0** · Patterns/Mechanisms: **Query Object, Cursor Pagination, Stable Ordering**

## 1. Bài toán thực tế

OFFSET lớn chậm và dữ liệu thay đổi làm duplicate/missing item giữa các page.

## 2. Invariant phải bảo vệ

> Pagination phải có ordering deterministic; cursor không được dựa trên cột không ổn định.

## 3. Failure/code smell ban đầu

OFFSET sâu, orderBy không unique, page drift khi insert mới.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `offset-baseline` | Offset baseline |
| 2 | `cursor-pagination` | Cursor pagination |
| 3 | `stable-order` | Stable ordering |
| 4 | `index-aware-query` | Index-aware query |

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

## 8. Vì sao chọn Query Object, Cursor Pagination, Stable Ordering?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/pagination/offset-baseline
git diff feat/pagination/offset-baseline..feat/pagination/cursor-pagination -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/pagination`
- Blade: `resources/views/pagination/index.blade.php`
- CSS: `resources/css/features/pagination.css`
- JavaScript: `resources/js/features/pagination.js`
- Config: `config/pagination.php`
- ENV prefix: `LAB_PAGINATION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
