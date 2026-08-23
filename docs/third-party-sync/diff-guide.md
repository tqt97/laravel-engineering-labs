# Diff Guide — Đồng bộ dữ liệu API bên thứ ba

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. raw-api → vendor-adapter

```bash
git diff feat/third-party-sync/raw-api..feat/third-party-sync/vendor-adapter
```

## 2. vendor-adapter → domain-mapper

```bash
git diff feat/third-party-sync/vendor-adapter..feat/third-party-sync/domain-mapper
```

## 3. domain-mapper → anti-corruption-layer

```bash
git diff feat/third-party-sync/domain-mapper..feat/third-party-sync/anti-corruption-layer
```
