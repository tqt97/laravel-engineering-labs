# Baseline — Cache invalidation theo dependency

Pressure: Product update nhưng listing cache vẫn stale.

Invariant chưa được bảo vệ đầy đủ: **Cache key/version của dependent view phải thay khi dependency thay đổi.**
