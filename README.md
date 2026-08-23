# Laravel Engineering Lab

Laravel Engineering Lab là repository dùng để training, demo và nghiên cứu các bài toán kỹ thuật thực tế trong PHP/Laravel.

Repo không được tổ chức theo kiểu mỗi pattern là một folder độc lập rồi đặt code mẫu tĩnh bên trong. Thay vào đó, mỗi **bài toán kỹ thuật** được phát triển trên một chuỗi branch và commit thể hiện quá trình kiến trúc tiến hóa từ implementation đơn giản đến solution production-like.

Mục tiêu là để người học có thể checkout từng mốc, đọc code trước/sau, xem diff và hiểu **vì sao kiến trúc phải thay đổi**.

---

## Triết lý của repository

```text
Không bắt đầu bằng Pattern.

Business Problem
      ↓
Naive Solution
      ↓
Change / Failure Pressure
      ↓
Code Smell / Coupling
      ↓
Design Decision
      ↓
Pattern / Mechanism
      ↓
Trade-off
      ↓
Production Architecture
```

Một pattern chỉ được đưa vào khi nó giải quyết một vấn đề thực tế.

---

## Công nghệ

- Laravel 13.x.
- PHP 8.3+.
- PostgreSQL cho các bài cần database/concurrency.
- Redis cho Queue/Cache/Lock khi phù hợp.
- Laravel Queue/Horizon khi bài toán cần async processing.
- Pest/PHPUnit cho test.
- Docker/Sail cho môi trường reproducible nếu project con cần.

Laravel 13 được phát hành ngày 17/03/2026; repo sử dụng constraint `^13.0` và tại mỗi thời điểm triển khai sẽ kiểm tra lại source/docs nhánh Laravel 13.x mới nhất.

---

# Branch Strategy

Repository này ưu tiên branch như một phần của tài liệu học tập.

Không coi branch chỉ là workflow Git tạm thời.

## 1. Main branch

```text
main
```

`main` chỉ chứa:

- README tổng.
- Quy ước repo.
- Documentation index.
- Shared tooling tối thiểu nếu thật sự cần.

`main` không chứa implementation cuối của mọi bài toán để tránh các demo chồng chéo nhau.

---

## 2. Mỗi bài toán có một namespace branch riêng

Ví dụ:

```text
feat/notification/*
feat/idempotency/*
feat/concurrency/*
feat/booking/*
feat/queue/*
feat/cache/*
feat/locking/*
feat/outbox/*
```

Mỗi nhóm branch đại diện cho **một case study hoàn chỉnh**.

---

# Notification Case Study

Case đầu tiên:

> Multi-channel Notification System — Factory, Strategy và Architecture Evolution.

Tài liệu đầy đủ:

```text
docs/notification-pattern-training.md
```

---

## Notification branch evolution

Không nên chỉ có:

```text
feat/notification
```

mà nên có các branch nhỏ theo từng pressure của bài toán.

Đề xuất:

```text
feat/notification/slack-baseline

feat/notification/chatwork-naive

feat/notification/strategy

feat/notification/factory

feat/notification/container

feat/notification/registry

feat/notification/multi-channel

feat/notification/routing

feat/notification/delivery-policy

feat/notification/queue

feat/notification/partial-failure

feat/notification/per-channel-job

feat/notification/idempotency

feat/notification/observability

feat/notification/final
```

---

## Branch dependency

```text
main
  │
  └── feat/notification/slack-baseline
          │
          └── feat/notification/chatwork-naive
                  │
                  └── feat/notification/strategy
                          │
                          └── feat/notification/factory
                                  │
                                  └── feat/notification/container
                                          │
                                          └── ...
                                                  │
                                                  └── feat/notification/final
```

Mỗi branch phải được tạo từ branch ngay trước nó để Git history thể hiện đúng evolution.

---

# Vì sao không dùng branch kiểu `feat/notification/slack` và `feat/notification/chatwork` như hai feature song song?

Có thể dùng cách đó nếu Slack và Chatwork là hai feature độc lập.

Nhưng với repository training này, mục tiêu là thể hiện **evolution story**.

Do đó branch nên mô tả trạng thái kiến trúc:

```text
slack-baseline
chatwork-naive
strategy
factory
queue
idempotency
```

thay vì chỉ mô tả provider.

Người học sẽ hiểu được:

```text
Requirement changed
      ↓
Architecture changed
```

---

# Commit Strategy

Mỗi branch phải có nhiều commit nhỏ, có chủ đích và đọc được như lịch sử thiết kế.

Không commit một lần toàn bộ solution.

## Commit message convention

Sử dụng Conventional Commits theo hướng semantic và chuyên nghiệp:

```text
feat(notification): add baseline Slack delivery

feat(notification): add naive Chatwork branching

refactor(notification): extract channel strategy contract

feat(notification): add Slack channel strategy

feat(notification): add Chatwork channel strategy

refactor(notification): centralize channel resolution in factory

refactor(notification): delegate object construction to Laravel container

feat(notification): support multi-channel broadcast delivery

feat(notification): add user preference routing policy

feat(notification): introduce delivery policy strategies

feat(notification): dispatch notification delivery asynchronously

refactor(notification): isolate retries per delivery channel

feat(notification): persist delivery and attempt states

feat(notification): add idempotent delivery handling

feat(notification): add notification delivery observability

test(notification): cover partial delivery failure

docs(notification): document architecture evolution
```

---

## Commit rules

Mỗi commit phải:

1. Chỉ giải quyết một ý chính.
2. Build/test được nếu có thể.
3. Không trộn refactor lớn với feature khác.
4. Có message mô tả intent thay vì mô tả file thay đổi.
5. Cho phép trainer dùng `git show` để giải thích một design decision.

---

# Cách học bằng Git

Ví dụ xem code trước Strategy:

```bash
git checkout feat/notification/chatwork-naive
```

Xem code sau Strategy:

```bash
git checkout feat/notification/strategy
```

So sánh:

```bash
git diff \
    feat/notification/chatwork-naive \
    feat/notification/strategy
```

Xem riêng commit quyết định kiến trúc:

```bash
git log --oneline --decorate --graph
```

```bash
git show <commit-hash>
```

Đây là một phần chính thức của learning workflow.

---

# Notification Roadmap

| Level | Branch | Vấn đề | Giải pháp |
|---|---|---|---|
| 0 | `slack-baseline` | Chỉ Slack | Simple implementation |
| 1 | `chatwork-naive` | Provider thứ hai | Expose code smell |
| 2 | `strategy` | Behavior variation | Strategy |
| 3 | `factory` | Runtime selection | Factory |
| 4 | `container` | Dependency graph | Laravel Container |
| 5 | `registry` | Plugin-like extensibility | Registry |
| 6 | `multi-channel` | Nhiều destination | Composite/Broadcast |
| 7 | `routing` | User preference | Routing Strategy |
| 8 | `delivery-policy` | ALL/ANY/FALLBACK | Delivery Strategy |
| 9 | `queue` | External latency | Queue |
| 10 | `partial-failure` | Distributed state | Delivery model |
| 11 | `per-channel-job` | Failure isolation | Job per channel |
| 12 | `idempotency` | Duplicate retry | Idempotency |
| 13 | `observability` | Production debugging | Logs/Metrics/Audit |
| 14 | `final` | Reference state | Final architecture |

---

# Quy tắc cho các case study tương lai

Mỗi bài toán mới phải trả lời được:

1. Business problem là gì?
2. Baseline đơn giản nhất là gì?
3. Change axis nằm ở đâu?
4. Coupling nào xuất hiện?
5. Failure mode nào đáng quan tâm?
6. State nào cần model?
7. Pattern có thật sự cần không?
8. Runtime mechanism nào của Laravel được sử dụng?
9. Trade-off là gì?
10. Production evidence dùng để debug là gì?

---

# Case study dự kiến

## Notification

```text
Factory
Strategy
Composite
Routing
Queue
Retry
Idempotency
Observability
```

## Idempotency

Các case có thể gồm:

```text
Payment callback
Webhook processing
Queue retry
API command
External provider timeout
```

## Concurrency

```text
Race condition
Lost update
Database lock
Atomic update
Redis lock
Optimistic locking
```

## Booking

```text
Seat/room availability
Double booking
Transaction boundary
Pessimistic locking
Idempotent reservation
Expiration
Queue/event integration
```

## Outbox

```text
Database commit + event publication
Dual-write problem
Outbox table
Publisher worker
Retry
Idempotent consumer
```

Các case study không bắt buộc dùng cùng một pattern. Pattern phải xuất hiện từ problem pressure.

---

# Documentation Rule

Mỗi case study phải có tài liệu tiếng Việt hoàn chỉnh theo template:

```text
Business Requirement
Current Architecture
What Changed?
Pain Point
Failure Mode
Design Decision
Pattern / Mechanism
Code Before
Code After
Runtime Flow
UML
Sequence Diagram
State Model
Tests
Trade-offs
When NOT To Use It
Production Considerations
Questions For Team
```

Tài liệu phải đủ rõ để người đọc không cần trainer đứng cạnh vẫn hiểu được bài toán.

---

# Coding Rule

- Ưu tiên code rõ ràng trước clever code.
- Không dùng pattern chỉ để chứng minh pattern tồn tại.
- Không tạo interface nếu không có boundary hợp lý.
- Không dùng Repository mặc định cho mọi persistence.
- Tách business policy khỏi infrastructure mechanism.
- Tách provider behavior khỏi routing decision.
- Retry boundary phải gần failure boundary.
- Retry external side effect phải xem xét idempotency.
- Production feature phải có evidence để debug.
- Mọi behavior quan trọng phải có test.

---

# Testing Rule

Các branch nâng cấp phải có test cho behavior mới hoặc failure mode mới.

Ví dụ Notification:

```text
sends notification through Slack
sends notification through Chatwork
resolves provider through factory
supports multiple channels
routes by user preference
supports ALL delivery
supports FALLBACK delivery
records partial failure
retries only failed channel
prevents duplicate delivery on retry
records observable delivery attempts
```

---

# Laravel Version Policy

Repository theo Laravel 13.x.

Không phụ thuộc một patch cố định trong tài liệu lâu dài.

Mỗi lần bắt đầu hoặc cập nhật case study:

1. Kiểm tra official Laravel 13 documentation.
2. Kiểm tra framework 13.x source/changelog.
3. Xác nhận API đang dùng vẫn tồn tại.
4. Ghi lại version đã test trong branch/tag nếu cần reproducibility.

---

# Mục tiêu dài hạn

Repository này hướng tới trở thành một **Laravel Engineering Architecture Lab**, nơi mỗi branch kể một câu chuyện kỹ thuật thực tế:

```text
Problem
  ↓
Naive Implementation
  ↓
Pressure
  ↓
Architecture Decision
  ↓
Refactor
  ↓
Failure
  ↓
Production Solution
```

Người học không chỉ checkout code để copy.

Họ checkout một **quá trình tư duy kỹ thuật**.

## Curriculum mở rộng

Danh mục tất cả case study và branch cuối được duy trì tại `docs/curriculum-index.md`. Mỗi case phải độc lập từ `main`, có feature docs, changelog và diff guide riêng.
