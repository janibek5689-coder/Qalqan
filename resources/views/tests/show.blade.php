@extends('layouts.app')

@section('title', $test->title)

@section('content')
<h2>{{ $test->title }}</h2>
<p class="text-secondary">{{ $test->description }} Әр тұжырымға 1-ден 5-ке дейін баға беріңіз: 1 — мүлдем келіспеймін, 5 — толық келісемін.</p>

<form method="POST" action="{{ route('tests.submit', $test) }}">
    @csrf
    @foreach($test->questions as $i => $question)
        <div class="card p-3 mb-2 @error('answers.'.$question->id) border-danger @enderror">
            <div class="mb-2"><span class="text-secondary me-2">{{ $i + 1 }}.</span>{{ $question->text }}</div>
            <div class="btn-group likert flex-wrap" role="group">
                @foreach(\App\Models\Question::OPTIONS as $value => $label)
                    <input type="radio" class="btn-check" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_{{ $value }}" value="{{ $value }}" @checked(old('answers.'.$question->id) == $value)>
                    <label class="btn btn-outline-success btn-sm" for="q{{ $question->id }}_{{ $value }}" title="{{ $label }}">{{ $value }}</label>
                @endforeach
            </div>
        </div>
    @endforeach
    <div class="d-flex justify-content-between align-items-center mt-3">
        <span class="small text-secondary">1 — Мүлдем келіспеймін · 2 — Келіспеймін · 3 — Бейтарап · 4 — Келісемін · 5 — Толық келісемін</span>
        <button class="btn btn-accent btn-lg">Жіберу</button>
    </div>
</form>
@endsection
