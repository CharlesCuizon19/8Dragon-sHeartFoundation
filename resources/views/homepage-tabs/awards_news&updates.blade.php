<div class="h-auto space-y-20">
    <div class="container mx-auto space-y-10 py-28">
        <div class="flex justify-center" data-aos="zoom-in" data-aos-duration="1000">
            <div class="flex items-center gap-2">
                <img src="{{ asset('assets/logo-yellow.png') }}" alt="">
                <div class="text-2xl italic underline text-[#FBD55B] kalam-regular">
                    Awards and Recognitions
                </div>
            </div>
        </div>
        <div class="grid items-center grid-cols-4 lg:grid-cols-8" data-aos="zoom-in" data-aos-duration="1000">
            <img src="{{ asset('assets/award1.png') }}" alt="">
            <img src="{{ asset('assets/award2.png') }}" alt="">
            <img src="{{ asset('assets/award3.png') }}" alt="">
            <img src="{{ asset('assets/award4.png') }}" alt="">
            <img src="{{ asset('assets/award5.png') }}" alt="">
            <img src="{{ asset('assets/award6.png') }}" alt="">
            <img src="{{ asset('assets/award7.png') }}" alt="">
            <img src="{{ asset('assets/award8.png') }}" alt="">
        </div>
    </div>
    <div class="h-full bg-no-repeat bg-cover xl:pb-36"
        style="background-image: url({{ asset('assets/news&updates-bg.png') }})">
        <div class="flex justify-center" data-aos="zoom-in" data-aos-duration="1000">
            <div class="flex items-center gap-2">
                <img src="{{ asset('assets/logo-yellow.png') }}" alt="">
                <div class="text-2xl italic underline text-[#FBD55B] kalam-regular">
                    News & Update
                </div>
            </div>
        </div>
        <div class="mb-16 font-bold text-center text-white lg:text-5xl xl:text-7xl" data-aos="zoom-in"
            data-aos-duration="1000">
            Stories of Change
        </div>
        <div class="container mx-auto" data-aos="zoom-in" data-aos-duration="1000">
            @if ($blogs)
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                    @foreach ($blogs as $blog)
                        <div onclick="window.location.href='{{ route('news.details', ['id' => $blog->id]) }}'"
                            class="xl:w-[500px] group flex flex-col h-full cursor-pointer">
                            <div class="overflow-hidden rounded-t-2xl">
                                <img src="{{ asset($blog->images->files->image_path) }}" alt=""
                                    class="object-cover w-full transition duration-300 group-hover:scale-105">
                            </div>
                            <div class="bg-[#222222] flex flex-col flex-grow rounded-b-2xl">
                                <div class="flex flex-col h-full divide-y divide-gray-700 p-7">
                                    <div class="flex items-center gap-3 pb-3">
                                        <img src="{{ asset('assets/calendar.png') }}" alt="">
                                        <div class="text-lg underline text-[#FBD55B] kalam-regular">
                                            {{ \Carbon\Carbon::parse($blog->blog_date)->format('F j, Y') }}
                                        </div>
                                    </div>
                                    <div class="flex flex-col flex-grow pt-3 space-y-5 text-white">
                                        <div class="text-2xl">
                                            {{ $blog->title }}
                                        </div>
                                        <div class="flex-grow text-base text-wrap opacity-70 line-clamp-2">
                                            {!! $blog->context !!}
                                        </div>
                                        <div>
                                            <button class="font-semibold leading-snug underline">
                                                read more
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex items-center justify-center w-full my-48 text-center">
                    <div class="flex items-center justify-center px-10 py-2 font-bold bg-white rounded-xl">
                        No news available...
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
