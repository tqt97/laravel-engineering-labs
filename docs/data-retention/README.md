# Data Retention & Purge

> Priority: **P1** · Patterns/Mechanisms: **Policy, State, Batch Job**

## 1. Bài toán thực tế

Giữ dữ liệu mãi gây compliance/storage cost; hard delete ngay làm mất audit hoặc recovery window.

## 2. Invariant phải bảo vệ

> Chỉ record vượt retention window và không có legal hold mới được purge.

## 3. Failure/code smell ban đầu

Cron delete where created_at < X không có policy/evidence.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `hard-delete-baseline` | Hard delete baseline |
| 2 | `retention-policy` | Retention policy |
| 3 | `legal-hold` | Legal hold |
| 4 | `audited-purge` | Audited purge |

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

## 8. Vì sao chọn Policy, State, Batch Job?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/data-retention/hard-delete-baseline
git diff feat/data-retention/hard-delete-baseline..feat/data-retention/retention-policy -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/data-retention`
- Blade: `resources/views/data-retention/index.blade.php`
- CSS: `resources/css/features/data-retention.css`
- JavaScript: `resources/js/features/data-retention.js`
- Config: `config/data-retention.php`
- ENV prefix: `LAB_DATA_RETENTION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
