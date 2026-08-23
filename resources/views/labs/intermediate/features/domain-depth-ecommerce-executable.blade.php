<div class="domain-exec-card">
    <h3>Cross-capability evidence model</h3>
    <ol><li>Cart price snapshot</li><li>Inventory reservation</li><li>Order commit</li><li>Fulfillment dispatch</li></ol>
    <p><strong>Invariant:</strong> Một checkout command chỉ tạo một order; giá và tồn kho dùng snapshot/version đã xác nhận; fulfillment idempotent và có thể reconcile.</p>
    <p>Quan sát 4 lớp state: aggregate → outbox → projection → external attempt/reconciliation.</p>
</div>
