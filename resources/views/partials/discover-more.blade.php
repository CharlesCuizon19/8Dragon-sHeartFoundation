@php
    $galleries = [
        (object) [
            'id' => 1,
            'img' => 'assets/campaign-gallery-img1.png',
            'title' => 'A Future to Learn',
            'description' => 'Help young scholars continue their education and unlock brighter',
            'type' => 'video',
        ],
        (object) [
            'id' => 2,
            'img' => 'assets/campaign-gallery-img2.png',
            'title' => 'Building Dreams Together',
            'description' => 'Your generosity helps provide scholarships that turn children’s',
            'type' => 'blog',
        ],
        (object) [
            'id' => 3,
            'img' => 'assets/campaign-gallery-img3.png',
            'title' => 'Steps Toward Tomorrow',
            'description' => 'Join us in paving the path for students to achieve their dreams through',
            'type' => 'video',
        ],
        (object) [
            'id' => 4,
            'img' => 'assets/campaign-gallery-img4.png',
            'title' => 'Bags of Hope',
            'description' => 'Every school supply you share lights the way for a child’s learning journey',
            'type' => 'blog',
        ],
        (object) [
            'id' => 5,
            'img' => 'assets/campaign-gallery-img5.png',
            'title' => 'Pages for Progress',
            'description' => 'From pencils to books, small acts of giving empower students to write their own',
            'type' => 'video',
        ],
        (object) [
            'id' => 6,
            'img' => 'assets/campaign-gallery-img6.png',
            'title' => 'Hands of Kindness',
            'description' => 'Your donation brings not just materials, but confidence and encouragement to',
            'type' => 'blog',
        ],
    ];
@endphp


<div class="mb-24">
    <div class="container relative h-full ml-auto overflow-hidden lg:h-auto">
        <div class="bg-[#222222] h-[42rem] lg:h-[25rem] xl:h-auto py-[14rem] rounded-bl-xl lg:ml-14 mt-5">
        </div>
        <div class="absolute inset-0 z-20 py-10">
            <div class="flex flex-col justify-between">
                <div class="grid grid-cols-1 gap-5 lg:flex lg:gap-0">
                    <div
                        class="flex flex-col gap-5 lg:ml-3 xl:ml-0 lg:gap-0 lg:min-w-[20rem] 2xl:min-w-[25rem] mx-3 lg:mx-0">
                        <div class="flex flex-col gap-3 lg:gap-5 xl:gap-8">
                            <div>
                                <p class="text-[#FBD55B] font-bold text-3xl lg:text-4xl xl:text-5xl">
                                    Discover More Causes
                                </p>
                            </div>
                            <div class="text-base text-white lg:text-base">
                                <p class="leading-relaxed">
                                    Select a campaign and take the next step in creating change.
                                </p>
                            </div>
                            <div class="flex gap-5 2xl:ml-2">
                                <div class="cursor-pointer swiper-button-prev-custom">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        class="p-2 text-white transition duration-300 rounded-full bg-[#830800] size-8 md:size-12 hover:scale-110">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" d="m14 7l-5 5l5 5" />
                                    </svg>
                                </div>
                                <div class="cursor-pointer swiper-button-next-custom">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        class="p-2 text-white transition duration-300 rounded-full bg-[#830800] size-8 md:size-12 hover:scale-110">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" d="m10 17l5-5m0 0l-5-5" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('campaign-gallery.show') }}"
                            class="bg-[#830800] flex items-center px-7 py-2 text-white gap-2 rounded-2xl w-fit lg:ml-6 lg:mt-24 hover:scale-105 transition duration-300">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M12 9a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3m0 8a5 5 0 0 1-5-5a5 5 0 0 1 5-5a5 5 0 0 1 5 5a5 5 0 0 1-5 5m0-12.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5"
                                        stroke-width="1" stroke="currentColor" />
                                </svg>
                            </div>
                            <div class="text-lg font-semibold">
                                See More
                            </div>
                        </a>
                    </div>
                    <div class="w-full ml-5">
                        <!-- Swiper Container -->
                        <div class="lg:ml-[7rem]">
                            <div class="swiper mySwiper">
                                <div class="lg:ml-24 swiper-wrapper">
                                    @foreach ($galleries as $item)
                                        <div class="swiper-slide">
                                            <div class="flex flex-col overflow-hidden cursor-pointer rounded-xl group">
                                                <div class="w-full overflow-hidden h-[14rem]">
                                                    <!-- Set explicit width and height -->
                                                    <img src="{{ asset($item->img) }}" alt=""
                                                        class="object-cover w-full h-full transition duration-300 group-hover:scale-105">
                                                </div>
                                                <div class="flex flex-col h-auto gap-3 bg-white lg:p-3 xl:p-5">
                                                    <div class="text-xl font-bold">
                                                        {{ $item->title }}
                                                    </div>
                                                    <div
                                                        class="overflow-hidden text-base font-medium max-h-20 line-clamp-2">
                                                        {{ $item->description }}
                                                    </div>
                                                    <button
                                                        onclick="window.location.href='{{ route('campaign.show', ['id' => $item->id]) }}'"
                                                        class="py-2 px-6 text-lg w-fit rounded-xl text-white bg-[#830800] hover:scale-105 transition duration-300">
                                                        {{ $item->type === 'video' ? 'Watch Now' : 'Read More' }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div
            class="bg-[#181818] py-[170px] absolute lg:px-[13rem] xl:px-[16rem] rounded-br-3xl top-0 z-10 hidden lg:flex ">
        </div>
        <div
            class="bg-[#222222] py-[4rem] absolute px-[12rem] rounded-tl-[3rem] rounded-bl-xl bottom-0 z-10 hidden lg:flex">
        </div>
        <div
            class="bg-[#222222] py-[5rem] w-full absolute px-[12rem] rounded-tl-3xl lg:left-[26rem] xl:left-[32rem] top-0 z-10 hidden lg:flex">
        </div>
    </div>
</div>

<!-- Include Swiper JS -->
<script src="https://unpkg.com/swiper@11/swiper-bundle.min.js"></script>
<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper('.mySwiper', {
        loop: true,
        slidesPerView: 3, // Show 3 slides at a time
        navigation: {
            nextEl: '.swiper-button-next-custom',
            prevEl: '.swiper-button-prev-custom',
        },
        breakpoints: {
            // Responsive breakpoints
            320: {
                slidesPerView: 1,
                spaceBetween: 10,
            },
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 25,
            },
            1440: {
                slidesPerView: 4,
                spaceBetween: 25,
            },
        },
    });
</script>
