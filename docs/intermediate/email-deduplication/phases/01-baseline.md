# Baseline — Gửi email tránh duplicate

Pressure: Queue retry sau timeout có thể gửi cùng email nhiều lần.

Invariant chưa được bảo vệ đầy đủ: **Một delivery key chỉ tạo một side effect gửi mail logic.**
