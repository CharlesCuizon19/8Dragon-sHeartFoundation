@props(['bannerData'])

@php
    $images = [
        (object) [
            'img' => 'assets/banner-img.png',
        ],
        (object) [
            'img' => 'assets/news&updates-img1.png',
        ],
        (object) [
            'img' => 'assets/news&updates-img2.png',
        ],
        (object) [
            'img' => 'assets/news&updates-img3.png',
        ],
    ];
@endphp

<div class="w-full h-auto bg-transparent mt-[115px] mb-14 lg:mt-0">
    <div class="relative">
        <!-- ✅ Swiper Container -->
        <div class="relative z-10 w-full h-auto swiper mySwiper">
            <div class="swiper-wrapper">
                @foreach ($bannerData as $banner)
                    <div class="relative swiper-slide">
                        <!-- Background Image -->
                        <img src="{{ asset($banner->images->files->image_path) }}" alt="Banner Image"
                            class="z-10 object-cover w-auto h-auto" />

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 z-20 bg-no-repeat bg-cover"
                            style="background-image: url({{ asset('assets/banner-gradient.png') }});"></div>

                        <!-- Overlay Title (now inside the slide) -->
                        <div
                            class="container absolute inset-0 z-30 flex items-center justify-start mx-auto lg:mt-28 xl:mt-14 xl:ml-20 2xl:mt-0">
                            <div class="flex flex-col justify-center h-screen gap-2 2xl:gap-7">
                                <div class="2xl:w-1/2 text-lg md:text-4xl text-white xl:text-[5rem]">
                                    <span class="font-bold leading-tight lg:mx-3 xl:mx-0" data-aos="zoom-in"
                                        data-aos-duration="1000">
                                        {{ $banner->title }}
                                    </span>
                                </div>
                                <div class="leading-tight text-white text-sm lg:text-xl lg:w-[70%] lg:mx-3 xl:w-2/5 xl:text-lg"
                                    data-aos="zoom-in" data-aos-duration="1000">
                                    {!! $banner->context !!}
                                </div>
                                <div data-aos="zoom-in" data-aos-duration="1000">
                                    <button
                                        class="px-4 py-2 text-base font-semibold transition duration-300 bg-white rounded-full lg:mx-3 md:text-xl md:px-8 md:py-4 hover:scale-105">
                                        Get Ready
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ✅ Custom Next / Prev Buttons -->
        <div class="absolute z-40 flex flex-col items-center justify-center h-full gap-3 top-12 md:top-0 right-10">
            <div class="cursor-pointer swiper-button-next-custom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="p-2 text-white transition duration-300 rounded-full bg-[#830800] size-8 md:size-12 hover:scale-110">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m10 17l5-5m0 0l-5-5" />
                </svg>
            </div>
            <div class="cursor-pointer swiper-button-prev-custom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="p-2 text-white transition duration-300 rounded-full bg-[#830800] size-8 md:size-12 hover:scale-110">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="m14 7l-5 5l5 5" />
                </svg>
            </div>
        </div>

        <!-- ✅ Custom Vertical Pagination -->
        <div class="absolute top-0 z-40 flex-col items-center justify-center hidden h-screen gap-3 xl:flex left-10">
            <div class="custom-pagination">
                @for ($i = 0; $i < count($images); $i++)
                    <div class="custom-dot" data-index="{{ $i }}"></div>
                @endfor
            </div>
        </div>

        <!-- Scratch overlay -->
        <div>
            <img src="{{ asset('assets/scratch-bg2.png') }}" alt=""
                class="absolute -bottom-10 py-[1rem] z-40 w-full">
        </div>
    </div>
</div>


<style>
    .custom-dot {
        margin-top: 10px;
        width: 8px;
        height: 30px;
        background-color: #9f9f9f;
        border-radius: 10%;
        cursor: pointer;
        transition: all 300ms ease-in-out;
    }

    .custom-dot.active {
        height: 100px;
        background-color: #fff;
    }
</style>
