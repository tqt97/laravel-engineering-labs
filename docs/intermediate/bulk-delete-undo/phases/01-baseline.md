# Baseline — Bulk delete có undo window

Pressure: User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.

Invariant chưa được bảo vệ đầy đủ: **Undo chỉ phục hồi batch còn trong window và không phá record đã bị thay đổi sau delete.**
