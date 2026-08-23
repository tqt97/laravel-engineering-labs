# Diff Guide — Shipping Fee Calculator

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. single-provider → provider-strategy

```bash
git diff feat/shipping-fee/single-provider..feat/shipping-fee/provider-strategy
```

## 2. provider-strategy → provider-factory

```bash
git diff feat/shipping-fee/provider-strategy..feat/shipping-fee/provider-factory
```

## 3. provider-factory → selection-policy

```bash
git diff feat/shipping-fee/provider-factory..feat/shipping-fee/selection-policy
```
