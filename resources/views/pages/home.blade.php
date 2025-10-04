@extends('layouts.app')

@section('title', 'Home')


@php
    $images = [
        (object) [
            'img' => 'assets/gallery-img1.png',
        ],
        (object) [
            'img' => 'assets/gallery-img2.png',
        ],
        (object) [
            'img' => 'assets/gallery-img3.png',
        ],
        (object) [
            'img' => 'assets/gallery-img4.png',
        ],
        (object) [
            'img' => 'assets/gallery-img5.png',
        ],
        (object) [
            'img' => 'assets/gallery-img1.png',
        ],
        (object) [
            'img' => 'assets/gallery-img2.png',
        ],
        (object) [
            'img' => 'assets/gallery-img3.png',
        ],
        (object) [
            'img' => 'assets/gallery-img4.png',
        ],
        (object) [
            'img' => 'assets/gallery-img5.png',
        ],
    ];
@endphp
@php
    $images2 = [
        (object) [
            'img' => 'assets/gallery-img6.png',
        ],
        (object) [
            'img' => 'assets/gallery-img7.png',
        ],
        (object) [
            'img' => 'assets/gallery-img8.png',
        ],
        (object) [
            'img' => 'assets/gallery-img9.png',
        ],
        (object) [
            'img' => 'assets/gallery-img6.png',
        ],
        (object) [
            'img' => 'assets/gallery-img7.png',
        ],
        (object) [
            'img' => 'assets/gallery-img8.png',
        ],
        (object) [
            'img' => 'assets/gallery-img9.png',
        ],
        (object) [
            'img' => 'assets/gallery-img6.png',
        ],
        (object) [
            'img' => 'assets/gallery-img7.png',
        ],
        (object) [
            'img' => 'assets/gallery-img8.png',
        ],
        (object) [
            'img' => 'assets/gallery-img9.png',
        ],
    ];
@endphp

@section('content')
    <div class="grid grid-cols-1">
        <x-banner :bannerData="$banners" />

        <div class="h-full"
            style="background-image: radial-gradient(circle at 50% 150%, #2D0001 30%, #2D0001 40%, #181818, #181818);">
            @include('homepage-tabs.aboutus')
        </div>

        <div class="bg-cover min-h-[35rem] bg-yellow-100"
            style="background-image: url({{ asset('assets/bg-rectangle.png') }});">
            @include('homepage-tabs.numbersthatmatter')
        </div>

        <div class="h-full"
            style="background-image: radial-gradient(circle at 50% -50%, #2D0001 30%, #2D0001 40%, #181818, #181818);">
            @include('homepage-tabs.awards_news&updates')
        </div>

        <div class="h-full overflow-hidden">
            @include('homepage-tabs.gallery')
        </div>
    </div>

    <style>
        .swiper-container {
            width: 100%;
            height: 400px;
            padding: 20px 0;
        }

        .swiper-container-gallery {
            width: 100%;
            height: 250px;
            padding: 20px 0;
        }

        @media (min-width: 768px) {
            .swiper-container-gallery {
                height: 400px;
            }
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .swiper-button-prev,
        .swiper-button-next {
            color: #fff;
        }

        .swiper-pagination-bullet {
            background: #fff;
        }
    </style>

    <script>
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            effect: "slide",
            speed: 1000,
            navigation: {
                nextEl: ".swiper-button-next-custom",
                prevEl: ".swiper-button-prev-custom",
            },
            pagination: {
                el: ".custom-pagination",
                clickable: true,
                renderBullet: function(index, className) {
                    return '<div class="' + className + ' custom-dot" data-index="' + index + '"></div>';
                },
                bulletClass: 'custom-dot',
                bulletActiveClass: 'active',
            },
        });

        // Sync custom dots with active slide
        swiper.on('slideChange', function() {
            const activeIndex = swiper.realIndex;
            document.querySelectorAll('.custom-dot').forEach(dot => {
                dot.classList.remove('active');
                if (parseInt(dot.getAttribute('data-index')) === activeIndex) {
                    dot.classList.add('active');
                }
            });
        });

        document.addEventListener('alpine:init', () => {
            Alpine.data('image1Swiper', (images) => ({
                images: images,
                swiperInstance: null,
                rafId: null,
                speed: 1.0,
                translate: 0,

                init() {
                    this.$nextTick(() => {
                        this.swiperInstance = new Swiper(this.$el, {
                            slidesPerView: 3,
                            spaceBetween: 30,
                            loop: true,
                            freeMode: true,
                            freeModeMomentum: false,
                            allowTouchMove: true,
                            simulateTouch: true,
                            pagination: {
                                el: this.$el.querySelector('.swiper-pagination'),
                                clickable: false,
                            },
                            navigation: {
                                nextEl: this.$el.querySelector('.swiper-button-next'),
                                prevEl: this.$el.querySelector('.swiper-button-prev'),
                            },
                            breakpoints: {
                                0: {
                                    slidesPerView: 2
                                },
                                640: {
                                    slidesPerView: 3
                                },
                                1024: {
                                    slidesPerView: 4
                                },
                                1280: {
                                    slidesPerView: 5
                                },
                            },
                        });

                        this.animate();
                    });
                },

                animate() {
                    this.translate -= this.speed;

                    if (this.translate < this.swiperInstance.maxTranslate()) {
                        this.translate = 0;
                    }

                    this.swiperInstance.setTranslate(this.translate);

                    this.rafId = requestAnimationFrame(() => this.animate());
                },

                destroy() {
                    if (this.rafId) cancelAnimationFrame(this.rafId);
                    if (this.swiperInstance) {
                        this.swiperInstance.destroy(true, true);
                        this.swiperInstance = null;
                    }
                },
            }));
        });

        document.addEventListener('alpine:init', () => {
            Alpine.data('image2Swiper', (images2) => ({
                images2: images2,
                swiperInstance: null,
                rafId: null,
                speed: 1.0,
                translate: 0,

                init() {
                    this.$nextTick(() => {
                        this.swiperInstance = new Swiper(this.$el, {
                            slidesPerView: 0,
                            spaceBetween: 30,
                            loop: true,
                            freeMode: true,
                            freeModeMomentum: false,
                            allowTouchMove: true,
                            simulateTouch: true,
                            pagination: {
                                el: this.$el.querySelector('.swiper-pagination2'),
                                clickable: false,
                            },
                            navigation: {
                                nextEl: this.$el.querySelector('.swiper-button-next'),
                                prevEl: this.$el.querySelector('.swiper-button-prev'),
                            },
                            breakpoints: {
                                0: {
                                    slidesPerView: 1
                                },
                                640: {
                                    slidesPerView: 2
                                },
                                1024: {
                                    slidesPerView: 2
                                },
                                1280: {
                                    slidesPerView: 3
                                },
                            },
                        });

                        this.animate();
                    });
                },

                animate() {
                    this.translate += this.speed;

                    // When translate exceeds the "minTranslate" (usually 0),
                    // reset back to maxTranslate (the far left position)
                    if (this.translate > this.swiperInstance.minTranslate()) {
                        this.translate = this.swiperInstance.maxTranslate();
                    }

                    this.swiperInstance.setTranslate(this.translate);

                    this.rafId = requestAnimationFrame(() => this.animate());
                },

                destroy() {
                    if (this.rafId) cancelAnimationFrame(this.rafId);
                    if (this.swiperInstance) {
                        this.swiperInstance.destroy(true, true);
                        this.swiperInstance = null;
                    }
                },
            }));
        });
    </script>
@endsection
