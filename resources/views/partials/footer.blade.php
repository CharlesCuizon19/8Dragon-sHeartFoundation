<div class="h-screen ">
    <div>
        <div class="flex justify-end" data-aos="fade-left" data-aos-duration="1000">
            <div class="relative flex items-center justify-end bg-no-repeat bg-contain text-start md:text-center">
                <img src="{{ asset('assets/footer-img1.png') }}" alt="" class="hidden md:flex">
                <img src="{{ asset('assets/footer-img2.png') }}" alt="" class="flex lg:hidden">
                <div class="absolute flex flex-col mt-12 mr-14 md:mt-20 md:mr-44">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/logo-maroon.png') }}" alt="">
                        <div class="md:text-xl italic underline text-[#830800] kalam-regular">
                            Get Involved
                        </div>
                    </div>
                    <div class="flex flex-col items-center gap-2 md:flex-row md:gap-10">
                        <div class="lg:text-4xl xl:text-7xl">
                            <span
                                class="text-[#830800] font-bold  [text-shadow:_-3px_3px_0_black,1px_-1px_0_#7B1E24,-1px_1px_0_black,1px_1px_0_black]">Donate</span>
                            <span
                                class="text-white [text-shadow:_-1px_-1px_0_#7B1E24,1px_-1px_0_#7B1E24,-1px_1px_0_#7B1E24,1px_1px_0_#7B1E24]">
                                for Scholars
                            </span>
                        </div>
                        <a href="{{ route('donation.show') }}"
                            class="btn py-1 px-4 md:py-6 text-sm md:text-base font-semibold text-white transition duration-300 rounded-full md:px-11 bg-[#830800] hover:scale-105">
                            Donate Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative min-h-[40rem] overflow-hidden space-y-10 grid grid-cols-1 gap-5"
            style="background-image: radial-gradient(circle at 50% 220%, #2D0001 30%, #2D0001 40%, #181818, #181818);">
            <img src="{{ asset('assets/footer-logo-bg.png') }}" alt=""
                class="absolute bottom-0 lg:bottom-auto -right-36">
            <img src="{{ asset('assets/bubble.png') }}" alt=""
                class="absolute top-36 -right-[12rem] size-[25rem] z-10">
            <img src="{{ asset('assets/bubble.png') }}" alt=""
                class="absolute z-10 w-auto top-20 -left-14 h-44">
            <div class="container z-20 grid items-center gap-10 mx-auto mt-40 text-white lg:grid-cols-1 xl:grid-cols-4">
                <div class="flex flex-col gap-5 xl:col-span-1 lg:mx-3 xl:mx-0">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/logo-white.png') }}" alt="">
                        <div class="text-2xl font-semibold">
                            8 DRAGON’S HEART
                            FOUNDATION INC.
                        </div>
                    </div>
                    <div class="text-base opacity-70">
                        <span class="leading-snug">
                            This Foundation cultivates generosity by driving action for the greatest needs in Education,
                            empowering communities and inspiring lasting change.
                        </span>
                    </div>
                    <form action="{{ route('store.newsletter') }}" method="POST" enctype="multipart/form-data"
                        class="flex gap-1">
                        @csrf
                        <div class="relative flex items-center justify-center">
                            <input required type='email' name="email" placeholder='Enter Email Address'
                                class="px-10 py-5 pr-4 pl-20 text-sm bg-[#232323]  w-full rounded-full text-white" />

                            <div class="absolute left-8">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                    viewBox="0 0 24 24" class="text-[#FBD55B]">
                                    <path fill="currentColor"
                                        d="M5 5h13a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3m0 1c-.5 0-.94.17-1.28.47l7.78 5.03l7.78-5.03C18.94 6.17 18.5 6 18 6zm6.5 6.71L3.13 7.28C3.05 7.5 3 7.75 3 8v9a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2V8c0-.25-.05-.5-.13-.72z" />
                                </svg>
                            </div>
                        </div>
                        <button class="px-10 py-5 rounded-full bg-[#830800]">Submit</button>
                    </form>
                </div>
                <div class="xl:col-span-3">
                    <div class="grid grid-cols-1 xl:gap-10 md:grid-cols-3">
                        <div class="flex flex-col ">
                            <div class="space-y-2 md:ml-20">
                                <div class="text-xl font-semibold">Userful Links</div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('home') }}">Homepage</a>
                                </div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('about-us') }}">About Us</a>
                                </div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('news.show') }}">News & Updates</a>
                                </div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('gallery.show') }}">Gallery</a>
                                </div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('contact-us.show') }}">Contact Us</a>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col ">
                            <div class="space-y-2 md:ml-20">
                                <div class="text-xl font-semibold">Get Involve</div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('scholar-donation.show') }}">Scholar Donation</a>
                                </div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="#">School Supplies Donation</a>
                                </div>
                                <div class="flex items-center">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2.5" d="m9 6l6 6l-6 6" />
                                        </svg>
                                    </div>
                                    <a href="{{ route('campaign-gallery.show') }}">Campaign Gallery</a>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col ">
                            <div class="space-y-2 md:ml-20">
                                <div class="text-xl font-semibold">Get in Touch</div>
                                <div class="flex items-center gap-1">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 512 512" class="text-[#FBD55B]">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="32"
                                                d="M256 48c-79.5 0-144 61.39-144 137c0 87 96 224.87 131.25 272.49a15.77 15.77 0 0 0 25.5 0C304 409.89 400 272.07 400 185c0-75.61-64.5-137-144-137" />
                                            <circle cx="256" cy="192" r="48" fill="none"
                                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="32" />
                                        </svg>
                                    </div>
                                    <a href="#">Makati City</a>
                                </div>
                                <div class="flex items-center gap-1">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="currentColor"
                                                d="M5 5h13a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3m0 1c-.5 0-.94.17-1.28.47l7.78 5.03l7.78-5.03C18.94 6.17 18.5 6 18 6zm6.5 6.71L3.13 7.28C3.05 7.5 3 7.75 3 8v9a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2V8c0-.25-.05-.5-.13-.72z"
                                                stroke-width="0.5" stroke="currentColor" />
                                        </svg>
                                    </div>
                                    <a href="#">8Dragon@gmail.com</a>
                                </div>
                                <div class="flex items-center gap-1">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" class="text-[#FBD55B]">
                                            <path fill="currentColor"
                                                d="M19.5 22a1.5 1.5 0 0 0 1.5-1.5V17a1.5 1.5 0 0 0-1.5-1.5c-1.17 0-2.32-.18-3.42-.55a1.51 1.51 0 0 0-1.52.37l-1.44 1.44a14.77 14.77 0 0 1-5.89-5.89l1.43-1.43c.41-.39.56-.97.38-1.53c-.36-1.09-.54-2.24-.54-3.41A1.5 1.5 0 0 0 7 3H3.5A1.5 1.5 0 0 0 2 4.5C2 14.15 9.85 22 19.5 22M3.5 4H7a.5.5 0 0 1 .5.5c0 1.28.2 2.53.59 3.72c.05.14.04.34-.12.5L6 10.68c1.65 3.23 4.07 5.65 7.31 7.32l1.95-1.97c.14-.14.33-.18.51-.13c1.2.4 2.45.6 3.73.6a.5.5 0 0 1 .5.5v3.5a.5.5 0 0 1-.5.5C10.4 21 3 13.6 3 4.5a.5.5 0 0 1 .5-.5"
                                                stroke-width="0.5" stroke="currentColor" />
                                        </svg>
                                    </div>
                                    <a href="#">+63 950 332 8004</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container z-20 flex mx-auto md:items-end md:justify-end">
                <div class="flex gap-2">
                    <div>
                        <a href="#" class="transition duration-300 cursor-pointer hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                class="h-10 p-2 text-white rounded-full bg-[#830800]">
                                <path fill="currentColor"
                                    d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22 22 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202z" />
                            </svg>
                        </a>
                    </div>
                    <a href="#" class="transition duration-300 cursor-pointer hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-0 -0 25 25"
                            class="h-10 p-2 text-white rounded-full bg-[#830800]">
                            <rect width="24" height="24" fill="none" />
                            <path fill="currentColor"
                                d="M6.94 5a2 2 0 1 1-4-.002a2 2 0 0 1 4 .002M7 8.48H3V21h4zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91z"
                                stroke-width="0.5" stroke="currentColor" />
                        </svg>
                    </a>
                    <a href="#" class="transition duration-300 cursor-pointer hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="-0 -0 24 24"
                            class="h-10 p-2 text-white rounded-full bg-[#830800]">
                            <path fill="currentColor"
                                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="container py-5 mx-auto mt-10 text-center text-white bg-[#830800] rounded-xl h-fit z-20">
                Copyright © 8 Dragon’s Heart Foundation Inc. 2025. Designed & Developed by
                <a href="https://rwebsolutions.com.ph/" class="hover:text-[#FBD55B]">
                    R Web Solutions Corp.
                </a>
            </div>
        </div>
    </div>
</div>


<style>
    /* From Uiverse.io by Mike11jr */
    .btn {
        cursor: pointer;
        border: none;
        transition: all .4s;
    }

    .btn:hover {
        transform: translateY(-5px);
        box-shadow:
            /* bottom-left red */
            -10px 8px 0 -4px #FBD55B,
            /* bottom-left yellow */
            -11px 8px 10px -3px #FBD55B;
        /* bottom-left glow */
    }


    .btn:active {
        transition: all 0.2s;
        transform: translateY(-5px);
        box-shadow:
            -3px 8px 0 4px #FBD55B,
            -7px 12px 10px -3px #FBD55B;
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Email Submitted!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#830800'
        });
    </script>
@endif

@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Submission Failed',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#830800'
        });
    </script>
@endif
