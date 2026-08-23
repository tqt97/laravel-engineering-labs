# Invariant-safe — Search autocomplete hiệu quả

Mechanism: Debounce, cache, prefix index.

Invariant: **Chỉ query sau debounce/min length và chỉ render response của request mới nhất.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
