# Diff guide — Search indexing async

```bash
git diff feat/async-search-index/baseline..feat/async-search-index/invariant-safe -- app tests config database
git diff feat/async-search-index/invariant-safe..feat/async-search-index/final -- app tests config database docs/intermediate/async-search-index
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
