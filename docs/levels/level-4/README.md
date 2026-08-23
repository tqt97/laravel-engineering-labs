# Level 4 — Architecture / System Design

- [Cross-module transaction](cross-module-transaction/README.md) — modular monolith vẫn cần atomicity — **module API, transaction ownership**
- [Anti-corruption layer](anti-corruption-layer/README.md) — legacy/external model khác domain — **Adapter, Mapper, ACL**
- [BFF cho web/mobile](bff-cho-web-mobile/README.md) — payload/use case khác nhau — **API composition, boundary**
- [CQRS read model](cqrs-read-model/README.md) — read shape khác write model đáng kể — **projection, eventual consistency**
- [Search projection](search-projection/README.md) — DB commit nhưng index async — **Outbox, projection/rebuild**
- [Event-driven reservation](event-driven-reservation/README.md) — order/inventory tách boundary — **events, idempotent consumer**
- [Workflow process manager](workflow-process-manager/README.md) — nhiều step lâu dài — **durable state machine**
- [Canary config rollout](canary-config-rollout/README.md) — config mới chỉ cho % traffic — **feature flag, observability**
- [Zero-downtime index](zero-downtime-index/README.md) — index lớn production — **concurrent index/build strategy**
- [Feature flag lifecycle](feature-flag-lifecycle/README.md) — flag cũ thành technical debt — **ownership, expiry, cleanup**
- [Secret rotation platform](secret-rotation-platform/README.md) — nhiều service cần đổi secret — **versioning, distribution**
- [Trace propagation](trace-propagation/README.md) — request → queue → external API — **correlation/trace context**
- [SLO/Error budget](slo-error-budget/README.md) — quyết định reliability bằng evidence — **SLI, SLO, shedding**
- [Data partitioning](data-partitioning/README.md) — table quá lớn — **partition key, hot partition**
- [Tenant sharding](tenant-sharding/README.md) — scale tenant độc lập — **routing, migration, operational cost**
- [UUIDv7/Snowflake IDs](uuidv7-snowflake-ids/README.md) — ID phân tán và locality — **ordering, uniqueness, DB index**
