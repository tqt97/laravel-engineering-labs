# Checkout & Pricing Engine — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/pricing/baseline`

**Commit:** `feat(pricing): add baseline checkout calculation`

**Pressure:** Cộng trừ trực tiếp phù hợp khi chỉ có một rule.

```bash
git checkout feat/pricing/baseline
git diff main..feat/pricing/baseline --stat
git diff main..feat/pricing/baseline
```

## 2. `feat/pricing/discount-strategy`

**Commit:** `refactor(pricing): extract discount strategies`

**Pressure:** Các cách tính discount thay đổi độc lập.

```bash
git checkout feat/pricing/discount-strategy
git diff feat/pricing/baseline..feat/pricing/discount-strategy --stat
git diff feat/pricing/baseline..feat/pricing/discount-strategy
```

## 3. `feat/pricing/specification`

**Commit:** `feat(pricing): add discount eligibility specifications`

**Pressure:** Eligibility là predicate business cần tái sử dụng/test.

```bash
git checkout feat/pricing/specification
git diff feat/pricing/discount-strategy..feat/pricing/specification --stat
git diff feat/pricing/discount-strategy..feat/pricing/specification
```

## 4. `feat/pricing/rule-chain`

**Commit:** `feat(pricing): compose pricing rules in deterministic order`

**Pressure:** Thứ tự rule và stackability phải explicit.

```bash
git checkout feat/pricing/rule-chain
git diff feat/pricing/specification..feat/pricing/rule-chain --stat
git diff feat/pricing/specification..feat/pricing/rule-chain
```

## 5. `feat/pricing/audit-breakdown`

**Commit:** `feat(pricing): return auditable pricing breakdown`

**Pressure:** Kết quả cần giải thích rule nào đã áp dụng, không chỉ total.

```bash
git checkout feat/pricing/audit-breakdown
git diff feat/pricing/rule-chain..feat/pricing/audit-breakdown --stat
git diff feat/pricing/rule-chain..feat/pricing/audit-breakdown
```

## Cách review history

```bash
git log --oneline --reverse main..feat/pricing/audit-breakdown
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
