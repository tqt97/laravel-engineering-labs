# Deployment — Medical Record Access Audit

- Cache config/routes/views khi compatible.
- Restart queue workers sau deploy.
- Migration theo expand/backfill/contract nếu table lớn.
- Có rollback/feature flag khi thay đổi external contract.
- Theo dõi error rate, latency, retry, duplicate và invariant violation.
