# Review checklist — File Deduplication

- [ ] README đúng phase `content-addressed-storage`, không leak solution phase sau.
- [ ] Config/env namespaced, không hard-code secret.
- [ ] Controller mỏng; invariant nằm domain/database.
- [ ] Blade/JS không là source of truth.
- [ ] Migration/index/unique/FK phù hợp nếu có relational state.
- [ ] Factory/Seeder tái lập workshop fixture khi migration tồn tại.
- [ ] Tests có happy path + failure/invariant path.
- [ ] Retry/queue/idempotency semantics được ghi rõ khi liên quan.
