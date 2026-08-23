# Patch artifacts — Đồng bộ dữ liệu API bên thứ ba

Các file `.diff` được generate trực tiếp bằng `git diff` giữa hai branch liên tiếp.

- `01-raw-api-to-vendor-adapter.diff`: `feat/third-party-sync/raw-api` → `feat/third-party-sync/vendor-adapter`
- `02-vendor-adapter-to-domain-mapper.diff`: `feat/third-party-sync/vendor-adapter` → `feat/third-party-sync/domain-mapper`
- `03-domain-mapper-to-anti-corruption-layer.diff`: `feat/third-party-sync/domain-mapper` → `feat/third-party-sync/anti-corruption-layer`
