# Invariant-safe — Cancel long-running job

Mechanism: Cooperative cancellation, checkpoint.

Invariant: **Cancellation chỉ có hiệu lực tại safe checkpoint và không rollback phần đã commit.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
