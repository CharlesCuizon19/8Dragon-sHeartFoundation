@extends('layouts.app')

@section('title', 'Gallery')

@php
    $chunkedBlogs = collect($galleries)->chunk(12); // Group images into sets of 12
@endphp

@section('content')
    <x-banner2 page='Gallery' breadcrumbs="Home > Gallery" />


    <div class="container mx-auto my-20 2xl:mb-32">
        <div class="flex flex-col gap-[63px] mx-3 xl:mx-0">
            <div class="relative flex flex-col" x-data="{ open: false }">
                <!-- Button -->
                <button @click="open = !open"
                    class="flex items-center gap-3 text-white bg-[#830800] px-7 py-3 w-fit rounded-xl text-xl">
                    <span>Categories</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m8.71 11.71l2.59 2.59c.39.39 1.02.39 1.41 0l2.59-2.59c.63-.63.18-1.71-.71-1.71H9.41c-.89 0-1.33 1.08-.7 1.71"
                            stroke-width="2" stroke="currentColor" />
                    </svg>
                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.outside="open = false"
                    class="absolute z-50 w-56 overflow-hidden bg-white shadow-lg mt-[52px] rounded-xl">
                    <ul class="flex flex-col text-gray-700">
                        {{-- @foreach ($categories as $category)
                            <li>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100">{{ $category->name }}</a>
                            </li>
                        @endforeach --}}
                    </ul>
                </div>
            </div>

            @if ($chunkedBlogs->isNotEmpty())
                <div class="overflow-hidden gallery-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($chunkedBlogs as $chunk)
                            <div class="swiper-slide">
                                <div
                                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 justify-items-center">
                                    @foreach ($chunk as $image)
                                        <x-modal title="{{ $image->title }}"
                                            button="{{ $image->images->files->image_path }}" :images="$image->galleryImages">
                                        </x-modal>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination and Navigation -->
                    <div class="flex items-center justify-center w-full overflow-visible">
                        <div class="flex items-center justify-center w-full gap-4 mt-8">
                            <button
                                class="flex items-center gap-2 px-4 py-2 transition duration-300 prevBtn rounded-xl hover:scale-105">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"
                                        d="m10 16l-4-4m0 0l4-4m-4 4h12" />
                                </svg>
                                <div class="text-lg">Prev</div>
                            </button>

                            <!-- Swiper pagination container -->
                            <div class="flex gap-3 swiper-pagination"></div>

                            <button
                                class="flex items-center gap-2 px-4 py-2 transition duration-300 nextBtn rounded-xl hover:scale-105">
                                <div class="text-lg">Next</div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"
                                        d="m14 16l4-4m0 0l-4-4m4 4H6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center justify-center h-screen text-gray-500">
                    No images available in the gallery.
                </div>
            @endif

            <!-- Other content -->
            <div class="flex flex-col gap-10 mt-10">
                <div class="text-[#FBD55B] font-bold text-3xl xl:text-5xl mx-3 xl:mx-0">
                    More Ways to Help
                </div>
                <div>
                    <x-donate />
                </div>
            </div>
        </div>
    </div>


    <style>
        /* Force Swiper to NOT absolutely position bullets */
        .swiper-pagination {
            position: static !important;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.75rem;
            width: auto;
            flex-wrap: wrap;
        }

        .swiper-pagination-bullet {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 1.125rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #FBD55B;
            color: #222;
            opacity: 1 !important;
        }

        .swiper-pagination-bullet-active {
            background: #830800;
            color: #fff;
            transform: scale(1.05);
        }

        /* Prev/Next styling */
        .prevBtn {
            background: #FBD55B;
            color: #222;
        }

        .nextBtn {
            background: #830800;
            color: #fff;
        }
    </style>

    <!-- Include Swiper JS -->
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const galleryPageSwiper = new Swiper('.gallery-swiper', {
                slidesPerView: 1,
                spaceBetween: 10,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                    renderBullet: function(index, className) {
                        return '<div class="' + className + '">' + (index + 1) + '</div>';
                    },
                },
                navigation: {
                    nextEl: '.nextBtn',
                    prevEl: '.prevBtn',
                },
                breakpoints: {
                    640: {
                        slidesPerView: 1,
                    },
                    768: {
                        slidesPerView: 1,
                    },
                    1024: {
                        slidesPerView: 1,
                    },
                },
            });
        });
    </script>
@endsection
