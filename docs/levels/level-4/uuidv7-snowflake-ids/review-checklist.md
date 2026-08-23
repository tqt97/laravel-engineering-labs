# Review checklist — UUIDv7/Snowflake IDs

- [ ] Requirement và invariant rõ.
- [ ] Failure model có scenario tái hiện.
- [ ] Boundary transaction/queue/API rõ.
- [ ] Migration/index/unique/FK hợp lý nếu có DB.
- [ ] Factory/Seeder chỉ có khi persistence là feature-owned.
- [ ] View kế thừa shared layout; CSS/JS namespace `uuidv7-snowflake-ids`.
- [ ] README/runbook/changelog cập nhật.
