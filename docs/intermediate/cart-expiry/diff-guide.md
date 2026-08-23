# Diff guide — Giỏ hàng hết hạn

```bash
git diff feat/cart-expiry/baseline..feat/cart-expiry/invariant-safe -- app tests config database
git diff feat/cart-expiry/invariant-safe..feat/cart-expiry/final -- app tests config database docs/intermediate/cart-expiry
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
