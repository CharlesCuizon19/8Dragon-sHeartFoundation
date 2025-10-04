@extends('layouts.app')

@section('title', 'Scholar Donation')

@section('content')
    <x-banner2 page='Donation' breadcrumbs="Home > Get Involved > Donation > Scholar Donation" />

    <div class="container mx-auto my-20 2xl:mb-32">
        <div class="grid grid-cols-1">
            <div class="relative">
                <div class="flex items-center justify-center">
                    <div class="grid items-center justify-center w-full h-auto grid-cols-1 gap-10 my-20">
                        <div class="flex items-center justify-center">
                            <div
                                class="w-auto 2xl:w-[41%] p-10 rounded-3xl bg-white shadow-[0_0_20px_rgba(255,223,107,0.6)]">
                                <h2 class="mb-4 text-3xl font-bold text-center">Donation Summary</h2>
                                <p class="mb-4 font-semibold leading-loose text-center text-gray-700">
                                    Your donation to the <span class="font-bold text-black">Future Scholars</span> Program
                                    has
                                    been
                                    successfully
                                    recorded.
                                    An email confirmation has been sent to
                                    <span class="font-medium text-red-600">Juan@gmail.com</span>.
                                </p>
                                <div class="p-5 space-y-2 text-red-900 bg-red-100 rounded-3xl">
                                    <p><span class="font-semibold">Donor:</span> Juan Dela Cruz</p>
                                    <p><span class="font-semibold">Amount:</span> ₱500.00</p>
                                    <p><span class="font-semibold">Reference No:</span> FS-2025-0916</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-center">
                            <div class="relative">
                                <div>
                                    <img src="{{ asset('assets/donation-summarynote-bg.png') }}" alt=""
                                        class="w-fit rounded-3xl h-[5rem] xl:h-auto object-cover object-left">
                                </div>
                                <div class="absolute inset-0 flex items-center ml-20">
                                    <div class="text-sm text-white">
                                        Note: A confirmation email has been sent to you. Please keep your reference number
                                        for
                                        future inquiries.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-center">
                            <div class="w-auto 2xl:w-[41%]">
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
                                        Back to Landing Page
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute bottom-[15rem] right-[16rem] z-[-1]">
                    <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-[10rem]">
                </div>
                <div class="absolute top-0 left-[22rem] z-[-1]">
                    <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-[6rem]">
                </div>
            </div>
            <div class="flex flex-col gap-10">
                <div class="text-[#FBD55B] font-bold text-3xl lg:text-5xl">
                    More Ways to Help
                </div>
                <div>
                    <x-donate />
                </div>
            </div>
        </div>
    </div>
@endsection
