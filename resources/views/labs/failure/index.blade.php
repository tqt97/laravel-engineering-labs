@extends('layouts.lab-portal')
@section('title', 'Failure Labs · Laravel Engineering Lab')
@section('content')
<section class="hero">
    <span class="eyebrow">Failure → Evidence → Fix</span>
    <h1>Executable Failure Labs</h1>
    <p>Chạy scenario thật, quan sát evidence theo từng bước rồi so sánh naive implementation với invariant-safe implementation.</p>
</section>

<nav class="lab-tabs" aria-label="Failure labs">
@foreach($labs as $lab)
    <button class="tab" data-target="{{ $lab['key'] }}"><strong>{{ $lab['title'] }}</strong><span>{{ $lab['goal'] }}</span></button>
@endforeach
</nav>

<section class="lab-panel" data-panel="concurrency">
    <div class="panel-head"><div><span class="eyebrow">Race condition</span><h2>Concurrency: read-then-write vs atomic update</h2></div><span class="status-pill">DB evidence</span></div>
    <p>Reset stock về <code>1</code>, sau đó bắn nhiều request đồng thời. Naive mode cố tình tạo race window bằng delay giữa read và write.</p>
    <div class="controls">
        <button data-action="concurrency-reset">Reset stock</button>
        <button data-action="concurrency-naive">Run naive × 8</button>
        <button data-action="concurrency-atomic">Run atomic × 8</button>
    </div>
    <div class="metrics" data-metrics="concurrency"></div>
    <div class="evidence" data-evidence="concurrency"></div>
</section>

<section class="lab-panel" data-panel="retry" hidden>
    <div class="panel-head"><div><span class="eyebrow">Transient failure</span><h2>Retry: cái gì nên retry, cái gì phải fail fast?</h2></div><span class="status-pill">Attempt evidence</span></div>
    <div class="controls">
        <select data-input="retry-scenario">
            <option value="rate_limit_then_success">429 → 429 → 200</option>
            <option value="server_error_then_success">503 → 503 → 200</option>
            <option value="timeout_then_success">Timeout → 200</option>
            <option value="permanent_failure">422 permanent failure</option>
        </select>
        <button data-action="retry-run">Run retry policy</button>
    </div>
    <div class="metrics" data-metrics="retry"></div><div class="evidence" data-evidence="retry"></div>
</section>

<section class="lab-panel" data-panel="idempotency" hidden>
    <div class="panel-head"><div><span class="eyebrow">Duplicate request</span><h2>Idempotency: bắn 8 request cùng key</h2></div><span class="status-pill">UNIQUE evidence</span></div>
    <div class="controls"><input data-input="idempotency-key" value="order-1001:payment"><button data-action="idempotency-reset">Reset</button><button data-action="idempotency-run">Send duplicate × 8</button></div>
    <div class="metrics" data-metrics="idempotency"></div><div class="evidence" data-evidence="idempotency"></div>
</section>

<section class="lab-panel" data-panel="external-api" hidden>
    <div class="panel-head"><div><span class="eyebrow">Failure isolation</span><h2>External API: Circuit Breaker</h2></div><span class="status-pill">State evidence</span></div>
    <p>Gọi provider lỗi liên tiếp. Sau ngưỡng failure, request tiếp theo bị short-circuit và không chạm provider.</p>
    <div class="controls"><button data-action="circuit-reset">Reset circuit</button><button data-action="circuit-run">Trigger provider failure</button><button data-action="circuit-probe">Probe again</button></div>
    <div class="metrics" data-metrics="external-api"></div><div class="evidence" data-evidence="external-api"></div>
</section>
@endsection
