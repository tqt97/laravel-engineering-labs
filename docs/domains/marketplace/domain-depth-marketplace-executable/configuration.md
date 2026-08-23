# Configuration — Marketplace Executable Domain

```dotenv
LAB_MARKETPLACE_EXECUTABLE_ENABLED=true
LAB_MARKETPLACE_EXECUTABLE_PROVIDER_TIMEOUT_MS=250
LAB_MARKETPLACE_EXECUTABLE_RECONCILE_AFTER_SECONDS=5
QUEUE_CONNECTION=redis
CACHE_STORE=redis
```

- Không đưa token/secret provider vào Blade hoặc JavaScript.
- `provider_timeout_ms` phục vụ fake provider/failure lab; adapter production phải có timeout riêng, bounded retry và correlation ID.
- Redis được dùng khi chuyển processor sang queue mode; transaction/outbox truth vẫn ở PostgreSQL.
