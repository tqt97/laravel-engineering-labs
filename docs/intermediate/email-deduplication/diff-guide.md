# Diff guide — Gửi email tránh duplicate

```bash
git diff feat/email-deduplication/baseline..feat/email-deduplication/invariant-safe -- app tests config database
git diff feat/email-deduplication/invariant-safe..feat/email-deduplication/final -- app tests config database docs/intermediate/email-deduplication
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
