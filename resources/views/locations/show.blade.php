@extends('layouts.app')

@php
    $tel = 'tel:+' . config('company.phone_link');
    $servicesHero = asset('front-theme/assets/img/services_hero.png');
    $isHarrow = $location['slug'] === 'harrow-london';
    $isDorking = $location['slug'] === 'dorking';
    $isGatwick = $location['slug'] === 'gatwick';
    $isHorsham = $location['slug'] === 'horsham';
    $isRedhill = $location['slug'] === 'redhill';
    $isWorthing = $location['slug'] === 'worthing';
    $isGuildford = $location['slug'] === 'guildford';
    $isMaidstone = $location['slug'] === 'maidstone';
    $isEastbourne = $location['slug'] === 'eastbourne';
    $isPortsmouth = $location['slug'] === 'portsmouth';
    $isEastGrinstead = $location['slug'] === 'east-grinstead';
    $isLongform = $isHarrow || $isDorking || $isGatwick || $isHorsham || $isRedhill || $isWorthing || $isGuildford || $isMaidstone || $isEastbourne || $isPortsmouth || $isEastGrinstead;
    $heroTitle = $location['title'];
    if ($isHarrow) {
        $heroTitle = 'Mobile Tyre Help in Harrow: AK Team That comes to you';
    } elseif ($isDorking) {
        $heroTitle = 'Mobile Tyre Fitting in Dorking: Help in the Surrey Hills, Sent from Crawley';
    } elseif ($isGatwick) {
        $heroTitle = 'Mobile Tyre Fitting at Gatwick: Tyre and Battery Help Minutes from the Airport';
    } elseif ($isHorsham) {
        $heroTitle = 'Mobile Tyre Fitting in Horsham: Quick, Convenient and Right at Your Door';
    } elseif ($isRedhill) {
        $heroTitle = 'Mobile Tyre Fitting in Redhill: Day or Night, We Come to You';
    } elseif ($isWorthing) {
        $heroTitle = 'Mobile Tyre Fitting in Worthing: From the Seafront to the South Downs';
    } elseif ($isGuildford) {
        $heroTitle = 'Mobile Tyre Fitting in Guildford: From the High Street to the Hog\'s Back';
    } elseif ($isMaidstone) {
        $heroTitle = 'Mobile Tyre Fitting in Maidstone: We Drive to You in Kent';
    } elseif ($isEastbourne) {
        $heroTitle = 'Mobile Tyre Fitting in Eastbourne: A Van at Your Door on the Sussex Coast';
    } elseif ($isPortsmouth) {
        $heroTitle = 'Mobile Tyre Fitting in Portsmouth: Help on the Island City and Beyond';
    } elseif ($isEastGrinstead) {
        $heroTitle = 'Mobile Tyre Fitting in East Grinstead: A Local Van, Day and Night';
    }
@endphp

@section('content')
<x-page-hero
    :title="$heroTitle"
    :image="$servicesHero"
    position="center"
    :heading-class="$isLongform ? 'font-display text-[1.65rem] font-bold leading-[1.15] tracking-tight text-white sm:text-3xl lg:text-4xl' : 'font-display text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl'"
    :breadcrumb="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Locations', 'url' => route('locations')],
        ['label' => $location['title'], 'url' => \App\Helpers\LocationsCatalog::url($location)],
    ]"
>
    @if($isHarrow)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Stuck in Harrow with a tyre problem? {{ config('company.short_name') }} is a mobile tyre company covering drivers across Harrow and the HA postcode areas. Our phone is answered 24 hours a day, 7 days a week. Tell us your postcode, the road you are on and what has happened, and we will arrange for the member of our team nearest to you to reach you. We give you the price and a realistic arrival time before anyone sets off. Contact us first and we will organise nearby support. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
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
    @elseif($isDorking)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">A flat tyre on a hill lane is a long way from the nearest garage. {{ config('company.short_name') }} is a Crawley business, and our van drives out to Dorking, Westcott, Brockham and the villages around them. We fit and fix tyres on your drive, at your workplace, in a car park or at a safe spot beside the road. A real person picks up our phone at any hour, every day of the week. You hear the price and an arrival time before the van leaves. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Based in Crawley, about 14 miles from Dorking</li>
                    <li>Phone answered day and night, bank holidays too</li>
                    <li>Price agreed before we travel</li>
                    <li>Town streets, village lanes and hill car parks</li>
                    <li>An arrival time you can plan around, given on the call</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isGatwick)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">You land after a long trip, walk to the car park and find a flat tyre. Or you are about to leave for a flight and the car will not move. Our van comes to your car at the airport area, at a hotel, at work or beside the road nearby. A real person answers our phone at any hour, every day of the week. You hear the price and an arrival time before we set off. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Calls answered at night, at weekends and on bank holidays</li>
                    <li>Usual arrival time 30 to 60 minutes</li>
                    <li>Price agreed before we travel</li>
                    <li>Help for travellers, airport staff and local drivers</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isHorsham)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">A flat tyre rarely picks a good moment. Maybe you are at the Carfax on market day, on the A24 at rush hour or on a dark lane near Rusper. We run {{ config('company.short_name') }} from Crawley, and Horsham is one of our nearest towns. Our van comes to your home, your work, a car park or a safe patch of verge. Someone picks up the phone day and night, all week long. Before we leave, you know the cost and the time we expect to arrive. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Staffed phone line through the night and on bank holidays</li>
                    <li>We usually arrive within 30 to 60 minutes</li>
                    <li>Cost confirmed before the van leaves</li>
                    <li>Help in the town, in villages and on main roads</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isRedhill)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Your tyre goes soft near the station, in the Belfry car park or on the A23 on the way to work. Our van comes to your home, your office, a car park or a safe spot by the kerb. Every call is answered by a person, at any hour, on any day. We tell you the price and our expected arrival time before the van moves. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Someone answers through the night and on bank holidays</li>
                    <li>Most arrivals take 30 to 60 minutes</li>
                    <li>You approve the price before we travel</li>
                    <li>We work in town, in the suburbs and on main roads</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isWorthing)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">A flat tyre on Marine Parade, on the A27 or on a lane below Cissbury Ring is no fun for anyone. Our van drives out to Worthing and the places around it. We come to your home, your workplace, a car park or a safe patch of verge. Our phone is picked up by a real voice whatever the hour. You hear the price and a believable arrival time before we drive off. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Calls are taken at night and on bank holidays</li>
                    <li>Nothing starts until you agree the price</li>
                    <li>A truthful arrival time on every call</li>
                    <li>Town streets, the seafront and the Downs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isGuildford)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">A tyre that fails on the Hog's Back, in a hospital car park or on a one way street in the town centre needs help quickly. {{ config('company.short_name') }} works from Crawley, and our van drives out to Guildford and the villages around it. We come to your house, your workplace, a car park or a safe patch of kerb. Our phone is answered by a person at every hour. You hear the price and a realistic arrival time before the van moves. Call <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>.</p>
                <ul class="mt-4 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>We take calls overnight and on bank holidays</li>
                    <li>No work starts until you accept the price</li>
                    <li>An honest arrival time each time you ring</li>
                    <li>We cover the centre, suburbs, villages and hills</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isMaidstone)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Got a flat tyre in Maidstone? Call {{ config('company.short_name') }} on <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>. We bring a fitting van to your home, your workplace or the roadside, and we tell you the price before we add any travel. We answer the phone at any hour of the day or night.</p>
                <p class="mt-4 text-[15px] font-semibold leading-relaxed sm:text-base lg:text-lg">Here is what you get:</p>
                <ul class="mt-2 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Mobile tyre fitting at your door, in a car park or at the roadside in Maidstone and the villages around it</li>
                    <li>Emergency callouts, new tyres, puncture repair and more, all from one van</li>
                    <li>A price before travel, so there are no surprises when we arrive</li>
                    <li>A real person on the phone, day or night</li>
                    <li>An honest arrival time, because our base is in Crawley, West Sussex</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isEastbourne)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Flat tyre in Eastbourne? Ring {{ config('company.short_name') }}, <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>. We send a fitting van to your drive, your work car park or the side of the road, and you hear the price before we add any travel. Our phone is answered at any hour.</p>
                <p class="mt-4 text-[15px] font-semibold leading-relaxed sm:text-base lg:text-lg">What you can expect from us:</p>
                <ul class="mt-2 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Mobile tyre fitting where your car is, from the seafront to the villages inland</li>
                    <li>New tyres, puncture repair, emergency callouts and more from one van</li>
                    <li>The price first, so you can say yes or no before we set off</li>
                    <li>A person on the phone day and night</li>
                    <li>A straight answer on timing, because we drive out from Crawley in West Sussex</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isPortsmouth)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Tyre gone flat in Portsmouth? Phone {{ config('company.short_name') }}: <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a>. Our van comes to your street, your workplace or a safe spot at the roadside, and we quote the price before any travel is added. A real person answers the phone, whatever the hour.</p>
                <p class="mt-4 text-[15px] font-semibold leading-relaxed sm:text-base lg:text-lg">Here is what we offer:</p>
                <ul class="mt-2 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Mobile tyre fitting on your driveway, at work or beside the road in and around Portsmouth</li>
                    <li>New tyres, puncture repair, emergency callouts and more, all in one visit</li>
                    <li>A price up front, so you can decide before a van leaves</li>
                    <li>Calls answered day and night</li>
                    <li>A frank arrival time, since our vans start out from Crawley in West Sussex</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-on-brand order-1 mb-5 w-full sm:order-2 sm:mb-0 sm:mt-6 sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ config('company.phone') }}
            </a>
        </div>
    @elseif($isEastGrinstead)
        <div class="flex flex-col">
            <div class="order-2 sm:order-1">
                <p class="text-[15px] font-normal leading-relaxed sm:text-base lg:text-lg">Tyre let you down in East Grinstead? Dial <a href="{{ $tel }}" class="whitespace-nowrap font-semibold text-white underline decoration-white/40 underline-offset-2">{{ config('company.phone') }}</a> for {{ config('company.short_name') }}. Crawley is just down the road from you, so a fitting van can get to your street, your office car park or a safe layby without a long wait. We state the price before we add any travel, and a person answers at every hour.</p>
                <p class="mt-4 text-[15px] font-semibold leading-relaxed sm:text-base lg:text-lg">What this means for you:</p>
                <ul class="mt-2 space-y-2 text-[15px] leading-relaxed sm:text-base lg:text-lg">
                    <li>Mobile tyre fitting outside your home in East Grinstead and the villages nearby</li>
                    <li>Fresh tyres, repairs, breakdown help and battery rescue from a single van</li>
                    <li>The cost named first, so nothing is a surprise</li>
                    <li>A live voice on the line round the clock</li>
                    <li>Our usual arrival is 30 to 60 minutes here, and the exact time is confirmed when you ring</li>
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
@elseif($isDorking)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.dorking')
    </div>
</section>
@elseif($isGatwick)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.gatwick')
    </div>
</section>
@elseif($isHorsham)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.horsham')
    </div>
</section>
@elseif($isRedhill)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.redhill')
    </div>
</section>
@elseif($isWorthing)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.worthing')
    </div>
</section>
@elseif($isGuildford)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.guildford')
    </div>
</section>
@elseif($isMaidstone)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.maidstone')
    </div>
</section>
@elseif($isEastbourne)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.eastbourne')
    </div>
</section>
@elseif($isPortsmouth)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.portsmouth')
    </div>
</section>
@elseif($isEastGrinstead)
<section class="section-padding bg-ink-50">
    <div class="container-site">
        @include('locations.partials.east-grinstead')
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
        @elseif($isDorking)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Stuck near Dorking and need a tyre fitter?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Ring {{ config('company.phone') }} at any hour. Give us the lane, the village and the problem. We answer with a price and a time, and only then do we drive out.</p>
        @elseif($isGatwick)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need a mobile tyre fitter at Gatwick?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Ring {{ config('company.phone') }} at any hour. Name the terminal, the car park or the road, and say what has gone wrong. We reply with a price and a time, then we drive out.</p>
        @elseif($isHorsham)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Horsham?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Ring {{ config('company.phone') }} whatever the hour. Give us the road, the village or the car park and tell us the problem. We answer with a price and a time, and then the van sets off.</p>
        @elseif($isRedhill)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Redhill?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Ring {{ config('company.phone') }} at any time. Tell us the road, the estate or the car park, plus the problem. We reply with a price and a time, and the van heads your way.</p>
        @elseif($isWorthing)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Worthing?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Ring {{ config('company.phone') }} whenever you need us. Name the road, the district or the car park and describe the fault. A price and a time come back to you, and then we drive over.</p>
        @elseif($isGuildford)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Guildford?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Ring {{ config('company.phone') }} at any hour. Say where you are and what has gone wrong. A price and a time come back to you, then the van heads to Guildford.</p>
        @elseif($isMaidstone)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Maidstone?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Stuck with a flat tyre in Maidstone? Call {{ config('company.short_name') }} on {{ config('company.phone') }}. Tell us where you are, and we will give you a price and an honest arrival time.</p>
        @elseif($isEastbourne)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Eastbourne?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Flat tyre in Eastbourne right now? Phone {{ config('company.short_name') }}, {{ config('company.phone') }}. Share your location and you get a price and a true arrival time.</p>
        @elseif($isPortsmouth)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in Portsmouth?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Flat tyre in Portsmouth right now? Ring {{ config('company.short_name') }}, {{ config('company.phone') }}. Tell us your location and we will quote a price and a candid arrival time.</p>
        @elseif($isEastGrinstead)
        <h2 class="font-display text-2xl font-bold tracking-tight text-white text-balance sm:text-3xl">Need mobile tyre fitting in East Grinstead?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">Flat tyre in East Grinstead at this moment? Phone {{ config('company.short_name') }}, {{ config('company.phone') }}. Share your location and we will quote a price and a clear arrival time.</p>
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
