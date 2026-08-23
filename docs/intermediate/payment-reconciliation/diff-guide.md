# Diff guide — Payment reconciliation

```bash
git diff feat/payment-reconciliation/baseline..feat/payment-reconciliation/invariant-safe -- app tests config database
git diff feat/payment-reconciliation/invariant-safe..feat/payment-reconciliation/final -- app tests config database docs/intermediate/payment-reconciliation
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
