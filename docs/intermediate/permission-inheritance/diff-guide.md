# Diff guide — Role/permission inheritance

```bash
git diff feat/permission-inheritance/baseline..feat/permission-inheritance/invariant-safe -- app tests config database
git diff feat/permission-inheritance/invariant-safe..feat/permission-inheritance/final -- app tests config database docs/intermediate/permission-inheritance
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
