# Multi-tenant Data Isolation

> Priority: **P1** · Patterns/Mechanisms: **Scope, Policy, Composite Constraint**

## 1. Bài toán thực tế

Thiếu tenant_id ở một query có thể lộ dữ liệu tenant khác.

## 2. Invariant phải bảo vệ

> Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.

## 3. Failure/code smell ban đầu

Filter tenant rải rác trong controller/service.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `manual-filter` | Manual filter |
| 2 | `tenant-scope` | Tenant scope |
| 3 | `composite-constraint` | Composite constraint |
| 4 | `boundary-test` | Boundary test |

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

## 8. Vì sao chọn Scope, Policy, Composite Constraint?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/multi-tenant/manual-filter
git diff feat/multi-tenant/manual-filter..feat/multi-tenant/tenant-scope -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/multi-tenant`
- Blade: `resources/views/multi-tenant/index.blade.php`
- CSS: `resources/css/features/multi-tenant.css`
- JavaScript: `resources/js/features/multi-tenant.js`
- Config: `config/multi-tenant.php`
- ENV prefix: `LAB_MULTI_TENANT_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
