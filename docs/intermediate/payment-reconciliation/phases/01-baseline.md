# Baseline — Payment reconciliation

Pressure: Provider/bank statement và DB local có thể lệch trạng thái hoặc số tiền.

Invariant chưa được bảo vệ đầy đủ: **Chỉ auto-match khi identity + amount + currency đạt policy; còn lại vào exception queue.**
