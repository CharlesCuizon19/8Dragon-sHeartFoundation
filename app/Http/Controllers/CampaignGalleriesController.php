<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CampaignGalleries;
use App\Models\Campaigns;
use App\Models\Files;
use App\Models\Images;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CampaignGalleriesController extends Controller
{
    public function index()
    {
        $campaignGalleries = CampaignGalleries::with('contentImage', 'contentImage.files', 'campaigns.images.files')->get();
        return view('admin.pages.campaign_galleries.campaign-gallery', compact('campaignGalleries'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            /**
             * --- 1. Store COVER IMAGE ---
             */
            $files = new Files();

            if ($request->has('cover_image')) {
                $file = $request->file('cover_image');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;
                $files->image_path = $filePath;
                $files->save();
            }

            $coverImage = new Images();
            $coverImage->file_id = $files->id;
            $coverImage->uploaded_by = auth()->id();
            $coverImage->save();

            /**
             * --- 2. Create CAMPAIGN ---
             */
            $campaign = new Campaigns();

            $campaign->title = $request->input('title');
            $campaign->slug = $request->input('slug');
            $campaign->category_name = $request->input('category');
            $campaign->description = $request->input('description');
            $campaign->context = $request->input('context');
            $campaign->cover_image_id = $coverImage->id; // ✅ Now points to images.id
            $campaign->save();

            /**
             * --- 3. Store CONTENT IMAGE (optional) ---
             */
            $contentImageId = null;

            if ($request->hasFile('content_image')) {
                $contentFile = new Files();

                $file = $request->file('content_image');
                $fileName = time() . '_content.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $fileName);

                $contentFile->image_path = 'uploads/' . $fileName;
                $contentFile->save();

                $contentImage = new Images();
                $contentImage->file_id = $contentFile->id;
                $contentImage->uploaded_by = auth()->id();
                $contentImage->save();

                $contentImageId = $contentImage->id;
            }


            /**
             * --- 4. Create CAMPAIGN_GALLERY ---
             */
            $gallery = new CampaignGalleries();

            $gallery->campaign_id = $campaign->id;
            $gallery->type = $request->input('type');
            $gallery->youtube_embed = $request->input('youtube_embed');
            $gallery->content_image_id = $contentImageId; // FK to images.id
            $gallery->save();

            DB::commit();

            return redirect()->route('show.campaign-gallery')
                ->with('success', 'Campaign Gallery created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error creating campaign gallery: ' . $e->getMessage());

            return back()->withErrors([
                'error' => 'An error occurred while creating the campaign gallery: ' . $e->getMessage()
            ])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            // 🔎 Find campaign
            $campaign = Campaigns::findOrFail($id);

            /**
             * --- 1. Update COVER IMAGE (if new uploaded) ---
             */
            if ($request->hasFile('cover_image')) {
                // Delete old file + DB records
                if ($campaign->cover_image_id) {
                    $oldCoverImage = Images::find($campaign->cover_image_id);
                    if ($oldCoverImage) {
                        $oldFile = Files::find($oldCoverImage->file_id);
                        if ($oldFile && file_exists(public_path($oldFile->image_path))) {
                            unlink(public_path($oldFile->image_path));
                        }
                    }
                }

                // Save new cover image
                $coverFile = new Files();
                $file = $request->file('cover_image');
                $fileName = time() . '_cover.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $fileName);
                $coverFile->image_path = 'uploads/' . $fileName;
                $coverFile->save();

                $coverImage = new Images();
                $coverImage->file_id = $coverFile->id;
                $coverImage->uploaded_by = auth()->id();
                $coverImage->save();

                $campaign->cover_image_id = $coverImage->id;
            }

            /**
             * --- 2. Update campaign basic fields ---
             */
            $campaign->title = $request->input('title');
            $campaign->slug = $request->input('slug');
            $campaign->category_name = $request->input('category');
            $campaign->description = $request->input('description');
            $campaign->context = $request->input('context');
            $campaign->save();

            /**
             * --- 3. Update CAMPAIGN GALLERY ---
             */
            $gallery = CampaignGalleries::where('campaign_id', $campaign->id)->first();
            if (!$gallery) {
                $gallery = new CampaignGalleries();
                $gallery->campaign_id = $campaign->id;
            }

            $gallery->type = $request->input('type');
            $gallery->youtube_embed = $request->input('youtube_embed');

            // Replace content image if new one uploaded
            if ($request->hasFile('content_image')) {
                if ($gallery->content_image_id) {
                    $oldContentImage = Images::find($gallery->content_image_id);
                    if ($oldContentImage) {
                        $oldFile = Files::find($oldContentImage->file_id);
                        if ($oldFile && file_exists(public_path($oldFile->image_path))) {
                            unlink(public_path($oldFile->image_path));
                        }
                    }
                }

                $contentFile = new Files();
                $file = $request->file('content_image');
                $fileName = time() . '_content.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads'), $fileName);
                $contentFile->image_path = 'uploads/' . $fileName;
                $contentFile->save();

                $contentImage = new Images();
                $contentImage->file_id = $contentFile->id;
                $contentImage->uploaded_by = auth()->id();
                $contentImage->save();

                $gallery->content_image_id = $contentImage->id;
            }

            $gallery->save();


            DB::commit();

            return redirect()->route('show.campaign-gallery')
                ->with('success', 'Campaign updated successfully.');
        } catch (\Exception $e) {

            DB::rollBack();

            Log::info('Error updating campaign: ' . $e->getMessage());

            return back()->withErrors([
                'error' => 'An error occurred while updating the campaign: ' . $e->getMessage()
            ])->withInput();
        }
    }


    public function destroy($id)
    {
        try {
            // Find the campaign
            $campaign = Campaigns::findOrFail($id);

            // Delete cover image (if exists)
            if ($campaign->cover_image_id) {
                $coverImage = Images::find($campaign->cover_image_id);
                if ($coverImage) {
                    $file = Files::find($coverImage->file_id);

                    // Delete actual file from storage
                    if ($file && file_exists(public_path($file->image_path))) {
                        unlink(public_path($file->image_path));
                    }

                    // Delete file + image records
                    if ($file) $file->delete();
                    $coverImage->delete();
                }
            }

            // Delete all galleries linked to this campaign
            $galleries = CampaignGalleries::where('campaign_id', $campaign->id)->get();
            foreach ($galleries as $gallery) {
                if ($gallery->content_image_id) {
                    $contentImage = Images::find($gallery->content_image_id);
                    if ($contentImage) {
                        $file = Files::find($contentImage->file_id);

                        if ($file && file_exists(public_path($file->image_path))) {
                            unlink(public_path($file->image_path));
                        }

                        if ($file) $file->delete();
                        $contentImage->delete();
                    }
                }
                $gallery->delete();
            }

            // Finally delete the campaign itself
            $campaign->delete();

            return redirect()->route('show.campaign-gallery')
                ->with('success', 'Campaign and related images deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting campaign: ' . $e->getMessage());

            return back()->withErrors([
                'error' => 'An error occurred while deleting the campaign: ' . $e->getMessage()
            ]);
        }
    }
}
