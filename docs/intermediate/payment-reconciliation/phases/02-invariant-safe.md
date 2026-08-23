# Invariant-safe — Payment reconciliation

Mechanism: Matching policy, exception queue.

Invariant: **Chỉ auto-match khi identity + amount + currency đạt policy; còn lại vào exception queue.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
