# Review checklist — Product Price History

- [ ] Invariant `Khoảng hiệu lực giá không được mơ hồ cho cùng SKU` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
