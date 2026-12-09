@extends('layouts.admin')

@section('title', $material->exists ? 'Материалды өңдеу' : 'Материал қосу')

@section('admin')
<h3 class="mb-3">{{ $material->exists ? 'Материалды өңдеу' : 'Каталогқа материал қосу' }}</h3>
<form method="POST" enctype="multipart/form-data" action="{{ $material->exists ? route('admin.materials.update', $material) : route('admin.materials.store') }}">
    @csrf
    @if($material->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card p-4">
                <div class="mb-3"><label class="form-label">Тақырып</label><input name="title" value="{{ old('title', $material->title) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Қысқаша сипаттама</label><input name="summary" value="{{ old('summary', $material->summary) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Мәтін (абзацтарды бос жолмен бөліңіз)</label><textarea name="body" rows="12" class="form-control">{{ old('body', $material->body) }}</textarea></div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card p-4">
                <div class="mb-3"><label class="form-label">Сурет {{ $material->exists ? '(ауыстыру үшін)' : '' }}</label>
                    @if($material->image)<img src="{{ $material->imageUrl() }}" class="cover mb-2" alt="">@endif
                    <input type="file" name="image" accept="image/*" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Санат</label><select name="category_id" class="form-select">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $material->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Шкала (ИИ ұсынымы үшін)</label><select name="scale" class="form-select"><option value="">—</option>@foreach($scales as $k => $l)<option value="{{ $k }}" @selected(old('scale', $material->scale) === $k)>{{ $l }}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">Оқу уақыты (мин)</label><input type="number" name="read_minutes" min="1" max="60" value="{{ old('read_minutes', $material->read_minutes) }}" class="form-control"></div>
                <div class="form-check mb-3"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" @checked(old('is_published', $material->is_published))><label class="form-check-label" for="pub">Каталогта жариялау</label></div>
                <div class="d-flex gap-2"><button class="btn btn-accent flex-fill">Сақтау</button><a href="{{ route('admin.materials.index') }}" class="btn btn-outline-secondary">Болдырмау</a></div>
            </div>
        </div>
    </div>
</form>
@endsection
