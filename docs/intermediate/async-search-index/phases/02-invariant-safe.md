# Invariant-safe — Search indexing async

Mechanism: Outbox, eventual consistency, reindex.

Invariant: **Mọi version đã commit phải cuối cùng được index và event duplicate không làm rollback version.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
