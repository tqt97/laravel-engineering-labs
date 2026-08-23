# Curriculum Index

Mỗi curriculum là một chuỗi branch độc lập xuất phát từ `main`.

| Chủ đề | Branch cuối | Pattern | System architecture |
|---|---|---|---|
| Notification Gateway | `feat/notification/final` | Strategy, Factory, Composite, Adapter | Queue, retry, idempotency, observability |
| Payment Processing | `feat/payment/reconciliation` | Strategy, Factory, Adapter, State | Idempotency, webhook, reconciliation, eventual consistency |
| Booking & Concurrency | `feat/booking/contention-observability` | State, Specification, Strategy | Transaction, pessimistic lock, optimistic concurrency, database constraint |
| Order Workflow | `feat/order-workflow/orchestration` | State, Command, Observer | State machine, async workflow, orchestration |
| Checkout & Pricing Engine | `feat/pricing/audit-breakdown` | Strategy, Chain of Responsibility, Specification | Rule engine, deterministic calculation, integer money |
| Approval Workflow | `feat/approval/escalation` | Chain of Responsibility, State | Workflow engine, audit trail, escalation |
| File Import Pipeline | `feat/import-pipeline/batch-checkpoint` | Template Method, Strategy, Chain/Pipeline | Batch processing, checkpoint, retry, memory control |
| Cache & Stampede | `feat/cache/stale-while-revalidate` | Decorator, Proxy, Strategy | Cache-aside, stampede, consistency, TTL |
| External API Resilience | `feat/external-api/rate-limit-observability` | Adapter, Facade, Circuit Breaker | Timeout, retry, backoff, bulkhead, rate limiting |
| Inventory Consistency | `feat/inventory/concurrency-control` | Repository, Specification, State | Reservation, race condition, consistency, hot stock |
| Order Events & Transactional Outbox | `feat/order-events/idempotent-consumer` | Observer, Command, Outbox | Event-driven architecture, at-least-once, idempotent consumer |
| Modular Monolith | `feat/modular-monolith/boundary-tests` | Facade, Ports & Adapters, Domain Event | Bounded context, module dependency, architecture tests |
| Distributed Order Saga | `feat/distributed-order/idempotent-messages` | Saga, Process Manager, Command | Distributed transaction, compensation, eventual consistency |
| High-scale Architecture Evolution | `feat/high-scale/architecture-decision` | Pattern composition | Scaling, partitioning, backpressure, failure isolation, SLO |
