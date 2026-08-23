# Phase 1 — Single-node baseline

## Requirement mới

Nhiều scheduler instance chạy cùng command gây gửi mail, billing hoặc cleanup trùng.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
