<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroRequest;
use App\Models\Hero;
use App\Traits\FileUpload;
use Illuminate\Http\Request;

class HeroController extends Controller
{

    use FileUpload;
    public function index()
    {
        $hero = Hero::first();
        return view('admin.pages.sections.hero.index', compact('hero'));
    }



    public function store(HeroRequest $request)
    {
        $hero = Hero::firstOrNew([]);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($hero->image) {
                $this->deleteFile($hero->image);
            }
            $data['image'] = $this->uploadFile($request->file('image'), 'Uploads/Hero');
        }

        $hero->fill($data)->save();

        return redirect()->back()->with('success', 'Hero section updated successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
