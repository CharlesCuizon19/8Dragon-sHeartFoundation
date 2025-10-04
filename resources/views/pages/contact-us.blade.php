@extends('layouts.app')

@section('title', 'Contact Us')


@section('content')
    <x-banner2 page='Contact Us' breadcrumbs="Home > Contact Us" />

    <div class="h-full pt-[15rem] xl:pt-[35rem] relative flex items-center justify-center"
        style="background-image: radial-gradient(circle at 50% 200%, #2D0001 30%, #2D0001 40%, #181818, #181818);">
        <div class="absolute z-10 top-[5rem] xl:top-[170px]">
            <img src="{{ asset('assets/contact-us-bg.png') }}" alt="" class="w-auto lg:h-[20rem] xl:h-auto">
        </div>
    </div>
    <div
        class="bg-[#222222] xl:container xl:mx-auto lg:mx-3 rounded-2xl border border-gray-500/50 z-20 relative overflow-hidden">
        <div class="grid grid-cols-1 gap-10 p-3 xl:p-10 lg:grid-cols-2">
            <div>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9883.4837304312!2d125.66743939479493!3d7.295784862848964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32f94437ff04c2f9%3A0x42e7fc02ab94125e!2sGredu%2C%20City%20of%20Panabo%2C%20Davao%20del%20Norte!5e1!3m2!1sen!2sph!4v1758705595164!5m2!1sen!2sph"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" class="w-full rounded-xl"></iframe>
            </div>
            <div class="flex flex-col gap-5">
                <div class="text-sm text-white border-b border-white xl:text-lg w-fit">
                    Contact Us
                </div>
                <div class="text-[#FBD55B] text-3xl xl:text-5xl font-bold">
                    Get in Touch!
                </div>
                <div class="text-lg text-white xl:text-xl">
                    We’d love to hear from you! Whether you have a question, need more information, or want to share
                    feedback, our team is here to help.
                </div>
                <div class="flex items-center gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                            class="size-12 xl:size-14 bg-[#323232] rounded-full p-3 xl:p-4 text-[#FBD55B]">
                            <path fill="currentColor"
                                d="m497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6"
                                stroke-width="13" stroke="currentColor" />
                        </svg>
                    </div>
                    <div class="text-lg text-white xl:text-2xl">
                        <span class="font-bold">Dial: </span> To be followed...
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="size-12 xl:size-14 bg-[#323232] rounded-full p-3 xl:p-4 text-[#FBD55B]">
                            <path fill="currentColor"
                                d="m20 8l-8 5l-8-5V6l8 5l8-5m0-2H4c-1.11 0-2 .89-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2"
                                stroke-width="2" stroke="transparent" />
                        </svg>
                    </div>
                    <div class="text-lg text-white xl:text-2xl">
                        <span class="font-bold">Email: </span> dragonsheartventures@gmail.com
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="size-12 xl:size-14 bg-[#323232] rounded-full p-3 xl:p-4 text-[#FBD55B]">
                            <path fill="currentColor"
                                d="M12 11.5A2.5 2.5 0 0 1 9.5 9A2.5 2.5 0 0 1 12 6.5A2.5 2.5 0 0 1 14.5 9a2.5 2.5 0 0 1-2.5 2.5M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7"
                                stroke-width="2" stroke="transparent" />
                        </svg>
                    </div>
                    <div class="text-lg text-white xl:text-2xl">
                        <span class="font-bold">Location: </span> Brgy. Gredu, Panabo, Philippines
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="h-full pt-[5rem] pb-[12rem] overflow-hidden"
        style="background-image: radial-gradient(circle at 50% -20%, #2D0001 -15%, #2D0001 0%, #181818, #181818);">
        <div class="relative flex items-center justify-center mx-3 xl:w-full xl:mx-0">
            <div class="flex flex-col gap-5">
                <div class="flex flex-col mb-10 gap-7">
                    <div class="text-[#FBD55B] text-3xl xl:text-5xl font-bold text-center">
                        Leave a Reply!
                    </div>
                    <div class="flex items-center justify-center w-full text-lg text-center text-white xl:text-xl">
                        <div class="w-[75%]">
                            Don't worry, we won't spam you. We value your privacy and never share your details.
                        </div>
                    </div>
                </div>
                <form action="{{ route('store.message') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-col gap-10" id="contactForm">
                    @csrf
                    <div class="grid grid-cols-2 gap-5">
                        <div class="flex flex-col gap-2">
                            <div class="text-base text-white xl:text-lg">
                                Your Name <span class="text-[#FBD55B]">*</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <div class="relative flex items-center justify-center">
                                    <input required type='text' name="name" placeholder='e.g Juan Dela Cruz'
                                        class="w-full py-3 px-5 text-lg border border-white/30 text-white/70 rounded-full bg-[#373737] placeholder-white/50 placeholder:text-sm xl:placeholder:text-lg" />
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <div class="text-base text-white xl:text-lg">
                                Your Email Address <span class="text-[#FBD55B]">*</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <div class="relative flex items-center justify-center">
                                    <input required type='email' name="email" placeholder='e.g juandelacruz@gmail.com'
                                        class="w-full py-3 px-5 text-lg border border-white/30 text-white/70 rounded-full bg-[#373737] placeholder-white/50 placeholder:text-sm xl:placeholder:text-lg" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="text-base text-white xl:text-lg">
                            Subject <span class="text-[#FBD55B]">*</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <div class="relative flex items-center justify-center">
                                <input type='text' name="subject" placeholder='e.g School Donation'
                                    class="w-full py-3 px-5 text-lg border border-white/30 text-white/70 rounded-full bg-[#373737] placeholder-white/50 placeholder:text-sm xl:placeholder:text-lg" />
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="text-base text-white xl:text-lg">
                            Message <span class="text-[#FBD55B]">*</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <div class="relative flex items-center justify-center">
                                {{-- <textarea type='text' name="full" placeholder='e.g Juan Dela Cruz'
                                        class="w-full h-full py-3 px-5 text-lg border border-white/30 text-white/70 rounded-lg bg-[#373737] placeholder-white/50">
                                </textarea> --}}
                                <textarea required name="message" id="" cols="30" rows="10" placeholder='Type your message here...'
                                    class="w-full h-full py-3 px-5 text-lg border border-white/30 text-white/70 rounded-lg bg-[#373737] placeholder-white/50 placeholder:text-sm xl:placeholder:text-lg"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="g-recaptcha" data-sitekey="6Le1L7srAAAAANcwcEhcZOLv7-bx09zqJeP6PWbQ"
                            data-callback="verifyRecaptchaCallback" data-expired-callback="expiredRecaptchaCallback">
                        </div>

                        @if ($errors->has('g-recaptcha-response'))
                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                        @endif
                    </div>

                    <button id="submitBtn"
                        class="px-8 xl:px-10 py-2 rounded-full  w-fit
           bg-[#FBD55B] text-lg xl:text-xl font-medium transition duration-300 text-center
           hover:scale-105 
           disabled:bg-gray-500 disabled:text-gray-300 disabled:cursor-not-allowed disabled:hover:scale-100"
                        disabled>
                        Send Message
                    </button>

                </form>

            </div>
            <div class="absolute top-[2rem] -left-[6rem] overflow-hidden rounded-lg z-20 hidden xl:flex">
                <img src="{{ asset('assets/contactus-img1.png') }}" alt="" class="rounded-lg">
            </div>
            <div class="absolute top-[27rem] -left-[3rem] overflow-hidden rounded-lg z-10 hidden xl:flex">
                <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-[8rem]">
            </div>
            <div class="absolute -bottom-[5rem] -left-[4rem] overflow-hidden rounded-lg hidden xl:flex">
                <img src="{{ asset('assets/contactus-img3.png') }}" alt="">
            </div>
            <div class="absolute bottom-[3rem] -right-[8rem] overflow-hidden rounded-lg z-20 hidden xl:flex">
                <img src="{{ asset('assets/contactus-img2.png') }}" alt="" class="">
            </div>
            <div class="absolute top-[15rem] -right-[7rem] overflow-hidden rounded-lg z-10 hidden xl:flex">
                <img src="{{ asset('assets/bubble.png') }}" alt="" class="size-[28rem]">
            </div>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Initially disable button
        document.getElementById("submitBtn").disabled = true;

        // Enable when captcha verified
        function verifyRecaptchaCallback() {
            document.getElementById("submitBtn").disabled = false;
        }

        // Disable again if captcha expires
        function expiredRecaptchaCallback() {
            document.getElementById("submitBtn").disabled = true;
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: 'Captcha expired, please verify again.'
            });
        }

        // Handle success/error after form submission
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Message Sent!',
                text: "{{ session('success') }}",
                confirmButtonColor: 'green'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                confirmButtonColor: 'red'
            });
        @endif
    </script>


@endsection
