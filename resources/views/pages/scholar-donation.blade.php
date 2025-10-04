@extends('layouts.app')

@section('title', 'Scholar Donation')

@section('content')
    <x-banner2 page='Donation' breadcrumbs="Home > Get Involved > Donation > Scholar Donation" />

    <div class="h-auto my-20">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 space-y-16">
                <div class="grid grid-cols-1 gap-20 2xl:grid-cols-5">
                    <div class="flex flex-col w-full h-auto col-span-2 gap-5 mx-3 xl:mx-0">
                        <div class="relative">
                            <!-- Image -->
                            <img src="{{ asset('assets/donate-now-img.png') }}" alt="" class="relative z-20 w-full">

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
                                Education is the key to breaking the cycle of poverty. Through our Future Scholars program,
                                your
                                donation directly supports deserving students by covering tuition, learning resources, and
                                other
                                school-related needs. With your help, we can give every child the chance to chase their
                                dreams
                                and
                                become tomorrow’s leaders.
                            </span>
                        </div>
                    </div>

                    <div class="col-span-3 ">
                        <div class="relative">
                            <div class="h-auto">
                                <img src="{{ asset('assets/donation-form-bg.png') }}" alt=""
                                    class="object-cover w-full rounded-3xl h-[70rem] xl:h-[48rem]">
                            </div>
                            <div class="absolute inset-0">
                                <form class="flex flex-col gap-10 px-5 py-5" action="{{ route('store.donations') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="text-3xl font-bold">
                                        Donor's Information Form
                                    </div>
                                    <div class="flex flex-col gap-5">
                                        <div class="font-semibold">
                                            Personal Information
                                        </div>
                                        <div class="grid grid-cols-1 gap-3 2xl:grid-cols-3 ">
                                            <div class="flex flex-col gap-1">
                                                <div class="font-semibold">
                                                    Full Name
                                                </div>
                                                <div class="relative flex items-center justify-center">
                                                    <input type='text' name="full_name" placeholder='e.g Juan Dela Cruz'
                                                        class="w-full py-3 pl-14 text-sm border border-[#830800] text-[#830800] rounded-2xl bg-white/40 placeholder-[#830800]" />

                                                    <div class="absolute left-5">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                            height="20" viewBox="0 0 24 24" class="text-[#830800]">
                                                            <path fill="currentColor"
                                                                d="M7.5 6.5C7.5 8.981 9.519 11 12 11s4.5-2.019 4.5-4.5S14.481 2 12 2S7.5 4.019 7.5 6.5M20 21h1v-1c0-3.859-3.141-7-7-7h-4c-3.86 0-7 3.141-7 7v1z"
                                                                stroke-width="2" stroke="currentColor" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <div class="font-semibold">
                                                    Email Address
                                                </div>
                                                <div class="relative flex items-center justify-center">
                                                    <input type='email' name="email" placeholder='e.g Juan@gmail.com'
                                                        class="w-full py-3 pl-14 text-sm border border-[#830800] text-[#830800] rounded-2xl bg-white/40 placeholder-[#830800]" />

                                                    <div class="absolute left-5">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                            height="20" viewBox="0 0 36 36" class="text-[#830800]">
                                                            <path fill="currentColor"
                                                                d="M32.33 6a2 2 0 0 0-.41 0h-28a2 2 0 0 0-.53.08l14.45 14.39Z"
                                                                class="clr-i-solid clr-i-solid-path-1" stroke-width="1"
                                                                stroke="currentColor" />
                                                            <path fill="currentColor"
                                                                d="m33.81 7.39l-14.56 14.5a2 2 0 0 1-2.82 0L2 7.5a2 2 0 0 0-.07.5v20a2 2 0 0 0 2 2h28a2 2 0 0 0 2-2V8a2 2 0 0 0-.12-.61M5.3 28H3.91v-1.43l7.27-7.21l1.41 1.41Zm26.61 0h-1.4l-7.29-7.23l1.41-1.41l7.27 7.21Z"
                                                                class="clr-i-solid clr-i-solid-path-2" stroke-width="1"
                                                                stroke="currentColor" />
                                                            <path fill="none" d="M0 0h36v36H0z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type='text' name="purpose" value="Scholar Donation"
                                                class="hidden w-full py-3 pl-14 text-sm border border-[#830800] text-[#830800] rounded-2xl bg-white/40 placeholder-[#830800]" />
                                            <div class="flex flex-col gap-1">
                                                <div class="font-semibold">
                                                    Contact Number
                                                </div>
                                                <div class="relative flex items-center justify-center">
                                                    <input type='text' name="contact_num" placeholder='+63 950 332 8004'
                                                        class="w-full py-3 pl-14 text-sm border border-[#830800] text-[#830800] rounded-2xl bg-white/40 placeholder-[#830800]" />

                                                    <div class="absolute left-5">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                            height="20" viewBox="0 0 32 32" class="text-[#830800]">
                                                            <path fill="currentColor"
                                                                d="m20.33 21.48l2.24-2.24a2.19 2.19 0 0 1 2.34-.48l2.73 1.09a2.18 2.18 0 0 1 1.36 2v5A2.17 2.17 0 0 1 26.72 29C7.59 27.81 3.73 11.61 3 5.41A2.17 2.17 0 0 1 5.17 3H10a2.16 2.16 0 0 1 2 1.36l1.09 2.73a2.16 2.16 0 0 1-.47 2.34l-2.24 2.24s1.29 8.73 9.95 9.81"
                                                                stroke-width="1" stroke="currentColor" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="flex flex-col gap-5">
                                        <div class="font-semibold">
                                            Upload Receipt
                                        </div>
                                        <div class="relative flex flex-col gap-3">
                                            <!-- File Input -->
                                            <input type="file" name="receipt" id="receiptInput" accept="image/*,.pdf"
                                                class="w-full py-3 pl-4 pr-4 text-sm border border-[#830800] text-[#830800] rounded-2xl bg-white/40 
                   file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 
                   file:text-sm file:font-semibold file:bg-[#830800] file:text-white 
                   hover:file:bg-[#a30a0a]" />
                                        </div>
                                    </div>
                                    <div class="space-y-5">
                                        <label class="block font-semibold text-black">Payment Method</label>

                                        <div class="flex flex-wrap items-center gap-6">
                                            <!-- Bank Transfer -->
                                            <label class="flex items-center space-x-2 cursor-pointer">
                                                <input type="radio" name="payment_method" value="Bank Transfer"
                                                    class="accent-[#830800]" checked>
                                                <span class="text-lg font-semibold">Bank Transfer</span>
                                            </label>
                                        </div>

                                        <!-- Bank Information -->
                                        <div class="p-5 border border-[#830800] rounded-2xl bg-white/40">
                                            <div class="text-lg font-bold text-[#830800]">Bank Information</div>
                                            <div class="mt-2 text-[#830800] space-y-1">
                                                <p><span class="font-semibold">Bank:</span> BDO UNIBANK</p>
                                                <p><span class="font-semibold">Account Name:</span> Myra Myth Bangoy</p>
                                                <p><span class="font-semibold">Account Number:</span> 010230279678</p>
                                            </div>
                                        </div>
                                    </div>


                                    <button
                                        class="flex items-center gap-2 rounded-full px-10 py-2 bg-[#830800] hover:scale-105 transition duration-300 w-fit">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-10">
                                                <path fill="white"
                                                    d="M22 15v1l-8 2.5l-7-1.9V18H1V7h8l6.2 2.3c1 .4 1.8 1.5 1.8 2.7h2c1.7 0 3 1.3 3 3M5 16V9H3v7zm14.9-1.4q-.3-.6-.9-.6h-5.4c-.5 0-1.1-.1-1.6-.2L9.7 13l.6-1.9l2.4.8c.3 0 2.3.1 2.3.1c0-.4-.2-.7-.6-.8L8.6 9H7v5.5l7 1.9z"
                                                    stroke-width="1" stroke="#830800" />
                                            </svg>
                                        </div>
                                        <div class="text-xl font-medium text-white">
                                            Submit
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div>
                        <img src="{{ asset('assets/notice-bg.png') }}" alt=""
                            class="object-cover w-full h-[15rem] lg:h-auto rounded-3xl">
                    </div>
                    <div class="absolute inset-0 flex items-center mx-3 lg:ml-20">
                        <div class="text-lg text-white">
                            Notice: Your donation will be directed to the Future Scholars program. Please ensure your email
                            is correct to receive your receipt.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Donation Submitted!',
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
@endsection
