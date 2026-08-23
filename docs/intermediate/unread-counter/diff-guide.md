# Diff guide — Unread counter nhiều thiết bị

```bash
git diff feat/unread-counter/baseline..feat/unread-counter/invariant-safe -- app tests config database
git diff feat/unread-counter/invariant-safe..feat/unread-counter/final -- app tests config database docs/intermediate/unread-counter
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
