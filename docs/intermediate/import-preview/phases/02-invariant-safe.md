# Invariant-safe — Import có preview trước commit

Mechanism: Staging, validation pipeline, transaction.

Invariant: **Preview không tạo side effect; commit chỉ chạy khi toàn bộ row đạt policy.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
