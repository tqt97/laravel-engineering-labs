# API Versioning & Backward Compatibility

> Priority: **P0** · Patterns/Mechanisms: **Adapter, DTO, Facade**

## 1. Bài toán thực tế

Thay response shape trực tiếp làm mobile/client cũ hỏng.

## 2. Invariant phải bảo vệ

> Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.

## 3. Failure/code smell ban đầu

Controller trả model trực tiếp và sửa field theo code hiện tại.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `v1-baseline` | V1 baseline |
| 2 | `response-contract` | Response contract |
| 3 | `v2-adapter` | V2 adapter |
| 4 | `deprecation-policy` | Deprecation policy |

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

## 8. Vì sao chọn Adapter, DTO, Facade?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/api-versioning/v1-baseline
git diff feat/api-versioning/v1-baseline..feat/api-versioning/response-contract -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/api-versioning`
- Blade: `resources/views/api-versioning/index.blade.php`
- CSS: `resources/css/features/api-versioning.css`
- JavaScript: `resources/js/features/api-versioning.js`
- Config: `config/api-versioning.php`
- ENV prefix: `LAB_API_VERSIONING_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
