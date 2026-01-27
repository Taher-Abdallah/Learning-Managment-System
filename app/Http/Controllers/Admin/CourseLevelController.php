<?php

namespace App\Http\Controllers\Admin;

use App\Models\CourseLevel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseLevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courseLevels = CourseLevel::get();
        return view('admin.pages.course-level.index', compact('courseLevels'));
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        CourseLevel::create($data);

        return redirect()->route('admin.course-level.index')->with('success', 'level added successfully.');
    }



    public function update(Request $request, string $id)
    {
        $data = $request->validateWithBag('updateBag', [
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        CourseLevel::findOrFail($id)->update($data);

        return redirect()->route('admin.course-level.index')->with('success', 'level updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CourseLevel::findOrFail($id)->delete();
        return redirect()->route('admin.course-level.index')->with('success', 'level deleted successfully.');
    }
}
