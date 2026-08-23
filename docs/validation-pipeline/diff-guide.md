# Diff Guide — Data Validation nhiều bước

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. validator-baseline → specifications

```bash
git diff feat/validation-pipeline/validator-baseline..feat/validation-pipeline/specifications
```

## 2. specifications → validation-chain

```bash
git diff feat/validation-pipeline/specifications..feat/validation-pipeline/validation-chain
```

## 3. validation-chain → error-aggregation

```bash
git diff feat/validation-pipeline/validation-chain..feat/validation-pipeline/error-aggregation
```
