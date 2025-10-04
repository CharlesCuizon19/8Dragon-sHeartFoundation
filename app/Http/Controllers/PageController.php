<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Models\Banners;
use App\Models\CampaignGalleries;
use App\Models\Campaigns;
use App\Models\Users;
use App\Models\Galleries;
use App\Models\GalleryImages;

class PageController extends Controller
{
    public function home()
    {
        $banners = Banners::with(['images', 'images.files'])->get();
        $blogs = Blogs::with(['images', 'images.files'])->orderBy('blog_date', 'desc')->take(3)->get();

        $gallery = GalleryImages::with('images', 'images.files')->get();
        return view('pages.home', compact('banners', 'blogs', 'gallery'));
    }

    public function about_us()
    {
        return view('pages.aboutus');
    }

    public function donation()
    {
        return view('pages.donation');
    }

    public function campaign_gallery()
    {
        $campaigns = CampaignGalleries::with('contentImage', 'contentImage.files', 'campaigns', 'campaigns.images.files')->get();

        return view('pages.campaign-gallery', compact('campaigns'));
    }

    public function scholar_donation()
    {
        return view('pages.scholar-donation');
    }

    public function school_supplies_donation()
    {
        return view('pages.supplies-donation');
    }

    public function payment_details()
    {
        return view('partials.payment-details');
    }

    public function donation_summary()
    {
        return view('partials.donation-summary');
    }

    public function campaign($id)
    {
        $campaignData = Campaigns::with('images', 'images.files', 'campaign_gallery', 'campaign_gallery.contentImage.files')->get();

        $campaign = collect($campaignData)->firstWhere('id', $id);

        return view('pages.campaign', compact('campaign'));
    }

    public function news()
    {
        $blogs = Blogs::with('images', 'images.files', 'blog_images', 'blog_images.images.files')->get();

        return view('pages.news', compact('blogs'));
    }

    public function news_details($id)
    {
        $blogs = Blogs::with('images', 'images.files', 'blog_images', 'blog_images.images.files')->get();

        $blog = collect($blogs)->firstWhere('id', $id);

        $blogsCollectionByDate = collect($blogs)->sortByDesc('date');
        $sortedBlogsByDate = $blogsCollectionByDate->take(2);


        return view('pages.news-details', compact('blog', 'sortedBlogsByDate', 'blogs'));
    }

    public function gallery()
    {

        $galleries = Galleries::with('images', 'images.files', 'galleryImages', 'galleryImages.images.files')->get();

        return view('pages.gallery-page', compact('galleries'));
    }

    public function contact_us()
    {
        return view('pages.contact-us');
    }






    //---------------------------------------------- CMS FUNCTIONS----------------------



    //BANNER
    public function cms_createBanner()
    {
        return view('admin.pages.banners.createBanner');
    }
    public function cms_updateBanner($id)
    {
        $banner = Banners::with(['images', 'images.files'])->findOrFail($id);
        return view('admin.pages.banners.updateBanner', compact('banner'));
    }



    //BLOG
    public function cms_createBlog()
    {
        return view('admin.pages.blogs.createBlog');
    }
    public function cms_updateBlog($id)
    {
        $blog = Blogs::with(['images', 'images.files', 'blog_images.images.files'])->findOrFail($id);

        return view('admin.pages.blogs.updateBlog', compact('blog'));
    }



    //GALLERY
    public function cms_createGallery()
    {
        return view('admin.pages.galleries.createGallery');
    }
    public function cms_updateGallery($id)
    {
        $gallery = Galleries::with(['images', 'images.files', 'galleryImages', 'galleryImages.images.files'])->findOrFail($id);

        return view('admin.pages.galleries.updateGallery', compact('gallery'));
    }



    //CAMPAIGN GALLERY
    public function cms_createCampaignGallery()
    {
        $categories = CampaignGalleries::with(['categories']);
        return view('admin.pages.campaign_galleries.createCampaignGallery', compact('categories'));
    }
    public function cms_updateCampaignGallery($id)
    {
        $campaignGallery = CampaignGalleries::with(['contentImage', 'contentImage.files', 'campaigns.images.files'])->findOrFail($id);

        return view('admin.pages.campaign_galleries.updateCampaignGallery', compact('campaignGallery'));
    }



    //USER MANAGEMENT
    public function cms_createUser()
    {
        return view('admin.pages.user_management.AddUser');
    }
    public function cms_updateUser($id)
    {
        $user = Users::with('user_roles')->findOrFail($id);
        return view('admin.pages.user_management.UpdateUser', compact('user'));
    }
}
