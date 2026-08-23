# Notification Branch Map

| Branch | Pressure chính | Khái niệm |
|---|---|---|
| `feat/notification/slack-baseline` | Một provider | Baseline / YAGNI |
| `feat/notification/chatwork-naive` | Provider thứ hai | Conditional complexity |
| `feat/notification/strategy` | Behavior variation | Strategy |
| `feat/notification/factory` | Runtime selection | Factory |
| `feat/notification/container` | Dependency graph | Laravel Container / DI |
| `feat/notification/registry` | Plugin-like extension | Registry |
| `feat/notification/multi-channel` | Nhiều destination | Composite / Broadcast |
| `feat/notification/routing` | User preference | Routing Strategy |
| `feat/notification/delivery-policy` | ALL/ANY/FALLBACK | Delivery Strategy |
| `feat/notification/queue` | External latency | Queue / Command |
| `feat/notification/partial-failure` | Mixed outcomes | State model |
| `feat/notification/per-channel-job` | Retry isolation | Failure boundary |
| `feat/notification/idempotency` | At-least-once delivery | Idempotency |
| `feat/notification/observability` | Production debugging | Structured evidence |
| `feat/notification/final` | Tổng hợp | Training checkpoint |

## Cách sử dụng khi training

```bash
git checkout feat/notification/chatwork-naive
git diff feat/notification/chatwork-naive..feat/notification/strategy
```

Không bắt đầu từ `final`. Hãy đi tuần tự để thấy requirement tạo pressure và pressure làm thay đổi architecture.
