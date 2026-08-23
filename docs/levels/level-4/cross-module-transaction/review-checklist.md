# Review checklist — Cross-module transaction

- [ ] Requirement và invariant rõ.
- [ ] Failure model có scenario tái hiện.
- [ ] Boundary transaction/queue/API rõ.
- [ ] Migration/index/unique/FK hợp lý nếu có DB.
- [ ] Factory/Seeder chỉ có khi persistence là feature-owned.
- [ ] View kế thừa shared layout; CSS/JS namespace `cross-module-transaction`.
- [ ] README/runbook/changelog cập nhật.
