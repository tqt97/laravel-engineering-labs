# Diff guide — Notification preference inheritance

```bash
git diff feat/notification-preference/baseline..feat/notification-preference/invariant-safe -- app tests config database
git diff feat/notification-preference/invariant-safe..feat/notification-preference/final -- app tests config database docs/intermediate/notification-preference
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
