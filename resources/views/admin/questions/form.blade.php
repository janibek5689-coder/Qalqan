@extends('layouts.admin')

@section('title', $question->exists ? 'Сұрақты өңдеу' : 'Жаңа сұрақ')

@section('admin')
<h3 class="mb-3">{{ $question->exists ? 'Сұрақты өңдеу' : 'Жаңа сұрақ' }}</h3>
<form method="POST" action="{{ $question->exists ? route('admin.questions.update', $question) : route('admin.questions.store') }}" class="card p-4" style="max-width: 760px">
    @csrf
    @if($question->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Тұжырым (сұрақ мәтіні)</label><input name="text" value="{{ old('text', $question->text) }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Шкала</label>
        <select name="scale" class="form-select">@foreach(\App\Models\Question::SCALES as $k => $l)<option value="{{ $k }}" @selected(old('scale', $question->scale) === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="form-check"><input type="hidden" name="reverse" value="0"><input type="checkbox" name="reverse" value="1" class="form-check-input" id="rev" @checked(old('reverse', $question->reverse))><label class="form-check-label" for="rev">Кері сұрақ («келісемін» жауабы — нашар нәтиже)</label></div>
    <div class="form-check mb-4"><input type="hidden" name="critical" value="0"><input type="checkbox" name="critical" value="1" class="form-check-input" id="crit" @checked(old('critical', $question->critical))><label class="form-check-label" for="crit">Сыни сұрақ (ең нашар жауап → психологқа ескерту)</label></div>
    <div class="d-flex gap-2"><button class="btn btn-accent">Сақтау</button><a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary">Болдырмау</a></div>
</form>
@endsection
