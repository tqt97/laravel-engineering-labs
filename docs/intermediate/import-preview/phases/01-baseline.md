# Baseline — Import có preview trước commit

Pressure: File import sai nhưng dữ liệu đã ghi nửa chừng.

Invariant chưa được bảo vệ đầy đủ: **Preview không tạo side effect; commit chỉ chạy khi toàn bộ row đạt policy.**
