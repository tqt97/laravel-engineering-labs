# Diff Guide — Coupon / Promotion

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. coupon-baseline → discount-strategy

```bash
git diff feat/promotion/coupon-baseline..feat/promotion/discount-strategy
```

## 2. discount-strategy → eligibility-spec

```bash
git diff feat/promotion/discount-strategy..feat/promotion/eligibility-spec
```

## 3. eligibility-spec → promotion-chain

```bash
git diff feat/promotion/eligibility-spec..feat/promotion/promotion-chain
```
