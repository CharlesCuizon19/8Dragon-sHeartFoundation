@extends('layouts.app')

@section('title', 'News')


@section('content')
    <x-banner2 page='News' breadcrumbs="Home > News > {{ $blog->title }}" />

    <div class="container mx-auto mt-20 mb-40">
        <div class="grid grid-cols-6 gap-10">
            <div class="flex flex-col col-span-4 gap-24">
                <div class="flex flex-col overflow-hidden rounded-3xl">
                    <img src="{{ asset($blog->images->files->image_path) }}" alt="">
                    <div class="bg-[#222222] p-10 flex flex-col gap-8">
                        <div class="flex justify-between border-b border-white/40">
                            <div class="flex items-center gap-3 pb-3">
                                <img src="{{ asset('assets/calendar.png') }}" alt="Calendar" class="size-4">
                                <div class="text-lg underline text-[#FBD55B] kalam-regular">
                                    {{ \Carbon\Carbon::parse($blog->blog_date)->format('F j, Y') }}
                                </div>
                            </div>
                            <div class="flex items-center gap-5 pb-8">
                                <div class="text-lg font-semibold text-white">
                                    Share this:
                                </div>
                                <div class="flex gap-2">
                                    <a href="#" class="transition duration-300 cursor-pointer hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            class="h-10 p-2 text-white rounded-full bg-[#830800]">
                                            <path fill="currentColor"
                                                d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22 22 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202z" />
                                        </svg>
                                    </a>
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
                        </div>
                        <div class="flex flex-col">
                            <div class="pb-5 text-4xl font-semibold text-white">
                                {{ $blog->title }}
                            </div>
                            <div
                                class="first-letter:text-7xl custom-first-letter first-letter:font-bold first-letter:text-[#FBD55B] text-white first-letter:mr-3 first-letter:float-left  leading-relaxed">
                                {!! $blog->context !!}
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-8">
                            @foreach ($blog->blog_images as $item)
                                <div class="overflow-hidden rounded-xl">
                                    <img src="{{ asset($item->images->files->image_path) }}" alt="">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-10">
                    <div class="flex justify-between">
                        <div class="text-5xl font-semibold text-[#FBD55B]">
                            You may also like
                        </div>
                        <button onclick="window.location.href='{{ route('news.show') }}'"
                            class="flex items-center gap-2 px-4 py-2 transition duration-300 nextBtn rounded-xl hover:scale-105 bg-[#830800] text-white font-semibold">
                            <div class="text-2xl">All News</div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-8">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-miterlimit="10" stroke-width="1.5" d="m14 16l4-4m0 0l-4-4m4 4H6" />
                            </svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-8">
                        @foreach ($sortedBlogsByDate as $blog)
                            <button onclick="window.location.href='{{ route('news.details', ['id' => $blog->id]) }}'"
                                class="text-start flex flex-col w-full h-full max-w-[500px] cursor-pointer group">
                                <div class="overflow-hidden rounded-t-2xl">
                                    <img src="{{ asset($blog->images->files->image_path) }}" alt="{{ $blog->title }}"
                                        class="object-cover w-full transition duration-300 group-hover:scale-105">
                                </div>
                                <div class="bg-[#222222] flex flex-col flex-grow rounded-b-2xl">
                                    <div class="flex flex-col h-full divide-y divide-gray-700 p-7">
                                        <div class="flex items-center gap-3 pb-3">
                                            <img src="{{ asset('assets/calendar.png') }}" alt="Calendar" class="size-6">
                                            <div class="text-lg underline text-[#FBD55B] kalam-regular">
                                                {{ \Carbon\Carbon::parse($blog->blog_date)->format('F j, Y') }}
                                            </div>
                                        </div>
                                        <div class="flex flex-col flex-grow pt-3 space-y-5 text-white">
                                            <div class="text-2xl font-semibold">
                                                {{ $blog->title }}
                                            </div>
                                            <div class="flex-grow text-base text-wrap opacity-70">
                                                {{ $blog->desc }}
                                            </div>
                                            <div>
                                                <a href="{{ route('news.show', $blog->id) }}"
                                                    class="font-semibold leading-snug underline hover:text-[#FBD55B] transition duration-300">
                                                    Read More
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-span-2 space-y-10">
                <div class="flex flex-col max-h-[525px] overflow-y-auto rounded-2xl">
                    <div class="text-2xl font-medium text-[#FBD55B] p-8 bg-[#222222]">
                        Recent Post(s)
                    </div>
                    <div class="flex flex-col gap-5 px-8 pb-8 bg-[#222222]">
                        <div class="h-[1px] bg-[#FBD55B]"></div>
                        @foreach ($blogs as $blog)
                            <button onclick="window.location.href='{{ route('news.details', ['id' => $blog->id]) }}'"
                                class="flex items-center gap-3 py-3 text-start hover:bg-[#830800]/50 p-3 rounded-xl">
                                <div class="overflow-hidden rounded-xl">
                                    <img src="{{ asset($blog->images->files->image_path) }}" alt="{{ $blog->title }}"
                                        class="object-cover w-32 h-24">
                                </div>
                                <div class="flex flex-col">
                                    <div class="flex items-center gap-3 pb-3">
                                        <img src="{{ asset('assets/calendar.png') }}" alt="Calendar" class="size-4">
                                        <div class="text-sm underline text-[#FBD55B] kalam-regular">
                                            {{ \Carbon\Carbon::parse($blog->date)->format('F j, Y') }}
                                        </div>
                                    </div>
                                    <div class="text-lg font-medium text-white line-clamp-2">
                                        {{ $blog->title }}
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-col gap-5 p-8 bg-[#222222] rounded-2xl">
                    <div class="text-2xl font-medium text-[#FBD55B]">
                        Let's Make a Future
                    </div>
                    <div>
                        <img src="{{ asset('assets/make-future.png') }}" alt="Make a Future" class="rounded-2xl">
                    </div>
                    <div class="text-lg text-white">
                        <p class="leading-snug">
                            At 8 Dragon’s Heart Foundation, our mission is rooted in compassion and action—to help.
                        </p>
                    </div>
                    <a href="{{ route('donation.show') }}"
                        class="px-10 py-2 rounded-full bg-[#FBD55B] w-fit text-xl font-medium hover:scale-105 transition duration-300 text-center">
                        Donate Now
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
