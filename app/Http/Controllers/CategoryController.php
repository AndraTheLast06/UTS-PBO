<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('equipments')
            ->orderBy('category_name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function destroy(Category $category)
    {
        try {
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', 'Kategori berhasil dihapus.');

        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih digunakan oleh data inventaris.'
                );
        }
    }
}
