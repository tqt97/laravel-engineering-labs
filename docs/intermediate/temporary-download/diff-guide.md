# Diff guide — Temporary private download URL

```bash
git diff feat/temporary-download/baseline..feat/temporary-download/invariant-safe -- app tests config database
git diff feat/temporary-download/invariant-safe..feat/temporary-download/final -- app tests config database docs/intermediate/temporary-download
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
