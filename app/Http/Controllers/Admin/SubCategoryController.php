<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubCategoryController extends Controller
{
    public function index( Category $category)
    {
        $id = Category::where('slug', $category->slug)->first()->id;
        $categories = Category::where('parent_id', $id)->get();
        return view('admin.pages.course-sub-category.index',get_defined_vars());
    }
}
