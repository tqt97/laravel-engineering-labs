# Changelog — High-scale Architecture Evolution

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(scale): add single node request path baseline`
- **Requirement/Pressure:** Không scale trước khi có evidence.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/high-scale/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `measurement`

- **Commit:** `feat(scale): define latency budget and bottleneck evidence`
- **Requirement/Pressure:** p50/p95/p99 và saturation quyết định nơi tối ưu.
- **Branch trước:** `feat/high-scale/baseline`
- **Branch hiện tại:** `feat/high-scale/measurement`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `partitioning`

- **Commit:** `feat(scale): add deterministic workload partition routing`
- **Requirement/Pressure:** Partition khi một data/workload boundary thực sự vượt khả năng single node.
- **Branch trước:** `feat/high-scale/measurement`
- **Branch hiện tại:** `feat/high-scale/partitioning`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `failure-isolation`

- **Commit:** `feat(scale): isolate workloads with bulkhead and backpressure`
- **Requirement/Pressure:** Một workload xấu không được kéo sập toàn hệ thống.
- **Branch trước:** `feat/high-scale/partitioning`
- **Branch hiện tại:** `feat/high-scale/failure-isolation`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `architecture-decision`

- **Commit:** `docs(scale): add evidence driven scaling decision model`
- **Requirement/Pressure:** Final architecture là tập trade-off chứ không phải template microservice.
- **Branch trước:** `feat/high-scale/failure-isolation`
- **Branch hiện tại:** `feat/high-scale/architecture-decision`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
