# Diff guide — Canary config rollout

```bash
git diff feat/canary-config-rollout/baseline..feat/canary-config-rollout/invariant-safe -- app config database tests resources
git diff feat/canary-config-rollout/invariant-safe..feat/canary-config-rollout/final -- app config database tests resources docs
```
