# Diff guide — Deadlock reproduction

```bash
git diff feat/deadlock-reproduction/baseline..feat/deadlock-reproduction/invariant-safe -- app config database tests resources
git diff feat/deadlock-reproduction/invariant-safe..feat/deadlock-reproduction/final -- app config database tests resources docs
```
