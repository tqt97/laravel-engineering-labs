# File Import Pipeline — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/import-pipeline/csv-baseline`

**Commit:** `feat(import): add synchronous CSV import baseline`

**Pressure:** Một file nhỏ có thể đọc tuần tự.

```bash
git checkout feat/import-pipeline/csv-baseline
git diff main..feat/import-pipeline/csv-baseline --stat
git diff main..feat/import-pipeline/csv-baseline
```

## 2. `feat/import-pipeline/template-method`

**Commit:** `refactor(import): extract reusable import template`

**Pressure:** Các import cùng lifecycle nhưng hook khác nhau.

```bash
git checkout feat/import-pipeline/template-method
git diff feat/import-pipeline/csv-baseline..feat/import-pipeline/template-method --stat
git diff feat/import-pipeline/csv-baseline..feat/import-pipeline/template-method
```

## 3. `feat/import-pipeline/parser-strategy`

**Commit:** `feat(import): support parser strategies`

**Pressure:** CSV/JSON/XLSX là thuật toán parse thay thế.

```bash
git checkout feat/import-pipeline/parser-strategy
git diff feat/import-pipeline/template-method..feat/import-pipeline/parser-strategy --stat
git diff feat/import-pipeline/template-method..feat/import-pipeline/parser-strategy
```

## 4. `feat/import-pipeline/processing-pipeline`

**Commit:** `feat(import): compose validation normalization pipeline`

**Pressure:** Các processing step độc lập và có thứ tự.

```bash
git checkout feat/import-pipeline/processing-pipeline
git diff feat/import-pipeline/parser-strategy..feat/import-pipeline/processing-pipeline --stat
git diff feat/import-pipeline/parser-strategy..feat/import-pipeline/processing-pipeline
```

## 5. `feat/import-pipeline/batch-checkpoint`

**Commit:** `feat(import): add batch checkpoint and resume model`

**Pressure:** File lớn cần chunk, resume và failure isolation.

```bash
git checkout feat/import-pipeline/batch-checkpoint
git diff feat/import-pipeline/processing-pipeline..feat/import-pipeline/batch-checkpoint --stat
git diff feat/import-pipeline/processing-pipeline..feat/import-pipeline/batch-checkpoint
```

## Cách review history

```bash
git log --oneline --reverse main..feat/import-pipeline/batch-checkpoint
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
