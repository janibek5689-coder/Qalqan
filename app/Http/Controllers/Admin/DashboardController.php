<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Әр қызметкердің СОҢҒЫ нәтижесі – ағымдағы жағдайды көрсетеді
        $latestIds = Assessment::selectRaw('MAX(id) as id')->groupBy('user_id')->pluck('id');
        $latest = Assessment::with('user.unit')->whereIn('id', $latestIds)->get();

        $stats = [
            'servicemen' => User::where('role', 'user')->count(),
            'assessments' => Assessment::count(),
            'avg_index' => (int) round($latest->avg('resilience_index') ?? 0),
            'low' => $latest->where('level', 'low')->count(),
            'attention' => Assessment::where('needs_attention', true)->where('status', 'new')->count(),
            'month' => Assessment::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        // 1) Деңгейлер бойынша бөліну (соңғы нәтижелер)
        $levelLabels = array_column(Assessment::LEVELS, 0);
        $levelData = array_map(fn ($k) => $latest->where('level', $k)->count(), array_keys(Assessment::LEVELS));

        // 2) Бөлімшелер бойынша орташа индекс
        $units = Unit::orderBy('name')->get();
        $unitLabels = $units->pluck('name')->all();
        $unitData = $units->map(fn ($u) => (int) round($latest->filter(fn ($a) => $a->user->unit_id === $u->id)->avg('resilience_index') ?? 0))->all();

        // 3) Соңғы 8 апта: орташа индекс динамикасы
        $weekLabels = [];
        $weekData = [];
        for ($w = 7; $w >= 0; $w--) {
            $start = Carbon::now()->startOfWeek()->subWeeks($w);
            $avg = Assessment::whereBetween('created_at', [$start, $start->copy()->endOfWeek()])->avg('resilience_index');
            $weekLabels[] = $start->format('d.m');
            $weekData[] = $avg ? (int) round($avg) : null;
        }

        // 4) Шкалалар бойынша орташа балл (соңғы нәтижелер)
        $scaleLabels = array_values(Question::SCALES);
        $scaleData = array_map(function ($key) use ($latest) {
            $values = $latest->map(fn ($a) => $a->scale_scores[$key] ?? null)->filter(fn ($v) => $v !== null);

            return $values->count() ? (int) round($values->avg()) : 0;
        }, array_keys(Question::SCALES));

        $attention = Assessment::with('user.unit', 'test')->where('needs_attention', true)
            ->where('status', 'new')->latest('id')->take(6)->get();

        return view('admin.dashboard', compact(
            'stats', 'levelLabels', 'levelData', 'unitLabels', 'unitData',
            'weekLabels', 'weekData', 'scaleLabels', 'scaleData', 'attention'
        ));
    }
}
