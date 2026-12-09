@extends('layouts.admin')

@section('title', 'Сауалнамалар')

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Сауалнамалар</h3>
    <a href="{{ route('admin.tests.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Жаңа сауалнама</a>
</div>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>№</th><th>Атауы</th><th>Сұрақтар</th><th>Тапсырылды</th><th>Күйі</th><th></th></tr></thead>
        <tbody>
        @foreach($tests as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->title }}<div class="small text-secondary">{{ \Illuminate\Support\Str::limit($t->description, 80) }}</div></td>
                <td>{{ $t->questions_count }}</td>
                <td>{{ $t->assessments_count }}</td>
                <td>{!! $t->is_active ? '<span class="badge text-bg-success">Белсенді</span>' : '<span class="badge text-bg-secondary">Өшірулі</span>' !!}</td>
                <td class="text-nowrap">
                    <a href="{{ route('admin.tests.edit', $t) }}" class="btn btn-outline-light btn-sm"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.tests.destroy', $t) }}" class="d-inline" onsubmit="return confirm('Сауалнаманы жою керек пе?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
