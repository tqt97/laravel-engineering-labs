# Diff guide — Approval có delegation

```bash
git diff feat/approval-delegation/baseline..feat/approval-delegation/invariant-safe -- app tests config database
git diff feat/approval-delegation/invariant-safe..feat/approval-delegation/final -- app tests config database docs/intermediate/approval-delegation
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
