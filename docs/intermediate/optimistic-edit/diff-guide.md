# Diff guide — Optimistic edit conflict

```bash
git diff feat/optimistic-edit/baseline..feat/optimistic-edit/invariant-safe -- app tests config database
git diff feat/optimistic-edit/invariant-safe..feat/optimistic-edit/final -- app tests config database docs/intermediate/optimistic-edit
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
