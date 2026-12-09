@extends('layouts.app')

@section('title', 'Нәтиже')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 text-center mb-3">
            <div class="text-secondary">{{ $assessment->test->title }} · {{ $assessment->created_at->format('d.m.Y H:i') }}</div>
            <div class="display-2 fw-bold my-2" style="color: var(--q-accent)">{{ $assessment->resilience_index }}</div>
            <div class="mb-2">Психологиялық тұрақтылық индексі (0–100)</div>
            <div class="fs-5">@include('partials.level', ['level' => $assessment->level])</div>
        </div>
        <div class="card p-4">
            <h6 class="mb-3">Шкалалар бойынша</h6>
            @include('partials.scales', ['scores' => $assessment->scale_scores])
        </div>
    </div>
    <div class="col-lg-7">
        @if($assessment->flags)
            <div class="alert alert-warning">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle"></i> Назар аудару қажет</div>
                <ul class="mb-0">@foreach($assessment->flags as $flag)<li>{{ $flag }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="card p-4 mb-3">
            <h6><i class="bi bi-lightbulb"></i> Ұсынымдар</h6>
            <ul class="mb-0">@foreach($assessment->recommendations ?? [] as $rec)<li class="mb-1">{{ $rec }}</li>@endforeach</ul>
        </div>
        @if($materials->isNotEmpty())
            <h6 class="mb-2"><i class="bi bi-collection"></i> Сізге арналған материалдар</h6>
            <div class="row g-2 mb-3">
                @foreach($materials as $m)
                    <div class="col-md-4">
                        <a href="{{ route('materials.show', $m) }}" class="card hover-card p-2 h-100 text-decoration-none text-light">
                            <img src="{{ $m->imageUrl() }}" class="cover" alt="">
                            <div class="small mt-2">{{ $m->title }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
        @if($assessment->status === 'reviewed' && $assessment->psychologist_note)
            <div class="card p-3 border-success"><div class="small text-secondary">Психолог қорытындысы</div>{{ $assessment->psychologist_note }}</div>
        @endif
        <div class="small text-secondary mt-3"><i class="bi bi-info-circle"></i> Бұл нәтиже скрининг болып табылады және медициналық диагноз емес. Жағдайыңыз мазаласа, әскери психологқа немесе медициналық бөлімге хабарласыңыз.</div>
    </div>
</div>
@endsection
