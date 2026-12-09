<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TestRequest;
use App\Models\Question;
use App\Models\Test;
use Illuminate\Support\Facades\DB;

// CRUD: сауалнамалар және олардың сұрақтары (many-to-many)
class TestController extends Controller
{
    public function index()
    {
        $tests = Test::withCount(['questions', 'assessments'])->orderBy('id')->get();

        return view('admin.tests.index', compact('tests'));
    }

    public function create()
    {
        return view('admin.tests.form', ['test' => new Test(['is_active' => true]), 'questions' => Question::orderBy('scale')->orderBy('id')->get(), 'selected' => []]);
    }

    public function store(TestRequest $request)
    {
        DB::transaction(function () use ($request) {
            $test = Test::create($request->safe()->except('questions') + ['is_active' => $request->boolean('is_active')]);
            $test->questions()->sync($this->positions($request->validated('questions')));
        });

        return redirect()->route('admin.tests.index')->with('success', 'Сауалнама құрылды.');
    }

    public function edit(Test $test)
    {
        return view('admin.tests.form', [
            'test' => $test,
            'questions' => Question::orderBy('scale')->orderBy('id')->get(),
            'selected' => $test->questions()->pluck('questions.id')->all(),
        ]);
    }

    public function update(TestRequest $request, Test $test)
    {
        DB::transaction(function () use ($request, $test) {
            $test->update($request->safe()->except('questions') + ['is_active' => $request->boolean('is_active')]);
            $test->questions()->sync($this->positions($request->validated('questions')));
        });

        return redirect()->route('admin.tests.index')->with('success', 'Сауалнама жаңартылды.');
    }

    public function destroy(Test $test)
    {
        if ($test->assessments()->exists()) {
            $test->update(['is_active' => false]);

            return back()->with('success', 'Сауалнаманың нәтижелері бар, сондықтан ол өшірілмей, белсенді емес етілді.');
        }
        $test->delete();

        return back()->with('success', 'Сауалнама жойылды.');
    }

    private function positions(array $ids): array
    {
        return collect(array_values($ids))->mapWithKeys(fn ($id, $i) => [(int) $id => ['position' => $i + 1]])->all();
    }
}
