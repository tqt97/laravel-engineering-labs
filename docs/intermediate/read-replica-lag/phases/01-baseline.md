# Baseline — Read replica lag

Pressure: Vừa ghi primary xong đọc replica chưa thấy dữ liệu.

Invariant chưa được bảo vệ đầy đủ: **Read-your-write phải được đảm bảo trong consistency window khi flow yêu cầu.**
