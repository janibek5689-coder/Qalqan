@extends('layouts.app')

@section('title', 'Материалдар')

@section('content')
<h2 class="mb-3">Психологиялық қолдау материалдары</h2>
<form method="GET" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Материалды іздеу..."></div>
        <div class="col-md-3">
            <select name="category" class="form-select"><option value="">Барлық санат</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }} ({{ $c->materials_count }})</option>@endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="scale" class="form-select"><option value="">Кез келген шкала</option>
                @foreach($scales as $k => $label)<option value="{{ $k }}" @selected(request('scale') === $k)>{{ $label }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-accent w-100"><i class="bi bi-search"></i> Іздеу</button></div>
    </div>
</form>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    @forelse($materials as $m)
        <div class="col">
            <a href="{{ route('materials.show', $m) }}" class="card hover-card p-3 h-100 text-decoration-none text-light">
                <img src="{{ $m->imageUrl() }}" class="cover mb-3" alt="{{ $m->title }}">
                <div class="small text-secondary mb-1"><i class="bi {{ $m->category->icon }}"></i> {{ $m->category->name }} · {{ $m->read_minutes }} мин</div>
                <h5 class="fw-semibold">{{ $m->title }}</h5>
                <p class="text-secondary mb-0">{{ $m->summary }}</p>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">Ештеңе табылмады.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $materials->links() }}</div>
@endsection
