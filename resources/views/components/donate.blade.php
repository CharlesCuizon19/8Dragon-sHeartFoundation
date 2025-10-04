<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <div>
        <div class="relative ">
            <img src="{{ asset('assets/donate-now-bg.png') }}" alt="" class="w-full h-[16rem] xl:h-auto xl:w-full">
            <div class="absolute inset-0 grid grid-cols-2 p-3 xl:p-8 gap-7">
                <img src="{{ asset('assets/donate-now-img.png') }}" alt=""
                    class="object-cover w-full h-full rounded-3xl">
                <div class="flex flex-col items-start justify-center gap-2">
                    <div class="font-semibold text-sm border-b-2 border-[#FBD55B]">
                        Scholar Donation
                    </div>
                    <div class="text-xl font-bold xl:text-4xl">
                        Future Scholar Fund
                    </div>
                    <div class="text-sm font-medium xl:text-xl">
                        Support a student’s education and help them achieve their dreams.
                    </div>
                    <button onclick="window.location.href='{{ route('scholar-donation.show') }}'"
                        class="flex items-center gap-2 rounded-2xl px-2 xl:px-5 py-1 bg-[#830800] hover:scale-105 transition duration-300">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-8 xl:size-10">
                                <path fill="white"
                                    d="M22 15v1l-8 2.5l-7-1.9V18H1V7h8l6.2 2.3c1 .4 1.8 1.5 1.8 2.7h2c1.7 0 3 1.3 3 3M5 16V9H3v7zm14.9-1.4q-.3-.6-.9-.6h-5.4c-.5 0-1.1-.1-1.6-.2L9.7 13l.6-1.9l2.4.8c.3 0 2.3.1 2.3.1c0-.4-.2-.7-.6-.8L8.6 9H7v5.5l7 1.9z"
                                    stroke-width="1" stroke="#830800" />
                            </svg>
                        </div>
                        <div class="text-lg font-medium text-white xl:text-xl">
                            Donate Now
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="relative">
            <img src="{{ asset('assets/donate-now-bg.png') }}" alt=""
                class="w-full h-[16rem] xl:h-auto xl:w-full ">
            <div class="absolute inset-0 grid grid-cols-2 p-3 xl:p-8 gap-7">
                <img src="{{ asset('assets/donate-now-img2.png') }}" alt=""
                    class="object-cover w-full h-full rounded-3xl">
                <div class="flex flex-col items-start justify-center gap-2">
                    <div class="font-semibold text-sm border-b-2 border-[#FBD55B]">
                        School Supplies Donation
                    </div>
                    <div class="text-xl font-bold xl:text-4xl">
                        Learning Starts Here
                    </div>
                    <div class="text-sm font-medium xl:text-xl">
                        Provide essential school supplies to empower young learners.
                    </div>
                    <button onclick="window.location.href='{{ route('school-supplies-donation.show') }}'"
                        class="flex items-center gap-2 rounded-2xl px-2 xl:px-5 py-1 bg-[#830800] hover:scale-105 transition duration-300">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-8 xl:size-10">
                                <path fill="white"
                                    d="M22 15v1l-8 2.5l-7-1.9V18H1V7h8l6.2 2.3c1 .4 1.8 1.5 1.8 2.7h2c1.7 0 3 1.3 3 3M5 16V9H3v7zm14.9-1.4q-.3-.6-.9-.6h-5.4c-.5 0-1.1-.1-1.6-.2L9.7 13l.6-1.9l2.4.8c.3 0 2.3.1 2.3.1c0-.4-.2-.7-.6-.8L8.6 9H7v5.5l7 1.9z"
                                    stroke-width="1" stroke="#830800" />
                            </svg>
                        </div>
                        <div class="text-lg font-medium text-white xl:text-xl">
                            Donate Now
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
