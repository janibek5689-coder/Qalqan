<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\Unit;
use Illuminate\Http\Request;

// Психолог: барлық нәтижелер, сүзгі, іздеу, қорытынды жазу
class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assessment::with(['user.unit', 'test']);

        if ($search = trim((string) $request->query('q'))) {
            $like = '%'.mb_strtolower($search).'%';
            $query->whereHas('user', fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', [$like]));
        }
        if ($request->filled('unit')) {
            $query->whereHas('user', fn ($q) => $q->where('unit_id', $request->integer('unit')));
        }
        if ($request->filled('level')) {
            $query->where('level', $request->query('level'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->boolean('attention')) {
            $query->where('needs_attention', true);
        }

        $assessments = $query->latest('created_at')->orderByDesc('id')->paginate(12)->withQueryString();
        $units = Unit::orderBy('name')->get();

        return view('admin.assessments.index', compact('assessments', 'units'));
    }

    public function show(Assessment $assessment)
    {
        $assessment->load('user.unit', 'test', 'answers.question');
        $history = $assessment->user->assessments()->orderBy('created_at')->get();

        return view('admin.assessments.show', [
            'assessment' => $assessment,
            'history' => $history,
            'scales' => Question::SCALES,
            'options' => Question::OPTIONS,
        ]);
    }

    public function update(ReviewRequest $request, Assessment $assessment)
    {
        $assessment->update($request->validated());

        return back()->with('success', 'Қорытынды сақталды.');
    }
}
