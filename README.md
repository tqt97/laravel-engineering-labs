# Password Reset / OTP

> **Curriculum:** `password-otp` · **Phase hiện tại:** `attempt-rate-limit` · **Branch:** `feat/password-otp/attempt-rate-limit`

README này thuộc riêng bài toán hiện tại. README tổng quan toàn repository chỉ nằm ở branch `main`.

## Điều hướng Git của phase hiện tại

- Phase trước: `feat/password-otp/otp-state`.
- Đây là phase cuối hiện tại của curriculum.

```bash
git diff feat/password-otp/otp-state..feat/password-otp/attempt-rate-limit -- app tests database
```

---
> Priority: **P2** · Patterns/Mechanisms: **Strategy, State, Rate Limit**

## 1. Vì sao có bài này?

Tách delivery channel, OTP lifecycle và rate limit để tránh lỗ hổng replay/brute force.

Bài học không bắt đầu bằng câu hỏi “dùng pattern nào?”. Ta bắt đầu bằng implementation đủ nhỏ để chạy, sau đó thêm requirement. Khi một loại thay đổi lặp lại hoặc failure bắt đầu lan sang nhiều nơi, abstraction mới được đưa vào.

## 2. Invariant phải bảo vệ

> OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.

Nếu design đẹp nhưng không bảo vệ được invariant này thì solution vẫn sai. Test của mỗi phase phải ưu tiên invariant trước style.

## 3. Failure / code smell ban đầu

Lưu code plaintext và chỉ so sánh equality không xử lý expiry/replay/brute-force.

Điểm training cần hỏi trước khi reveal solution:

- Thay đổi tiếp theo sẽ buộc sửa bao nhiêu nơi?
- Failure nào đang bị che bởi happy path?
- Responsibility nào đang bị trộn?
- Có thực sự cần abstraction ngay bây giờ không?

## 4. Branch evolution

| Phase | Branch suffix | Quyết định | Pressure giải quyết |
|---:|---|---|---|
| 1 | `password-otp/email-baseline` | Email baseline | Gửi OTP email đơn giản. |
| 2 | `password-otp/delivery-strategy` | Delivery Strategy | Email/SMS qua contract. |
| 3 | `password-otp/otp-state` | OTP State | Issued → verified/expired/locked. |
| 4 | `password-otp/attempt-rate-limit` | Attempt Rate Limit | Giới hạn resend/verify và consume atomically. |

Checkout baseline:

```bash
git checkout feat/password-otp/email-baseline
```

So sánh hai mốc:

```bash
git diff \
  feat/password-otp/email-baseline..feat/password-otp/delivery-strategy
```

## 5. Flow tiến hóa

```mermaid
flowchart TD
    P1["Email baseline"] --> P2
    P2["Delivery Strategy"] --> P3
    P3["OTP State"] --> P4
    P4["Attempt Rate Limit"]
```

Điểm cần quan sát không phải số class tăng lên, mà là **loại thay đổi nào đã được cô lập** sau mỗi phase.

## 6. UML / Class View

```mermaid
classDiagram
    class PasswordOtpDesign {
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
    PasswordOtpDesign --> Policy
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

## 8. Tại sao chọn Strategy, State, Rate Limit?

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

Mỗi phase có unit test trong `tests/Unit/Labs/PasswordOtp`. Khi có Composer/vendor:

```bash
php artisan test --filter=PasswordOtp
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

Mục tiêu của **Password Reset / OTP** không phải thuộc lòng **Strategy, State, Rate Limit**. Mục tiêu là nhìn thấy pressure, chọn boundary hợp lý, bảo vệ invariant và giải thích được trade-off trước team.

## Database của curriculum

- Thiết kế persistence: [`docs/password-otp/database.md`](docs/password-otp/database.md).
- Branch cuối có migration minh họa trong `database/migrations/`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/password-otp`.

- Controller: `app/Http/Controllers/Labs/PasswordOtpDemoController.php`
- View: `resources/views/password-otp/index.blade.php`
- CSS: `resources/css/features/password-otp.css`
- JavaScript: `resources/js/features/password-otp.js`
- Config: `config/password-otp.php`
- ENV prefix: `LAB_PASSWORD_OTP_*`
- Database: `docs/password-otp/database.md`
- Hướng dẫn triển khai: `docs/password-otp/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/password-otp/attempt-rate-limit
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/password-otp`
- Docs: `docs/password-otp/README.md`
- Implementation: `docs/password-otp/implementation-guide.md`
- Database: `docs/password-otp/database.md`
- Deployment: `docs/password-otp/deployment-guide.md`
- Review: `docs/password-otp/review-checklist.md`
