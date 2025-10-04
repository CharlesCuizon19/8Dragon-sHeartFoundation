@extends('layouts.app')

@section('title', 'Campaign Gallery')

@php
    $chunkedBlogs = collect($campaigns)->chunk(6); // Group images into sets of 6 (initial load)
@endphp

@section('content')
    <x-banner2 page='Campaign Gallery' breadcrumbs="Home > Get Involve > Campaign Gallery" />

    <div class="container relative pt-20 pb-32 mx-auto">
        <div class="flex flex-col gap-20">
            <div class="grid grid-cols-1 gap-3 mx-3 xl:grid-cols-2 xl:mx-0">
                <div>
                    <p class="text-[#FBD55B] font-bold text-3xl xl:text-5xl">
                        Echoes of Hope Stories That Inspire Change
                    </p>
                </div>
                <div>
                    <p class="text-lg leading-snug text-white xl:text-xl">
                        Explore the stories behind our campaigns and see how your support creates real change. From
                        scholarships
                        to school supplies, every initiative brings hope and opportunity to communities in need.
                    </p>
                </div>
            </div>
            <div class="rounded-xl p-3 xl:p-10 bg-[#222222] grid grid-cols-1 gap-10 lg:mx-3 xl:mx-0">
                <div class="flex justify-between">
                    <div class="grid grid-cols-2 gap-2 xl:gap-5 lg:grid-cols-4">
                        <button
                            class="px-2 xl:px-8 py-1 bg-[#FBD55B] rounded-lg text-lg xl:text-xl font-medium">All</button>
                        <button
                            class="px-2 xl:px-8 py-1 bg-[#FBD55B] rounded-lg text-lg xl:text-xl font-medium">Education</button>
                        <button
                            class="px-2 xl:px-8 py-1 bg-[#FBD55B] rounded-lg text-lg xl:text-xl font-medium">Supplies</button>
                        <button
                            class="px-2 xl:px-8 py-1 bg-[#FBD55B] rounded-lg text-lg xl:text-xl font-medium">Events</button>
                    </div>
                    <div class="relative">
                        <select id="sortSelect"
                            class="px-5 py-1 text-lg font-medium bg-white rounded-lg cursor-pointer xl:text-xl lg:px-8">
                            <option value="6" selected>Sort by 6</option>
                            <option value="9">Sort by 9</option>
                            <option value="12">Sort by 12</option>
                        </select>
                    </div>
                </div>
                @if ($chunkedBlogs->isNotEmpty())
                    <div class="overflow-hidden gallery-swiper">
                        <div class="swiper-wrapper">
                            @foreach ($chunkedBlogs as $chunk)
                                <div class="swiper-slide">
                                    <div
                                        class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 justify-items-center">
                                        @foreach ($chunk as $item)
                                            <div class="flex flex-col overflow-hidden cursor-pointer rounded-xl group">
                                                <div class="overflow-hidden">
                                                    <img src="{{ asset($item->campaigns->images->files->image_path) }}"
                                                        alt=""
                                                        class="object-cover w-full h-64 transition duration-300 group-hover:scale-105">
                                                </div>
                                                <div class="flex flex-col gap-3 p-5 bg-white">
                                                    <div class="text-lg font-bold xl:text-2xl">
                                                        {{ $item->campaigns->title }}
                                                    </div>
                                                    <div class="text-sm font-medium xl:text-lg line-clamp-2">
                                                        {{ $item->campaigns->description }}
                                                    </div>
                                                    <button
                                                        onclick="window.location.href='{{ route('campaign.show', ['id' => $item->id]) }}'"
                                                        class="py-2 px-4 lg:px-6 text-lg xl:text-xl w-fit rounded-xl text-white bg-[#830800] hover:scale-105 transition duration-300">
                                                        {{ $item->type === 'vlog' ? 'Watch Now' : 'Read More' }}
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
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
                @else
                    <div class="flex items-center justify-center h-screen text-gray-500">
                        No images available in the campaign gallery.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="container mx-auto">
        <div class="flex flex-col gap-10 mx-3 xl:mx-0">
            <div class="text-[#FBD55B] font-bold text-3xl xl:text-5xl mx-3 xl:mx-0">
                More Ways to Help
            </div>
            <div>
                <x-donate />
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
            z-index: 10;
        }

        .nextBtn {
            background: #830800;
            color: #fff;
            z-index: 10;
        }
    </style>

    <!-- Include Swiper JS -->
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const assetPath = '{{ asset('') }}';
            const getCampaignUrl = (id) => '{{ route('campaign.show', ['id' => 0]) }}'.replace('0', id);
            const campaigns = @json($campaigns);

            // Chunk array into groups of specified size
            function chunkArray(array, size) {
                const chunks = [];
                for (let i = 0; i < array.length; i += size) {
                    chunks.push(array.slice(i, i + size));
                }
                return chunks;
            }

            // Generate HTML for a single gallery item
            function generateItemHtml(item) {
                const buttonText = item.type === 'video' ? 'Watch Now' : 'Read More';
                const campaignUrl = getCampaignUrl(item.id);
                return `
                    <div class="flex flex-col overflow-hidden cursor-pointer rounded-xl group">
                        <div class="overflow-hidden">
                            <img src="${assetPath}${item.campaigns.images.files.image_path}" alt="" class="object-cover w-full h-64 transition duration-300 group-hover:scale-105">
                        </div>
                        <div class="flex flex-col gap-3 p-5 bg-white">
                            <div class="text-lg font-bold xl:text-2xl">
                                ${item.campaigns.title}
                            </div>
                            <div class="text-sm font-medium xl:text-lg line-clamp-2">
                                ${item.campaigns.description}
                            </div>
                            <button onclick="window.location.href='${campaignUrl}'" class="py-2 px-4 lg:px-6 text-lg xl:text-xl w-fit rounded-xl text-white bg-[#830800] hover:scale-105 transition duration-300">
                                ${buttonText}
                            </button>
                        </div>
                    </div>
                `;
            }

            // Initialize Swiper
            const galleryPageSwiper = new Swiper('.gallery-swiper', {
                slidesPerView: 1,
                spaceBetween: 10,
                autoHeight: true, // Adjust height dynamically for varying slide content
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

            // Handle dropdown change
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.addEventListener('change', function() {
                    const n = parseInt(this.value);
                    galleryPageSwiper.removeAllSlides();

                    const chunks = chunkArray(campaigns, n);
                    chunks.forEach(function(chunk) {
                        let gridHtml = '';
                        chunk.forEach(function(item) {
                            gridHtml += generateItemHtml(item);
                        });
                        const slideHtml = `
                            <div class="swiper-slide">
                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 justify-items-center">
                                    ${gridHtml}
                                </div>
                            </div>
                        `;
                        galleryPageSwiper.appendSlide(slideHtml);
                    });

                    galleryPageSwiper.slideTo(0);
                    galleryPageSwiper.update();
                });
            }
        });
    </script>

@endsection
