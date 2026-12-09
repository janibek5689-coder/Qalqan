@extends('layouts.app')

@section('title', 'Тіркелу')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <form method="POST" action="{{ route('register') }}" class="card p-4">
            @csrf
            <h3 class="mb-3 text-center">Тіркелу</h3>
            <div class="mb-3"><label class="form-label">Аты-жөні</label><input name="name" value="{{ old('name') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
            <div class="row g-3 mb-3">
                <div class="col-md-5"><label class="form-label">Әскери атағы</label><input name="rank" value="{{ old('rank') }}" class="form-control" placeholder="Сержант" required></div>
                <div class="col-md-7"><label class="form-label">Бөлімше</label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Таңдаңыз</option>
                        @foreach($units as $u)<option value="{{ $u->id }}" @selected(old('unit_id') == $u->id)>{{ $u->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3"><label class="form-label">Құпия сөз</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Құпия сөзді растау</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-accent w-100">Тіркелу</button>
            <div class="text-center small mt-3">Аккаунт бар ма? <a href="{{ route('login') }}">Кіру</a></div>
        </form>
    </div>
</div>
@endsection
