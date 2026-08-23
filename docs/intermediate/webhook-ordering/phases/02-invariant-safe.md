# Invariant-safe — Webhook replay & out-of-order

Mechanism: Inbox, dedupe, ordering policy.

Invariant: **Mỗi event id xử lý một lần và version thấp hơn không được rollback aggregate state.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
