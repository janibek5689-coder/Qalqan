@extends('layouts.app')

@section('title', 'Профильді өңдеу')

@section('content')
<h2 class="mb-4">Профильді өңдеу</h2>
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card p-4" style="max-width: 760px">
    @csrf
    @method('PUT')
    <div class="d-flex align-items-center gap-3 mb-4">
        @include('partials.avatar', ['user' => $user, 'class' => 'avatar-lg'])
        <div class="flex-fill">
            <label class="form-label">Профиль суреті (jpg, png, webp, ≤ 2 МБ)</label>
            <input type="file" name="avatar" accept="image/*" class="form-control">
            @if($user->avatar)
                <div class="form-check mt-2"><input type="checkbox" name="remove_avatar" value="1" class="form-check-input" id="ra"><label for="ra" class="form-check-label">Суретті өшіру</label></div>
            @endif
        </div>
    </div>
    <div class="mb-3"><label class="form-label">Аты-жөні</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control"></div>
    <div class="row g-3 mb-4">
        <div class="col-md-5"><label class="form-label">Әскери атағы</label><input name="rank" value="{{ old('rank', $user->rank) }}" class="form-control"></div>
        <div class="col-md-7"><label class="form-label">Бөлімше</label>
            <select name="unit_id" class="form-select"><option value="">—</option>
                @foreach($units as $u)<option value="{{ $u->id }}" @selected(old('unit_id', $user->unit_id) == $u->id)>{{ $u->name }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="d-flex gap-2"><button class="btn btn-accent">Сақтау</button><a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Болдырмау</a></div>
</form>
@endsection
