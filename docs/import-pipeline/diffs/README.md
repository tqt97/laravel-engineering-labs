# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/import-pipeline/csv-baseline`

- Patch: `01-csv-baseline.diff`
- Command: `git diff main..feat/import-pipeline/csv-baseline`

## 2. `feat/import-pipeline/csv-baseline` → `feat/import-pipeline/template-method`

- Patch: `02-template-method.diff`
- Command: `git diff feat/import-pipeline/csv-baseline..feat/import-pipeline/template-method`

## 3. `feat/import-pipeline/template-method` → `feat/import-pipeline/parser-strategy`

- Patch: `03-parser-strategy.diff`
- Command: `git diff feat/import-pipeline/template-method..feat/import-pipeline/parser-strategy`

## 4. `feat/import-pipeline/parser-strategy` → `feat/import-pipeline/processing-pipeline`

- Patch: `04-processing-pipeline.diff`
- Command: `git diff feat/import-pipeline/parser-strategy..feat/import-pipeline/processing-pipeline`

## 5. `feat/import-pipeline/processing-pipeline` → `feat/import-pipeline/batch-checkpoint`

- Patch: `05-batch-checkpoint.diff`
- Command: `git diff feat/import-pipeline/processing-pipeline..feat/import-pipeline/batch-checkpoint`

