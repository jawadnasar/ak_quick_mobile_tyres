@extends('layouts.app')

@php
    $tel = 'tel:+' . config('company.phone_link');
    $servicesHero = asset('front-theme/assets/img/services_hero.png');
    $isHarrow = $location['slug'] === 'harrow-london';
@endphp

@section('content')
<x-page-hero
    :title="$isHarrow ? 'Mobile Tyre Help in Harrow: A Crawley Team That Comes to You' : $location['title']"
    :image="$servicesHero"
    position="center"
    :heading-class="$isHarrow ? 'font-display text-[1.65rem] font-bold leading-[1.15] tracking-tight text-white sm:text-3xl lg:text-4xl' : 'font-display text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl'"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Locations', 'url' => route('locations')],
        ['label' => $location['title'], 'url' => \App\Helpers\LocationsCatalog::url($location)],
    ]"
>
    @if($isHarrow)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Stuck in Harrow with a tyre problem? {{ config('company.short_name') }} is a mobile tyre company based in Crawley, West Sussex, and we travel to drivers across Harrow and the HA postcode areas. Our phone is answered 24 hours a day, 7 days a week. Tell us your postcode, the road you are on and what has happened. We give you the price and a realistic arrival time before we set off. We are not parked round the corner, and we will not pretend to be. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>We come to Harrow from our Crawley base</li>
                    <li>Phone answered day and night, including bank holidays</li>
                    <li>Price confirmed before we travel</li>
                    <li>An honest arrival time, given on the call</li>
                    <li>Home, work, car park or a safe roadside spot</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @else
        {{ $location['short_description'] }}
    @endif
</x-page-hero>

@if($isHarrow)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.harrow-london')
    </div>
</section>
@else
<section class="section-padding bg-ink-50">
    <div class="container-site">
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="font-display text-2xl font-bold tracking-tight text-ink-950">Services in {{ $location['title'] }}</h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-600 sm:text-base">{{ config('company.short_name') }} comes to you in {{ $location['title'] }}. Call {{ config('company.phone') }} and we confirm the price before we travel.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach($services as $service)
                    <a href="{{ \App\Helpers\ServicesCatalog::url($service) }}" class="service-card group block">
                        <div class="flex items-start justify-between gap-3">
                            <span class="service-icon" aria-hidden="true">
                                <i class="{{ $service['icon'] }}"></i>
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-500">{{ $service['category'] }}</span>
                        </div>
                        <h3 class="mt-4 font-display text-lg font-bold tracking-tight text-ink-950">{{ $service['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $service['short_description'] }}</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-500">
                            View details
                            <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1" aria-hidden="true"></i>
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="card sticky top-24">
                    <h2 class="font-display text-lg font-semibold tracking-wide text-ink-950">Need help in {{ $location['title'] }}?</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-500">Call now for mobile attendance. Clear pricing before we set off.</p>
                    <a href="{{ $tel }}" class="btn-call mt-6 w-full justify-center">Call {{ config('company.phone') }}</a>
                    <a href="{{ route('contact') }}" class="btn-secondary mt-3 w-full justify-center">Send a message</a>
                    <a href="{{ route('locations') }}" class="btn-ghost mt-2 w-full justify-center">All locations</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<section class="section-padding mesh-dark">
    <div class="container-site text-center">
        @if($isHarrow)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Call for help in Harrow</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Call {{ config('company.phone') }}, day or night. Tell us your postcode, the road and what has happened. We quote the price and the arrival time before we set off.</p>
        @else
        <h2 class="font-display text-2xl font-bold tracking-tight text-white sm:text-3xl">Book mobile help in {{ $location['title'] }}</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Call {{ config('company.phone') }}. We answer 24 hours a day, 7 days a week. Tell us the vehicle and where you are. We give you a price and an arrival time before we travel.</p>
        @endif
        <a href="{{ $tel }}" class="btn-on-brand mt-6">
            <i class="fa-solid fa-phone" aria-hidden="true"></i>
            Call {{ config('company.phone') }}
        </a>
        <div class="mt-4 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
            <a href="{{ route('home') }}" class="btn-secondary-invert w-full sm:w-auto">AK Quick Mobile Tyres</a>
            <a href="{{ route('contact') }}" class="btn-secondary-invert w-full sm:w-auto">Contact us</a>
        </div>
    </div>
</section>
@endsection
