# Invariant-safe — Login lockout chống brute force

Mechanism: Rate limit, sliding window, audit.

Invariant: **Sau ngưỡng failure trong cửa sổ thời gian, login bị khóa tạm và có audit evidence.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
