@props([
    'title' => 'Modal Title',
    'button' => '',
    'images' => [],
])

<div x-data="{ open: false }" x-cloak x-effect="document.body.classList.toggle('overflow-hidden', open)">
    <!-- Trigger Button -->
    <button @click="open = true" class="w-[23rem] overflow-hidden rounded-xl">
        <img src="{{ asset($button) }}" alt=""
            class="w-full h-[200px] lg:px-5 xl:px-0 xl:h-[300px] object-cover hover:scale-105 transition duration-300">
    </button>

    <!-- Modal Background -->
    <template x-teleport="body">
        <div x-show="open"
            class="fixed inset-0 z-50 flex items-center justify-center w-screen h-screen overflow-hidden bg-black bg-opacity-70">
            <div @click.away="open = false"
                class="relative flex flex-col w-auto h-auto p-4 overflow-auto shadow-2xl sm:p-6 md:p-10 rounded-3xl lg:flex-row">

                <div class="max-w-5xl mx-auto bg-[#1a1a1a] p-4 rounded-xl">
                    <!-- Main Swiper -->
                    <div class="relative swiper mainSwiper">
                        <div class="swiper-wrapper">
                            @foreach ($images as $img)
                                {{-- @dd($img) --}}
                                <div class="swiper-slide">
                                    <div class="swiper-zoom-container">
                                        <img src="{{ asset($img->images->files->image_path) }}"
                                            class="object-contain w-full 
                                                   h-[250px] sm:h-[350px] md:h-[450px] lg:h-[500px] 
                                                   rounded-lg" />
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Title -->
                        <h2
                            class="absolute z-30 px-3 py-1 text-lg font-semibold text-yellow-400 -translate-x-1/2 rounded -top-10 sm:text-xl sm:top-4 left-1/2">
                            {{ $title }}
                        </h2>

                        <div class="absolute top-0 z-20 w-full py-6 bg-gradient-to-b from-[#1a1a1a] to-transparent">
                        </div>

                        <!-- Navigation -->
                        <div
                            class="absolute z-40 flex items-center justify-between w-full h-full gap-3 px-3 top-8 sm:top-12 md:top-0">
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

                        <!-- Fullscreen Button -->
                        <button
                            class="absolute z-50 p-2 text-white transition rounded-full top-2 right-2 bg-black/60 hover:scale-110"
                            id="fullscreenBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6">
                                <path fill="currentColor"
                                    d="M4 4h6V2H2v8h2V4zm10-2v2h6v6h2V2h-8zM4 14H2v8h8v-2H4v-6zm18 0h-2v6h-6v2h8v-8z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Thumbnail Swiper -->
                    <div class="mt-4 swiper thumbSwiper">
                        <div class="swiper-wrapper">
                            @foreach ($images as $img)
                                <div class="cursor-pointer swiper-slide">
                                    <img src="{{ asset($img->images->files->image_path) }}"
                                        class="object-cover w-full 
                                               h-[70px] sm:h-[90px] md:h-[100px] 
                                               border-2 border-transparent rounded-lg" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".mainSwiper").forEach((mainEl) => {
            let parent = mainEl.closest(".max-w-5xl");
            let thumbEl = parent.querySelector(".thumbSwiper");

            let thumbSwiper = new Swiper(thumbEl, {
                spaceBetween: 10,
                slidesPerView: 5,
                freeMode: true,
                watchSlidesProgress: true,
            });

            let mainSwiper = new Swiper(mainEl, {
                spaceBetween: 10,
                zoom: true, // enable zoom
                navigation: {
                    nextEl: mainEl.querySelector(".swiper-button-next-custom"),
                    prevEl: mainEl.querySelector(".swiper-button-prev-custom"),
                },
                thumbs: {
                    swiper: thumbSwiper,
                },
            });

            // Fullscreen toggle
            const fullscreenBtn = mainEl.querySelector("#fullscreenBtn");
            fullscreenBtn?.addEventListener("click", () => {
                if (!document.fullscreenElement) {
                    mainEl.requestFullscreen().catch(err => {
                        console.warn(
                            `Error attempting to enable fullscreen: ${err.message}`);
                    });
                } else {
                    document.exitFullscreen();
                }
            });
        });
    });
</script>

<style>
    /* Highlight active thumbnail */
    .thumbSwiper .swiper-slide-thumb-active img {
        border-color: #facc15;
    }
</style>
