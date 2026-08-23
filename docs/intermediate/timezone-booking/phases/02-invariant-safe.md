# Invariant-safe — Timezone booking & DST

Mechanism: UTC storage, local display, DST.

Invariant: **Persist UTC instant; timezone chỉ dùng để parse/display và validate DST boundary.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
