# File Deduplication & Content Addressing

> Priority: **P0** · Patterns/Mechanisms: **Value Object, Repository, Reference Counting**

## 1. Bài toán thực tế

User upload cùng file nhiều lần làm tốn storage và cleanup khó đúng.

## 2. Invariant phải bảo vệ

> Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.

## 3. Failure/code smell ban đầu

Mỗi upload tạo file vật lý mới và không có content identity.

## 4. Branch evolution

| Phase | Branch suffix | Mục tiêu |
|---:|---|---|
| 1 | `upload-baseline` | Upload baseline |
| 2 | `content-hash` | Content hash |
| 3 | `content-addressed-storage` | Content-addressed storage |
| 4 | `reference-counting` | Reference counting |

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

## 8. Vì sao chọn Value Object, Repository, Reference Counting?

Pattern chỉ xuất hiện sau khi baseline cho thấy axis of change hoặc failure cụ thể. Mục tiêu không phải tăng số class mà là cô lập quyết định thay đổi, đưa invariant về đúng boundary và làm failure quan sát/test được.

## 9. Khi không nên dùng architecture cuối

- Chưa có pressure thay đổi thực tế.
- Một implementation trực tiếp vẫn rõ hơn abstraction.
- Không có durable state/concurrency nhưng lại thêm repository/lock vô cớ.
- Cost vận hành của queue/cache/DB lớn hơn benefit.

## 10. Cách học bằng Git

```bash
git checkout feat/file-deduplication/upload-baseline
git diff feat/file-deduplication/upload-baseline..feat/file-deduplication/content-hash -- app tests database
```

## 11. Testing strategy

Test phải ưu tiên invariant, conflict/failure path và boundary; getter/setter không phải learning evidence.


## Full-stack demo surface

- Route: `/labs/file-deduplication`
- Blade: `resources/views/file-deduplication/index.blade.php`
- CSS: `resources/css/features/file-deduplication.css`
- JavaScript: `resources/js/features/file-deduplication.js`
- Config: `config/file-deduplication.php`
- ENV prefix: `LAB_FILE_DEDUPLICATION_*`
- Hướng dẫn triển khai đầy đủ: `implementation-guide.md`
