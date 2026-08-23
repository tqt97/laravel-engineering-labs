# Diff Guide — Feature Flag

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. boolean-baseline → evaluation-strategy

```bash
git diff feat/feature-flag/boolean-baseline..feat/feature-flag/evaluation-strategy
```

## 2. evaluation-strategy → target-specifications

```bash
git diff feat/feature-flag/evaluation-strategy..feat/feature-flag/target-specifications
```

## 3. target-specifications → percentage-rollout

```bash
git diff feat/feature-flag/target-specifications..feat/feature-flag/percentage-rollout
```
