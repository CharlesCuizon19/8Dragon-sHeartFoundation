@extends('layouts.app')

@section('title', 'Campaign Gallery')

@section('content')
    <x-banner2 page='Campaign Gallery' breadcrumbs="Home > Get Involve > Campaign Gallery" />

    <div class="my-20 space-y-20 lg:space-y-52">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 gap-10">
                @if ($campaign->campaign_gallery->type === 'vlog')
                    <div class="lg:mx-5 xl:mx-[12rem]">
                        {!! str_replace(
                            '<iframe',
                            '<iframe class="w-full 2xl:w-full h-[300px] lg:h-[592px] rounded-xl"',
                            $campaign->campaign_gallery->youtube_embed,
                        ) !!}
                    </div>
                @else
                    <div class="lg:mx-5 xl:mx-[12rem]">
                        <img src="{{ asset($campaign->campaign_gallery->contentImage->files->image_path) }}" alt=""
                            class="object-cover w-full">
                    </div>
                @endif


                <div class="text-start mx-3 lg:mx-5 xl:mx-[12rem] flex flex-col gap-5">
                    <div class="text-[#FBD55B] text-3xl font-bold">
                        {{ $campaign->title }}
                    </div>
                    <div class="text-white text-start">
                        <p class="text-sm leading-relaxed lg:text-xl">
                            {!! $campaign->context !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            @include('partials.discover-more')
        </div>
    </div>
@endsection
