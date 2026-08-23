# Diff guide — Đổi email tài khoản an toàn

```bash
git diff feat/email-change/baseline..feat/email-change/invariant-safe -- app tests config database
git diff feat/email-change/invariant-safe..feat/email-change/final -- app tests config database docs/intermediate/email-change
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
