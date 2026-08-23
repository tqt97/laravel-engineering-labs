# Diff Guide — User Onboarding nhiều bước

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. linear-baseline → onboarding-state

```bash
git diff feat/user-onboarding/linear-baseline..feat/user-onboarding/onboarding-state
```

## 2. onboarding-state → step-chain

```bash
git diff feat/user-onboarding/onboarding-state..feat/user-onboarding/step-chain
```

## 3. step-chain → resume-checkpoint

```bash
git diff feat/user-onboarding/step-chain..feat/user-onboarding/resume-checkpoint
```
