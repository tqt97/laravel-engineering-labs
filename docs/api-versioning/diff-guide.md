# Diff guide — API Versioning & Backward Compatibility

- `01-v1-baseline-to-response-contract.diff`: `feat/api-versioning/v1-baseline` → `feat/api-versioning/response-contract`.
- `02-response-contract-to-v2-adapter.diff`: `feat/api-versioning/response-contract` → `feat/api-versioning/v2-adapter`.
- `03-v2-adapter-to-deprecation-policy.diff`: `feat/api-versioning/v2-adapter` → `feat/api-versioning/deprecation-policy`.

## Cách tự xem

```bash
git diff feat/api-versioning/v1-baseline..feat/api-versioning/response-contract -- app tests database
```
