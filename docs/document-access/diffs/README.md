# Patch artifacts — document-access

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-role-baseline-to-access-policy.diff`: `feat/document-access/role-baseline` → `feat/document-access/access-policy`
- `02-access-policy-to-access-specifications.diff`: `feat/document-access/access-policy` → `feat/document-access/access-specifications`
- `03-access-specifications-to-decision-chain.diff`: `feat/document-access/access-specifications` → `feat/document-access/decision-chain`
