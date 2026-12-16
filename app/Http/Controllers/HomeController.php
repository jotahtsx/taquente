<?php

namespace App\Http\Controllers;

use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $menuCategories = Category::onHome()->orderBy('name')->get();

        return view('home', compact('menuCategories'));
    }
}
