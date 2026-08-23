# Autosave Form Draft & Optimistic Concurrency

> Priority: **P1** · Patterns/Mechanisms: **Optimistic Lock, Version, Merge Policy**

## 1. Bài toán thực tế

Hai tab autosave cùng form có thể ghi đè dữ liệu mới bằng payload cũ.

## 2. Invariant phải bảo vệ

> Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.

## 3. Failure/code smell ban đầu

UPDATE theo id mà không kiểm tra version.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `autosave-baseline` | Autosave baseline |
| 2 | `version-column` | Version column |
| 3 | `optimistic-lock` | Optimistic lock |
| 4 | `conflict-policy` | Conflict policy |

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

## 8. Vì sao chọn Optimistic Lock, Version, Merge Policy?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/form-draft/autosave-baseline
git diff feat/form-draft/autosave-baseline..feat/form-draft/version-column -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/form-draft`
- Blade: `resources/views/form-draft/index.blade.php`
- CSS: `resources/css/features/form-draft.css`
- JavaScript: `resources/js/features/form-draft.js`
- Config: `config/form-draft.php`
- ENV prefix: `LAB_FORM_DRAFT_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
