<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a list of complaint categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('complaints')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
                'description' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.max' => 'Nama kategori maksimal 255 karakter.',
                'name.unique' => 'Nama kategori ini sudah tersedia.',
                'description.max' => 'Deskripsi kategori maksimal 1000 karakter.',
            ]
        );

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori aduan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
                'description' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.max' => 'Nama kategori maksimal 255 karakter.',
                'name.unique' => 'Nama kategori ini sudah digunakan kategori lain.',
                'description.max' => 'Deskripsi kategori maksimal 1000 karakter.',
            ]
        );

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori aduan berhasil diperbarui.');
    }

    /**
     * Remove the specified category if it has no associated complaints.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->complaints()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki tiket pengaduan terkait.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori aduan berhasil dihapus.');
    }
}
