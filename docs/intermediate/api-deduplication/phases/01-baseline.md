# Baseline — API request deduplication

Pressure: Double-click hoặc retry client tạo side effect trùng.

Invariant chưa được bảo vệ đầy đủ: **Cùng idempotency key + payload nhận cùng canonical response; payload khác phải conflict.**
