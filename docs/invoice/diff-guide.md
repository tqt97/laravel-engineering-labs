# Diff Guide — Generate Invoice

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. array-baseline → invoice-builder

```bash
git diff feat/invoice/array-baseline..feat/invoice/invoice-builder
```

## 2. invoice-builder → calculation-strategy

```bash
git diff feat/invoice/invoice-builder..feat/invoice/calculation-strategy
```

## 3. calculation-strategy → issued-snapshot

```bash
git diff feat/invoice/calculation-strategy..feat/invoice/issued-snapshot
```
