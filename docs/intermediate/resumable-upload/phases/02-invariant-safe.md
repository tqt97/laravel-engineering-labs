# Invariant-safe — Upload file lớn resumable

Mechanism: Chunking, checksum, resume, cleanup.

Invariant: **Chunk chỉ được commit một lần, checksum phải đúng và finalize chỉ khi đủ chunk.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
