<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Galleries;
use App\Models\GalleryImages;
use App\Models\Files;
use App\Models\Images;


class GalleriesController extends Controller
{
    public function index()
    {
        $galleries = Galleries::with(['images', 'images.files'])->get();
        $related_images = GalleryImages::with(['images', 'images.files'])->get();
        return view('admin.pages.galleries.gallery', compact('galleries', 'related_images'));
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

            $gallery = new Galleries();
            $gallery->title = $request->input('title');
            $gallery->image_id = $image->id;
            $gallery->save();

            /**
             * MULTIPLE RELATED IMAGES
             */
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $uploaded) {
                    // Save to files table
                    $fileRecord = new Files();
                    $fileName = time() . '_' . uniqid() . '.' . $uploaded->getClientOriginalExtension();
                    $uploaded->move(public_path('uploads'), $fileName);
                    $filePath = 'uploads/' . $fileName;
                    $fileRecord->image_path = $filePath;
                    $fileRecord->save();

                    // Save to images table
                    $imageRecord = new Images();
                    $imageRecord->uploaded_by = $user->id ?? null;
                    $imageRecord->file_id = $fileRecord->id;
                    $imageRecord->save();

                    // Link to gallery through gallery_images
                    $galleryImage = new GalleryImages();
                    $galleryImage->gallery_id = $gallery->id;
                    $galleryImage->image_id = $imageRecord->id;
                    $galleryImage->save();
                }
            }

            DB::commit();

            return redirect()->route('show.gallery')->with('success', 'Gallery created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gallery store failed', [
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.galleries.createGallery')->with('error', 'Error in creating gallery. Please try again. ');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // Get current user
            $user = auth()->user();

            // Load gallery
            $gallery = Galleries::findOrFail($id);


            // Handle Thumbnail Image
            if ($request->hasFile('file')) {
                // Check if gallery has an existing image
                if ($gallery->image_id) {
                    $image = Images::find($gallery->image_id);
                    if ($image && $image->file_id) {
                        $oldFile = Files::find($image->file_id);
                        if ($oldFile && file_exists(public_path($oldFile->image_path))) {
                            // Delete the old file from storage
                            unlink(public_path($oldFile->image_path));

                            // Update existing file record with new file
                            $file = $request->file('file');
                            $fileName = time() . '.' . $file->getClientOriginalExtension();
                            $filePath = $file->move(public_path('uploads'), $fileName);
                            $filePath = 'uploads/' . $fileName;

                            $oldFile->image_path = $filePath;
                            $oldFile->save();
                        }
                    }
                } else {
                    // If no existing image, create new file and image records
                    $file = $request->file('file');
                    $fileName = time() . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->move(public_path('uploads'), $fileName);
                    $filePath = 'uploads/' . $fileName;

                    $files = new Files();
                    $files->image_path = $filePath;
                    $files->save();

                    $image = new Images();
                    $image->uploaded_by = $user->id ?? null;
                    $image->file_id = $files->id;
                    $image->save();

                    $gallery->image_id = $image->id;
                }
            } else {
                // Update alt_text if provided and image exists
                if ($gallery->image_id && $request->filled('alt_text')) {
                    $image = Images::find($gallery->image_id);
                    if ($image) {
                        $image->save();
                    }
                }
            }

            // Update Gallery
            $gallery->title = $request->input('title') ?? $gallery->title;
            $gallery->save();

            // Handle Related Images
            $existingImages = json_decode($request->input('existing_images', '[]'), true) ?? [];
            $currentImagePaths = $gallery->galleryImages()->with('images.files')->get()->pluck('images.files.image_path')->filter()->toArray();

            // dd($existingImages, $currentImagePaths);

            // Delete related images not in existing_images
            foreach ($currentImagePaths as $path) {
                $fullPath = asset($path);
                if (!in_array($fullPath, $existingImages)) {
                    $galleryImage = $gallery->galleryImages()->whereHas('images.files', fn($q) => $q->where('image_path', $path))->first();
                    if ($galleryImage) {
                        $image = $galleryImage->images;
                        if ($image && $image->file_id) {
                            $file = Files::find($image->file_id);
                            if ($file && file_exists(public_path($file->image_path))) {
                                unlink(public_path($file->image_path));
                            }
                            $file?->delete();
                        }
                        $image?->delete();
                        $galleryImage->delete();
                    }
                }
            }


            // Save new related images
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $uploaded) {
                    // Save to files table
                    $fileRecord = new Files();
                    $fileName = time() . '_' . uniqid() . '.' . $uploaded->getClientOriginalExtension();
                    $filePath = $uploaded->move(public_path('uploads'), $fileName);
                    $filePath = 'uploads/' . $fileName;
                    $fileRecord->image_path = $filePath;
                    $fileRecord->save();

                    // Save to images table
                    $imageRecord = new Images();
                    $imageRecord->uploaded_by = $user->id ?? null;
                    $imageRecord->file_id = $fileRecord->id;
                    $imageRecord->save();

                    // Link to gallery through gallery_images
                    $galleryImage = new GalleryImages();
                    $galleryImage->image_id = $imageRecord->id;
                    $galleryImage->gallery_id = $gallery->id;
                    $galleryImage->save();
                }
            }


            DB::commit();

            return redirect()->route('show.gallery')->with('success', 'Gallery updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gallery update failed', [
                'message' => $e->getMessage(),
                'id' => $id,
            ]);

            return view('admin.pages.galleries.updateGallery')->with('error', 'Error in updating gallery. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // Load gallery
            $gallery = Galleries::findOrFail($id);

            // Delete thumbnail image and its file
            if ($gallery->image_id) {
                $image = Images::find($gallery->image_id);
                if ($image && $image->file_id) {
                    $file = Files::find($image->file_id);
                    if ($file && file_exists(public_path($file->image_path))) {
                        unlink(public_path($file->image_path));
                    }
                    $file?->delete();
                }
                $image?->delete();
            }

            // Delete related images through GalleryImages
            $galleryImages = GalleryImages::where('gallery_id', $gallery->id)->get();
            foreach ($galleryImages as $galleryImage) {
                $image = Images::find($galleryImage->image_id);
                if ($image && $image->file_id) {
                    $file = Files::find($image->file_id);
                    if ($file && file_exists(public_path($file->image_path))) {
                        unlink(public_path($file->image_path));
                    }
                    $file?->delete();
                }
                $image?->delete();
                $galleryImage->delete();
            }

            // Delete the gallery
            $gallery->delete();

            DB::commit();

            return redirect()->route('show.gallery')->with('success', 'Gallery deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gallery deletion failed', [
                'message' => $e->getMessage(),
                'id' => $id,
            ]);

            return redirect()->route('show.gallery')->with('error', 'Error in deleting gallery. Please try again.');
        }
    }
}
