# Quản lý Session & Thiết bị đăng nhập

> Priority: **P1** · Patterns/Mechanisms: **Repository, Policy, Revocation**

## 1. Bài toán thực tế

User muốn xem thiết bị, logout một thiết bị hoặc revoke tất cả session khác.

## 2. Invariant phải bảo vệ

> Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.

## 3. Failure/code smell ban đầu

Logout chỉ xóa cookie hiện tại, không có device identity.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `session-baseline` | Session baseline |
| 2 | `device-registry` | Device registry |
| 3 | `targeted-revoke` | Targeted revoke |
| 4 | `security-rotation` | Security rotation |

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

## 8. Vì sao chọn Repository, Policy, Revocation?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/session-device/session-baseline
git diff feat/session-device/session-baseline..feat/session-device/device-registry -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/session-device`
- Blade: `resources/views/session-device/index.blade.php`
- CSS: `resources/css/features/session-device.css`
- JavaScript: `resources/js/features/session-device.js`
- Config: `config/session-device.php`
- ENV prefix: `LAB_SESSION_DEVICE_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
