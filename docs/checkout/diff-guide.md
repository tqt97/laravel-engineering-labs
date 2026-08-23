# Diff Guide — Shopping Cart Checkout

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. controller-baseline → application-service

```bash
git diff feat/checkout/controller-baseline..feat/checkout/application-service
```

## 2. application-service → provider-strategies

```bash
git diff feat/checkout/application-service..feat/checkout/provider-strategies
```

## 3. provider-strategies → transaction-boundary

```bash
git diff feat/checkout/provider-strategies..feat/checkout/transaction-boundary
```
