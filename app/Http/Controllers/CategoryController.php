<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Auth::user()->categories()->withCount('notes')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
        ]);

        Auth::user()->categories()->create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'color' => $data['color'] ?? Category::defaultColorFor(Str::slug($data['name'])),
        ]);

        return back()->with('status', 'Kategori dibuat.');
    }

    public function update(Request $request, Category $category)
    {
        abort_unless($category->user_id === Auth::id(), 403);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
        ]);

        $category->update([
            'name' => $data['name'],
            'color' => $data['color'] ?? $category->color,
        ]);

        return back()->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        abort_unless($category->user_id === Auth::id(), 403);

        $category->delete();

        return back()->with('status', 'Kategori dihapus (catatan di dalamnya menjadi tanpa kategori).');
    }

    protected function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name) ?: 'kategori';
        $base = $slug;
        $i = 2;

        while (Auth::user()->categories()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
