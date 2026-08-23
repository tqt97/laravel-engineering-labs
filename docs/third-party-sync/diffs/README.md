# Patch artifacts — third-party-sync

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-raw-api-to-vendor-adapter.diff`: `feat/third-party-sync/raw-api` → `feat/third-party-sync/vendor-adapter`
- `02-vendor-adapter-to-domain-mapper.diff`: `feat/third-party-sync/vendor-adapter` → `feat/third-party-sync/domain-mapper`
- `03-domain-mapper-to-anti-corruption-layer.diff`: `feat/third-party-sync/domain-mapper` → `feat/third-party-sync/anti-corruption-layer`
