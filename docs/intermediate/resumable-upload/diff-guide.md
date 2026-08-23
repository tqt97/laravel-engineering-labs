# Diff guide — Upload file lớn resumable

```bash
git diff feat/resumable-upload/baseline..feat/resumable-upload/invariant-safe -- app tests config database
git diff feat/resumable-upload/invariant-safe..feat/resumable-upload/final -- app tests config database docs/intermediate/resumable-upload
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
