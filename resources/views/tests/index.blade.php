@extends('layouts.app')

@section('title', 'Сауалнамалар')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Сауалнамалар</h2>
    @if($last)
        <a href="{{ route('results.show', $last) }}" class="text-decoration-none">Соңғы нәтиже: @include('partials.level', ['level' => $last->level, 'index' => $last->resilience_index])</a>
    @endif
</div>
<div class="alert alert-secondary small"><i class="bi bi-info-circle"></i> Шынайы жауап беріңіз. Нәтижелерді тек сіз және әскери психолог көреді. Жүйе медициналық диагноз қоймайды.</div>
<div class="row g-3">
    @foreach($tests as $test)
        <div class="col-md-6 col-lg-4">
            <div class="card hover-card p-4 h-100">
                <i class="bi bi-clipboard2-check fs-2" style="color: var(--q-accent)"></i>
                <h5 class="mt-2">{{ $test->title }}</h5>
                <p class="text-secondary">{{ $test->description }}</p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <span class="small text-secondary"><i class="bi bi-list-ol"></i> {{ $test->questions_count }} сұрақ · ~{{ max(2, (int) ceil($test->questions_count / 4)) }} мин</span>
                    <a href="{{ route('tests.show', $test) }}" class="btn btn-accent btn-sm">Бастау</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
