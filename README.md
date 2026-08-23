# README — Multi-channel Notification

> **Curriculum:** `notification` · **Phase hiện tại:** `final` · **Branch:** `feat/notification/final`

README này thuộc riêng bài toán hiện tại. README tổng quan toàn repository chỉ nằm ở branch `main`.

## Điều hướng Git của phase hiện tại

- Phase trước: `feat/notification/observability`.
- Đây là phase cuối hiện tại của curriculum.

```bash
git diff feat/notification/observability..feat/notification/final -- app tests database
```

---
> README độc lập của curriculum. Checkout branch cuối: `feat/notification/final`.

## Cách học bằng Git

```bash
git checkout feat/notification/final
```

Xem `diff-guide.md`, `phases/` và `diffs/` để theo evolution. README này được đặt ngay trong feature để người học không cần quay về root README.

---

## Tài liệu thiết kế đầy đủ

# Notification Pattern Training — Factory, Strategy và Architecture Evolution trong Laravel 13

## 1. Mục tiêu tài liệu

Tài liệu này được thiết kế để có thể dùng độc lập làm tài liệu tự học, tài liệu thuyết trình hoặc tài liệu training nội bộ cho đội ngũ PHP/Laravel.

Mục tiêu không phải là học thuộc định nghĩa Design Pattern. Mục tiêu là hiểu:

- Một pattern xuất hiện từ vấn đề gì.
- Dấu hiệu nào cho thấy thiết kế hiện tại bắt đầu không còn phù hợp.
- Vì sao một cách giải quyết được chọn thay vì cách khác.
- Pattern giải quyết loại coupling hoặc change axis nào.
- Khi nào không nên dùng pattern.
- Laravel Service Container, Queue, Retry, Idempotency và Observability liên quan tới pattern như thế nào.
- Một kiến trúc đi từ code đơn giản tới production-like system ra sao.

Case study xuyên suốt là **Multi-channel Notification System** với Slack, Chatwork và Email.

> Nguyên tắc xuyên suốt: Không bắt đầu bằng pattern. Bắt đầu bằng business requirement và áp lực thay đổi.

---

## 2. Mục tiêu cuối khóa

Sau khi hoàn thành toàn bộ series, người học phải trả lời được các câu hỏi sau:

1. Strategy Pattern giải quyết behavior variation như thế nào?
2. Factory Pattern giải quyết selection/creation problem như thế nào?
3. Factory khác Service Container ở điểm nào?
4. Khi nào một `match` đơn giản tốt hơn Registry?
5. Khi nào multi-channel chỉ cần `foreach`, khi nào Composite có ý nghĩa?
6. Routing Policy khác Factory như thế nào?
7. Vì sao ALL, ANY và FALLBACK là các delivery semantics khác nhau?
8. Vì sao Queue nên tách theo failure boundary?
9. Vì sao retry mà không có idempotency là nguy hiểm?
10. Làm sao debug khi người dùng nói: "Tôi không nhận được notification"?

---

# Phần I — Bắt đầu từ bài toán đơn giản

## 3. Phase 0 — Slack only: Make It Work

### 3.1 Business requirement

> Khi deployment production thất bại, hệ thống gửi thông báo lên Slack.

### 3.2 Implementation đơn giản

```php
<?php

namespace App\Notifications;

use Illuminate\Support\Facades\Http;

final class NotificationService
{
    public function send(string $message): void
    {
        Http::post(config('services.slack.webhook'), [
            'text' => $message,
        ]);
    }
}
```

### 3.3 Runtime flow

```mermaid
flowchart LR
    A[Deployment Failed] --> B[NotificationService]
    B --> C[Slack API]
```

### 3.4 Vì sao chưa dùng pattern?

Vì hệ thống hiện chỉ có một behavior duy nhất.

Nếu ngay lập tức tạo:

- `NotificationStrategyInterface`
- `SlackNotificationStrategy`
- `NotificationFactoryInterface`
- `NotificationFactory`
- `NotificationManager`

thì abstraction đang đi trước requirement.

### 3.5 Bài học

> Thiết kế tốt không đồng nghĩa với nhiều abstraction.

Pattern chỉ có giá trị khi nó giải quyết một áp lực thay đổi thực tế.

---

# Phần II — Behavior bắt đầu thay đổi

## 4. Phase 1 — Thêm Chatwork: Strategy Pattern

### 4.1 Requirement mới

> Team A dùng Slack, Team B dùng Chatwork.

Implementation tự nhiên ban đầu:

```php
public function send(string $channel, string $message): void
{
    if ($channel === 'slack') {
        // Slack API
    }

    if ($channel === 'chatwork') {
        // Chatwork API
    }
}
```

### 4.2 Vấn đề xuất hiện

`NotificationService` bắt đầu biết:

- Slack authentication.
- Slack payload.
- Chatwork token.
- Chatwork room ID.
- Chatwork payload.
- Provider-specific error.

```mermaid
flowchart TD
    A[NotificationService] --> B[Slack Knowledge]
    A --> C[Chatwork Knowledge]
    A --> D[Conditional Branching]
```

Change axis đã xuất hiện:

> **Cách gửi notification thay đổi theo provider.**

### 4.3 Design decision

Tách behavior thay đổi ra sau một contract ổn định.

```php
interface NotificationChannel
{
    public function send(NotificationMessage $message): SendResult;
}
```

```php
final class SlackChannel implements NotificationChannel
{
    public function send(NotificationMessage $message): SendResult
    {
        // Slack-specific behavior.
    }
}
```

```php
final class ChatworkChannel implements NotificationChannel
{
    public function send(NotificationMessage $message): SendResult
    {
        // Chatwork-specific behavior.
    }
}
```

### 4.4 UML

```mermaid
classDiagram
    class NotificationChannel {
        <<interface>>
        +send(NotificationMessage) SendResult
    }

    class SlackChannel
    class ChatworkChannel

    NotificationChannel <|.. SlackChannel
    NotificationChannel <|.. ChatworkChannel
```

### 4.5 Vì sao đây là Strategy?

Strategy Pattern phù hợp khi:

- Có nhiều behavior cùng mục đích.
- Các behavior có thể thay thế nhau.
- Caller không nên biết chi tiết implementation.

Stable abstraction:

```text
NotificationChannel
```

Interchangeable behaviors:

```text
SlackChannel
ChatworkChannel
EmailChannel
```

### 4.6 Tác dụng

- Giảm provider-specific knowledge khỏi orchestration.
- Dễ unit test từng provider.
- Thêm provider mới không cần sửa logic gửi chính.
- Áp dụng Dependency Inversion tự nhiên.

### 4.7 Khi nào không cần Strategy?

Nếu hệ thống chỉ có một provider cố định và gần như không có khả năng thay đổi, Strategy có thể chỉ làm tăng ceremony.

---

## 5. Phase 2 — Chọn provider runtime: Factory Pattern

### 5.1 Vấn đề mới

Sau khi có Strategy, code vẫn có thể là:

```php
if ($channel === 'slack') {
    $strategy = new SlackChannel();
}

if ($channel === 'chatwork') {
    $strategy = new ChatworkChannel();
}

$strategy->send($message);
```

Strategy đã giải quyết behavior variation nhưng chưa giải quyết **selection problem**.

### 5.2 Factory

```php
final class NotificationChannelFactory
{
    public function make(ChannelType $type): NotificationChannel
    {
        return match ($type) {
            ChannelType::SLACK => new SlackChannel(),
            ChannelType::CHATWORK => new ChatworkChannel(),
        };
    }
}
```

### 5.3 Flow

```mermaid
flowchart LR
    A[Application] --> B[ChannelFactory]
    B -->|slack| C[SlackChannel]
    B -->|chatwork| D[ChatworkChannel]
```

### 5.4 Strategy và Factory khác nhau thế nào?

| Câu hỏi | Pattern |
|---|---|
| Gửi như thế nào? | Strategy |
| Chọn implementation nào? | Factory |

### 5.5 Tác dụng

- Selection logic tập trung một chỗ.
- Caller không cần biết class concrete.
- Giảm `if/elseif` phân tán trong application.

---

# Phần III — Laravel Container và object construction

## 6. Phase 3 — Factory bắt đầu biết quá nhiều dependency

### 6.1 Requirement thực tế

`SlackChannel` cần:

```text
SlackClient
Http Client
Logger
Config
Metrics
```

Nếu Factory tự `new`:

```php
new SlackChannel(
    new SlackClient(...),
    new Logger(...),
);
```

Factory bắt đầu chịu trách nhiệm build dependency graph.

### 6.2 Boundary cần tách

```text
Factory    = Chọn implementation.
Container  = Build dependency graph.
```

### 6.3 Laravel Service Container

```php
final class NotificationChannelFactory
{
    public function __construct(
        private Container $container,
    ) {
    }

    public function make(ChannelType $type): NotificationChannel
    {
        return match ($type) {
            ChannelType::SLACK => $this->container->make(SlackChannel::class),
            ChannelType::CHATWORK => $this->container->make(ChatworkChannel::class),
        };
    }
}
```

### 6.4 UML dependency

```mermaid
classDiagram
    NotificationChannelFactory --> Container
    Container --> SlackChannel
    Container --> ChatworkChannel
    SlackChannel --> SlackClient
    ChatworkChannel --> ChatworkClient
```

### 6.5 Bài học

Factory và DI Container không cạnh tranh nhau.

Chúng giải quyết hai trách nhiệm khác nhau.

---

# Phần IV — Extensibility

## 7. Phase 4 — Provider tăng nhiều: Có cần Registry không?

Provider tăng thành:

```text
Slack
Chatwork
Email
Teams
Telegram
Line
```

Một `match` lớn chưa chắc là sai.

### 7.1 Khi vẫn giữ Factory + match

Chọn cách này khi:

- Số provider ít.
- Danh sách provider thay đổi không thường xuyên.
- Explicit mapping giúp đọc code dễ hơn.

### 7.2 Khi dùng Registry

Dùng Registry khi provider có tính plugin-like hoặc module tự đăng ký.

```php
final class NotificationChannelRegistry
{
    private array $channels = [];

    public function register(ChannelType $type, NotificationChannel $channel): void
    {
        $this->channels[$type->value] = $channel;
    }

    public function get(ChannelType $type): NotificationChannel
    {
        return $this->channels[$type->value];
    }
}
```

### 7.3 Bài học

> Registry không phải phiên bản "xịn hơn" của Factory.

Nó chỉ phù hợp khi extensibility requirement thực sự tồn tại.

---

# Phần V — Multi-channel

## 8. Phase 5 — User chọn nhiều channel: Composite / Broadcast

### 8.1 Requirement

```json
{
    "channels": ["slack", "chatwork", "email"]
}
```

### 8.2 Cách đơn giản nhất

```php
foreach ($channels as $channel) {
    $factory->make($channel)->send($message);
}
```

Cách này hoàn toàn hợp lệ nếu orchestration đơn giản.

### 8.3 Khi multi-channel trở thành domain concept

Nếu code thường xuyên cần đối xử một nhóm channel như một destination duy nhất, ta có thể dùng Composite.

```php
final class BroadcastChannel implements NotificationChannel
{
    /** @param NotificationChannel[] $channels */
    public function __construct(
        private array $channels,
    ) {
    }

    public function send(NotificationMessage $message): SendResult
    {
        $results = [];

        foreach ($this->channels as $channel) {
            $results[] = $channel->send($message);
        }

        return SendResult::fromMultiple($results);
    }
}
```

### 8.4 UML Composite

```mermaid
classDiagram
    class NotificationChannel {
        <<interface>>
        +send(NotificationMessage) SendResult
    }

    class SlackChannel
    class ChatworkChannel
    class EmailChannel
    class BroadcastChannel {
        -NotificationChannel[] channels
    }

    NotificationChannel <|.. SlackChannel
    NotificationChannel <|.. ChatworkChannel
    NotificationChannel <|.. EmailChannel
    NotificationChannel <|.. BroadcastChannel
    BroadcastChannel o-- NotificationChannel
```

### 8.5 Vì sao gọi `BroadcastChannel` thay vì `CompositeNotificationStrategy`?

Tên production nên phản ánh domain behavior.

Pattern là cách thiết kế, không nhất thiết phải xuất hiện trong tên class.

---

# Phần VI — Routing là business decision

## 9. Phase 6 — User Preference: Routing Strategy

### 9.1 Requirement

User cấu hình:

```text
Deployment failure
- Slack: ON
- Chatwork: ON
- Email: OFF

Daily report
- Slack: OFF
- Chatwork: ON
- Email: ON
```

### 9.2 Database concept

```text
notification_preferences
------------------------
user_id
event_type
channel
enabled
```

### 9.3 Không để Factory xử lý routing

Sai boundary:

```php
$factory->makeForUser($user, $event);
```

Nếu Factory phải:

- đọc database,
- kiểm tra severity,
- kiểm tra user preference,
- kiểm tra tenant,
- chọn channel,
- rồi build channel,

thì Factory đã bị trộn business policy với object creation.

### 9.4 Routing contract

```php
interface NotificationRoutingStrategy
{
    /** @return ChannelType[] */
    public function channelsFor(NotificationContext $context): array;
}
```

Implementations:

```text
UserPreferenceRoutingStrategy
SeverityRoutingStrategy
DepartmentRoutingStrategy
```

### 9.5 Flow

```mermaid
flowchart TD
    A[Notification] --> B[Notification Router]
    B --> C[User Preference]
    C --> D[Slack]
    C --> E[Chatwork]
    D --> F[Factory]
    E --> F
```

### 9.6 Lesson

```text
Routing Strategy = WHERE should it go?
Provider Strategy = HOW should it be sent?
Factory = WHICH implementation should be resolved?
```

---

# Phần VII — Delivery semantics

## 10. Phase 7 — ALL, ANY và FALLBACK

`channels[]` chưa mô tả đủ behavior.

### 10.1 Delivery Policy

```php
enum DeliveryPolicy: string
{
    case ALL = 'all';
    case ANY = 'any';
    case FALLBACK = 'fallback';
}
```

### 10.2 ALL

Tất cả channel đều được gửi.

```mermaid
flowchart TD
    N[Notification] --> S[Slack]
    N --> C[Chatwork]
    N --> E[Email]
```

Phù hợp với:

- Critical announcement.
- Compliance notification.
- Multi-team broadcast.

### 10.3 ANY / First Success

```mermaid
flowchart TD
    A[Slack] -->|Success| Z[Stop]
    A -->|Fail| B[Chatwork]
    B -->|Success| Z
    B -->|Fail| C[Email]
```

Phù hợp khi chỉ cần ít nhất một đường truyền thành công.

### 10.4 FALLBACK

Có primary/secondary rõ ràng.

```text
Slack -> Chatwork -> Email
```

Phù hợp khi:

- Có provider chính.
- Provider phụ chỉ được dùng khi provider trước thất bại.
- Chi phí hoặc semantics giữa provider khác nhau.

### 10.5 Delivery Strategy

```php
interface DeliveryStrategy
{
    public function deliver(
        NotificationMessage $message,
        array $channels,
    ): NotificationSendResult;
}
```

Implementations:

```text
BroadcastDeliveryStrategy
FirstSuccessDeliveryStrategy
FallbackDeliveryStrategy
```

### 10.6 Bài học

Hai Strategy khác nhau cùng tồn tại:

```text
Provider Strategy  -> Cách giao tiếp với provider.
Delivery Strategy  -> Cách phối hợp nhiều provider.
```

---

# Phần VIII — Async architecture

## 11. Phase 8 — Queue

### 11.1 Problem

Nếu request gọi tuần tự external API:

```text
Slack     200 ms
Chatwork  800 ms
Email     3 s
```

HTTP latency bị external system quyết định.

### 11.2 Async flow

```mermaid
sequenceDiagram
    participant U as User
    participant A as Laravel API
    participant Q as Queue
    participant W as Worker
    participant P as Provider API

    U->>A: POST /notifications
    A->>Q: Dispatch job
    A-->>U: 202 Accepted
    Q->>W: Consume job
    W->>P: Send notification
    P-->>W: Response
```

### 11.3 Tác dụng

- HTTP request không bị block.
- Có retry/backoff.
- Tách business request khỏi provider availability.

---

# Phần IX — Partial Failure

## 12. Phase 9 — Boolean success không đủ

### 12.1 Scenario

```text
Slack      SUCCESS
Chatwork   FAILED
Email      SUCCESS
```

Notification không thể chỉ có `true/false`.

### 12.2 State model

Notification:

```text
PENDING
PROCESSING
SUCCESS
PARTIAL_SUCCESS
FAILED
```

Delivery:

```text
PENDING
SENDING
SENT
FAILED
RETRYING
```

### 12.3 Data model

```mermaid
erDiagram
    NOTIFICATIONS ||--o{ NOTIFICATION_DELIVERIES : has
    NOTIFICATION_DELIVERIES ||--o{ DELIVERY_ATTEMPTS : has

    NOTIFICATIONS {
        uuid id
        string type
        string status
    }

    NOTIFICATION_DELIVERIES {
        uuid id
        uuid notification_id
        string channel
        string status
        int attempts
        string external_id
    }

    DELIVERY_ATTEMPTS {
        uuid id
        uuid delivery_id
        int attempt_no
        string result
        string error_code
    }
```

### 12.4 Tác dụng

- Quan sát được partial success.
- Retry đúng delivery.
- Audit được lịch sử từng attempt.

---

# Phần X — Failure isolation

## 13. Phase 10 — Queue per channel

### 13.1 Anti-pattern ban đầu

```text
SendNotificationJob
  -> Slack
  -> Chatwork
  -> Email
```

Nếu Chatwork fail và job retry:

```text
Slack lần 1: SENT
Chatwork: FAIL

Retry job:
Slack lần 2: SENT AGAIN
```

### 13.2 Refactor

```mermaid
flowchart TD
    N[Notification] --> D[Dispatcher]
    D --> S[Slack Delivery Job]
    D --> C[Chatwork Delivery Job]
    D --> E[Email Delivery Job]
```

### 13.3 Principle

> Retry boundary nên gần failure boundary.

Mỗi provider có thể có:

- timeout riêng,
- retry riêng,
- backoff riêng,
- rate limit riêng,
- queue riêng.

---

# Phần XI — Idempotency

## 14. Phase 11 — Retry có thể tạo duplicate

### 14.1 Failure scenario

```mermaid
sequenceDiagram
    participant W as Worker
    participant S as Slack

    W->>S: Send message
    S-->>S: Message created
    S--xW: Network timeout
    Note over W: Worker nghĩ request thất bại
    W->>S: Retry
    S-->>S: Duplicate message
```

### 14.2 Idempotency key

Có thể dùng:

```text
delivery_uuid
```

hoặc:

```text
notification_id + channel
```

Tùy semantics business.

### 14.3 Rule

```text
Same logical delivery + retry = không tạo duplicate side effect.
```

### 14.4 Lesson

Retry và idempotency phải được thiết kế cùng nhau.

---

# Phần XII — Production readiness

## 15. Phase 12 — Observability và Audit

### 15.1 Production question

Người dùng báo:

> Tôi không nhận notification.

Developer cần tìm được:

1. Notification có được tạo không?
2. Router chọn channel nào?
3. Delivery có được tạo không?
4. Job có dispatch không?
5. Worker có consume không?
6. Provider request là gì?
7. Provider trả lỗi gì?
8. Retry bao nhiêu lần?
9. External ID là gì?

### 15.2 Correlation identifiers

```text
notification_id
delivery_id
attempt_id
correlation_id
```

### 15.3 Event/log vocabulary

```text
notification.created
notification.routed
delivery.created
delivery.queued
delivery.started
provider.request
provider.response
delivery.retry
delivery.sent
delivery.failed
```

### 15.4 Metrics

```text
notification_delivery_total
notification_delivery_failure_total
notification_delivery_duration_ms
notification_retry_total
```

### 15.5 Operational rule

> Hệ thống chưa production-ready nếu chạy được nhưng không giải thích được nó đã chạy như thế nào.

---

# Phần XIII — Kiến trúc cuối cùng

## 16. Final architecture

```mermaid
flowchart TD
    BE[Business Event] --> AS[Notification Application Service]
    AS --> N[Create Notification]
    N --> R[Notification Router]
    R --> RP[Routing Policy]
    RP --> CH[Resolved Channels]
    CH --> DP[Delivery Policy]
    DP --> DD[Delivery Dispatcher]

    DD --> SJ[Slack Job]
    DD --> CJ[Chatwork Job]
    DD --> EJ[Email Job]

    SJ --> F1[Channel Factory]
    CJ --> F2[Channel Factory]
    EJ --> F3[Channel Factory]

    F1 --> SC[Slack Channel]
    F2 --> CC[Chatwork Channel]
    F3 --> EC[Email Channel]

    SC --> SA[Slack Adapter/Client]
    CC --> CA[Chatwork Adapter/Client]
    EC --> EA[Email Adapter/Client]
```

---

## 17. Final domain model

```mermaid
classDiagram
    class Notification {
        +UUID id
        +NotificationStatus status
    }

    class NotificationDelivery {
        +UUID id
        +ChannelType channel
        +DeliveryStatus status
    }

    class DeliveryAttempt {
        +int attemptNo
        +string result
    }

    class NotificationChannel {
        <<interface>>
        +send(NotificationMessage) SendResult
    }

    class DeliveryStrategy {
        <<interface>>
        +deliver()
    }

    Notification "1" --> "many" NotificationDelivery
    NotificationDelivery "1" --> "many" DeliveryAttempt
    NotificationDelivery --> NotificationChannel
    Notification --> DeliveryStrategy
```

---

# Phần XIV — Decision Guide

## 18. Case nào chọn cách nào?

| Tình huống | Cách nên ưu tiên | Lý do |
|---|---|---|
| Chỉ một Slack provider | Code trực tiếp | Pattern chưa tạo giá trị |
| Slack + Chatwork có behavior khác nhau | Strategy | Tách behavior variation |
| Provider được chọn runtime | Factory | Tập trung selection |
| Concrete class có nhiều dependency | Laravel Container | Container build object graph |
| Provider ít và ổn định | `match` | Explicit, đơn giản |
| Provider plugin-like | Registry | Dynamic registration |
| Chỉ cần loop nhiều channel một chỗ | `foreach` | Không cần abstraction thêm |
| Multi-channel là domain concept | Composite/Broadcast | Single và group cùng contract |
| Channel phụ thuộc user preference | Routing Strategy | Routing là business policy |
| Gửi tất cả | ALL/Broadcast | Tất cả destination phải chạy |
| Chỉ cần một success | ANY/First Success | Dừng khi đạt mục tiêu |
| Có primary/secondary | FALLBACK | Thứ tự provider có ý nghĩa |
| External API chậm | Queue | Tách latency khỏi HTTP request |
| Một provider fail độc lập | Job per channel | Failure isolation |
| Retry external call | Idempotency | Tránh duplicate side effect |
| Production support | Observability/Audit | Debug bằng evidence |

---

# Phần XV — Anti-pattern cần thảo luận

## 19. Những lỗi thiết kế thường gặp

### 19.1 Factory làm routing

Factory đọc DB, user preference, severity và tenant.

**Vấn đề:** Trộn business policy với object construction.

### 19.2 Strategy trở thành God Object

`SlackChannel` tự:

- validate,
- build domain message,
- call API,
- log,
- retry,
- metrics,
- save DB.

**Vấn đề:** Strategy không còn chỉ chịu trách nhiệm provider behavior.

### 19.3 Dùng pattern để trang trí

Thêm Factory, Adapter, Repository, Manager dù không có pressure.

**Vấn đề:** Complexity không có giá trị tương ứng.

### 19.4 Retry cả workflow

Một provider fail khiến provider đã success chạy lại.

**Vấn đề:** Sai retry boundary.

### 19.5 Boolean result

`true/false` không mô tả partial failure.

**Vấn đề:** Mất thông tin trạng thái distributed workflow.

---

# Phần XVI — Cách dùng cho training

## 20. Cấu trúc một buổi học

Mỗi phase nên đi theo cùng một format:

1. Business Requirement.
2. Current Code.
3. What Changed?
4. Pain Point.
5. Why Current Design Fails.
6. Design Decision.
7. Pattern / Concept.
8. Refactoring.
9. Runtime Flow.
10. UML / Sequence Diagram.
11. Tests.
12. Trade-offs.
13. When NOT To Use It.
14. Production Considerations.
15. Questions For Team.

---

## 21. Câu hỏi gợi mở cho trainer

### Trước Strategy

> Nếu ngày mai thêm Teams, class nào phải sửa?

### Trước Factory

> Ai chịu trách nhiệm chọn concrete implementation?

### Trước Composite

> Một destination và một nhóm destination có thể dùng cùng abstraction không?

### Trước Routing Strategy

> Factory có nên đọc user preference không?

### Trước Queue

> Nếu Chatwork timeout 5 giây, HTTP request của chúng ta chịu ảnh hưởng thế nào?

### Trước Job per channel

> Slack đã thành công, Chatwork fail. Retry cái gì?

### Trước Idempotency

> Provider đã xử lý nhưng client timeout. Retry có an toàn không?

### Trước Observability

> Nếu người dùng báo không nhận được message, evidence đầu tiên bạn xem là gì?

---

# Phần XVII — Validation cuối khóa

## 22. Bài tập 1 — Thêm Microsoft Teams

Người học phải trả lời:

- Class nào thêm?
- Class nào sửa?
- Factory/Registry thay đổi gì?
- Router có cần đổi không?
- Database có cần đổi không?
- Tests nào cần thêm?
- Metrics/log có tự hoạt động không?

## 23. Bài tập 2 — Critical alert

Requirement:

> Slack và Chatwork phải cùng được gửi. SMS chỉ được fallback khi cả hai channel chính đều thất bại.

Người học phải tự xác định:

- Routing Policy.
- Delivery Policy.
- Failure state.
- Retry boundary.
- Idempotency boundary.

Nếu người học giải thích được **vì sao** thiết kế như vậy, thay vì chỉ code ra được, training đạt mục tiêu.

---

# Phần XVIII — Phiên bản kỹ thuật

## 24. Laravel 13

Project sử dụng Laravel 13.x và theo dõi minor/patch mới nhất của nhánh 13.x thay vì khóa cứng vào một patch cụ thể.

Laravel 13 được phát hành ngày 17/03/2026 và yêu cầu tối thiểu PHP 8.3. Repo demo nên dùng constraint framework kiểu `^13.0` để có thể nhận minor/patch compatible trong major 13.

Mọi claim liên quan runtime/framework API trong từng bài demo cần được đối chiếu lại với source/docs Laravel 13 tại thời điểm triển khai branch đó.

---

# Kết luận

Series này không dạy Design Pattern theo kiểu:

```text
Đây là Strategy.
Đây là Factory.
Hãy ghi nhớ UML.
```

Mà theo cách:

```text
Business Requirement
        ↓
Change Axis
        ↓
Coupling / Failure / State Pressure
        ↓
Stable Abstraction
        ↓
Pattern hoặc Runtime Mechanism
        ↓
Trade-off
        ↓
Production Evidence
```

Đây là tư duy quan trọng nhất mà tài liệu muốn truyền đạt.

## Database của curriculum

- Thiết kế persistence: [`docs/notification/database.md`](docs/notification/database.md).
- Branch cuối có migration minh họa trong `database/migrations/`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/notification`.

- Controller: `app/Http/Controllers/Labs/NotificationDemoController.php`
- View: `resources/views/notification/index.blade.php`
- CSS: `resources/css/features/notification.css`
- JavaScript: `resources/js/features/notification.js`
- Config: `config/notification.php`
- ENV prefix: `LAB_NOTIFICATION_*`
- Database: `docs/notification/database.md`
- Hướng dẫn triển khai: `docs/notification/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/notification/final
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/notification`
- Docs: `docs/notification/README.md`
- Implementation: `docs/notification/implementation-guide.md`
- Database: `docs/notification/database.md`
- Deployment: `docs/notification/deployment-guide.md`
- Review: `docs/notification/review-checklist.md`
