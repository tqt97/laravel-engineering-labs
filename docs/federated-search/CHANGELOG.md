# Changelog — Search nhiều nguồn

## Phase 1 — `federated-search/single-source`

### Requirement

Search một nguồn.

### Decision

Áp dụng **Single source** để xử lý pressure của phase này mà vẫn giữ invariant: Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `federated-search/source-adapters`

### Requirement

Normalize từng nguồn.

### Decision

Áp dụng **Source Adapters** để xử lý pressure của phase này mà vẫn giữ invariant: Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `federated-search/composite-search`

### Requirement

Fan-out/fan-in nhiều source.

### Decision

Áp dụng **Composite Search** để xử lý pressure của phase này mà vẫn giữ invariant: Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `federated-search/ranking-strategy`

### Requirement

Tách thuật toán merge/ranking.

### Decision

Áp dụng **Ranking Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
