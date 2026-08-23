# Patch artifacts — User Onboarding nhiều bước

Các file `.diff` được generate trực tiếp bằng `git diff` giữa hai branch liên tiếp.

- `01-linear-baseline-to-onboarding-state.diff`: `feat/user-onboarding/linear-baseline` → `feat/user-onboarding/onboarding-state`
- `02-onboarding-state-to-step-chain.diff`: `feat/user-onboarding/onboarding-state` → `feat/user-onboarding/step-chain`
- `03-step-chain-to-resume-checkpoint.diff`: `feat/user-onboarding/step-chain` → `feat/user-onboarding/resume-checkpoint`
