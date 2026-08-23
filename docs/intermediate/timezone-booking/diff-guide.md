# Diff guide — Timezone booking & DST

```bash
git diff feat/timezone-booking/baseline..feat/timezone-booking/invariant-safe -- app tests config database
git diff feat/timezone-booking/invariant-safe..feat/timezone-booking/final -- app tests config database docs/intermediate/timezone-booking
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
