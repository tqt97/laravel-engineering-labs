# Invariant-safe — Job progress theo phần trăm

Mechanism: Progress store, polling, checkpoints.

Invariant: **Progress phải đơn điệu, không vượt 100% và phản ánh checkpoint đã commit.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
