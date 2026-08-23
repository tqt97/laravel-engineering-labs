# Diff guide — Recent activity / timeline ổn định

```bash
git diff feat/activity-timeline/baseline..feat/activity-timeline/invariant-safe -- app tests config database
git diff feat/activity-timeline/invariant-safe..feat/activity-timeline/final -- app tests config database docs/intermediate/activity-timeline
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
