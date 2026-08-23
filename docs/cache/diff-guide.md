# Cache & Stampede — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/cache/baseline`

**Commit:** `feat(cache): add uncached product read baseline`

**Pressure:** Đọc DB trực tiếp là baseline để đo.

```bash
git checkout feat/cache/baseline
git diff main..feat/cache/baseline --stat
git diff main..feat/cache/baseline
```

## 2. `feat/cache/decorator`

**Commit:** `refactor(cache): add cached repository decorator`

**Pressure:** Decorator thêm cache mà không đổi consumer.

```bash
git checkout feat/cache/decorator
git diff feat/cache/baseline..feat/cache/decorator --stat
git diff feat/cache/baseline..feat/cache/decorator
```

## 3. `feat/cache/cache-aside`

**Commit:** `feat(cache): define cache aside invalidation policy`

**Pressure:** Cache hit/miss/invalidation phải explicit.

```bash
git checkout feat/cache/cache-aside
git diff feat/cache/decorator..feat/cache/cache-aside --stat
git diff feat/cache/decorator..feat/cache/cache-aside
```

## 4. `feat/cache/stampede-lock`

**Commit:** `feat(cache): prevent cache stampede with single flight lock`

**Pressure:** Nhiều miss đồng thời không được dội xuống DB.

```bash
git checkout feat/cache/stampede-lock
git diff feat/cache/cache-aside..feat/cache/stampede-lock --stat
git diff feat/cache/cache-aside..feat/cache/stampede-lock
```

## 5. `feat/cache/stale-while-revalidate`

**Commit:** `feat(cache): serve stale data while refreshing asynchronously`

**Pressure:** Trade latency/consistency được model rõ.

```bash
git checkout feat/cache/stale-while-revalidate
git diff feat/cache/stampede-lock..feat/cache/stale-while-revalidate --stat
git diff feat/cache/stampede-lock..feat/cache/stale-while-revalidate
```

## Cách review history

```bash
git log --oneline --reverse main..feat/cache/stale-while-revalidate
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
