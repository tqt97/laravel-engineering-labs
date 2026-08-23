# Invariant-safe — Optimistic edit conflict

Mechanism: Version column, 409 conflict, merge policy.

Invariant: **Update chỉ thành công khi client_version bằng server_version.**

Branch này chuyển từ demo pressure sang behavior deterministic có structured evidence.
