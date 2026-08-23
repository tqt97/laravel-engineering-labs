# Email Verification Token Lifecycle

> Priority: **P0** · Patterns/Mechanisms: **State, Token Policy, Rate Limit**

## 1. Bài toán thực tế

Token plaintext, không expiry hoặc resend vô hạn làm yếu security và UX.

## 2. Invariant phải bảo vệ

> Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.

## 3. Failure/code smell ban đầu

Lưu verification code plaintext và boolean verified duy nhất.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `token-baseline` | Token baseline |
| 2 | `hashed-expiring-token` | Hashed expiring token |
| 3 | `resend-throttle` | Resend throttle |
| 4 | `single-consume` | Single consume |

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

## 8. Vì sao chọn State, Token Policy, Rate Limit?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/email-verification/token-baseline
git diff feat/email-verification/token-baseline..feat/email-verification/hashed-expiring-token -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/email-verification`
- Blade: `resources/views/email-verification/index.blade.php`
- CSS: `resources/css/features/email-verification.css`
- JavaScript: `resources/js/features/email-verification.js`
- Config: `config/email-verification.php`
- ENV prefix: `LAB_EMAIL_VERIFICATION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
