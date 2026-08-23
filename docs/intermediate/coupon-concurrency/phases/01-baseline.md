# Baseline — Coupon usage limit dưới concurrency

Pressure: Còn một lượt coupon nhưng nhiều checkout cùng dùng.

Invariant chưa được bảo vệ đầy đủ: **Số redemption thành công không vượt usage_limit và mỗi order chỉ redeem một lần.**
