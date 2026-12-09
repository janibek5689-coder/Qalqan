@extends('layouts.admin')

@section('title', $test->exists ? 'Сауалнаманы өңдеу' : 'Жаңа сауалнама')

@section('admin')
<h3 class="mb-3">{{ $test->exists ? 'Сауалнаманы өңдеу' : 'Жаңа сауалнама' }}</h3>
<form method="POST" action="{{ $test->exists ? route('admin.tests.update', $test) : route('admin.tests.store') }}">
    @csrf
    @if($test->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-xl-4">
            <div class="card p-4">
                <div class="mb-3"><label class="form-label">Атауы</label><input name="title" value="{{ old('title', $test->title) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Сипаттамасы</label><textarea name="description" rows="4" class="form-control">{{ old('description', $test->description) }}</textarea></div>
                <div class="form-check mb-3"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="act" @checked(old('is_active', $test->is_active))><label class="form-check-label" for="act">Белсенді</label></div>
                <button class="btn btn-accent w-100">Сақтау</button>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="card p-4">
                <h6>Сұрақтарды таңдаңыз (many-to-many, кемінде 3)</h6>
                @php $chosen = old('questions', $selected); @endphp
                @foreach($questions->groupBy('scale') as $scale => $items)
                    <div class="small text-secondary mt-3 mb-1 fw-semibold">{{ \App\Models\Question::SCALES[$scale] }}</div>
                    @foreach($items as $q)
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="questions[]" value="{{ $q->id }}" id="q{{ $q->id }}" @checked(in_array($q->id, $chosen))>
                            <label class="form-check-label" for="q{{ $q->id }}">{{ $q->text }} @if($q->reverse)<span class="badge text-bg-dark border">кері</span>@endif @if($q->critical)<span class="badge text-bg-dark border border-danger">сыни</span>@endif</label></div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</form>
@endsection
