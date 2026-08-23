# Baseline — Timezone booking & DST

Pressure: Lưu local time khiến cùng lịch hiển thị sai khi user ở timezone/DST khác.

Invariant chưa được bảo vệ đầy đủ: **Persist UTC instant; timezone chỉ dùng để parse/display và validate DST boundary.**
