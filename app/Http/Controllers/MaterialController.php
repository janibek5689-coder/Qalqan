<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\Question;
use Illuminate\Http\Request;

// Материалдар каталогы: іздеу, санат және шкала бойынша сүзу
class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = Material::with('category')->published();

        if ($search = trim((string) $request->query('q'))) {
            $like = '%'.mb_strtolower($search).'%';
            $query->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])->orWhereRaw('LOWER(summary) LIKE ?', [$like]));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }
        if ($request->filled('scale')) {
            $query->where('scale', $request->query('scale'));
        }

        $materials = $query->latest()->orderByDesc('id')->paginate(9)->withQueryString();
        $categories = Category::withCount(['materials' => fn ($q) => $q->published()])->orderBy('name')->get();

        return view('materials.index', ['materials' => $materials, 'categories' => $categories, 'scales' => Question::SCALES]);
    }

    public function show(Material $material)
    {
        abort_unless($material->is_published, 404);
        $material->load('category', 'author');
        $related = Material::published()->where('category_id', $material->category_id)
            ->whereKeyNot($material->id)->latest()->take(3)->get();

        return view('materials.show', ['material' => $material, 'related' => $related, 'scales' => Question::SCALES]);
    }
}
