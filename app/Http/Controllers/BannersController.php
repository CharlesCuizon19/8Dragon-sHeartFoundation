<?php

namespace App\Http\Controllers;

use App\Models\banners;
use App\Models\Files;
use App\Models\Images;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BannersController extends Controller
{
    public function index()
    {
        $banners = banners::with(['images', 'images.files'])->get();
        return view('admin.pages.banners.homepageBanner', compact('banners'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            //get the current user id
            $user = auth()->user();

            $files = new Files();

            if ($request->has('file')) {
                $file = $request->file('file');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;
                $files->image_path = $filePath;
                $files->save();
            }

            $image = new Images();

            $image->uploaded_by = $user->id ?? null;
            $image->file_id = $files->id;
            $image->save();

            $banner = new Banners();

            $banner->title = $request->input('title');
            $banner->context = $request->input('context');
            $banner->link = $request->input('link');
            $banner->image_id = $image->id;
            $banner->save();



            //fresh
            $files->fresh();
            $image->fresh();
            $banner->fresh();

            DB::commit();

            return redirect()->route('homepageBanner.show')->with('success', 'Banner created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error creating banner: ' . $e->getMessage());

            return redirect()->back()->withErrors(['error' => 'Failed to create banner: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $banner = Banners::with(['images', 'images.files'])->findOrFail($id);

            DB::beginTransaction();

            // Update file if new one is uploaded
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;

                // Update existing file record or create new
                $fileModel = $banner->images->files ?? new files();
                $fileModel->image_path = $filePath;
                $fileModel->save();

                // Link image to file
                $banner->images->file_id = $fileModel->id;
            }

            // Update banner
            $banner->title = $request->input('title');
            $banner->context = $request->input('context');
            $banner->link = $request->input('link');
            $banner->save();

            DB::commit();

            return redirect()->route('homepageBanner.show')->with('success', 'Banner updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Failed to update banner: ' . $e->getMessage()]);
        }
    }


    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // Find banner with relationships
            $banner = banners::with(['images', 'images.files'])->findOrFail($id);

            if ($banner->images) {
                $image = $banner->images;

                if ($image->files) {
                    $file = $image->files;

                    // Delete physical file from uploads folder
                    if (file_exists(public_path($file->image_path))) {
                        unlink(public_path($file->image_path));
                    }

                    // Delete file record
                    $file->delete();
                }

                // Delete image record
                $image->delete();
            }

            // Finally delete the banner
            $banner->delete();

            DB::commit();

            return redirect()->route('homepageBanner.show')->with('success', 'Banner deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Failed to delete banner: ' . $e->getMessage()]);
        }
    }
}
