# Zero-downtime Database Migration

> Priority: **P1** · Patterns/Mechanisms: **Expand-Contract, Backfill, Compatibility Layer**

## 1. Bài toán thực tế

Rename/drop column trực tiếp có thể làm old code và new code chạy đồng thời bị lỗi.

## 2. Invariant phải bảo vệ

> Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.

## 3. Failure/code smell ban đầu

Một migration destructive đi cùng một deploy duy nhất.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `blocking-change` | Blocking change |
| 2 | `expand-schema` | Expand schema |
| 3 | `backfill` | Online backfill |
| 4 | `contract-schema` | Contract schema |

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

## 8. Vì sao chọn Expand-Contract, Backfill, Compatibility Layer?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/zero-downtime-migration/blocking-change
git diff feat/zero-downtime-migration/blocking-change..feat/zero-downtime-migration/expand-schema -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/zero-downtime-migration`
- Blade: `resources/views/zero-downtime-migration/index.blade.php`
- CSS: `resources/css/features/zero-downtime-migration.css`
- JavaScript: `resources/js/features/zero-downtime-migration.js`
- Config: `config/zero-downtime-migration.php`
- ENV prefix: `LAB_ZERO_DOWNTIME_MIGRATION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
