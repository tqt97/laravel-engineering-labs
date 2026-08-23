# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/cache/baseline`

- Patch: `01-baseline.diff`
- Command: `git diff main..feat/cache/baseline`

## 2. `feat/cache/baseline` → `feat/cache/decorator`

- Patch: `02-decorator.diff`
- Command: `git diff feat/cache/baseline..feat/cache/decorator`

## 3. `feat/cache/decorator` → `feat/cache/cache-aside`

- Patch: `03-cache-aside.diff`
- Command: `git diff feat/cache/decorator..feat/cache/cache-aside`

## 4. `feat/cache/cache-aside` → `feat/cache/stampede-lock`

- Patch: `04-stampede-lock.diff`
- Command: `git diff feat/cache/cache-aside..feat/cache/stampede-lock`

## 5. `feat/cache/stampede-lock` → `feat/cache/stale-while-revalidate`

- Patch: `05-stale-while-revalidate.diff`
- Command: `git diff feat/cache/stampede-lock..feat/cache/stale-while-revalidate`

