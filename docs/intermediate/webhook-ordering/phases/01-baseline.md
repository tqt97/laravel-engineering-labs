# Baseline — Webhook replay & out-of-order

Pressure: Event cũ hoặc duplicate có thể ghi đè state mới.

Invariant chưa được bảo vệ đầy đủ: **Mỗi event id xử lý một lần và version thấp hơn không được rollback aggregate state.**
