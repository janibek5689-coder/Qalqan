@extends('layouts.admin')

@section('title', 'Сұрақтар банкі')

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Сұрақтар банкі</h3>
    <a href="{{ route('admin.questions.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Жаңа сұрақ</a>
</div>
<form method="GET" class="d-flex gap-2 mb-3">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Сұрақ мәтіні бойынша іздеу">
    <select name="scale" class="form-select" style="max-width: 260px"><option value="">Барлық шкала</option>@foreach(\App\Models\Question::SCALES as $k => $l)<option value="{{ $k }}" @selected(request('scale') === $k)>{{ $l }}</option>@endforeach</select>
    <button class="btn btn-outline-light">Сүзу</button>
</form>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>№</th><th>Сұрақ</th><th>Шкала</th><th>Түрі</th><th>Сауалнамаларда</th><th></th></tr></thead>
        <tbody>
        @foreach($questions as $q)
            <tr>
                <td>{{ $q->id }}</td>
                <td>{{ $q->text }}</td>
                <td class="small">{{ \App\Models\Question::SCALES[$q->scale] }}</td>
                <td>@if($q->reverse)<span class="badge text-bg-dark border">кері</span>@endif @if($q->critical)<span class="badge text-bg-dark border border-danger">сыни</span>@endif</td>
                <td>{{ $q->tests_count }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('admin.questions.edit', $q) }}" class="btn btn-outline-light btn-sm"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.questions.destroy', $q) }}" class="d-inline" onsubmit="return confirm('Сұрақты жою керек пе?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $questions->links() }}</div>
@endsection
