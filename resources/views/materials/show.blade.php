@extends('layouts.app')

@section('title', $material->title)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <nav class="small mb-2"><a href="{{ route('materials.index') }}" class="text-secondary">Материалдар</a> / <a href="{{ route('materials.index', ['category' => $material->category_id]) }}" class="text-secondary">{{ $material->category->name }}</a></nav>
        <h2 class="fw-bold">{{ $material->title }}</h2>
        <div class="text-secondary small mb-3"><i class="bi bi-person"></i> {{ $material->author->name }} · <i class="bi bi-clock"></i> {{ $material->read_minutes }} мин · {{ $material->created_at->format('d.m.Y') }}
            @if($material->scale) · <span class="badge text-bg-secondary">{{ $scales[$material->scale] }}</span>@endif</div>
        <img src="{{ $material->imageUrl() }}" class="cover mb-4" alt="">
        <p class="lead">{{ $material->summary }}</p>
        <div class="material-body">@foreach(preg_split('/\n\s*\n/', $material->body) as $p)<p>{!! nl2br(e($p)) !!}</p>@endforeach</div>
    </div>
    <div class="col-lg-4">
        <h6>Осы санаттағы басқа материалдар</h6>
        @forelse($related as $r)
            <a href="{{ route('materials.show', $r) }}" class="card hover-card p-2 mb-2 text-decoration-none text-light d-flex flex-row gap-2 align-items-center">
                <img src="{{ $r->imageUrl() }}" style="width: 90px; height: 56px; object-fit: cover; border-radius: .4rem" alt="">
                <span class="small">{{ $r->title }}</span>
            </a>
        @empty
            <div class="text-secondary small">Басқа материал жоқ.</div>
        @endforelse
    </div>
</div>
@endsection
