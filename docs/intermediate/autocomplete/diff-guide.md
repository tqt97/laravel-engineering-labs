# Diff guide — Search autocomplete hiệu quả

```bash
git diff feat/autocomplete/baseline..feat/autocomplete/invariant-safe -- app tests config database
git diff feat/autocomplete/invariant-safe..feat/autocomplete/final -- app tests config database docs/intermediate/autocomplete
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
