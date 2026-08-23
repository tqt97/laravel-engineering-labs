# Review checklist — Settlement Ledger

- [ ] Invariant `Mỗi settlement tạo ledger entry bù trừ; không sửa số dư trực tiếp` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
