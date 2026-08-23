# Baseline — Search autocomplete hiệu quả

Pressure: Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.

Invariant chưa được bảo vệ đầy đủ: **Chỉ query sau debounce/min length và chỉ render response của request mới nhất.**
