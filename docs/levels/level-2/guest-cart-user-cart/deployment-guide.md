# Deployment — Guest cart → user cart

1. Apply additive migration trước code nếu có schema change.
2. Deploy config/env với default backward-compatible.
3. Chạy smoke test lab `guest-cart-user-cart`.
4. Quan sát error rate/latency/retry/lock evidence liên quan.
5. Rollback code trước khi contract schema destructive.
