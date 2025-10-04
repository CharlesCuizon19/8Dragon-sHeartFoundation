@extends('layouts.app')

@section('title', 'Scholar Donation')

@section('content')
    <x-banner2 page='Donation' breadcrumbs="Home > Get Involved > Donation > Scholar Donation" />

    <div class="h-auto my-20">
        <div class="relative">
            <div class="z-0">
                <div class="container mx-auto">
                    <div class="grid grid-cols-1 space-y-16">
                        <div class="grid grid-cols-1 gap-20 2xl:grid-cols-5">
                            <div class="flex flex-col w-full h-auto col-span-2 gap-5">
                                <div class="relative">
                                    <!-- Image -->
                                    <img src="{{ asset('assets/donate-now-img.png') }}" alt=""
                                        class="relative z-20 w-full">

                                    <!-- Red background (behind) -->
                                    <div class="absolute -bottom-3 inset-x-3 z-10 py-10 bg-[#830800] rounded-[3rem]">
                                    </div>
                                </div>

                                <div class="text-lg text-white underline">
                                    Scholar Donation
                                </div>

                                <div class="text-[#FBD55B] text-3xl lg:text-5xl font-bold">
                                    Future Scholar Fund
                                </div>

                                <div class="text-white">
                                    <span class="leading-loose">
                                        Education is the key to breaking the cycle of poverty. Through our Future Scholars
                                        program,
                                        your
                                        donation directly supports deserving students by covering tuition, learning
                                        resources, and
                                        other
                                        school-related needs. With your help, we can give every child the chance to chase
                                        their
                                        dreams
                                        and
                                        become tomorrow’s leaders.
                                    </span>
                                </div>
                            </div>

                            <div class="col-span-3">
                                <div class="bg-white border-[5px] border-[#FBD55B] rounded-3xl p-8 max-w-4xl mx-auto">
                                    <!-- Title -->
                                    <h2 class="mb-4 text-3xl font-bold text-gray-900">Payment Details Form</h2>
                                    <hr class="mb-6">

                                    <!-- Donation Summary -->
                                    <div class="space-y-6 text-lg">
                                        <!-- Full Name / Email / Contact -->
                                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                            <div>
                                                <p class="font-semibold text-gray-800">Full Name</p>
                                                <p class="text-[#830800] font-medium flex items-center gap-1">
                                                    Juan Dela Cruz <span class="text-[#830800]">✔</span>
                                                </p>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-800">Email Address</p>
                                                <p class="text-[#830800] font-medium flex items-center gap-1">
                                                    Juan@gmail.com <span class="text-[#830800]">✔</span>
                                                </p>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-800">Contact Number</p>
                                                <p class="text-[#830800] font-medium flex items-center gap-1">
                                                    +63 950 332 8004 <span class="text-[#830800]">✔</span>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Donation Amount -->
                                        <div>
                                            <p class="font-semibold text-gray-800">Donation Amount</p>
                                            <p class="text-[#830800] font-medium flex items-center gap-1">
                                                ₱500.00 <span class="text-[#830800]">✔</span>
                                            </p>
                                        </div>

                                        <!-- Payment Method -->
                                        <div>
                                            <p class="font-semibold text-gray-800">Payment Method</p>
                                            <p class="text-[#830800] font-medium flex items-center gap-1">
                                                Bank Transfer <span class="text-[#830800]">✔</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="flex justify-center gap-4 mt-8 md:justify-start">
                                    <button onclick="window.location.href='{{ url()->previous() }}'"
                                        class="flex items-center gap-2 px-10 py-3 border-2 border-[#FBD55B] rounded-full text-white hover:bg-[#FBD55B] hover:scale-105 transition duration-300 hover:text-black">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 16 9">
                                                <path fill="currentColor"
                                                    d="M12.5 5h-9c-.28 0-.5-.22-.5-.5s.22-.5.5-.5h9c.28 0 .5.22.5.5s-.22.5-.5.5"
                                                    stroke-width="1" stroke="currentColor" />
                                                <path fill="currentColor"
                                                    d="M6 8.5a.47.47 0 0 1-.35-.15l-3.5-3.5c-.2-.2-.2-.51 0-.71L5.65.65c.2-.2.51-.2.71 0s.2.51 0 .71L3.21 4.51l3.15 3.15c.2.2.2.51 0 .71c-.1.1-.23.15-.35.15Z"
                                                    stroke-width="1" stroke="currentColor" />
                                            </svg>
                                        </div>
                                        <div>
                                            Back
                                        </div>
                                    </button>
                                    <button onclick="window.location.href='{{ route('donation-summary.show') }}'"
                                        class="flex items-center gap-2 rounded-full px-5 py-1 bg-[#830800] hover:scale-105 transition duration-300">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-10">
                                                <path fill="white"
                                                    d="M22 15v1l-8 2.5l-7-1.9V18H1V7h8l6.2 2.3c1 .4 1.8 1.5 1.8 2.7h2c1.7 0 3 1.3 3 3M5 16V9H3v7zm14.9-1.4q-.3-.6-.9-.6h-5.4c-.5 0-1.1-.1-1.6-.2L9.7 13l.6-1.9l2.4.8c.3 0 2.3.1 2.3.1c0-.4-.2-.7-.6-.8L8.6 9H7v5.5l7 1.9z"
                                                    stroke-width="1" stroke="#830800" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-xl font-medium text-white">
                                                Donate Now
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute top-[12rem] right-0 z-[-1] lg:flex hidden">
                <img src="{{ asset('assets/bubble.png') }}" alt="">
            </div>
            <div class="absolute bottom-0 right-[25rem] z-[-1] size-[7rem] lg:flex hidden">
                <img src="{{ asset('assets/bubble.png') }}" alt="">
            </div>
            <div class="absolute bottom-[3rem] right-[33rem] z-[-1] size-[4rem] lg:flex hidden">
                <img src="{{ asset('assets/bubble.png') }}" alt="">
            </div>
            <div class="absolute bottom-[8rem] right-[33rem] z-[-1] size-[3rem] lg:flex hidden">
                <img src="{{ asset('assets/bubble.png') }}" alt="">
            </div>
        </div>
    </div>

@endsection
