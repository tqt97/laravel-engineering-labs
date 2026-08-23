# Diff guide — Job progress theo phần trăm

```bash
git diff feat/job-progress/baseline..feat/job-progress/invariant-safe -- app tests config database
git diff feat/job-progress/invariant-safe..feat/job-progress/final -- app tests config database docs/intermediate/job-progress
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
