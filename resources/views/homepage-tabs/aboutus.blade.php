<div class="container pb-20 mx-auto">
    <div class="grid grid-cols-1 gap-20 lg:grid-cols-2">
        <div data-aos="fade-right" data-aos-offset="300" data-aos-easing="ease-in-sine" data-aos-duration="1000">
            <img src="{{ asset('assets/aboutus-img.png') }}" alt="">
        </div>
        <div class="flex flex-col justify-center gap-5" data-aos="fade-left" data-aos-offset="500"
            data-aos-duration="1000">
            <div class="flex items-center gap-2">
                <img src="{{ asset('assets/logo-yellow.png') }}" alt="">
                <div class="text-2xl italic underline text-[#FBD55B] kalam-regular">
                    About us
                </div>
            </div>
            <div class="text-white xl:text-5xl xl:w-[90%]">
                <span class="font-semibold leading-snug">
                    Touching Lives Through Kindness and Compassion
                </span>
            </div>
            <div class="xl:w-[90%]">
                <span class="leading-snug text-white xl:text-lg">
                    Guided by compassion and the spirit of unity, our foundation strives to empower individuals
                    and families, creating pathways toward a brighter and more sustainable future for all.
                </span>
            </div>
            <div class="xl:w-4/5">
                <div class="flex items-center gap-5">
                    <img src="{{ asset('assets/aboutus-icon.png') }}" alt="">
                    <span class="text-white">
                        <span class="font-semibold">
                            Clear and inspiring headline:
                        </span>
                        “Touching Lives Through Kindness and Compassion”
                    </span>
                </div>
            </div>
            <div class="xl:w-4/5">
                <div class="flex items-center gap-5">
                    <img src="{{ asset('assets/aboutus-icon.png') }}" alt="">
                    <span class="text-white">
                        <span class="font-semibold">
                            Message reflects core values:
                        </span>
                        “Compassion, unity, empowerment, sustainability Tone is warm, trustworthy, and
                        donor-friendly”
                    </span>
                </div>
            </div>
            <div class="xl:w-4/5">
                <div class="flex items-center gap-5">
                    <img src="{{ asset('assets/aboutus-icon.png') }}" alt="">
                    <span class="text-white">
                        <span class="font-semibold">
                            Tone is warm, trustworthy, and donor-friendly
                        </span>
                </div>
            </div>
            <div class="mt-3">
                <button onclick="window.location.href='{{ route('about-us') }}'"
                    class="px-10 py-5 font-semibold transition duration-300 rounded-full bg-[#FBD55B] hover:scale-105">
                    See More
                </button>
            </div>
        </div>
    </div>
</div>
