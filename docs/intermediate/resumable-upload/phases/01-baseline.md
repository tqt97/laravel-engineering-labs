# Baseline — Upload file lớn resumable

Pressure: Network rớt giữa upload làm user phải gửi lại toàn bộ file.

Invariant chưa được bảo vệ đầy đủ: **Chunk chỉ được commit một lần, checksum phải đúng và finalize chỉ khi đủ chunk.**
