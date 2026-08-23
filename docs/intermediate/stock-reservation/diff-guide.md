# Diff guide — Giữ chỗ tồn kho có thời hạn

```bash
git diff feat/stock-reservation/baseline..feat/stock-reservation/invariant-safe -- app tests config database
git diff feat/stock-reservation/invariant-safe..feat/stock-reservation/final -- app tests config database docs/intermediate/stock-reservation
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
