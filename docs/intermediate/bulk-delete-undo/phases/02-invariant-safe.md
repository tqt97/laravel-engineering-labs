# Invariant-safe — Bulk delete có undo window

Mechanism: Soft delete batch, undo token, expiry.

Invariant: **Undo chỉ phục hồi batch còn trong window và không phá record đã bị thay đổi sau delete.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
