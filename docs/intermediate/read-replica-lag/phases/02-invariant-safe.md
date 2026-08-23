# Invariant-safe — Read replica lag

Mechanism: Sticky read, LSN/version token.

Invariant: **Read-your-write phải được đảm bảo trong consistency window khi flow yêu cầu.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
