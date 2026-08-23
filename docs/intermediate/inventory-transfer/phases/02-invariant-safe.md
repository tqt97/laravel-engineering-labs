# Invariant-safe — Inventory transfer giữa kho

Mechanism: State machine, ledger, compensation.

Invariant: **Transfer phải có ledger cân bằng; trạng thái incomplete cần retry/compensation.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
