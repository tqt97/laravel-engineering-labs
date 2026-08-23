# Diff guide — Config rollout theo tenant

```bash
git diff feat/tenant-config-rollout/baseline..feat/tenant-config-rollout/invariant-safe -- app tests config database
git diff feat/tenant-config-rollout/invariant-safe..feat/tenant-config-rollout/final -- app tests config database docs/intermediate/tenant-config-rollout
```

Khi review, ưu tiên câu hỏi: invariant mới được enforce ở đâu, failure nào được loại bỏ, và complexity mới có đáng đổi không.
