# Baseline — Search indexing async

Pressure: DB commit xong nhưng search index chưa cập nhật.

Invariant chưa được bảo vệ đầy đủ: **Mọi version đã commit phải cuối cùng được index và event duplicate không làm rollback version.**
