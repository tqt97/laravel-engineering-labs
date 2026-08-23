# Invariant-safe — Coupon usage limit dưới concurrency

Mechanism: Atomic counter, unique redemption.

Invariant: **Số redemption thành công không vượt usage_limit và mỗi order chỉ redeem một lần.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
