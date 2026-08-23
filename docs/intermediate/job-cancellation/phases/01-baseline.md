# Baseline — Cancel long-running job

Pressure: User muốn dừng job nhưng worker đang xử lý hàng nghìn item.

Invariant chưa được bảo vệ đầy đủ: **Cancellation chỉ có hiệu lực tại safe checkpoint và không rollback phần đã commit.**
