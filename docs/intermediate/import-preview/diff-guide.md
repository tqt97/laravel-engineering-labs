# Diff guide — Import có preview trước commit

```bash
git diff feat/import-preview/baseline..feat/import-preview/invariant-safe -- app tests config database
git diff feat/import-preview/invariant-safe..feat/import-preview/final -- app tests config database docs/intermediate/import-preview
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
