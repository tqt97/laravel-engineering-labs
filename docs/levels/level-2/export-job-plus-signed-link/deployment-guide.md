# Deployment — Export job + signed link

1. Apply additive migration trước code nếu có schema change.
2. Deploy config/env với default backward-compatible.
3. Chạy smoke test lab `export-job-plus-signed-link`.
4. Quan sát error rate/latency/retry/lock evidence liên quan.
5. Rollback code trước khi contract schema destructive.
