<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseLanguage;
use Illuminate\Http\Request;

class CourseLanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courseLanguages=CourseLanguage::get();
        $editItem = null;

        if ($request->edit) {
            $editItem = CourseLanguage::findOrFail($request->edit);
        }
        return view('admin.pages.course-language.index',compact(['courseLanguages','editItem'])); 
    }



    public function store(Request $request)
    {
        $data=$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        CourseLanguage::create($data);

        return redirect()->route('admin.course-language.index')->with('success', 'Language added successfully.');
    }



    public function update(Request $request, string $id)
    {
        $data= $request->validateWithBag('updateBag', [
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        CourseLanguage::findOrFail($id)->update($data);

        return redirect()->route('admin.course-language.index')->with('success', 'Language updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CourseLanguage::findOrFail($id)->delete();
        return redirect()->route('admin.course-language.index')->with('success', 'Language deleted successfully.');
    }
}
