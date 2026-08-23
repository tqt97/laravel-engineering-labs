# Diff guide — CSV export bảo vệ dữ liệu nhạy cảm

```bash
git diff feat/sensitive-export/baseline..feat/sensitive-export/invariant-safe -- app tests config database
git diff feat/sensitive-export/invariant-safe..feat/sensitive-export/final -- app tests config database docs/intermediate/sensitive-export
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
