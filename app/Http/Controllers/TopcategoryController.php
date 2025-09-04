<?php

namespace App\Http\Controllers;

use App\Models\Topcategory;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TopcategoryController extends Controller
{
    public function index()
    {
        $data['categories'] = Topcategory::all();
        return view('admin.topcategories.index', $data);
    }

    public function create()
    {
        return view('admin.topcategories.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|unique:topcategories,name',
                'slug' => 'required|unique:topcategories,slug',
                'banner' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
                'meta_title' => 'nullable|string',
                'meta_keywords' => 'nullable|string',
                'meta_description' => 'nullable|string',
            ], [
                'name.required' => 'The name field is required and must be unique.',
                'slug.required' => 'The slug field is required and must be unique.',
                'banner.required' => 'The banner field is required.',
                'banner.mimes' => 'The banner must be a file of type: jpeg, png, jpg, gif, svg.',
            ]);

            $topcategory = new Topcategory();
            $topcategory->name = $request->name;
            $topcategory->slug = $request->slug;
            $topcategory->meta_title = $request->meta_title;
            $topcategory->meta_keywords = $request->meta_keywords;
            $topcategory->meta_description = $request->meta_description;
            if ($request->hasFile('banner')) {
                $banner = $request->file('banner');
                $name = str_replace(' ', '', strtolower($banner->getClientOriginalName()));
                $bannerName = 'clothaven' . time() . '-' . $name . '.' . $banner->getClientOriginalExtension();

                $manager = new ImageManager(new Driver());
                $image = $manager->read($banner)
                    ->resize(width: 1200, height: 400)
                    ->cover(1200, 400)
                    ->save(storage_path('app/public/topcategories/' . $bannerName));

                $topcategory->banner = 'storage/topcategories/' . $bannerName;
            }
            $topcategory->save();
            Log::info('New Top Category Added: ' . $topcategory->name);
            return redirect()->route('top-categories.index')->with('success', 'Topcategory created successfully.');
        } catch (\Throwable $th) {
            Log::error('Error creating topcategory: ' . $th->getMessage());
            return redirect()->back()->with('error', 'An error occurred while creating the topcategory.');
        }
    }

    public function show(Topcategory $topcategory)
    {
        //
    }

    public function edit(Topcategory $topcategory, $id)
    {
        $data['category'] = Topcategory::findOrFail($id);
        return view('admin.topcategories.edit', $data);
    }

    public function update(Request $request, Topcategory $topcategory)
    {
        //
    }

    public function destroy(Topcategory $topcategory)
    {
        //
    }
}
