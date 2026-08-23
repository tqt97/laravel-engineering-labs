# Review checklist — Order Split Fulfillment

- [ ] Invariant `Tổng quantity fulfillment phải bằng quantity order line và không double ship` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
