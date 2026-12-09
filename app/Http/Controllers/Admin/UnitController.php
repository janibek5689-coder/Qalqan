<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitRequest;
use App\Models\Unit;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::withCount('users')->withAvg('assessments', 'resilience_index')->orderBy('name')->get();

        return view('admin.units.index', compact('units'));
    }

    public function store(UnitRequest $request)
    {
        Unit::create($request->validated());

        return back()->with('success', 'Бөлімше қосылды.');
    }

    public function update(UnitRequest $request, Unit $unit)
    {
        $unit->update($request->validated());

        return back()->with('success', 'Бөлімше жаңартылды.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->users()->exists()) {
            return back()->with('error', 'Бөлімшеде қызметкерлер бар, оны жоюға болмайды.');
        }
        $unit->delete();

        return back()->with('success', 'Бөлімше жойылды.');
    }
}
