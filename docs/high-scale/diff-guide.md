# High-scale Architecture Evolution — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/high-scale/baseline`

**Commit:** `feat(scale): add single node request path baseline`

**Pressure:** Không scale trước khi có evidence.

```bash
git checkout feat/high-scale/baseline
git diff main..feat/high-scale/baseline --stat
git diff main..feat/high-scale/baseline
```

## 2. `feat/high-scale/measurement`

**Commit:** `feat(scale): define latency budget and bottleneck evidence`

**Pressure:** p50/p95/p99 và saturation quyết định nơi tối ưu.

```bash
git checkout feat/high-scale/measurement
git diff feat/high-scale/baseline..feat/high-scale/measurement --stat
git diff feat/high-scale/baseline..feat/high-scale/measurement
```

## 3. `feat/high-scale/partitioning`

**Commit:** `feat(scale): add deterministic workload partition routing`

**Pressure:** Partition khi một data/workload boundary thực sự vượt khả năng single node.

```bash
git checkout feat/high-scale/partitioning
git diff feat/high-scale/measurement..feat/high-scale/partitioning --stat
git diff feat/high-scale/measurement..feat/high-scale/partitioning
```

## 4. `feat/high-scale/failure-isolation`

**Commit:** `feat(scale): isolate workloads with bulkhead and backpressure`

**Pressure:** Một workload xấu không được kéo sập toàn hệ thống.

```bash
git checkout feat/high-scale/failure-isolation
git diff feat/high-scale/partitioning..feat/high-scale/failure-isolation --stat
git diff feat/high-scale/partitioning..feat/high-scale/failure-isolation
```

## 5. `feat/high-scale/architecture-decision`

**Commit:** `docs(scale): add evidence driven scaling decision model`

**Pressure:** Final architecture là tập trade-off chứ không phải template microservice.

```bash
git checkout feat/high-scale/architecture-decision
git diff feat/high-scale/failure-isolation..feat/high-scale/architecture-decision --stat
git diff feat/high-scale/failure-isolation..feat/high-scale/architecture-decision
```

## Cách review history

```bash
git log --oneline --reverse main..feat/high-scale/architecture-decision
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
