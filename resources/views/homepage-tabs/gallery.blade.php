<div class="flex flex-col h-auto gap-5 pt-20 lg:pb-12 xl:pb-28">
    <div class="flex items-center gap-2 md:mx-20">
        <img src="{{ asset('assets/logo-yellow.png') }}" alt="">
        <div class="text-2xl italic underline text-[#FBD55B] kalam-regular">
            Gallery
        </div>
    </div>
    <div class="lg:space-x-10 xl:space-y-20">
        <!-- Swiper Container -->
        <div class="swiper-container-gallery ">
            <div x-data="image1Swiper()" x-init="init()" class="swiper insurance-swiper" data-aos="fade-left"
                data-aos-duration="1000">
                <div class="swiper-wrapper">
                    @foreach ($gallery as $image)
                        <div
                            class="flex items-center w-full h-[28rem]  justify-center swiper-slide rounded-2xl overflow-hidden">
                            <img src="{{ asset($image->images->files->image_path) }}" alt=""
                                class="object-cover w-full h-full" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Swiper Container -->
        <div class="swiper-container-gallery">
            <div x-data="image2Swiper()" x-init="init()" class="swiper insurance-swiper" data-aos="fade-right"
                data-aos-duration="1000">
                <div class="swiper-wrapper">
                    @foreach ($gallery as $image)
                        <div class="flex items-center justify-center swiper-slide">
                            <img src="{{ asset($image->images->files->image_path) }}" alt=""
                                class="w-full h-12" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
