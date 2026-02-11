<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Traits\FileUpload;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    use FileUpload;
    public function index()
    {
        $categories = Category::where('parent_id', null)->get();
        return view('admin.pages.course-category.index', compact('categories'));
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadFile($data['image'], 'uploads/category');
        }
        Category::create($data);
        return back()->with('success', 'Category created successfully');
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // امسح الصورة القديمة
            if ($category->image) {
                $this->deleteFile($category->image);
            }

            // ارفع الجديدة وخد المسار
            $data['image'] = $this->uploadFile(
                $request->file('image'),
                'Uploads/category'
            );
        } else {
            // مهم جداً: لو مفيش صورة جديدة، شيل المفتاح من المصفوفة 
            unset($data['image']);
        }

        $category->update($data);
        return back()->with('success', 'Category updated successfully');
    }

    public function destroy($id)
    {

        $category = Category::findOrFail($id);

        if ($category->children()->exists()) {
            return back()->with('error', 'You can not delete this category');
        }
        if ($category->image) {
            $this->deleteFile($category->image);
        }
        $category->delete();
        return back()->with('success', 'Category deleted successfully');
    }
}
