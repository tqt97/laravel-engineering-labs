# Invariant-safe — Gửi email tránh duplicate

Mechanism: Delivery key, idempotency, outbox.

Invariant: **Một delivery key chỉ tạo một side effect gửi mail logic.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
