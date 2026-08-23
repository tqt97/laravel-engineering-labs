# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/high-scale/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/high-scale/baseline`

## 2. `feat/high-scale/baseline` → `feat/high-scale/measurement`

- Patch: `02-measurement.diff`
- Command: `git diff feat/high-scale/baseline..feat/high-scale/measurement`

## 3. `feat/high-scale/measurement` → `feat/high-scale/partitioning`

- Patch: `03-partitioning.diff`
- Command: `git diff feat/high-scale/measurement..feat/high-scale/partitioning`

## 4. `feat/high-scale/partitioning` → `feat/high-scale/failure-isolation`

- Patch: `04-failure-isolation.diff`
- Command: `git diff feat/high-scale/partitioning..feat/high-scale/failure-isolation`

## 5. `feat/high-scale/failure-isolation` → `feat/high-scale/architecture-decision`

- Patch: `05-architecture-decision.diff`
- Command: `git diff feat/high-scale/failure-isolation..feat/high-scale/architecture-decision`

