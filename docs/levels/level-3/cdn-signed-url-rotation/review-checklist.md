# Review checklist — CDN signed URL rotation

- [ ] Requirement và invariant rõ.
- [ ] Failure model có scenario tái hiện.
- [ ] Boundary transaction/queue/API rõ.
- [ ] Migration/index/unique/FK hợp lý nếu có DB.
- [ ] Factory/Seeder chỉ có khi persistence là feature-owned.
- [ ] View kế thừa shared layout; CSS/JS namespace `cdn-signed-url-rotation`.
- [ ] README/runbook/changelog cập nhật.
