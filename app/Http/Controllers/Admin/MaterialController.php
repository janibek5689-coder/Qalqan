<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaterialRequest;
use App\Models\Category;
use App\Models\Material;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// CRUD: каталогқа материал қосу, көру, өңдеу, жою (суретімен)
class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = Material::with('category');
        if ($search = trim((string) $request->query('q'))) {
            $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($search).'%']);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }
        $materials = $query->latest()->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.materials.index', ['materials' => $materials, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.materials.form', $this->formData(new Material(['read_minutes' => 3, 'is_published' => true])));
    }

    public function store(MaterialRequest $request)
    {
        $data = $request->safe()->except('image');
        $data['is_published'] = $request->boolean('is_published');
        $data['image'] = $request->file('image')->store('materials', 'public');
        $request->user()->materials()->create($data);

        return redirect()->route('admin.materials.index')->with('success', 'Материал каталогқа қосылды.');
    }

    public function show(Material $material)
    {
        $material->load('category', 'author');

        return view('admin.materials.show', ['material' => $material, 'scales' => Question::SCALES]);
    }

    public function edit(Material $material)
    {
        return view('admin.materials.form', $this->formData($material));
    }

    public function update(MaterialRequest $request, Material $material)
    {
        $data = $request->safe()->except('image');
        $data['is_published'] = $request->boolean('is_published');
        if ($request->hasFile('image')) {
            if ($material->image) {
                Storage::disk('public')->delete($material->image);
            }
            $data['image'] = $request->file('image')->store('materials', 'public');
        }
        $material->update($data);

        return redirect()->route('admin.materials.show', $material)->with('success', 'Материал жаңартылды.');
    }

    public function destroy(Material $material)
    {
        if ($material->image) {
            Storage::disk('public')->delete($material->image);
        }
        $material->delete();

        return redirect()->route('admin.materials.index')->with('success', 'Материал жойылды.');
    }

    private function formData(Material $material): array
    {
        return ['material' => $material, 'categories' => Category::orderBy('name')->get(), 'scales' => Question::SCALES];
    }
}
