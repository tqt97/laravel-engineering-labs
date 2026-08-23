# Invariant-safe — API request deduplication

Mechanism: Idempotency middleware, fingerprint.

Invariant: **Cùng idempotency key + payload nhận cùng canonical response; payload khác phải conflict.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
