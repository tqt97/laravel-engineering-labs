# Data Validation nhiều bước

> **Curriculum:** `validation-pipeline` · **Phase hiện tại:** `error-aggregation` · **Branch:** `feat/validation-pipeline/error-aggregation`

README này thuộc riêng bài toán hiện tại. README tổng quan toàn repository chỉ nằm ở branch `main`.

## Điều hướng Git của phase hiện tại

- Phase trước: `feat/validation-pipeline/validation-chain`.
- Đây là phase cuối hiện tại của curriculum.

```bash
git diff feat/validation-pipeline/validation-chain..feat/validation-pipeline/error-aggregation -- app tests database
```

---
> Priority: **P2** · Patterns/Mechanisms: **Chain of Responsibility, Specification**

## 1. Vì sao có bài này?

Tách validation rule thành Specification và Chain để trả lỗi có cấu trúc.

Bài học không bắt đầu bằng câu hỏi “dùng pattern nào?”. Ta bắt đầu bằng implementation đủ nhỏ để chạy, sau đó thêm requirement. Khi một loại thay đổi lặp lại hoặc failure bắt đầu lan sang nhiều nơi, abstraction mới được đưa vào.

## 2. Invariant phải bảo vệ

> Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.

Nếu design đẹp nhưng không bảo vệ được invariant này thì solution vẫn sai. Test của mỗi phase phải ưu tiên invariant trước style.

## 3. Failure / code smell ban đầu

Một validate() khổng lồ trộn syntax, business rule và external checks.

Điểm training cần hỏi trước khi reveal solution:

- Thay đổi tiếp theo sẽ buộc sửa bao nhiêu nơi?
- Failure nào đang bị che bởi happy path?
- Responsibility nào đang bị trộn?
- Có thực sự cần abstraction ngay bây giờ không?

## 4. Branch evolution

| Phase | Branch suffix | Quyết định | Pressure giải quyết |
|---:|---|---|---|
| 1 | `validation-pipeline/validator-baseline` | Validator baseline | Validation trong một service. |
| 2 | `validation-pipeline/specifications` | Specifications | Mỗi business invariant thành specification. |
| 3 | `validation-pipeline/validation-chain` | Validation Chain | Chạy rules theo chain có short-circuit policy. |
| 4 | `validation-pipeline/error-aggregation` | Error Aggregation | Aggregate structured violations + severity. |

Checkout baseline:

```bash
git checkout feat/validation-pipeline/validator-baseline
```

So sánh hai mốc:

```bash
git diff \
  feat/validation-pipeline/validator-baseline..feat/validation-pipeline/specifications
```

## 5. Flow tiến hóa

```mermaid
flowchart TD
    P1["Validator baseline"] --> P2
    P2["Specifications"] --> P3
    P3["Validation Chain"] --> P4
    P4["Error Aggregation"]
```

Điểm cần quan sát không phải số class tăng lên, mà là **loại thay đổi nào đã được cô lập** sau mỗi phase.

## 6. UML / Class View

```mermaid
classDiagram
    class ValidationPipelineDesign {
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
    ValidationPipelineDesign --> Policy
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

## 8. Tại sao chọn Chain of Responsibility, Specification?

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

Mỗi phase có unit test trong `tests/Unit/Labs/ValidationPipeline`. Khi có Composer/vendor:

```bash
php artisan test --filter=ValidationPipeline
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

Mục tiêu của **Data Validation nhiều bước** không phải thuộc lòng **Chain of Responsibility, Specification**. Mục tiêu là nhìn thấy pressure, chọn boundary hợp lý, bảo vệ invariant và giải thích được trade-off trước team.

## Database của curriculum

- Thiết kế persistence: [`docs/validation-pipeline/database.md`](docs/validation-pipeline/database.md).
- Core flow không cần relational table riêng; tài liệu giải thích storage boundary và khi nào mới nên thêm persistence.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/validation-pipeline`.

- Controller: `app/Http/Controllers/Labs/ValidationPipelineDemoController.php`
- View: `resources/views/validation-pipeline/index.blade.php`
- CSS: `resources/css/features/validation-pipeline.css`
- JavaScript: `resources/js/features/validation-pipeline.js`
- Config: `config/validation-pipeline.php`
- ENV prefix: `LAB_VALIDATION_PIPELINE_*`
- Database: `docs/validation-pipeline/database.md`
- Hướng dẫn triển khai: `docs/validation-pipeline/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/validation-pipeline/error-aggregation
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/validation-pipeline`
- Docs: `docs/validation-pipeline/README.md`
- Implementation: `docs/validation-pipeline/implementation-guide.md`
- Database: `docs/validation-pipeline/database.md`
- Deployment: `docs/validation-pipeline/deployment-guide.md`
- Review: `docs/validation-pipeline/review-checklist.md`
