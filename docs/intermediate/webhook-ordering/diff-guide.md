# Diff guide — Webhook replay & out-of-order

```bash
git diff feat/webhook-ordering/baseline..feat/webhook-ordering/invariant-safe -- app tests config database
git diff feat/webhook-ordering/invariant-safe..feat/webhook-ordering/final -- app tests config database docs/intermediate/webhook-ordering
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
