# Notification Case Study Changelog

Changelog này đi cùng chuỗi branch `feat/notification/*`. Mỗi mốc ghi lại **requirement → pressure → quyết định thiết kế → test** để history có thể dùng trực tiếp khi training.

## feat/notification/slack-baseline

### Requirement
- Khi deployment production thất bại, hệ thống gửi một message tới Slack.

### Design
- Dùng `NotificationService` gọi Slack webhook trực tiếp.
- Chưa tạo Strategy/Factory vì hiện chỉ có một behavior; abstraction ở thời điểm này sẽ là premature abstraction.

### Added
- Laravel 13 project skeleton với constraint `laravel/framework:^13.0` và PHP `^8.3`.
- Cấu hình Slack webhook trong `config/services.php`.
- `NotificationService` baseline.
- Feature test dùng `Http::fake()` để không gọi Slack thật.

### Training checkpoint
- Hỏi người học: "Nếu hệ thống chỉ có Slack, Strategy/Factory mang lại giá trị gì ngay lúc này?"
- Kỳ vọng: chưa có pressure đủ lớn; code đơn giản là lựa chọn phù hợp.

## feat/notification/chatwork-naive

### Requirement
- Team có thể chọn Slack hoặc Chatwork.

### Pressure
- `NotificationService` bắt đầu biết authentication, endpoint và payload của nhiều provider.
- Conditional branching tăng theo số channel.

### Design
- Cố ý giữ implementation `if` theo provider để tạo một code smell có thật trước khi refactor.
- Đây là branch dùng để hỏi: "Nếu thêm Teams, Email thì class nào tiếp tục phình?"

### Added
- Chatwork delivery và feature test.
- Slack test cập nhật theo runtime channel selection.

## feat/notification/strategy

### Requirement
- Provider behavior phải mở rộng mà `NotificationService` không chứa provider-specific code.

### Design pressure
- Change axis là **HOW TO SEND**.

### Decision
- Introduce `NotificationChannel` Strategy contract.
- Slack và Chatwork encapsulate behavior riêng; service chỉ phụ thuộc abstraction.

### Benefit
- Provider-specific auth/payload/error boundary không còn nằm trong orchestration service.
- Test từng behavior độc lập hơn.

## feat/notification/factory

### Requirement
- Channel được chọn runtime từ một identifier ổn định.

### Pressure
- Sau Strategy, conditional selection vẫn có thể bị rải rác ở controller/job/service.

### Decision
- Centralize selection vào `NotificationChannelFactory`.
- Strategy trả lời **gửi như thế nào**; Factory trả lời **chọn implementation nào**.

## feat/notification/container

### Pressure
- Factory không nên biết toàn bộ dependency graph khi provider bắt đầu cần HTTP client, config, logger hoặc adapter.

### Decision
- Factory giữ selection responsibility.
- Laravel Service Container giữ construction responsibility.

### Training checkpoint
- Phân biệt `Factory = chọn object` và `Container = dựng object graph`.

## feat/notification/registry

### Requirement
- Cho phép provider được đăng ký tập trung theo kiểu plugin-like thay vì mở rộng `match` mãi mãi.

### Decision
- `ChannelRegistry` ánh xạ `ChannelType` → implementation class.
- `AppServiceProvider` đăng ký provider; Factory chỉ resolve qua Registry.

### Boundary
- Registry là lựa chọn có chủ đích, không phải replacement mặc định cho `match`. Với ít provider cố định, `match` vẫn đơn giản và dễ đọc hơn.

## feat/notification/multi-channel

### Requirement
- Một notification có thể gửi đồng thời Slack + Chatwork.

### Decision
- Introduce `BroadcastChannel` theo Composite: một channel đơn và một nhóm channel cùng implement `NotificationChannel`.
- Factory có `makeMany()` tạo object graph broadcast.

### Trade-off
- Nếu orchestration chỉ có một `foreach` đơn giản và không phải domain concept, Composite có thể là over-engineering. Branch này tồn tại để minh họa khi multi-channel trở thành behavior cần đóng gói.

## feat/notification/routing

### Requirement
- Channel không còn do controller hard-code; recipient/event preference quyết định destination.

### Decision
- Tách `NotificationRoutingStrategy` khỏi Factory.
- Router trả lời **WHERE TO SEND**; Factory vẫn chỉ trả lời **HOW TO RESOLVE IMPLEMENTATION**.

### Guardrail
- Không cho Factory đọc DB/user preference/severity; business routing không thuộc object construction.

## feat/notification/delivery-policy

### Requirement
- Multi-channel có ba semantics khác nhau: `ALL`, `ANY`, `FALLBACK`.

### Decision
- Model `DeliveryPolicy` riêng thay vì suy luận từ danh sách channels.
- Mỗi semantics là một `DeliveryStrategy`.

### Learning point
- Provider Strategy = **HOW provider sends**.
- Routing Strategy = **WHERE notification goes**.
- Delivery Strategy = **HOW multiple destinations are coordinated**.

## feat/notification/queue

### Pressure
- External provider latency không được phép quyết định HTTP request latency.

### Decision
- Delivery được chuyển sang `SendNotificationJob` (`ShouldQueue`).
- Retry/backoff/timeout được khai báo rõ để training nhìn thấy runtime semantics.

### Benefit
- Request path tách khỏi provider I/O.
- Đây là bước chuyển từ design pattern sang runtime architecture.

## feat/notification/partial-failure

### Pressure
- Slack có thể thành công trong khi Chatwork thất bại; `bool success` không mô tả đủ trạng thái hệ thống phân tán.

### Decision
- Persist `Notification` và từng `NotificationDelivery`.
- Tách overall state (`SUCCESS/PARTIAL_SUCCESS/FAILED`) khỏi per-channel state (`PENDING/PROCESSING/SENT/RETRYING/FAILED`).

### Benefit
- Có evidence để retry đúng channel, audit và giải thích partial failure.

## feat/notification/per-channel-job

### Pressure
- Retry một job chứa nhiều provider có thể gửi lại channel đã thành công.

### Decision
- Mỗi `NotificationDelivery` là một queue job độc lập.
- Failure boundary và retry boundary trùng nhau ở cấp channel delivery.

### Principle
> Retry boundary nên càng gần failure boundary càng tốt.

## feat/notification/idempotency

### Pressure
- Provider có thể nhận request thành công nhưng client timeout; queue retry có nguy cơ tạo duplicate side effect.

### Decision
- Mỗi delivery có `idempotency_key` unique ở database.
- Job lock row và short-circuit nếu delivery đã `SENT`.

### Boundary quan trọng
- Local idempotency ngăn worker xử lý lại delivery đã ghi nhận thành công.
- Với provider hỗ trợ idempotency key, key này phải được truyền ra external API; nếu provider không hỗ trợ, exactly-once end-to-end không thể được hứa tuyệt đối.

### Correctness note — local concurrency
- Shared cache lock serialize các worker cùng xử lý một `idempotency_key` trong local system.
- Row status được đọc lại bên trong lock và `SENT` sẽ short-circuit.
- Nếu process chết **sau khi provider đã tạo side effect nhưng trước khi local DB ghi `SENT`**, local lock không thể chứng minh exactly-once. Provider-side idempotency key hoặc reconciliation vẫn cần nếu domain yêu cầu guarantee mạnh hơn.

## feat/notification/observability

### Requirement
- Khi user báo "không nhận được notification", team phải truy được lifecycle thay vì đoán.

### Decision
- Structured logs theo `notification_id`, `delivery_id`, `channel`, `attempt`, `idempotency_key`.
- Ghi các event `started`, `sent`, `attempt_failed`, `failed`, `skipped_already_sent` và duration.

### Benefit
- Runtime evidence trở thành một phần của architecture, không phải logging bổ sung sau cùng.

## feat/notification/final

### Final checkpoint
- Không thêm pattern mới.
- Chốt branch map và cách dùng Git history như curriculum.
- Người học phải tự giải bài cuối: thêm Teams; sau đó thiết kế critical notification `Slack + Chatwork`, chỉ fallback Email khi cả hai primary path không đạt delivery policy.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
