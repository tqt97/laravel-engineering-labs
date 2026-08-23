# Roadmap — Các case thực tế tiếp theo

Danh sách này ưu tiên bài toán Laravel/PHP gần gũi trong công việc, có invariant/failure rõ và có thể tiến hóa từ code dễ hiểu tới kiến trúc production.

## Level 1 — Cơ bản, dễ demo

| Case | Vấn đề thực tế | Kiến thức chính |
|---|---|---|
| Hồ sơ + avatar | cập nhật profile/file đồng bộ | Form Request, storage, transaction boundary |
| Sổ địa chỉ | default address chỉ có một | aggregate rule, unique/default invariant |
| Wishlist | tránh duplicate favorite | composite unique, toggle command |
| Recently viewed | giới hạn N item/user | ordered set, retention |
| Contact form anti-spam | double-submit/bot | throttle, honeypot, idempotency |
| Draft/Publish bài viết | draft không public | State, policy, scheduled publish |
| Tagging bài viết | duplicate pivot/tag normalization | many-to-many, unique pivot |
| Category tree | parent/child/cycle | tree invariant, recursive query |
| User locale | fallback locale | Strategy/config fallback |
| Maintenance banner | schedule + audience | Feature flag, time window |
| Download one-time token | link chỉ dùng một lần | signed token, expiry, consume-once |
| Referral code | unique code + attribution | unique identity, immutable attribution |

## Level 2 — Trung cấp, rất thường gặp

| Case | Vấn đề thực tế | Kiến thức chính |
|---|---|---|
| Guest cart → user cart | login rồi merge giỏ | merge policy, conflict resolution |
| Abandoned cart reminder | gửi đúng một lần theo window | scheduler, idempotency, notification |
| Order cancellation window | chỉ hủy trong N phút/trạng thái | State, Specification, policy |
| Return/refund workflow | partial return/refund | State machine, money, idempotency |
| Gift card balance | concurrent spend | ledger, locking, integer money |
| Store credit | credit/debit/audit | append-only ledger, reconciliation |
| Loyalty points | earn/redeem/expire | ledger, expiry policy |
| Flash sale stock | hàng ít/request lớn | atomic update, lock, contention |
| Event seat reservation | giữ ghế có TTL | reservation, unique/expiry |
| Warehouse allocation | chọn kho phù hợp | Strategy, Specification |
| Split shipment | một order nhiều shipment | aggregate decomposition, state |
| Tax calculation | rule theo vùng/loại hàng | Strategy, Specification |
| Credit note | sửa invoice không mutate lịch sử | immutable accounting document |
| Refund idempotency | retry không refund 2 lần | idempotency key, reconciliation |
| Image processing jobs | thumbnail nhiều size | Pipeline, job chain, failure isolation |
| Virus scan quarantine | file chưa an toàn không public | State, Adapter, quarantine |
| Export job + signed link | export lâu và download an toàn | Queue, object storage, signed URL |
| Magic link login | passwordless link một lần | token, expiry, replay prevention |
| TOTP MFA | verify window/recovery | Strategy, secret protection |
| Recovery codes | code dùng một lần | hashing, atomic consume |
| API token scopes | token chỉ được quyền cần thiết | capability/policy, rotation |
| API key rotation | old/new key overlap | key lifecycle, grace window |
| Comment moderation | pending/approved/rejected | State, Policy, audit |
| Mention notifications | `@user` không gửi trùng | parsing, dedupe, events |
| Scheduled publish | worker chạy lặp không publish lại | scheduler idempotency |
| Queue priority | urgent job không bị bulk job chặn | queue partitioning, fairness |
| Scheduled job dedupe | cron nhiều node | lock, idempotent command |
| Per-tenant invoice number | unique theo tenant/year | sequence, composite unique |
| Data masking | log/export không lộ PII | Decorator, policy |
| Secret/PII encryption | key rotation | encryption boundary, versioned key |

## Level 3 — Senior / Reliability

| Case | Failure cần tái hiện | Kiến thức chính |
|---|---|---|
| Deadlock reproduction | hai transaction lock ngược thứ tự | lock ordering, deadlock retry |
| Lock timeout | transaction giữ lock quá lâu | timeout budget, rollback |
| `SKIP LOCKED` worker | nhiều worker lấy cùng task | queue table, work stealing |
| Optimistic vs pessimistic | contention thay đổi theo workload | versioning, lock trade-off |
| Poison queue message | job fail vô hạn | bounded retry, DLQ/failed_jobs |
| Retry storm | provider down, mọi worker retry | jitter, backoff, circuit breaker |
| Circuit half-open | provider hồi phục | probe policy, state machine |
| Bulkhead isolation | API A chậm kéo sập API B | concurrency pool isolation |
| Adaptive backpressure | downstream chậm | admission control, concurrency limit |
| Cache versioning | deploy/schema đổi làm cache cũ lỗi | namespace/version key |
| Stale-while-revalidate | tránh stampede | stale serving, async refresh |
| Read-your-writes | replica lag sau update | primary stickiness, consistency policy |
| Webhook key rotation | sender đổi signing secret | multiple key verification window |
| Event schema versioning | consumer cũ nhận event mới | envelope/version/upcaster |
| Outbox cleanup | outbox tăng vô hạn | retention, partition/archival |
| Saga timeout | step không bao giờ trả lời | timeout, compensation |
| Compensation failure | rollback business cũng fail | retry/reconcile/manual intervention |
| Tamper-evident audit | audit record bị sửa | hash chain, append-only policy |
| GDPR erase vs legal hold | delete nhưng phải giữ chứng từ | retention policy, anonymization |
| Multi-tenant noisy neighbor | tenant lớn chiếm resource | quota, queue/db isolation |
| Distributed rate limit | nhiều app node | Redis atomic algorithm |
| Lease + fencing token | lock hết hạn nhưng worker cũ vẫn chạy | fencing token |
| Multipart object upload | upload GB, retry từng part | object storage multipart |
| CDN signed URL rotation | key đổi nhưng link cũ còn hiệu lực | key version/grace period |

## Level 4 — Architecture / System Design

| Case | Mục tiêu kiến trúc | Kiến thức chính |
|---|---|---|
| Cross-module transaction | modular monolith vẫn cần atomicity | module API, transaction ownership |
| Anti-corruption layer | legacy/external model khác domain | Adapter, Mapper, ACL |
| BFF cho web/mobile | payload/use case khác nhau | API composition, boundary |
| CQRS read model | read shape khác write model đáng kể | projection, eventual consistency |
| Search projection | DB commit nhưng index async | Outbox, projection/rebuild |
| Event-driven reservation | order/inventory tách boundary | events, idempotent consumer |
| Workflow process manager | nhiều step lâu dài | durable state machine |
| Canary config rollout | config mới chỉ cho % traffic | feature flag, observability |
| Zero-downtime index | index lớn production | concurrent index/build strategy |
| Feature flag lifecycle | flag cũ thành technical debt | ownership, expiry, cleanup |
| Secret rotation platform | nhiều service cần đổi secret | versioning, distribution |
| Trace propagation | request → queue → external API | correlation/trace context |
| SLO/Error budget | quyết định reliability bằng evidence | SLI, SLO, shedding |
| Data partitioning | table quá lớn | partition key, hot partition |
| Tenant sharding | scale tenant độc lập | routing, migration, operational cost |
| UUIDv7/Snowflake IDs | ID phân tán và locality | ordering, uniqueness, DB index |

## 12 case nên triển khai tiếp theo

1. Guest cart merge.
2. Order cancellation window.
3. Return/refund workflow.
4. Gift card ledger concurrency.
5. Flash-sale stock.
6. Seat reservation TTL.
7. Deadlock reproduction + retry.
8. `SKIP LOCKED` worker pool.
9. Queue poison message + DLQ workflow.
10. Read-your-writes với replica lag.
11. Event schema versioning.
12. Tamper-evident audit log.

Chuỗi này nâng độ khó dần nhưng vẫn giữ business context rất quen thuộc, đồng thời bổ sung những failure mode mà các curriculum hiện tại chưa đào sâu đủ.
