@extends('layouts.app')

@section('title', 'About Us')

@php
    $awards = [
        (object) [
            'img' => 'assets/award1.png',
            'title' => 'Plaque of Recognition',
            'subtitle' => 'ZUMBASTIC',
            'description' =>
                'In grateful recognition of their contribution to the success of ZUMBASTIC Zumba Marathon for a Cause 2024. Given this 15th day of October 2024 at Bislig City Cultural and Sports Center, Poblacion, Bislig City.',
        ],
        (object) [
            'img' => 'assets/award2.png',
            'title' => 'Certificate of Excellence',
            'subtitle' => 'Community Service',
            'description' =>
                'Awarded for outstanding contributions in community volunteer service and initiatives that benefited the local residents.',
        ],
        (object) [
            'img' => 'assets/award3.png',
            'title' => 'Outstanding Achievement',
            'subtitle' => 'Sports Development',
            'description' =>
                'For promoting active lifestyles and sportsmanship through grassroots programs and citywide events.',
        ],
        (object) [
            'img' => 'assets/award4.png',
            'title' => 'Leadership Award',
            'subtitle' => 'Youth Empowerment',
            'description' =>
                'Recognized for empowering the youth through leadership programs and educational activities.',
        ],
    ];
@endphp

@section('content')
    <x-banner2 page='About Us' breadcrumbs="Home > About Us" />
    <div class="grid grid-cols-1 overflow-hidden">


        <div>
            @include('about-us tabs.who_we_are')
        </div>

        <div>
            @include('about-us tabs.mission_vision')
        </div>

        <div>
            @include('about-us tabs.awards&recognitions')
        </div>

        <div>
            @include('about-us tabs.what_we_do')
        </div>

        <div>
            @include('about-us tabs.videotab')
        </div>
    </div>

@endsection
