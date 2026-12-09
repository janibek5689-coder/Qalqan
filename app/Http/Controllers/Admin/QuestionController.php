<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use Illuminate\Http\Request;

// CRUD: сұрақтар банкі
class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::withCount('tests');
        if ($search = trim((string) $request->query('q'))) {
            $query->whereRaw('LOWER(text) LIKE ?', ['%'.mb_strtolower($search).'%']);
        }
        if ($request->filled('scale')) {
            $query->where('scale', $request->query('scale'));
        }
        $questions = $query->orderBy('scale')->orderBy('id')->paginate(15)->withQueryString();

        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.questions.form', ['question' => new Question()]);
    }

    public function store(QuestionRequest $request)
    {
        Question::create($request->validated() + ['reverse' => $request->boolean('reverse'), 'critical' => $request->boolean('critical')]);

        return redirect()->route('admin.questions.index')->with('success', 'Сұрақ банкке қосылды.');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.form', compact('question'));
    }

    public function update(QuestionRequest $request, Question $question)
    {
        $question->update($request->validated() + ['reverse' => $request->boolean('reverse'), 'critical' => $request->boolean('critical')]);

        return redirect()->route('admin.questions.index')->with('success', 'Сұрақ жаңартылды.');
    }

    public function destroy(Question $question)
    {
        if ($question->tests()->exists()) {
            return back()->with('error', 'Сұрақ сауалнамаларда қолданылады, алдымен оны сауалнамадан алып тастаңыз.');
        }
        $question->delete();

        return back()->with('success', 'Сұрақ жойылды.');
    }
}
