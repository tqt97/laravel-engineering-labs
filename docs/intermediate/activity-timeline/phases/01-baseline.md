# Baseline — Recent activity / timeline ổn định

Pressure: Offset pagination bị skip/duplicate khi event mới chèn vào đầu feed.

Invariant chưa được bảo vệ đầy đủ: **Cursor phải dùng ordering ổn định gồm timestamp + unique id.**
