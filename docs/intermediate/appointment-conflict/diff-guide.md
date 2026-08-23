# Diff guide — Đặt lịch tránh trùng slot

```bash
git diff feat/appointment-conflict/baseline..feat/appointment-conflict/invariant-safe -- app tests config database
git diff feat/appointment-conflict/invariant-safe..feat/appointment-conflict/final -- app tests config database docs/intermediate/appointment-conflict
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
