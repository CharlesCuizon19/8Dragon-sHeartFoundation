@extends('layouts.app')

@section('title', 'News')

@php
    // $blogs = [
    //     (object) [
    //         'id' => 1,
    //         'img' => 'assets/news&updates-img1.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Back-to-School Assistance Program Launched',
    //         'context' =>
    //             'Guided by compassion and the spirit of unity, our foundation strives to empower individuals and families, creating pathways toward a brighter and more sustainable future for all.',
    //     ],
    //     (object) [
    //         'id' => 2,
    //         'img' => 'assets/news&updates-img2.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Elementary School Supplies Drive for Young Learners',
    //         'context' =>
    //             '8 Dragon’s Heart Foundation recently distributed backpacks, notebooks, and basic school materials to over 400 elementary pupils.',
    //     ],
    //     (object) [
    //         'id' => 3,
    //         'img' => 'assets/news&updates-img3.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Supplies Drive: Equipping Kids for Success',
    //         'context' =>
    //             '8 Dragon’s Heart Foundation recently distributed backpacks, notebooks, and basic school materials to over 400 elementary pupils.',
    //     ],
    //     (object) [
    //         'id' => 4,
    //         'img' => 'assets/news&updates-img3.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Supplies Drive: Equipping Kids for Success',
    //         'context' =>
    //             '8 Dragon’s Heart Foundation recently distributed backpacks, notebooks, and basic school materials to over 400 elementary pupils.',
    //     ],
    //     (object) [
    //         'id' => 5,
    //         'img' => 'assets/news&updates-img3.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Supplies Drive: Equipping Kids for Success',
    //         'context' =>
    //             '8 Dragon’s Heart Foundation recently distributed backpacks, notebooks, and basic school materials to over 400 elementary pupils.',
    //     ],
    //     (object) [
    //         'id' => 6,
    //         'img' => 'assets/news&updates-img3.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Supplies Drive: Equipping Kids for Success',
    //         'context' =>
    //             '8 Dragon’s Heart Foundation recently distributed backpacks, notebooks, and basic school materials to over 400 elementary pupils.',
    //     ],
    //     (object) [
    //         'id' => 7,
    //         'img' => 'assets/news&updates-img3.png',
    //         'date' => 'July 12, 2025',
    //         'title' => 'Supplies Drive: Equipping Kids for Success',
    //         'context' =>
    //             '8 Dragon’s Heart Foundation recently distributed backpacks, notebooks, and basic school materials to over 400 elementary pupils.',
    //     ],
    // ];

    $chunkedBlogs = collect($blogs)->chunk(4); // Group blogs into sets of 4
@endphp

@section('content')
    <x-banner2 page='News' breadcrumbs="Home > News" />

    <div class="container mx-auto mt-20 mb-40">
        <div class="grid grid-cols-1 gap-10 xl:grid-cols-6">
            <div class="bg-[#222222] p-8 flex xl:hidden gap-5 w-full h-fit items-center rounded-2xl">
                <div class="w-full">
                    <input type="text" class="w-full px-10 py-3 text-black rounded-full bg-white/90"
                        placeholder="Enter keyword">
                </div>
                <button type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        class="rounded-full bg-[#FBD55B] size-10 p-1">
                        <path fill="currentColor"
                            d="m19.485 20.154l-6.262-6.262q-.75.639-1.725.989t-1.96.35q-2.402 0-4.066-1.663T3.808 9.503T5.47 5.436t4.064-1.667t4.068 1.664T15.268 9.5q0 1.042-.369 2.017t-.97 1.668l6.262 6.261zM9.539 14.23q1.99 0 3.36-1.37t1.37-3.361t-1.37-3.36t-3.36-1.37t-3.361 1.37t-1.37 3.36t1.37 3.36t3.36 1.37"
                            stroke-width="0.8" stroke="currentColor" />
                    </svg>
                </button>
            </div>
            @if ($chunkedBlogs->isNotEmpty())
                <div class="xl:col-span-4">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            @foreach ($chunkedBlogs as $chunk)
                                <div class="swiper-slide">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-2 justify-items-center">
                                        @foreach ($chunk as $blog)
                                            <button
                                                onclick="window.location.href='{{ route('news.details', ['id' => $blog->id]) }}'"
                                                class="text-start flex flex-col w-full h-full max-w-[500px] cursor-pointer group">
                                                <div class="overflow-hidden rounded-t-2xl">
                                                    <img src="{{ asset($blog->images->files->image_path) }}"
                                                        alt="{{ $blog->title }}"
                                                        class="object-cover w-full transition duration-300 group-hover:scale-105">
                                                </div>
                                                <div class="bg-[#222222] flex flex-col flex-grow rounded-b-2xl">
                                                    <div class="flex flex-col h-full divide-y divide-gray-700 p-7">
                                                        <div class="flex items-center gap-3 pb-3">
                                                            <img src="{{ asset('assets/calendar.png') }}" alt="Calendar"
                                                                class="size-6">
                                                            <div class="text-lg underline text-[#FBD55B] kalam-regular">
                                                                {{ \Carbon\Carbon::parse($blog->blog_date)->format('F j, Y') }}
                                                            </div>
                                                        </div>
                                                        <div class="flex flex-col flex-grow pt-3 space-y-5 text-white">
                                                            <div class="text-2xl font-semibold">
                                                                {{ $blog->title }}
                                                            </div>
                                                            <div
                                                                class="flex-grow text-base text-wrap opacity-70 line-clamp-2">
                                                                {!! $blog->context !!}
                                                            </div>
                                                            <div>
                                                                <a href="{{ route('news.show', $blog->id) }}"
                                                                    class="font-semibold leading-snug underline hover:text-[#FBD55B] transition duration-300">
                                                                    Read More
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- Pagination and Navigation -->
                        <div class="flex items-center justify-center w-full overflow-visible">
                            <!-- Pagination and Navigation -->
                            <div class="flex items-center justify-center w-full gap-4 mt-8">
                                <button
                                    class="flex items-center gap-2 px-4 py-2 transition duration-300 prevBtn rounded-xl hover:scale-105">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24">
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
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" class="">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"
                                            d="m14 16l4-4m0 0l-4-4m4 4H6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center justify-center h-screen text-gray-500 xl:col-span-4">
                    No news available...
                </div>
            @endif

            <div class="space-y-10 xl:col-span-2 lg:grid lg:grid-cols-2 xl:grid-cols-1 lg:gap-5 xl:gap-0">
                <div class="bg-[#222222] p-8 hidden xl:flex gap-5 w-full h-fit items-center rounded-2xl">
                    <div class="w-full">
                        <input type="text" class="w-full px-10 py-3 text-black rounded-full bg-white/90"
                            placeholder="Enter keyword">
                    </div>
                    <button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="rounded-full bg-[#FBD55B] size-10 p-1">
                            <path fill="currentColor"
                                d="m19.485 20.154l-6.262-6.262q-.75.639-1.725.989t-1.96.35q-2.402 0-4.066-1.663T3.808 9.503T5.47 5.436t4.064-1.667t4.068 1.664T15.268 9.5q0 1.042-.369 2.017t-.97 1.668l6.262 6.261zM9.539 14.23q1.99 0 3.36-1.37t1.37-3.361t-1.37-3.36t-3.36-1.37t-3.361 1.37t-1.37 3.36t1.37 3.36t3.36 1.37"
                                stroke-width="0.8" stroke="currentColor" />
                        </svg>
                    </button>
                </div>
                <div class="flex flex-col max-h-[525px] overflow-y-auto rounded-2xl">
                    <div class="text-2xl font-medium text-[#FBD55B] p-8 bg-[#222222]">
                        Recent Post(s)
                    </div>
                    @if ($blogs)
                        <div class="flex flex-col gap-5 px-8 pb-8 bg-[#222222]">
                            <div class="h-[1px] bg-[#FBD55B]"></div>
                            @foreach ($blogs as $blog)
                                <button onclick="window.location.href='{{ route('news.details', ['id' => $blog->id]) }}'"
                                    class="flex items-center gap-3 py-3 text-start hover:bg-[#830800]/50 p-3 rounded-xl">
                                    <div class="overflow-hidden rounded-xl">
                                        <img src="{{ asset($blog->images->files->image_path) }}" alt="{{ $blog->title }}"
                                            class="object-cover w-32 h-24">
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="flex items-center gap-3 pb-3">
                                            <img src="{{ asset('assets/calendar.png') }}" alt="Calendar" class="size-4">
                                            <div class="text-sm underline text-[#FBD55B] kalam-regular">
                                                {{ \Carbon\Carbon::parse($blog->date)->format('F j, Y') }}
                                            </div>
                                        </div>
                                        <div class="text-lg font-medium text-white line-clamp-2">
                                            {{ $blog->title }}
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col gap-5 px-8 pb-8 bg-[#222222] text-gray-500">
                            No recent post(s) available...
                        </div>
                    @endif
                </div>
                <div class="flex flex-col gap-5 p-8 bg-[#222222] rounded-2xl">
                    <div class="text-2xl font-medium text-[#FBD55B]">
                        Let's Make a Future
                    </div>
                    <div>
                        <img src="{{ asset('assets/make-future.png') }}" alt="Make a Future" class="rounded-2xl">
                    </div>
                    <div class="text-lg text-white">
                        <p class="leading-snug">
                            At 8 Dragon’s Heart Foundation, our mission is rooted in compassion and action—to help.
                        </p>
                    </div>
                    <a href="{{ route('donation.show') }}"
                        class="px-10 py-2 rounded-full bg-[#FBD55B] w-fit text-xl font-medium hover:scale-105 transition duration-300 text-center">
                        Donate Now
                    </a>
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



    <script>
        const swiper = new Swiper('.swiper', {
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
        });
    </script>
@endsection
