# Soft Delete, Restore & Retention

> Priority: **P0** · Patterns/Mechanisms: **State, Policy, Database Constraint**

## 1. Bài toán thực tế

Soft delete tưởng đơn giản nhưng restore có thể đụng unique key và retention phải có lifecycle rõ.

## 2. Invariant phải bảo vệ

> Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.

## 3. Failure/code smell ban đầu

deleted_at được thêm nhưng uniqueness/restore/purge không được thiết kế.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `delete-baseline` | Delete baseline |
| 2 | `soft-delete-state` | Soft delete state |
| 3 | `restore-conflict` | Restore conflict policy |
| 4 | `retention-purge` | Retention purge |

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

## 8. Vì sao chọn State, Policy, Database Constraint?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/soft-delete-lifecycle/delete-baseline
git diff feat/soft-delete-lifecycle/delete-baseline..feat/soft-delete-lifecycle/soft-delete-state -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/soft-delete-lifecycle`
- Blade: `resources/views/soft-delete-lifecycle/index.blade.php`
- CSS: `resources/css/features/soft-delete-lifecycle.css`
- JavaScript: `resources/js/features/soft-delete-lifecycle.js`
- Config: `config/soft-delete-lifecycle.php`
- ENV prefix: `LAB_SOFT_DELETE_LIFECYCLE_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
