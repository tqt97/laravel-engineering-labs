# Diff guide — Quản lý Session & Thiết bị đăng nhập

- `01-session-baseline-to-device-registry.diff`: `feat/session-device/session-baseline` → `feat/session-device/device-registry`.
- `02-device-registry-to-targeted-revoke.diff`: `feat/session-device/device-registry` → `feat/session-device/targeted-revoke`.
- `03-targeted-revoke-to-security-rotation.diff`: `feat/session-device/targeted-revoke` → `feat/session-device/security-rotation`.

## Cách tự xem

```bash
git diff feat/session-device/session-baseline..feat/session-device/device-registry -- app tests database
```
