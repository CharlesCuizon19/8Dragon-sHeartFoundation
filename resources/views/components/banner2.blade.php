@props(['page', 'breadcrumbs'])

<div class="relative pt-[118px] lg:pt-0">
    <img src="{{ asset('assets/banner2-bg.png') }}" alt="" class="z-10 w-full lg:h-[20rem] xl:h-auto">
    <div class="absolute inset-0 z-20 flex items-center justify-center mt-[100px] lg:mt-32 xl:mt-0">
        <div class="flex flex-col text-center 2xl:mt-20 2xl:gap-10">
            <div class="text-2xl font-bold lg:text-5xl xl:text-8xl">
                {{ $page }}
            </div>
            <div class="text-sm font-semibold 2xl:text-xl">
                {{ $breadcrumbs }}
            </div>
        </div>
    </div>
</div>
