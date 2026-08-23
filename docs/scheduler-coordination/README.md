# Scheduler Coordination & Distributed Lock

> Priority: **P0** · Patterns/Mechanisms: **Lock, Lease, Singleton Job**

## 1. Bài toán thực tế

Nhiều scheduler instance chạy cùng command gây gửi mail, billing hoặc cleanup trùng.

## 2. Invariant phải bảo vệ

> Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.

## 3. Failure/code smell ban đầu

Cron chạy tốt ở một server nhưng duplicate khi scale horizontal.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `single-node-baseline` | Single-node baseline |
| 2 | `without-overlap` | Without overlap |
| 3 | `distributed-lease` | Distributed lease |
| 4 | `failure-recovery` | Lease recovery |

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

## 8. Vì sao chọn Lock, Lease, Singleton Job?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/scheduler-coordination/single-node-baseline
git diff feat/scheduler-coordination/single-node-baseline..feat/scheduler-coordination/without-overlap -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/scheduler-coordination`
- Blade: `resources/views/scheduler-coordination/index.blade.php`
- CSS: `resources/css/features/scheduler-coordination.css`
- JavaScript: `resources/js/features/scheduler-coordination.js`
- Config: `config/scheduler-coordination.php`
- ENV prefix: `LAB_SCHEDULER_COORDINATION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
