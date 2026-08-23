# Diff guide — Coupon usage limit dưới concurrency

```bash
git diff feat/coupon-concurrency/baseline..feat/coupon-concurrency/invariant-safe -- app tests config database
git diff feat/coupon-concurrency/invariant-safe..feat/coupon-concurrency/final -- app tests config database docs/intermediate/coupon-concurrency
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
