# Diff guide — API request deduplication

```bash
git diff feat/api-deduplication/baseline..feat/api-deduplication/invariant-safe -- app tests config database
git diff feat/api-deduplication/invariant-safe..feat/api-deduplication/final -- app tests config database docs/intermediate/api-deduplication
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
