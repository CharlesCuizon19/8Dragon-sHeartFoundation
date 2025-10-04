@extends('layouts.app')

@section('title', 'Donation')

@section('content')
    <x-banner2 page='Donation' breadcrumbs="Home > Get Involved > Donation" />

    <div class="flex flex-col items-center justify-center gap-10 py-20">
        <div class="text-[#FBD55B] text-3xl xl:text-5xl font-bold">
            Make a Difference Today
        </div>
        <div class="w-auto  xl:w-[30%] text-center">
            <p class="text-lg leading-relaxed text-white xl:text-xl">
                Your donation helps us support students in need — whether through scholarships or providing essential school
                supplies. Every contribution counts.
            </p>
        </div>
        <x-donate />
    </div>

@endsection
