@extends('layouts.lab-portal')
@section('title', 'Lab Portal · Laravel Engineering Lab')
@section('content')
<section class="hero portal-hero">
    <span class="eyebrow">Problem → Failure → Evidence → Design</span>
    <h1>Laravel Engineering Lab Portal</h1>
    <p>Mỗi lab là một bài toán production thu nhỏ. Chạy scenario, xem evidence, đọc invariant rồi đối chiếu với branch evolution tương ứng.</p>
</section>
<div class="portal-actions">
    <input type="search" data-lab-search placeholder="Tìm bài toán, pattern hoặc failure..." aria-label="Tìm lab">
    <a class="button secondary" href="{{ route('labs.failure.index') }}">Failure Labs nền tảng</a>
</div>
@forelse($groups as $group => $labs)
<section class="portal-section" data-lab-group>
    <div class="section-heading"><span class="eyebrow">{{ $group }}</span><h2>{{ count($labs) }} executable labs</h2></div>
    <div class="lab-grid">
        @foreach($labs as $lab)
            <a class="lab-card" data-lab-card data-search="{{ strtolower($lab->title().' '.$lab->summary().' '.$lab->problem()) }}" href="{{ route('labs.intermediate.show', $lab->key()) }}">
                @php($levelClass = str_starts_with($lab->category(), 'Level ') ? ' level-pill level-'.substr($lab->category(), 6, 1) : '')
                <span class="status-pill{{ $levelClass }}">{{ $lab->category() }}</span>
                <h3>{{ $lab->title() }}</h3>
                <p>{{ $lab->summary() }}</p>
                <strong>Chạy lab →</strong>
            </a>
        @endforeach
    </div>
</section>
@empty
<section class="empty-state"><h2>Chưa có intermediate lab</h2><p>Checkout một final curriculum hoặc tích hợp module vào main.</p></section>
@endforelse
@endsection
