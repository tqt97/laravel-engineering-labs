# Full Repository Audit — 2026-08-23

## Phạm vi

Audit toàn bộ Laravel Engineering Lab sau khi mở rộng thành 84 curriculum và 330 feature branch. Mục tiêu là xác nhận mỗi branch đủ để đọc, chạy, review và dùng làm training artifact mà không phụ thuộc vào README của `main`.

## Baseline trước hardening

Audit ban đầu cho thấy tất cả branch đã có README và test nhưng runtime/documentation surface chưa đồng đều:

- 330/330 có README, `.env.example`, `composer.json`, route và tests.
- 144/330 có đủ frontend/config surface.
- 84/330 có implementation/database guide.
- Factory/Seeder chưa được chuẩn hóa.

Các gap này khiến một số branch đọc được về pattern nhưng chưa đủ để triển khai như một Laravel feature hoàn chỉnh.

## Contract sau hardening

Mỗi feature branch hiện phải có:

- README đúng feature và đúng phase hiện tại.
- `.env.example`, `composer.json`, `package.json`, `vite.config.js`.
- Config namespace riêng của feature.
- Route/controller hoặc executable lab entrypoint.
- Blade view, CSS và JavaScript có namespace riêng.
- Tests.
- `docs/<feature>/README.md`.
- `implementation-guide.md`.
- `database.md`.
- `deployment-guide.md`.
- `review-checklist.md`.
- `CHANGELOG.md`.
- Factory/Seeder khi branch thật sự sở hữu relational persistence.

Không tạo table/factory giả cho feature stateless, cache-first hoặc chỉ tích hợp external API. Thay vào đó `database.md` phải giải thích rõ storage boundary.

## Database ownership

Một lỗi semantic được phát hiện trong audit: một số Intermediate Labs kế thừa migration hạ tầng chung của Failure Lab Portal và bị tài liệu nhận nhầm là feature-owned schema. Audit đã tách rõ:

- **Shared portal infrastructure:** table phục vụ runner/evidence chung.
- **Feature-owned persistence:** table thuộc invariant/domain của curriculum.

Kết quả final curriculum:

- 84 curriculum.
- 68 final curriculum có feature-owned relational migration.
- 16 final curriculum chủ đích không có relational schema riêng.

Với branch có feature-owned migration, quality contract yêu cầu migration ↔ model/fixture ↔ factory ↔ seeder nhất quán. Seeder root trên `main` phải gọi đủ fixture seeder.

## UI/Layout review trên main

`main` dùng một shared Lab Portal thay vì copy layout theo feature.

Shared layers:

- `resources/views/layouts/lab-portal.blade.php`
- `resources/css/core/tokens.css`
- `resources/css/core/base.css`
- `resources/css/core/layout.css`
- `resources/css/core/components.css`
- `resources/css/core/responsive.css`
- `resources/js/core/layout.js`
- `resources/js/core/feature-loader.js`

Extension points:

- Blade: `title`, `description`, `body-class`, `breadcrumbs`, `content`.
- Stacks: `head`, `styles`, `scripts`.
- Feature CSS/JS được load theo namespace/convention.

Layout đã được harden cho:

- Light/dark/system theme.
- Mobile navigation.
- Skip link và keyboard focus.
- CSS tokenization thay vì hard-coded shared colors.
- Feature isolation, tránh override global ngoài namespace.
- Merge-safe feature loader.

## Static verification đã chạy

Branch contract:

- 330/330 feature branch đạt structure contract.
- 0 branch final dùng README generic của `main`.
- 96 branch snapshot có feature-owned DB.
- 234 branch snapshot không có feature-owned DB ở phase đó.
- 0 database ownership misclassification sau correction pass.
- Ancestry giữa các phase vẫn hợp lệ.

Main:

- PHP syntax review: PASS.
- Layout inheritance: PASS.
- Database fixture consistency: PASS.
- 30 Intermediate Lab contract: PASS.
- `git diff --check`: PASS.

## Runtime verification chưa thể chạy

Môi trường audit không có Composer executable, `vendor/` hoặc `node_modules/`. Do đó các mục sau **BLOCKED**, không được coi là PASS:

```bash
composer install
php artisan migrate:fresh --seed
php artisan test
./vendor/bin/pint --test
npm install
npm run build
```

Các lab concurrency cần PostgreSQL + multi-worker runtime (Sail/PHP-FPM) để tái hiện race condition đáng tin cậy.

## Nhận xét chuyên môn

Repository hiện đã chuyển từ “collection of pattern examples” sang curriculum có ba lớp rõ:

1. **Curriculum history** — branch evolution cho reasoning và diff.
2. **Runnable portal** — `main` tích hợp final module đã review.
3. **Quality contract** — docs/database/UI/runtime surface có gate tái sử dụng.

Điểm nâng cấp tiếp theo nên ưu tiên evidence chạy thật thay vì tăng abstraction:

- PostgreSQL concurrency harness.
- Failure injection HTTP server.
- Queue/Horizon evidence.
- EXPLAIN/lock/deadlock evidence.
- Runtime state visualization.
- ADR cho decision quan trọng.
- CI matrix chạy representative labs theo PostgreSQL/Redis/queue.
