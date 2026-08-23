# Diff guide — Cache invalidation theo dependency

```bash
git diff feat/cache-invalidation/baseline..feat/cache-invalidation/invariant-safe -- app tests config database
git diff feat/cache-invalidation/invariant-safe..feat/cache-invalidation/final -- app tests config database docs/intermediate/cache-invalidation
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
