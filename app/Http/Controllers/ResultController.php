<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Material;
use App\Models\Question;
use Illuminate\Http\Request;

// Әскери қызметкер тек ӨЗ нәтижелерін көреді
class ResultController extends Controller
{
    public function index(Request $request)
    {
        $assessments = $request->user()->assessments()->with('test')->latest('created_at')->get();
        $chart = $assessments->sortBy('created_at')->values();

        return view('results.index', [
            'assessments' => $assessments,
            'chartLabels' => $chart->map(fn ($a) => $a->created_at->format('d.m'))->all(),
            'chartData' => $chart->pluck('resilience_index')->all(),
        ]);
    }

    public function show(Request $request, Assessment $assessment)
    {
        abort_unless((int) $assessment->user_id === (int) $request->user()->id || $request->user()->can('admin'), 403);
        $assessment->load('test', 'user.unit');

        // ИИ ұсынымы: әлсіз шкалаларға (< 60%) сәйкес каталогтағы материалдар
        $weak = collect($assessment->scale_scores)->filter(fn ($score) => $score < 60)->sort()->keys();
        $materials = $weak->isEmpty() ? collect() : Material::published()->whereIn('scale', $weak)->with('category')->take(3)->get();

        return view('results.show', ['assessment' => $assessment, 'scales' => Question::SCALES, 'materials' => $materials]);
    }
}
