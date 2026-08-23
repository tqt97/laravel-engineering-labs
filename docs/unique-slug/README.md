# Sinh Slug duy nhất dưới concurrency

> Priority: **P0** · Patterns/Mechanisms: **Database Constraint, Retry, Deterministic Policy**

## 1. Bài toán thực tế

Check slug tồn tại rồi insert vẫn race khi hai request chạy cùng lúc.

## 2. Invariant phải bảo vệ

> Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.

## 3. Failure/code smell ban đầu

exists() + insert được xem là atomic.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `exists-check-baseline` | Exists check baseline |
| 2 | `unique-constraint` | Unique constraint |
| 3 | `conflict-retry` | Conflict retry |
| 4 | `deterministic-suffix` | Deterministic suffix |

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

## 8. Vì sao chọn Database Constraint, Retry, Deterministic Policy?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/unique-slug/exists-check-baseline
git diff feat/unique-slug/exists-check-baseline..feat/unique-slug/unique-constraint -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/unique-slug`
- Blade: `resources/views/unique-slug/index.blade.php`
- CSS: `resources/css/features/unique-slug.css`
- JavaScript: `resources/js/features/unique-slug.js`
- Config: `config/unique-slug.php`
- ENV prefix: `LAB_UNIQUE_SLUG_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
