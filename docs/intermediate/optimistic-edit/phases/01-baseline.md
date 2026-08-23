# Baseline — Optimistic edit conflict

Pressure: Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.

Invariant chưa được bảo vệ đầy đủ: **Update chỉ thành công khi client_version bằng server_version.**
