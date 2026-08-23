# Phase 4 — Contract schema

## Requirement mới

Rename/drop column trực tiếp có thể làm old code và new code chạy đồng thời bị lỗi.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
