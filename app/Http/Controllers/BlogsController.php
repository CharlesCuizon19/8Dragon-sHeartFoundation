<?php

namespace App\Http\Controllers;

use App\Models\blogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Files;
use App\Models\Images;
use App\Models\BlogImages;

class BlogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blogs::with(['images', 'images.files'])->get();
        return view('admin.pages.blogs.blog', compact('blogs'));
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

            $blog = new Blogs();

            $blog->slug = $request->input('slug');
            $blog->title = $request->input('title');
            $blog->context = $request->input('context');
            $blog->blog_date = $request->input('blog_date');
            $blog->cover_image_id = $image->id;

            $blog->save();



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

                    // Link to blog through blog_images
                    $blogImage = new BlogImages();
                    $blogImage->image_id = $imageRecord->id;
                    $blogImage->blog_id = $blog->id;
                    $blogImage->save();
                }
            }

            DB::commit();

            return redirect()->route('show.blogs')->with('success', 'Blog created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Blog store failed', [
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.blogs.createBlog')->with('error', 'Error in creating blog. Please try again. ');
        }
    }


    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // Get current user
            $user = auth()->user();

            // Load blog
            $blog = Blogs::findOrFail($id);

            // Handle Thumbnail Image
            if ($request->hasFile('file')) {
                // Check if blog has an existing cover image
                if ($blog->cover_image_id) {
                    $image = Images::find($blog->cover_image_id);
                    if ($image && $image->file_id) {
                        $oldFile = Files::find($image->file_id);
                        if ($oldFile && file_exists(public_path($oldFile->image_path))) {
                            // Delete the old file from storage
                            unlink(public_path($oldFile->image_path));
                        }
                        // Save new file
                        $file = $request->file('file');
                        $fileName = time() . '.' . $file->getClientOriginalExtension();
                        $filePath = $file->move(public_path('uploads'), $fileName);
                        $filePath = 'uploads/' . $fileName;

                        $newFile = new Files();
                        $newFile->image_path = $filePath;
                        $newFile->save();

                        // Update existing image record with new file_id
                        $image->file_id = $newFile->id;
                        $image->uploaded_by = $user->id ?? null;
                        $image->save();
                    }
                } else {
                    // If no existing cover image, create new file and image records
                    $file = $request->file('file');
                    $fileName = time() . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->move(public_path('uploads'), $fileName);
                    $filePath = 'uploads/' . $fileName;

                    $newFile = new Files();
                    $newFile->image_path = $filePath;
                    $newFile->save();

                    $image = new Images();
                    $image->uploaded_by = $user->id ?? null;
                    $image->file_id = $newFile->id;
                    $image->save();

                    $blog->cover_image_id = $image->id;
                }
            } else {
                // Update alt_text if provided and image exists
                if ($blog->cover_image_id && $request->filled('alt_text')) {
                    $image = Images::find($blog->cover_image_id);
                    if ($image) {
                        $image->save();
                    }
                }
            }

            // Update Blog
            $blog->slug = $request->input('slug') ?? $blog->slug;
            $blog->title = $request->input('title') ?? $blog->title;
            $blog->context = $request->input('context') ?? $blog->context;
            $blog->blog_date = $request->input('blog_date') ?? $blog->blog_date;
            $blog->save();


            // Handle Related Images
            $existingImages = json_decode($request->input('existing_images', '[]'), true) ?? [];
            $currentImagePaths = $blog->blog_images()->with('images.files')->get()->pluck('images.files.image_path')->filter()->toArray();

            // Delete related images not in existing_images
            foreach ($currentImagePaths as $path) {
                $fullPath = asset($path);
                if (!in_array($fullPath, $existingImages)) {
                    $blogImage = $blog->blog_images()->whereHas('images.files', fn($q) => $q->where('image_path', $path))->first();
                    if ($blogImage) {
                        $image = $blogImage->images;
                        if ($image && $image->file_id) {
                            $file = Files::find($image->file_id);
                            if ($file && file_exists(public_path($file->image_path))) {
                                unlink(public_path($file->image_path));
                            }
                            $file?->delete();
                        }
                        $image?->delete();
                        $blogImage->delete();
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

                    // Link to blog through blog_images
                    $blogImage = new BlogImages();
                    $blogImage->image_id = $imageRecord->id;
                    $blogImage->blog_id = $blog->id;
                    $blogImage->save();
                }
            }

            DB::commit();

            return redirect()->route('show.blogs')->with('success', 'Blog updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Blog update failed', [
                'message' => $e->getMessage(),
                'id' => $id,
            ]);

            return view('admin.pages.blogs.updateBlog')->with('error', 'Error in updating blog. Please try again.');
        }
    }



    public function destroy(blogs $id)
    {
        try {
            DB::beginTransaction();

            // Get related records
            $category = $id->categories;
            $image = $id->images;
            $file = $image ? $image->files : null;

            // Delete the physical file from storage if it exists
            if ($file && $file->image_path && Storage::exists($file->image_path)) {
                Storage::delete($file->image_path);
            }

            // Delete related records
            if ($file) {
                $file->delete();
            }
            if ($image) {
                $image->delete();
            }
            if ($category) {
                $category->delete();
            }

            // Delete the blog
            $id->delete();

            DB::commit();

            return redirect()->route('show.blogs')->with('success', 'Blog deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Blog deletion failed', [
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'An error occurred while deleting the blog. Please try again.']);
        }
    }

    // public function deleteImage($id)
    // {
    //     $image = blog_images::findOrFail($id);

    //     // Delete file from storage if needed
    //     if ($image->files && file_exists(public_path($image->files->image_path))) {
    //         unlink(public_path($image->files->image_path));
    //     }

    //     // Delete the database record
    //     $image->delete();

    //     return back()->with('success', 'Image deleted successfully!');
    // }
}
