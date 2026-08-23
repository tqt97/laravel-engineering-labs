# Diff guide — Read replica lag

```bash
git diff feat/read-replica-lag/baseline..feat/read-replica-lag/invariant-safe -- app tests config database
git diff feat/read-replica-lag/invariant-safe..feat/read-replica-lag/final -- app tests config database docs/intermediate/read-replica-lag
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
