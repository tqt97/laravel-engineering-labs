# Diff Guide — Giỏ hàng

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. cart-baseline → pricing-strategy

```bash
git diff feat/shopping-cart/cart-baseline..feat/shopping-cart/pricing-strategy
```

## 2. pricing-strategy → cart-state

```bash
git diff feat/shopping-cart/pricing-strategy..feat/shopping-cart/cart-state
```

## 3. cart-state → pricing-rules

```bash
git diff feat/shopping-cart/cart-state..feat/shopping-cart/pricing-rules
```
