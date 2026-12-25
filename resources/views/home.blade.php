@extends('layouts.app')

@php
    $tel = 'tel:+' . $company['phone_link'];
@endphp

@push('head')
<link rel="preload" as="image" href="{{ asset('front-theme/assets/img/hero.jpg') }}" fetchpriority="high">
{{-- Temporary Christmas notice styles. Remove with the notice after one week. --}}
<style>
    .christmas-notice {
        position: relative;
        z-index: 20;
        padding: 1rem 0 0;
    }
    .christmas-notice__card {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 0.9rem;
        background: rgba(15, 23, 34, 0.72);
        padding: 1rem 1.1rem;
        box-shadow: 0 16px 30px -20px rgba(11, 11, 11, 0.8);
    }
    .christmas-notice__label {
        margin: 0;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #e4eaf1;
    }
    .christmas-notice__title {
        margin: 0.2rem 0 0;
        font-family: Sora, ui-sans-serif, system-ui, sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1.25;
        color: #fff;
    }
    .christmas-notice__copy {
        margin: 0.45rem 0 0;
        max-width: 42rem;
        font-size: 0.92rem;
        line-height: 1.55;
        color: #ececeb;
    }
    .christmas-notice .btn-call {
        width: 100%;
        justify-content: center;
    }
    @media (min-width: 640px) {
        .christmas-notice__card {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 1.25rem;
        }
        .christmas-notice .btn-call {
            width: auto;
            flex-shrink: 0;
        }
    }
    @media (min-width: 1024px) {
        .christmas-notice {
            padding-top: 1.25rem;
        }
        .christmas-notice__title {
            font-size: 1.4rem;
        }
    }
</style>
@endpush

@section('content')
{{-- Hero: full-bleed photo background --}}
<section class="hero-home" aria-label="{{ $company['name'] }}: 24/7 mobile tyre fitting">
    <div class="hero-home__bg"
         style="background-image: url('{{ asset('front-theme/assets/img/hero.jpg') }}');"
         aria-hidden="true"></div>
    <div class="hero-home__overlay" aria-hidden="true"></div>
    <div class="hero-home__grain" aria-hidden="true"></div>

    {{-- Temporary Christmas notice. Remove this block, and the matching styles above, after one week. --}}
    <section class="christmas-notice" aria-labelledby="christmas-notice-heading">
        <div class="container-site">
            <div class="christmas-notice__card">
                <div>
                    <p class="christmas-notice__label">Christmas Day</p>
                    <h2 id="christmas-notice-heading" class="christmas-notice__title">Merry Christmas. We are open.</h2>
                    <p class="christmas-notice__copy">To everyone celebrating, we wish you a happy Christmas. AK Quick Mobile Tyres is open today and through the festive week. If a tyre lets you down, call {{ $company['phone'] }}. A person answers, day or night, and we tell you the price before we set off.</p>
                </div>
                <a href="{{ $tel }}" class="btn-call">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Call {{ $company['phone'] }}
                </a>
            </div>
        </div>
    </section>

    <div class="container-site relative z-10 flex min-h-[inherit] flex-col justify-end py-14 sm:justify-center sm:py-16 lg:py-20">
        <div class="max-w-xl animate-fade-in-up sm:max-w-2xl lg:max-w-3xl">
            <p class="font-display text-sm font-semibold uppercase tracking-[0.22em] text-brand-100 sm:text-base">
                {{ $company['name'] }}
            </p>
            <h1 class="mt-4 font-display text-[1.85rem] font-extrabold leading-[1.12] tracking-tight text-white sm:mt-5 sm:text-5xl lg:text-6xl text-balance">
                24/7 Mobile Tyre Fitting in Crawley
            </h1>
            <div class="mt-5 flex flex-col gap-5 sm:mt-6">
            <p class="order-2 max-w-xl text-[15px] leading-relaxed text-ink-200 sm:order-1 sm:text-base sm:text-ink-300 lg:text-lg">
                {{ $company['short_name'] }} is a tyre company that comes to you in Crawley, West Sussex. We fit new and part worn tyres, repair punctures and remove locking wheel nuts at your home, your workplace or the roadside. Our phone is answered 24 hours a day, including nights and bank holidays. We tell you the full price before we set off.
            </p>
            <div class="order-1 flex flex-col gap-3 sm:order-2 sm:flex-row sm:items-center">
                <a href="{{ $tel }}" class="btn-call w-full justify-center px-8 py-3.5 text-base sm:w-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Call {{ $company['phone'] }}
                </a>
                <a href="#services" class="btn-secondary-invert w-full justify-center px-8 py-3.5 text-base sm:w-auto">View all services</a>
            </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats (below first viewport) --}}
<section class="stat-bar" aria-label="Key facts">
    <div class="container-site">
        <dl class="grid grid-cols-1 divide-y divide-ink-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            @foreach($stats as $stat)
            <div class="flex flex-col items-center justify-center px-4 py-6 text-center sm:py-8">
                <dt class="font-display text-2xl font-extrabold tracking-tight text-brand-500 sm:text-3xl">
                    {{ $stat['value'] }}{{ $stat['suffix'] ?? '' }}
                </dt>
                <dd class="mt-2 text-xs font-semibold uppercase tracking-[0.16em] text-ink-600">{{ $stat['label'] }}</dd>
            </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- Flat tyre --}}
<section class="section-padding bg-white" id="flat-tyre" aria-labelledby="flat-tyre-heading">
    <div class="container-site">
        <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-4">
                <p class="section-label">Stay safe</p>
                <h2 id="flat-tyre-heading" class="section-title text-balance">Flat Tyre: What to Do First</h2>
                <p class="mt-4 text-[15px] leading-relaxed text-ink-600 sm:text-lg">Get safe before you call anyone.</p>
                <a href="{{ $tel }}" class="btn-call mt-6 w-full sm:w-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Call {{ $company['phone'] }}
                </a>
            </div>
            <ol class="guide-steps sm:grid-cols-2 lg:col-span-8 lg:mt-0">
                <li><span class="min-w-0"><strong class="font-display text-ink-950">Pull over</strong> onto flat, firm ground and switch on your hazard lights.</span></li>
                <li><span class="min-w-0"><strong class="font-display text-ink-950">Get everyone out</strong> on the side away from traffic and stand well back from the road.</span></li>
                <li><span class="min-w-0"><strong class="font-display text-ink-950">Do not keep driving.</strong> A flat tyre can crush the sidewall, and a crushed sidewall cannot be repaired.</span></li>
                <li><span class="min-w-0"><strong class="font-display text-ink-950">Ring <a href="{{ $tel }}">{{ $company['phone'] }}</a>.</strong> Tell us where you are, what car you drive and the tyre size if you can see it.</span></li>
                <li class="is-alert sm:col-span-2"><span class="min-w-0"><strong class="font-display text-ink-950">On the M23 or any motorway,</strong> call your breakdown provider or National Highways first. Leave the car by the left hand door and wait behind the barrier. Never try to change a wheel on the hard shoulder. Ring us once you are somewhere safe.</span></li>
            </ol>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="section-padding bg-ink-50" id="services">
    <div class="container-site">
        <x-section-header
            title="Our Mobile Tyre Services"
            subtitle="Every service below comes to you. Pick the one that matches your problem, or call and we will work it out on the phone."
            :centered="false"
        />
        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $service)
            @php
                $blurb = $serviceBlurbs[$service['slug']] ?? null;
            @endphp
            <a href="{{ \App\Helpers\ServicesCatalog::url($service) }}" class="service-card group block h-full">
                <span class="service-icon" aria-hidden="true">
                    <i class="{{ $service['icon'] }}"></i>
                </span>
                <h3 class="mt-4 font-display text-lg font-bold tracking-tight text-ink-950">{{ $blurb['title'] ?? $service['title'] }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-ink-500">{{ $blurb['text'] ?? $service['short_description'] }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Recent Jobs --}}
@if(count($jobImages))
<section class="section-padding !pt-4 bg-white" id="recent-jobs" aria-labelledby="recent-jobs-heading">
    <div class="container-site">
        <h2 id="recent-jobs-heading" class="section-title !mt-0">Recent jobs</h2>
        <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
            @foreach($jobImages as $image)
            <figure class="aspect-[4/3] overflow-hidden rounded-lg bg-ink-100">
                <img src="{{ $image['src'] }}"
                     alt="{{ $image['alt'] }}"
                     class="h-full w-full object-cover transition duration-500 hover:scale-105"
                     loading="lazy"
                     decoding="async"
                     width="400"
                     height="300">
            </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Why Choose Us --}}
<section class="section-padding bg-white" id="why-us">
    <div class="container-site">
        <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="section-title !mt-0">Why drivers call us</h2>
                <ul class="mt-8 space-y-4">
                    @foreach($whyUs as $point)
                    <li class="flex items-start gap-3">
                        <span class="mt-2 h-2 w-2 shrink-0 bg-brand-500" aria-hidden="true"></span>
                        <span class="text-base text-ink-700 sm:text-lg">{{ $point }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <aside class="cta-panel" aria-labelledby="need-tyre-now">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-100">24/7 response</p>
                <p id="need-tyre-now" class="mt-3 font-display text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">Need a tyre now?</p>
                <p class="mt-3 text-brand-50/90">Tell us your location and tyre size. We do the rest.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ $tel }}" class="btn-on-brand w-full justify-center px-8 py-3.5 text-base sm:w-auto">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    Call {{ $company['phone'] }}
                </a>
                @if(!empty($company['google_business']))
                <a href="{{ $company['google_business'] }}" target="_blank" rel="noopener noreferrer" class="btn-secondary-invert w-full justify-center px-8 py-3.5 text-base sm:w-auto">
                    Find us on Google
                </a>
                @else
                <a href="{{ route('contact') }}" class="btn-secondary-invert w-full justify-center px-8 py-3.5 text-base sm:w-auto">
                    Contact us
                </a>
                @endif
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- How It Works --}}
<section class="section-padding bg-ink-50" id="how-it-works">
    <div class="container-site">
        <x-section-header title="How Our Mobile Tyre Fitting Works" />

        <figure class="mt-8 hidden overflow-hidden rounded-xl border border-brand-100 bg-white shadow-soft sm:mt-10 sm:block">
            <div>
                <img src="{{ asset('front-theme/assets/img/steps.jpg') }}"
                     alt="How it works: initial contact, we come to you, we fix the problem, then back on the road"
                     class="h-auto w-full object-contain object-top"
                     width="1400"
                     height="700"
                     loading="lazy"
                     decoding="async">
            </div>
            <figcaption class="sr-only">
                Four steps: Initial Contact, We Come To You, We Fix the Problem, Back on the Road.
            </figcaption>
        </figure>

        <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($process as $step)
            <li class="rounded-lg border border-brand-100 bg-white p-4 shadow-soft">
                <span class="font-display text-sm font-bold uppercase tracking-wider text-brand-500">Step {{ $step['step'] }}</span>
                <h3 class="mt-1 font-display text-base font-bold tracking-tight text-ink-950">{{ $step['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $step['description'] }}</p>
            </li>
            @endforeach
        </ol>
        <p class="mx-auto mt-8 max-w-3xl text-center text-base leading-relaxed text-ink-600">
            Have your locking wheel nut key ready. It is usually in the glovebox or the boot tool kit.
        </p>

        @include('home.guides')
    </div>
</section>

{{-- About --}}
<section class="section-padding bg-white" id="about">
    <div class="container-site">
        <div class="mx-auto max-w-3xl text-center">
            <p class="section-label">About us</p>
            <h2 class="section-title">About AK Quick Mobile Tyres</h2>
            <p class="mt-5 text-base leading-relaxed text-ink-600 sm:text-lg">
                {{ $company['short_name'] }} is a tyre service based in Crawley. We carry Goodyear and budget tyres. We use trolley jacks and impact tools, and we set wheel nuts to the correct torque. We tell you the price before we set off, and we tell you straight when a tyre cannot be repaired.
            </p>
            <a href="{{ route('about-us') }}" class="btn-secondary-outline mt-8">More about us</a>
        </div>
    </div>
</section>

{{-- Service Area --}}
<section class="section-padding bg-ink-50" id="service-area">
    <div class="container-site">
        <div class="max-w-2xl">
            <p class="section-label">Where we come to you</p>
            <h2 class="section-title text-balance">Our Service Areas</h2>
        </div>
        <div class="mt-8 grid items-stretch gap-4 sm:mt-10 md:grid-cols-2 lg:grid-cols-3">
            <article class="guide-card flex h-full flex-col">
                <h3 class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Crawley, RH10 and RH11</h3>
                <p class="guide-copy">We work across Crawley, in the RH10 and RH11 postcode areas. We also cover the town centre near County Mall and Crawley station, and the Manor Royal business area.</p>
                <p class="mt-5 text-xs font-semibold uppercase tracking-[0.14em] text-brand-500">Towns</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach(['Three Bridges', 'Pound Hill', 'Maidenbower', 'Tilgate', 'Furnace Green', 'Southgate', 'Northgate', 'West Green', 'Ifield', 'Langley Green', 'Broadfield', 'Bewbush'] as $place)
                    <li class="place-chip">{{ $place }}</li>
                    @endforeach
                </ul>
            </article>
            <article class="guide-card flex h-full flex-col">
                <h3 class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Nearby and on the road</h3>
                <p class="guide-copy">We reach nearby places, and we help drivers on the A23, the A264 and the A2011, and near M23 junctions 10 and 11, once you are in a safe place.</p>
                <p class="mt-5 text-xs font-semibold uppercase tracking-[0.14em] text-brand-500">Places</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach(['Horley', 'Pease Pottage', 'Handcross', 'Crawley Down', 'Copthorne', 'Horsham', 'East Grinstead'] as $place)
                    <li class="place-chip">{{ $place }}</li>
                    @endforeach
                </ul>
                <p class="mt-4 text-xs font-semibold uppercase tracking-[0.14em] text-brand-500">Roads</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach(['A23', 'A264', 'A2011', 'M23 J10', 'M23 J11'] as $place)
                    <li class="place-chip">{{ $place }}</li>
                    @endforeach
                </ul>
            </article>
            <article class="guide-card flex h-full flex-col md:col-span-2 lg:col-span-1">
                <h3 class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Gatwick Airport</h3>
                <p class="guide-copy">Near Gatwick Airport, car parks have their own rules, so check with the car park before you book a fitting there.</p>
            </article>
        </div>
    </div>
</section>

{{-- Workplace fitting --}}
<section class="section-padding bg-white" id="workplace" aria-labelledby="workplace-heading">
    <div class="container-site">
        <div class="overflow-hidden rounded-2xl border border-brand-100 shadow-soft lg:grid lg:grid-cols-5">
            <div class="bg-brand-500 p-6 text-white sm:p-8 lg:col-span-2 lg:p-10">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-100">At work</p>
                <h2 id="workplace-heading" class="mt-3 font-display text-2xl font-bold leading-tight tracking-tight text-balance sm:text-3xl">Workplace Tyre Fitting for Company Cars and Vans</h2>
            </div>
            <div class="bg-white p-6 sm:p-8 lg:col-span-3 lg:flex lg:flex-col lg:justify-center lg:p-10">
                <p class="text-[15px] leading-relaxed text-ink-700 sm:text-base">
                    If your car or van is parked at work, we can fit tyres there while you do your job. Manor Royal is Crawley's main business area, with offices, warehouses and depots. Vans need tyres with the right load rating, so we match the size and rating on the sidewall. Call {{ $company['phone'] }} to book several vehicles in one visit, and tell us where the van can park.
                </p>
                <a href="{{ $tel }}" class="btn-call mt-6 w-full sm:w-auto">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    Call {{ $company['phone'] }}
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Emergency CTA --}}
<section class="section-padding mesh-dark" id="emergency-cta">
    <div class="container-site">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="font-display text-[1.65rem] font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl text-balance">
                Book Your 24/7 Mobile Tyre Fitting Service
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-brand-50/90">
                Call {{ $company['phone'] }}. We answer 24 hours a day, 7 days a week. Or send the <a href="#quote" class="font-semibold text-white underline decoration-brand-300 underline-offset-2">quote form</a> with your location and tyre size, and we will reply with a price and an arrival time.
            </p>
            <a href="{{ $tel }}" class="btn-on-brand mt-8 w-full justify-center px-10 py-4 text-base sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call {{ $company['name'] }} now
            </a>
            <p class="mt-4 font-display text-xl font-bold text-white">{{ $company['phone'] }}</p>
            <p class="mx-auto mt-6 max-w-2xl text-sm leading-relaxed text-brand-50/80">
                {{ $company['short_name'] }}. Tyres fitted at your door in Crawley and nearby. Open 24 hours, 7 days a week. Phone: {{ $company['phone'] }}. Last updated: 11 November 2026.
            </p>
        </div>
    </div>
</section>

{{-- Contact strip --}}
<section class="section-padding bg-white" id="contact">
    <div class="container-site">
        <x-section-header
            title="Contact"
            subtitle="Need help now? Call us anytime. We are ready around the clock."
        />
        <div class="mx-auto mt-12 grid max-w-4xl gap-4 sm:grid-cols-2">
            <div class="service-card">
                <h3 class="font-display text-sm font-semibold uppercase tracking-wider text-ink-500">Phone · 24/7</h3>
                <a href="{{ $tel }}" class="mt-3 block font-display text-2xl font-bold text-ink-950 hover:text-brand-700">{{ $company['phone'] }}</a>
                <p class="mt-2 text-sm text-ink-500">{{ $company['availability'] }}</p>
            </div>
            <div class="service-card">
                <h3 class="font-display text-sm font-semibold uppercase tracking-wider text-ink-500">Service</h3>
                <p class="mt-3 text-lg font-semibold text-ink-950">Mobile: we come to you</p>
                <p class="mt-2 text-sm text-ink-500">{{ $company['address'] }}</p>
                @if(!empty($company['email']))
                <a href="mailto:{{ $company['email'] }}" class="mt-3 inline-block text-sm font-medium text-ink-950 underline decoration-brand-500 underline-offset-2">{{ $company['email'] }}</a>
                @endif
            </div>
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('contact') }}" class="btn-secondary-outline">Full contact page</a>
        </div>
    </div>
</section>

{{-- Quote request --}}
<x-quote-form id="quote" />

{{-- FAQ --}}
<section class="section-padding bg-ink-50" id="faq" x-data="faq()">
    <div class="container-site">
        <x-section-header
            title="Frequently Asked Questions About Our Tyre Services"
            subtitle="Quick answers before you call, or call us anytime for urgent help."
        />
        <div class="mx-auto mt-8 max-w-3xl space-y-3 sm:mt-10">
            @foreach($faqs as $index => $faq)
            <div class="overflow-hidden rounded-lg border border-ink-200 bg-white">
                <button type="button"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left"
                        @click="toggle({{ $index }})"
                        :aria-expanded="active === {{ $index }}">
                    <h3 class="m-0 min-w-0 flex-1 text-left text-base font-semibold leading-snug text-ink-950">{{ $faq['question'] }}</h3>
                    <svg class="h-5 w-5 shrink-0 text-brand-500 transition" :class="active === {{ $index }} && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === {{ $index }}" x-transition style="display: none;">
                    <p class="border-t border-ink-100 px-5 py-4 text-sm leading-relaxed text-ink-600">{{ $faq['answer'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
