<div class="relative overflow-hidden">
    <div class="absolute top-32 -left-72 z-[-1]">
        <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-[90%]">
    </div>
    <div class="absolute top-0 -right-[24rem] z-[-1]">
        <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-[20%]">
    </div>
    <div class="container py-20 mx-auto">
        <div class="grid items-center grid-cols-1 gap-20 lg:grid-cols-2">
            <div class="flex flex-col gap-10 text-[#FBD55B]">
                <div class="text-[#FBD55B] text-3xl lg:text-5xl font-bold mx-3">
                    Who We Are
                </div>
                <div class="flex flex-col gap-8 mx-3 text-lg text-justify text-white lg:text-lg xl:text-xl">
                    <div>
                        The 8 Dragon’s Heart Foundation is a non-profit organization dedicated to supporting children’s
                        education by
                        providing schools, teachers, and students with the resources they need to thrive.
                    </div>
                    <div>
                        We believe that learning should never be limited by poverty, and every child deserves the chance
                        to
                        reach
                        their full potential.
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-8 2xl:grid-cols-4 lg:gap-8 xl:gap-0">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <div class="text-4xl kalam-regular">
                            30+
                        </div>
                        <div class="font-semibold text-white">
                            School Supported
                        </div>
                        <div>
                            <img src="{{ asset('assets/home-img.png') }}" alt="" class="size-14">
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center gap-2">
                        <div class="text-4xl kalam-regular">
                            1,2k
                        </div>
                        <div class="font-semibold text-white">
                            Students Reached
                        </div>
                        <div>
                            <img src="{{ asset('assets/home-img2.png') }}" alt="" class="size-14">
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center gap-2">
                        <div class="text-4xl kalam-regular">
                            100+
                        </div>
                        <div class="font-semibold text-white">
                            Volunteers Mobilized
                        </div>
                        <div>
                            <img src="{{ asset('assets/home-img3.png') }}" alt="" class="size-14">
                        </div>
                    </div>
                    <div class="flex flex-col items-center justify-center gap-2">
                        <div class="text-4xl kalam-regular">
                            30+
                        </div>
                        <div class="font-semibold text-white">
                            Materials Donated
                        </div>
                        <div>
                            <img src="{{ asset('assets/home-img4.png') }}" alt="" class="size-14">
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-center xl:justify-start xl:items-start">
                    <a href="{{ route('donation.show') }}"
                        class="mt-10 lg:px-8 py-3 px-5 lg:py-5 text-lg lg:text-xl font-semibold rounded-full bg-[#FBD55B] text-black w-fit hover:scale-105 transition duration-300">
                        Share your kindness
                    </a>
                </div>
            </div>
            <div class="mx-3">
                <img src="{{ asset('assets/aboutus-img1.png') }}" alt="">
            </div>
        </div>
    </div>
</div>
