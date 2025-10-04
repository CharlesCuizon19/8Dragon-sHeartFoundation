<div class="absolute z-50 w-full">

    <!-- Top Info Bar -->
    <div data-aos="zoom-in" data-aos-duration="1000"
        class="flex-col hidden px-6 py-4 text-sm  {{ Route::is('home') ? 'bg-transparent text-[#FBD55B]' : 'bg-[#FBD55B]/20 text-black' }} lg:flex shadow-lg backdrop-blur-md md:flex-row md:items-center md:justify-between">
        <div class="container flex flex-col mx-auto space-y-1 md:flex-row md:space-x-6 md:space-y-0">
            <span class="flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="size-5 {{ Route::is('home') ? 'bg-transparent text-[#FBD55B]' : 'bg-[#FBD55B]/20 text-black' }}">
                    <g fill="none" fill-rule="evenodd">
                        <path
                            d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                        <path fill="currentColor"
                            d="M16.552 22.133c-1.44-.053-5.521-.617-9.795-4.89c-4.273-4.274-4.836-8.354-4.89-9.795c-.08-2.196 1.602-4.329 3.545-5.162a1.47 1.47 0 0 1 1.445.159c1.6 1.166 2.704 2.93 3.652 4.317a1.504 1.504 0 0 1-.256 1.986l-1.951 1.449a.48.48 0 0 0-.142.616c.442.803 1.228 1.999 2.128 2.899s2.153 1.738 3.012 2.23a.483.483 0 0 0 .644-.162l1.27-1.933a1.503 1.503 0 0 1 2.056-.332c1.407.974 3.049 2.059 4.251 3.598a1.47 1.47 0 0 1 .189 1.485c-.837 1.953-2.955 3.616-5.158 3.535"
                            stroke-width="0.5" stroke="currentColor" />
                    </g>
                </svg>
                <span>Dial: 082 - 2123 - 422</span>
            </span>
            <span class="flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="size-5 {{ Route::is('home') ? 'bg-transparent text-[#FBD55B]' : 'bg-[#FBD55B]/20 text-black' }}">
                    <path fill="currentColor"
                        d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2m-.4 4.25l-7.07 4.42c-.32.2-.74.2-1.06 0L4.4 8.25a.85.85 0 1 1 .9-1.44L12 11l6.7-4.19a.85.85 0 1 1 .9 1.44"
                        stroke-width="2" stroke="transparent" />
                </svg>
                <span>Email: example@email.com</span>
            </span>
            <span class="flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="size-5 {{ Route::is('home') ? 'bg-transparent text-[#FBD55B]' : 'bg-[#FBD55B]/20 text-black' }}">
                    <path fill="currentColor" fill-rule="evenodd"
                        d="M13.45 20.281c2.672-3.119 6.05-7.063 6.05-10.61C19.5 5.435 16.142 2 12 2S4.5 5.435 4.5 9.671c0 3.547 3.378 7.491 6.05 10.61c.52.608 1.014 1.183 1.45 1.719c.436-.536.93-1.111 1.45-1.719M12 12a2.75 2.75 0 1 0 0-5.5a2.75 2.75 0 0 0 0 5.5"
                        clip-rule="evenodd" stroke-width="2" stroke="transparent" />
                </svg>
                <span>Location: Brgy. Gredu, Panabo, Philippines</span>
            </span>
        </div>
    </div>

    <!-- Main Header -->
    <header class="fixed lg:absolute">
        <div class="grid items-center justify-between w-full grid-cols-7 gap-5 bg-white lg:bg-transparent lg:py-4">

            <!-- Logo -->
            <div class="col-span-6 py-5 bg-white lg:col-span-2 lg:rounded-r-full" data-aos="fade-right"
                data-aos-duration="1000">
                <div class="flex items-center space-x-3 2xl:ml-48">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="object-cover w-20 h-auto">
                    <span class="font-semibold lg:text-lg text-[] xl:text-xl">8 DRAGON’S HEART FOUNDATION
                        INC.</span>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav class="items-center hidden col-span-5 px-6 py-2 text-white rounded-l-full bg-[#830800] lg:flex"
                data-aos="fade-left" data-aos-duration="1000">
                <div class="items-center w-full mr-48 space-x-6 md:flex">
                    <div class="flex w-full lg:ml-5 lg:space-x-5 xl:ml-16 xl:space-x-16">
                        <a href="{{ route('home') }}"
                            class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('home') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                            Home
                        </a>
                        <a href="{{ route('about-us') }}"
                            class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('about-us') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                            About Us
                        </a>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('donation.*') || Route::is('campaign-gallery.*') || Route::is('scholar-donation.*') || Route::is('campaign.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                                Get Involve ▾
                            </button>
                            <div x-show="open" @click.outside="open = false" x-transition
                                class="absolute w-40 py-2 mt-2 text-gray-800 bg-white rounded-lg shadow-md">
                                <a href="{{ route('donation.show') }}"
                                    class="{{ Route::is('donation.show') ? 'bg-gray-100' : 'bg-white' }} block px-4 py-2 hover:bg-gray-100 text-black">Donation</a>
                                <a href="{{ route('campaign-gallery.show') }}"
                                    class="{{ Route::is('campaign-gallery.show') ? 'bg-gray-100' : 'bg-white' }} block px-4 py-2 hover:bg-gray-100 text-black">Campaign
                                    Gallery</a>
                            </div>
                        </div>
                        <a href="{{ route('news.show') }}"
                            class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('news.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                            News
                        </a>
                        <a href="{{ route('gallery.show') }}"
                            class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('gallery.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                            Gallery
                        </a>
                        <a href="{{ route('contact-us.show') }}"
                            class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('contact-us.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                            Contact Us
                        </a>
                    </div>

                    <!-- Donate Button -->
                    <a href="{{ route('donation.show') }}"
                        class="btn px-5 py-4 ml-4 font-semibold transition bg-white rounded-full shadow text-[#2D0001] hover:bg-gray-100 text-nowrap">
                        Donate Now
                    </a>
                </div>
            </nav>

            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="text-2xl text-red-800 md:hidden focus:outline-none">
                ☰
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div class="flex lg:hidden">
            <div id="mobile-menu" class="flex-col hidden w-full px-6 py-4 space-y-4 text-white bg-red-800 ">
                <a href="{{ route('home') }}"
                    class="relative text-nowrap w-fit
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('home') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                    Home
                </a>
                <a href="{{ route('about-us') }}"
                    class="relative text-nowrap w-fit
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('about-us') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                    About Us
                </a>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="relative text-nowrap
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('donation.*') || Route::is('campaign-gallery.*') || Route::is('scholar-donation.*') || Route::is('campaign.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                        Get Involve ▾
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition
                        class="absolute w-40 py-2 mt-2 text-gray-800 bg-white rounded-lg shadow-md">
                        <a href="{{ route('donation.show') }}"
                            class="{{ Route::is('donation.show') ? 'bg-gray-100' : 'bg-white' }} block px-4 py-2 hover:bg-gray-100 text-black">Donation</a>
                        <a href="{{ route('campaign-gallery.show') }}"
                            class="{{ Route::is('campaign-gallery.show') ? 'bg-gray-100' : 'bg-white' }} block px-4 py-2 hover:bg-gray-100 text-black">Campaign
                            Gallery</a>
                    </div>
                </div>
                <a href="{{ route('news.show') }}"
                    class="relative text-nowrap w-fit
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('news.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                    News
                </a>
                <a href="{{ route('gallery.show') }}"
                    class="relative text-nowrap w-fit
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('gallery.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                    Gallery
                </a>
                <a href="{{ route('contact-us.show') }}"
                    class="relative text-nowrap w-fit
                            after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px]
                            after:bg-white after:transition-all after:duration-500
                            {{ Route::is('contact-us.*') ? 'after:w-full font-semibold' : 'after:w-0 hover:after:w-full' }}">
                    Contact Us
                </a>
                <a href="{{ route('donation.show') }}"
                    class="px-5 py-2 font-semibold text-center text-red-800 transition bg-white rounded-full shadow hover:bg-gray-100">Donate
                    Now</a>
            </div>
        </div>
    </header>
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

<script>
    // <!-- Toggle Script -->
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        menu.classList.toggle("flex");
    });
</script>
