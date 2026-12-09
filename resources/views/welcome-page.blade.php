@extends('layouts.app')

@section('content')
<div class="hero p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="fw-bold display-6">Әскери қызметкерлердің психологиялық тұрақтылығын бағалау жүйесі</h1>
            <p class="text-secondary fs-5">Qalqan қысқа сауалнамалар арқылы стреске төзімділікті, эмоционалдық жағдайды, шаршауды, зейінді және ұжымдық қолдауды бағалап, психологқа уақытында назар аударуға көмектеседі.</p>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-accent btn-lg">Кіру</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Тіркелу</a>
            </div>
        </div>
        <div class="col-lg-5 text-center"><i class="bi bi-shield-shaded" style="font-size: 9rem; color: var(--q-accent)"></i></div>
    </div>
</div>
<div class="row g-3">
    @foreach([
        ['bi-ui-checks', 'Сауалнама', '1–5 шкаласы бойынша 10–19 сұраққа жауап беріңіз.'],
        ['bi-cpu', 'ИИ бағалау', 'Жүйе 5 шкала бойынша тұрақтылық индексін (0–100) есептейді.'],
        ['bi-lightbulb', 'Ұсынымдар', 'Әлсіз шкалаларға нақты кеңестер мен каталогтағы материалдар.'],
        ['bi-person-heart', 'Психолог назары', 'Төмен нәтиже немесе күрт төмендеу кезінде психолог хабардар болады.'],
    ] as [$icon, $title, $text])
        <div class="col-md-6 col-lg-3"><div class="card p-4 h-100"><i class="bi {{ $icon }} fs-2" style="color: var(--q-accent)"></i><h5 class="mt-2">{{ $title }}</h5><p class="text-secondary mb-0">{{ $text }}</p></div></div>
    @endforeach
</div>
@endsection
