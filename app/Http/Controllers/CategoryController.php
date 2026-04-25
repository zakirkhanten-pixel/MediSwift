<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $medicines = Medicine::with(['manufacturer', 'category'])
            ->where('category_id', $category->id)
            ->where('status', 'active')
            ->paginate(12);

        return view('categories.show', compact('category', 'medicines'));
    }
}
