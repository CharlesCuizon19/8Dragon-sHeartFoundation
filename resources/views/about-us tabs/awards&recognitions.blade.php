<div class="grid grid-cols-1 gap-5 mx-3">
    <div class="container mx-auto">
        <div class="text-3xl lg:text-5xl text-[#FBD55B] font-semibold">
            Awards and Recognitions
        </div>
    </div>
    <div class="">
        <div class="relative grid items-center grid-cols-1 overflow-hidden xl:grid-cols-2">
            <!-- Swiper -->
            <div class="absolute -right-[23rem] xl:-right-[12rem] bottom-0 z-[-1]">
                <img src="{{ asset('assets/bubble.png') }}" alt="" class="">
            </div>
            <div class="absolute top-0 right-[20rem] z-[-1]">
                <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-32 ">
            </div>
            <div class="absolute top-0 right-[29rem] z-[-1]">
                <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-16 ">
            </div>
            <div class="relative">
                <div>
                    <img src="{{ asset('assets/recognitions-bg.png') }}" alt="">
                </div>
                <div class="absolute inset-0">
                    <div class="flex items-center h-full swiper myAwardsSwiper w-[95%]">
                        <div class="swiper-wrapper">
                            @foreach ($awards as $award)
                                <div class="flex items-center justify-center transition-all duration-300 swiper-slide"
                                    data-title="{{ $award->title }}" data-subtitle="{{ $award->subtitle }}"
                                    data-description="{{ $award->description }}">
                                    <img src="{{ asset($award->img) }}" alt="Award"
                                        class="object-contain transition-all duration-300 ease-in-out">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Award Info -->
            <div class="flex flex-col gap-10 mt-5 xl:ml-16 xl:mt-0">
                <div id="awardTitle"
                    class="fade-text show text-[#FBD55B] text-3xl xl:text-4xl font-semibold kalam-regular">
                    {{ $awards[0]->title }}
                </div>
                <div id="awardSubtitle" class="text-4xl font-bold text-white xl:text-5xl fade-text show">
                    {{ $awards[0]->subtitle }}
                </div>
                <div id="awardDescription" class="text-lg xl:text-xl text-white fade-text show w-auto xl:w-[90%]">
                    <p class="leading-loose w-auto xl:w-[70%]">
                        {{ $awards[0]->description }}
                    </p>
                </div>

                <div class="flex gap-5">
                    <button
                        class="prevBtn flex gap-2 items-center bg-[#FBD55B] rounded-xl xl:py-2 py-1 px:3 px-4 hover:scale-105 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-miterlimit="10" stroke-width="2" d="m10 16l-4-4m0 0l4-4m-4 4h12" />
                        </svg>
                        <div class="text-lg xl:text-2xl">Prev</div>
                    </button>
                    <button
                        class="nextBtn flex gap-2 items-center bg-[#830800] rounded-xl xl:py-2 py-1 px:3 px-4 hover:scale-105 transition duration-300">
                        <div class="text-lg text-white xl:text-2xl">Next</div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                            class="text-white">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-miterlimit="10" stroke-width="2" d="m14 16l4-4m0 0l-4-4m4 4H6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fade-text {
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
    }

    .fade-text.show {
        opacity: 1;
    }

    .swiper-slide img {
        height: 300px;
        width: auto;
    }

    /* Ensure slides are aligned to the left, active slide on the right */
    /* .swiper-wrapper {
        display: flex;
        align-items: center;
    } */

    /* .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: center;
    } */

    .swiper-slide-active img {
        transform: scale(1.25);
        opacity: 1;
    }

    .swiper-slide:not(.swiper-slide-active) img {
        transform: scale(0.50);
        opacity: 0.5;
    }
</style>

<script>
    const swiper = new Swiper(".myAwardsSwiper", {
        slidesPerView: 3,
        centeredSlides: true,
        loop: true,
        spaceBetween: 30,
        initialSlide: 0,
        navigation: {
            nextEl: ".nextBtn",
            prevEl: ".prevBtn",
        },
        on: {
            slideChangeTransitionEnd: function() {
                const activeIndex = this.activeIndex;
                const activeSlide = this.slides[activeIndex];
                document.querySelectorAll(".swiper-slide").forEach((slide) => {
                    const img = slide.querySelector("img");
                    if (slide === activeSlide) {
                        img.classList.add("scale-125", "opacity-100");
                        img.classList.remove("scale-75", "opacity-50");

                        const titleEl = document.getElementById("awardTitle");
                        const subtitleEl = document.getElementById("awardSubtitle");
                        const descEl = document.getElementById("awardDescription");

                        [titleEl, subtitleEl, descEl].forEach(el => el.classList.remove("show"));

                        setTimeout(() => {
                            titleEl.innerText = slide.getAttribute("data-title");
                            subtitleEl.innerText = slide.getAttribute("data-subtitle");
                            descEl.innerText = slide.getAttribute("data-description");

                            [titleEl, subtitleEl, descEl].forEach(el => el.classList.add(
                                "show"));
                        }, 300);
                    } else {
                        img.classList.remove("scale-125", "opacity-100");
                        img.classList.add("scale-75", "opacity-50");
                    }
                });
            }
        }
    });

    swiper.on("init", () => {
        swiper.emit("slideChangeTransitionEnd");
    });
    swiper.init();
</script>
