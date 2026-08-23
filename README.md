# Phân quyền tài liệu

> **Curriculum:** `document-access` · **Phase hiện tại:** `decision-chain` · **Branch:** `feat/document-access/decision-chain`

README này thuộc riêng bài toán hiện tại. README tổng quan toàn repository chỉ nằm ở branch `main`.

## Điều hướng Git của phase hiện tại

- Phase trước: `feat/document-access/access-specifications`.
- Đây là phase cuối hiện tại của curriculum.

```bash
git diff feat/document-access/access-specifications..feat/document-access/decision-chain -- app tests database
```

---
> Priority: **P0** · Patterns/Mechanisms: **Policy, Specification, Chain of Responsibility**

## 1. Vì sao có bài này?

Tách quyết định quyền truy cập thành policy/specification và chuỗi rule có lý do từ chối rõ.

Bài học không bắt đầu bằng câu hỏi “dùng pattern nào?”. Ta bắt đầu bằng implementation đủ nhỏ để chạy, sau đó thêm requirement. Khi một loại thay đổi lặp lại hoặc failure bắt đầu lan sang nhiều nơi, abstraction mới được đưa vào.

## 2. Invariant phải bảo vệ

> Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.

Nếu design đẹp nhưng không bảo vệ được invariant này thì solution vẫn sai. Test của mỗi phase phải ưu tiên invariant trước style.

## 3. Failure / code smell ban đầu

Kiểm tra role rải rác trong controller dẫn đến bypass và không giải thích được vì sao bị từ chối.

Điểm training cần hỏi trước khi reveal solution:

- Thay đổi tiếp theo sẽ buộc sửa bao nhiêu nơi?
- Failure nào đang bị che bởi happy path?
- Responsibility nào đang bị trộn?
- Có thực sự cần abstraction ngay bây giờ không?

## 4. Branch evolution

| Phase | Branch suffix | Quyết định | Pressure giải quyết |
|---:|---|---|---|
| 1 | `document-access/role-baseline` | Role baseline | Kiểm tra role trực tiếp. |
| 2 | `document-access/access-policy` | Access Policy | Đưa authorization vào policy. |
| 3 | `document-access/access-specifications` | Specifications | Mô hình hóa owner/team/classification rules. |
| 4 | `document-access/decision-chain` | Decision Chain | Chuỗi rule trả về decision + reason code. |

Checkout baseline:

```bash
git checkout feat/document-access/role-baseline
```

So sánh hai mốc:

```bash
git diff \
  feat/document-access/role-baseline..feat/document-access/access-policy
```

## 5. Flow tiến hóa

```mermaid
flowchart TD
    P1["Role baseline"] --> P2
    P2["Access Policy"] --> P3
    P3["Specifications"] --> P4
    P4["Decision Chain"]
```

Điểm cần quan sát không phải số class tăng lên, mà là **loại thay đổi nào đã được cô lập** sau mỗi phase.

## 6. UML / Class View

```mermaid
classDiagram
    class DocumentAccessDesign {
      +execute(context)
      +invariant() string
    }
    class Policy {
      <<interface>>
      +decide(context) Decision
    }
    class Decision {
      +allowed bool
      +reason string
      +metadata array
    }
    DocumentAccessDesign --> Policy
    Policy --> Decision
```

UML ở đây biểu diễn final learning shape, không có nghĩa baseline phải có đủ abstraction này.

## 7. Runtime Sequence

```mermaid
sequenceDiagram
    participant Caller
    participant App as Application Boundary
    participant Mechanism as Pattern/Policy
    participant Boundary as IO/Domain Boundary
    Caller->>App: request(context)
    App->>Mechanism: resolve / evaluate
    Mechanism->>Boundary: perform bounded behavior
    Boundary-->>Mechanism: result / failure evidence
    Mechanism-->>App: canonical result
    App-->>Caller: response
```

## 8. Tại sao chọn Policy, Specification, Chain of Responsibility?

Các pattern/mechanism trên chỉ được chọn vì chúng tách đúng axis of change của bài. Chúng giúp business orchestration phụ thuộc vào contract ổn định thay vì chi tiết thay đổi thường xuyên.

Tác dụng mong đợi:

- Giảm coupling giữa policy và mechanism.
- Test từng rule/strategy độc lập.
- Thêm variant mới với diff cục bộ hơn.
- Failure và reason code dễ quan sát hơn.
- Code review tập trung vào invariant thay vì plumbing.

## 9. Khi KHÔNG nên dùng

Không cần dựng toàn bộ architecture cuối nếu:

- Chỉ có một implementation và không có pressure thay đổi.
- Điều kiện business rất nhỏ và khó có khả năng tái sử dụng.
- Abstraction làm người đọc khó hiểu hơn code trực tiếp.
- Failure/retry/concurrency không tồn tại trong runtime thật.

Ưu tiên giải pháp đơn giản nhất vẫn bảo vệ đúng invariant.

## 10. Trade-off

Abstraction tạo thêm class, naming và navigation cost. Factory/Strategy/Pipeline không tự làm hệ thống nhanh hơn. Chúng mua **khả năng thay đổi có kiểm soát** bằng chi phí cấu trúc. Vì vậy mỗi phase phải chứng minh pressure trước khi thêm layer.

## 11. Testing Strategy

Mỗi phase có unit test trong `tests/Unit/Labs/DocumentAccess`. Khi có Composer/vendor:

```bash
php artisan test --filter=DocumentAccess
```

Nên bổ sung test theo ba lớp:

1. Happy-path contract.
2. Invariant / invalid transition / forbidden input.
3. Failure semantics: timeout, duplicate, empty context, unsupported variant hoặc partial failure tùy domain.

## 12. Cách dùng để thuyết trình

1. Checkout baseline và chỉ cho team code đang chạy được.
2. Đưa requirement mới, chưa reveal pattern.
3. Hỏi class nào buộc phải sửa và failure nào xuất hiện.
4. Checkout phase kế tiếp và dùng `git diff`.
5. Chỉ ra responsibility được tách, test nào bảo vệ invariant.
6. Kết thúc bằng trade-off và trường hợp không nên dùng.

## 13. Câu hỏi thảo luận

- Axis of change chính của bài này là gì?
- Nếu thêm variant mới, file nào phải đổi? Vì sao?
- Pattern đang bảo vệ domain hay chỉ chuyển `if` sang class khác?
- Failure nào cần retry và failure nào không được retry?
- Boundary nào phải atomic?
- Có thể bỏ bớt abstraction nào mà vẫn giữ invariant không?

## 14. Tài liệu liên quan trong feature

- `CHANGELOG.md`: requirement/decision theo phase.
- `phases/*.md`: giải thích riêng từng mốc.
- `diff-guide.md`: lệnh compare branch.
- `diffs/*.diff`: patch thật giữa các mốc.

## 15. Kết luận

Mục tiêu của **Phân quyền tài liệu** không phải thuộc lòng **Policy, Specification, Chain of Responsibility**. Mục tiêu là nhìn thấy pressure, chọn boundary hợp lý, bảo vệ invariant và giải thích được trade-off trước team.

## Database của curriculum

- Thiết kế persistence: [`docs/document-access/database.md`](docs/document-access/database.md).
- Branch cuối có migration minh họa trong `database/migrations/`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/document-access`.

- Controller: `app/Http/Controllers/Labs/DocumentAccessDemoController.php`
- View: `resources/views/document-access/index.blade.php`
- CSS: `resources/css/features/document-access.css`
- JavaScript: `resources/js/features/document-access.js`
- Config: `config/document-access.php`
- ENV prefix: `LAB_DOCUMENT_ACCESS_*`
- Database: `docs/document-access/database.md`
- Hướng dẫn triển khai: `docs/document-access/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/document-access/decision-chain
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/document-access`
- Docs: `docs/document-access/README.md`
- Implementation: `docs/document-access/implementation-guide.md`
- Database: `docs/document-access/database.md`
- Deployment: `docs/document-access/deployment-guide.md`
- Review: `docs/document-access/review-checklist.md`
