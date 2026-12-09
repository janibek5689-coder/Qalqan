<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitTestRequest;
use App\Models\Test;
use App\Services\ResilienceAnalyzer;
use Illuminate\Http\Request;

// Әскери қызметкер: сауалнамалар тізімі, тапсыру
class TestController extends Controller
{
    public function index(Request $request)
    {
        $tests = Test::where('is_active', true)->withCount('questions')->orderBy('id')->get();
        $last = $request->user()->assessments()->with('test')->latest('id')->first();

        return view('tests.index', compact('tests', 'last'));
    }

    public function show(Test $test)
    {
        abort_unless($test->is_active, 404);
        $test->load('questions');

        return view('tests.show', compact('test'));
    }

    public function submit(SubmitTestRequest $request, Test $test, ResilienceAnalyzer $analyzer)
    {
        $assessment = $analyzer->store($request->user(), $test, $request->validated('answers'));

        return redirect()->route('results.show', $assessment)->with('success', 'Сауалнама сақталды. Нәтижеңіз төменде.');
    }
}
