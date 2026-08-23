# Changelog — User Onboarding nhiều bước

## Phase 1 — `user-onboarding/linear-baseline`

### Requirement

Chạy các bước tuần tự.

### Decision

Áp dụng **Linear baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `user-onboarding/onboarding-state`

### Requirement

Mô hình hóa lifecycle.

### Decision

Áp dụng **Onboarding State** để xử lý pressure của phase này mà vẫn giữ invariant: Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `user-onboarding/step-chain`

### Requirement

Mỗi bước thành handler.

### Decision

Áp dụng **Step Chain** để xử lý pressure của phase này mà vẫn giữ invariant: Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `user-onboarding/resume-checkpoint`

### Requirement

Persist progress và idempotent step completion.

### Decision

Áp dụng **Resume Checkpoint** để xử lý pressure của phase này mà vẫn giữ invariant: Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
