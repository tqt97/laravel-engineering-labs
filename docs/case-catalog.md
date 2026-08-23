# Danh sách case theo 4 level

> 82 case mới được triển khai thành curriculum `baseline → invariant-safe → final` và executable module trên `main`.

## Level 1 — Cơ bản, dễ demo

| Case | Final branch | Trọng tâm | Docs |
|---|---|---|---|
| **Hồ sơ + avatar** | `feat/ho-so-plus-avatar/final` | Form Request, storage, transaction boundary | `docs/levels/level-1/ho-so-plus-avatar/README.md` |
| **Sổ địa chỉ** | `feat/so-ia-chi/final` | aggregate rule, unique/default invariant | `docs/levels/level-1/so-ia-chi/README.md` |
| **Wishlist** | `feat/wishlist/final` | composite unique, toggle command | `docs/levels/level-1/wishlist/README.md` |
| **Recently viewed** | `feat/recently-viewed/final` | ordered set, retention | `docs/levels/level-1/recently-viewed/README.md` |
| **Contact form anti-spam** | `feat/contact-form-anti-spam/final` | throttle, honeypot, idempotency | `docs/levels/level-1/contact-form-anti-spam/README.md` |
| **Draft/Publish bài viết** | `feat/draft-publish-bai-viet/final` | State, policy, scheduled publish | `docs/levels/level-1/draft-publish-bai-viet/README.md` |
| **Tagging bài viết** | `feat/tagging-bai-viet/final` | many-to-many, unique pivot | `docs/levels/level-1/tagging-bai-viet/README.md` |
| **Category tree** | `feat/category-tree/final` | tree invariant, recursive query | `docs/levels/level-1/category-tree/README.md` |
| **User locale** | `feat/user-locale/final` | Strategy/config fallback | `docs/levels/level-1/user-locale/README.md` |
| **Maintenance banner** | `feat/maintenance-banner/final` | Feature flag, time window | `docs/levels/level-1/maintenance-banner/README.md` |
| **Download one-time token** | `feat/download-one-time-token/final` | signed token, expiry, consume-once | `docs/levels/level-1/download-one-time-token/README.md` |
| **Referral code** | `feat/referral-code/final` | unique identity, immutable attribution | `docs/levels/level-1/referral-code/README.md` |

## Level 2 — Trung cấp, rất thường gặp

| Case | Final branch | Trọng tâm | Docs |
|---|---|---|---|
| **Guest cart → user cart** | `feat/guest-cart-user-cart/final` | merge policy, conflict resolution | `docs/levels/level-2/guest-cart-user-cart/README.md` |
| **Abandoned cart reminder** | `feat/abandoned-cart-reminder/final` | scheduler, idempotency, notification | `docs/levels/level-2/abandoned-cart-reminder/README.md` |
| **Order cancellation window** | `feat/order-cancellation-window/final` | State, Specification, policy | `docs/levels/level-2/order-cancellation-window/README.md` |
| **Return/refund workflow** | `feat/return-refund-workflow/final` | State machine, money, idempotency | `docs/levels/level-2/return-refund-workflow/README.md` |
| **Gift card balance** | `feat/gift-card-balance/final` | ledger, locking, integer money | `docs/levels/level-2/gift-card-balance/README.md` |
| **Store credit** | `feat/store-credit/final` | append-only ledger, reconciliation | `docs/levels/level-2/store-credit/README.md` |
| **Loyalty points** | `feat/loyalty-points/final` | ledger, expiry policy | `docs/levels/level-2/loyalty-points/README.md` |
| **Flash sale stock** | `feat/flash-sale-stock/final` | atomic update, lock, contention | `docs/levels/level-2/flash-sale-stock/README.md` |
| **Event seat reservation** | `feat/event-seat-reservation/final` | reservation, unique/expiry | `docs/levels/level-2/event-seat-reservation/README.md` |
| **Warehouse allocation** | `feat/warehouse-allocation/final` | Strategy, Specification | `docs/levels/level-2/warehouse-allocation/README.md` |
| **Split shipment** | `feat/split-shipment/final` | aggregate decomposition, state | `docs/levels/level-2/split-shipment/README.md` |
| **Tax calculation** | `feat/tax-calculation/final` | Strategy, Specification | `docs/levels/level-2/tax-calculation/README.md` |
| **Credit note** | `feat/credit-note/final` | immutable accounting document | `docs/levels/level-2/credit-note/README.md` |
| **Refund idempotency** | `feat/refund-idempotency/final` | idempotency key, reconciliation | `docs/levels/level-2/refund-idempotency/README.md` |
| **Image processing jobs** | `feat/image-processing-jobs/final` | Pipeline, job chain, failure isolation | `docs/levels/level-2/image-processing-jobs/README.md` |
| **Virus scan quarantine** | `feat/virus-scan-quarantine/final` | State, Adapter, quarantine | `docs/levels/level-2/virus-scan-quarantine/README.md` |
| **Export job + signed link** | `feat/export-job-plus-signed-link/final` | Queue, object storage, signed URL | `docs/levels/level-2/export-job-plus-signed-link/README.md` |
| **Magic link login** | `feat/magic-link-login/final` | token, expiry, replay prevention | `docs/levels/level-2/magic-link-login/README.md` |
| **TOTP MFA** | `feat/totp-mfa/final` | Strategy, secret protection | `docs/levels/level-2/totp-mfa/README.md` |
| **Recovery codes** | `feat/recovery-codes/final` | hashing, atomic consume | `docs/levels/level-2/recovery-codes/README.md` |
| **API token scopes** | `feat/api-token-scopes/final` | capability/policy, rotation | `docs/levels/level-2/api-token-scopes/README.md` |
| **API key rotation** | `feat/api-key-rotation/final` | key lifecycle, grace window | `docs/levels/level-2/api-key-rotation/README.md` |
| **Comment moderation** | `feat/comment-moderation/final` | State, Policy, audit | `docs/levels/level-2/comment-moderation/README.md` |
| **Mention notifications** | `feat/mention-notifications/final` | parsing, dedupe, events | `docs/levels/level-2/mention-notifications/README.md` |
| **Scheduled publish** | `feat/scheduled-publish/final` | scheduler idempotency | `docs/levels/level-2/scheduled-publish/README.md` |
| **Queue priority** | `feat/queue-priority/final` | queue partitioning, fairness | `docs/levels/level-2/queue-priority/README.md` |
| **Scheduled job dedupe** | `feat/scheduled-job-dedupe/final` | lock, idempotent command | `docs/levels/level-2/scheduled-job-dedupe/README.md` |
| **Per-tenant invoice number** | `feat/per-tenant-invoice-number/final` | sequence, composite unique | `docs/levels/level-2/per-tenant-invoice-number/README.md` |
| **Data masking** | `feat/data-masking/final` | Decorator, policy | `docs/levels/level-2/data-masking/README.md` |
| **Secret/PII encryption** | `feat/secret-pii-encryption/final` | encryption boundary, versioned key | `docs/levels/level-2/secret-pii-encryption/README.md` |

## Level 3 — Senior / Reliability

| Case | Final branch | Trọng tâm | Docs |
|---|---|---|---|
| **Deadlock reproduction** | `feat/deadlock-reproduction/final` | lock ordering, deadlock retry | `docs/levels/level-3/deadlock-reproduction/README.md` |
| **Lock timeout** | `feat/lock-timeout/final` | timeout budget, rollback | `docs/levels/level-3/lock-timeout/README.md` |
| **SKIP LOCKED worker** | `feat/skip-locked-worker/final` | queue table, work stealing | `docs/levels/level-3/skip-locked-worker/README.md` |
| **Optimistic vs pessimistic** | `feat/optimistic-vs-pessimistic/final` | versioning, lock trade-off | `docs/levels/level-3/optimistic-vs-pessimistic/README.md` |
| **Poison queue message** | `feat/poison-queue-message/final` | bounded retry, DLQ/failed_jobs | `docs/levels/level-3/poison-queue-message/README.md` |
| **Retry storm** | `feat/retry-storm/final` | jitter, backoff, circuit breaker | `docs/levels/level-3/retry-storm/README.md` |
| **Circuit half-open** | `feat/circuit-half-open/final` | probe policy, state machine | `docs/levels/level-3/circuit-half-open/README.md` |
| **Bulkhead isolation** | `feat/bulkhead-isolation/final` | concurrency pool isolation | `docs/levels/level-3/bulkhead-isolation/README.md` |
| **Adaptive backpressure** | `feat/adaptive-backpressure/final` | admission control, concurrency limit | `docs/levels/level-3/adaptive-backpressure/README.md` |
| **Cache versioning** | `feat/cache-versioning/final` | namespace/version key | `docs/levels/level-3/cache-versioning/README.md` |
| **Stale-while-revalidate** | `feat/stale-while-revalidate/final` | stale serving, async refresh | `docs/levels/level-3/stale-while-revalidate/README.md` |
| **Read-your-writes** | `feat/read-your-writes/final` | primary stickiness, consistency policy | `docs/levels/level-3/read-your-writes/README.md` |
| **Webhook key rotation** | `feat/webhook-key-rotation/final` | multiple key verification window | `docs/levels/level-3/webhook-key-rotation/README.md` |
| **Event schema versioning** | `feat/event-schema-versioning/final` | envelope/version/upcaster | `docs/levels/level-3/event-schema-versioning/README.md` |
| **Outbox cleanup** | `feat/outbox-cleanup/final` | retention, partition/archival | `docs/levels/level-3/outbox-cleanup/README.md` |
| **Saga timeout** | `feat/saga-timeout/final` | timeout, compensation | `docs/levels/level-3/saga-timeout/README.md` |
| **Compensation failure** | `feat/compensation-failure/final` | retry/reconcile/manual intervention | `docs/levels/level-3/compensation-failure/README.md` |
| **Tamper-evident audit** | `feat/tamper-evident-audit/final` | hash chain, append-only policy | `docs/levels/level-3/tamper-evident-audit/README.md` |
| **GDPR erase vs legal hold** | `feat/gdpr-erase-vs-legal-hold/final` | retention policy, anonymization | `docs/levels/level-3/gdpr-erase-vs-legal-hold/README.md` |
| **Multi-tenant noisy neighbor** | `feat/multi-tenant-noisy-neighbor/final` | quota, queue/db isolation | `docs/levels/level-3/multi-tenant-noisy-neighbor/README.md` |
| **Distributed rate limit** | `feat/distributed-rate-limit/final` | Redis atomic algorithm | `docs/levels/level-3/distributed-rate-limit/README.md` |
| **Lease + fencing token** | `feat/lease-plus-fencing-token/final` | fencing token | `docs/levels/level-3/lease-plus-fencing-token/README.md` |
| **Multipart object upload** | `feat/multipart-object-upload/final` | object storage multipart | `docs/levels/level-3/multipart-object-upload/README.md` |
| **CDN signed URL rotation** | `feat/cdn-signed-url-rotation/final` | key version/grace period | `docs/levels/level-3/cdn-signed-url-rotation/README.md` |

## Level 4 — Architecture / System Design

| Case | Final branch | Trọng tâm | Docs |
|---|---|---|---|
| **Cross-module transaction** | `feat/cross-module-transaction/final` | module API, transaction ownership | `docs/levels/level-4/cross-module-transaction/README.md` |
| **Anti-corruption layer** | `feat/anti-corruption-layer/final` | Adapter, Mapper, ACL | `docs/levels/level-4/anti-corruption-layer/README.md` |
| **BFF cho web/mobile** | `feat/bff-cho-web-mobile/final` | API composition, boundary | `docs/levels/level-4/bff-cho-web-mobile/README.md` |
| **CQRS read model** | `feat/cqrs-read-model/final` | projection, eventual consistency | `docs/levels/level-4/cqrs-read-model/README.md` |
| **Search projection** | `feat/search-projection/final` | Outbox, projection/rebuild | `docs/levels/level-4/search-projection/README.md` |
| **Event-driven reservation** | `feat/event-driven-reservation/final` | events, idempotent consumer | `docs/levels/level-4/event-driven-reservation/README.md` |
| **Workflow process manager** | `feat/workflow-process-manager/final` | durable state machine | `docs/levels/level-4/workflow-process-manager/README.md` |
| **Canary config rollout** | `feat/canary-config-rollout/final` | feature flag, observability | `docs/levels/level-4/canary-config-rollout/README.md` |
| **Zero-downtime index** | `feat/zero-downtime-index/final` | concurrent index/build strategy | `docs/levels/level-4/zero-downtime-index/README.md` |
| **Feature flag lifecycle** | `feat/feature-flag-lifecycle/final` | ownership, expiry, cleanup | `docs/levels/level-4/feature-flag-lifecycle/README.md` |
| **Secret rotation platform** | `feat/secret-rotation-platform/final` | versioning, distribution | `docs/levels/level-4/secret-rotation-platform/README.md` |
| **Trace propagation** | `feat/trace-propagation/final` | correlation/trace context | `docs/levels/level-4/trace-propagation/README.md` |
| **SLO/Error budget** | `feat/slo-error-budget/final` | SLI, SLO, shedding | `docs/levels/level-4/slo-error-budget/README.md` |
| **Data partitioning** | `feat/data-partitioning/final` | partition key, hot partition | `docs/levels/level-4/data-partitioning/README.md` |
| **Tenant sharding** | `feat/tenant-sharding/final` | routing, migration, operational cost | `docs/levels/level-4/tenant-sharding/README.md` |
| **UUIDv7/Snowflake IDs** | `feat/uuidv7-snowflake-ids/final` | ordering, uniqueness, DB index | `docs/levels/level-4/uuidv7-snowflake-ids/README.md` |

