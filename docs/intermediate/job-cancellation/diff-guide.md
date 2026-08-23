# Diff guide — Cancel long-running job

```bash
git diff feat/job-cancellation/baseline..feat/job-cancellation/invariant-safe -- app tests config database
git diff feat/job-cancellation/invariant-safe..feat/job-cancellation/final -- app tests config database docs/intermediate/job-cancellation
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
