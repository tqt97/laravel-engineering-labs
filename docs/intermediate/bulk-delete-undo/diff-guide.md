# Diff guide — Bulk delete có undo window

```bash
git diff feat/bulk-delete-undo/baseline..feat/bulk-delete-undo/invariant-safe -- app tests config database
git diff feat/bulk-delete-undo/invariant-safe..feat/bulk-delete-undo/final -- app tests config database docs/intermediate/bulk-delete-undo
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
