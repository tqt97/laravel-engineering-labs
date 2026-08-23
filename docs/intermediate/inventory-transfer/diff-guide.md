# Diff guide — Inventory transfer giữa kho

```bash
git diff feat/inventory-transfer/baseline..feat/inventory-transfer/invariant-safe -- app tests config database
git diff feat/inventory-transfer/invariant-safe..feat/inventory-transfer/final -- app tests config database docs/intermediate/inventory-transfer
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
