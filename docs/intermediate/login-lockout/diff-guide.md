# Diff guide — Login lockout chống brute force

```bash
git diff feat/login-lockout/baseline..feat/login-lockout/invariant-safe -- app tests config database
git diff feat/login-lockout/invariant-safe..feat/login-lockout/final -- app tests config database docs/intermediate/login-lockout
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
