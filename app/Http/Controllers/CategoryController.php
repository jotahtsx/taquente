<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(string $slug): View
    {
        $menuCategories = Category::onHome()
            ->orderBy('name')
            ->get();

        $category = Category::where('slug', $slug)
            ->firstOrFail();

        $posts = $category->posts()
            ->live()
            ->latest('published_at')
            ->paginate(12);

        return view('categories.show', compact('menuCategories', 'category', 'posts'));
    }
}
