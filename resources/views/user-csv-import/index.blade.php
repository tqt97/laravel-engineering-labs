@extends('layouts.lab')
@section('title','User CSV Import · template-method')
@section('phase','template-method')
@push('styles')@vite('resources/css/features/user-csv-import.css')@endpush
@section('content')
<div class="feature-user-csv-import" data-feature="user-csv-import"><header class="hero"><div><div class="eyebrow">Laravel 13 · Curriculum branch</div><h1>User CSV Import</h1><p class="lead">Phase <strong>template-method</strong>. Đọc branch như snapshot của requirement hiện tại; không kéo abstraction từ phase sau về sớm.</p></div><span class="pill">feat/user-csv-import/template-method</span></header><section class="grid grid-3"><article class="card"><h3>Phase</h3><p>template-method</p></article><article class="card"><h3>Config</h3><p><code>config/user-csv-import.php</code></p></article><article class="card"><h3>Database</h3><p>Đọc database guide của feature để biết persistence boundary.</p></article></section><section class="section card feature-panel"><h2>Runtime flow</h2><div class="flow"><span>Browser</span><i>→</i><span>Route</span><i>→</i><span>Controller</span><i>→</i><span>Application / Domain</span><i>→</i><span>DB / IO</span></div></section><section class="section card"><h2>Training surface</h2><p class="muted">Không đặt business rule trong JavaScript. Nút dưới chỉ xác minh asset/view wiring.</p><button class="button" type="button" data-feature-run data-lab-focus>Kiểm tra surface</button><pre class="code" data-feature-result>Chưa chạy.</pre></section></div>
@endsection
@push('scripts')@vite('resources/js/features/user-csv-import.js')@endpush
