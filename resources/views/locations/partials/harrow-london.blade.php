<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Harrow?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. We confirm the price and a realistic arrival time before we set off.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>Harrow at a glance</h2>
        <p class="guide-copy">Harrow is a London borough in west and north west London. Its main town centre is Harrow itself, with the Civic Centre on Station Road. The council also runs a hub on Kenmore Avenue in Wealdstone. Besides Harrow, the borough takes in Pinner and Stanmore, and parts of Edgware and Sudbury. Greenhill, Roxeth, Harrow Weald, Hatch End and West Harrow are all inside it.</p>
        <p class="guide-copy">Most addresses use an HA postcode. Wikipedia says some western parts use UB and some eastern parts use NW. So if your postcode starts with UB or NW and you are near Harrow, call us and we check it with you.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Harrow', 'Pinner', 'Stanmore', 'Edgware', 'Sudbury', 'Greenhill', 'Roxeth', 'Harrow Weald', 'Hatch End', 'West Harrow', 'Wealdstone'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>How we reach Harrow from Crawley</h2>
        <p class="guide-copy">Crawley sits in West Sussex, and Harrow is in north west London. RouteCalculator puts the drive at about 54 miles and 1 hour 4 minutes by the main route. A second route is 58.7 miles and 1 hour 6 minutes. A third is 42.8 miles and takes 1 hour 24 minutes. Traffic on the day changes all of that.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            @foreach([
                ['About 54 miles', '1 hour 4 minutes', 'Main route'],
                ['58.7 miles', '1 hour 6 minutes', 'Second route'],
                ['42.8 miles', '1 hour 24 minutes', 'Third route'],
            ] as $route)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $route[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $route[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $route[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">So here is how we handle it. When you call, we ask where you are and look at where our van is. Then we give you a time that we can keep. If the wait is too long for you, we say so and you can decide. We would rather tell you the truth than promise 20 minutes and turn up late.</p>
        <p class="guide-copy">That is also why your location details matter so much. The clearer your message, the quicker we find you.</p>
    </article>

    <article class="guide-card">
        <h2>The HA postcodes we cover</h2>
        <p class="guide-copy">Harrow is in Outer London and, in the 2021 census, had 261,205 residents across about 50 square kilometres. Most of the borough sits in the HA postcode area. Here is how the districts line up:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['HA1', 'Harrow town centre, Harrow on the Hill', 'Harrow on the Hill station is here'],
                ['HA2', 'South Harrow, Rayners Lane, Roxeth', 'Busy roads and tight side streets'],
                ['HA3', 'Wealdstone, Kenton, Harrow Weald', 'Harrow and Wealdstone station is here'],
                ['HA5', 'Pinner, Hatch End', 'Quieter residential streets'],
                ['HA7', 'Stanmore', 'End of the Jubilee line'],
                ['HA4, HA6, HA8, HA9', 'Ruislip, Northwood, Edgware, Wembley', 'Edges of the area we help with'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Hometyre lists HA0 to HA9 as one coverage area, so the postcode range is well known to local drivers. If your postcode is not in this table, call anyway. We tell you straight whether we can reach you.</p>
    </article>

    <article class="guide-card">
        <h2>Getting around Harrow</h2>
        <div class="mt-5 grid items-stretch gap-3 md:grid-cols-2">
            <div class="flex h-full flex-col rounded-xl border border-brand-200 bg-ink-50 p-4">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">Harrow on the Hill station</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">According to Wikipedia, it opened on 2 August 1880 and sits at the foot of Harrow Hill. It is in fare zone 5 and is served by the Metropolitan line and Chiltern Railways. The entrances are on Station Approach and College Road, near Harrow Bus Station.</p>
            </div>
            <div class="flex h-full flex-col rounded-xl border border-brand-200 bg-ink-50 p-4">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">Harrow and Wealdstone station</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">The Bakerloo line ends here, and London Overground trains run to Watford Junction.</p>
            </div>
        </div>
        <p class="guide-copy">Other stations in the borough. Wikipedia lists Canons Park, Hatch End, Headstone Lane, North Harrow, Pinner, Rayners Lane, South Harrow, Stanmore, Sudbury Hill and West Harrow. The Jubilee line ends at Stanmore.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Canons Park', 'Hatch End', 'Headstone Lane', 'North Harrow', 'Pinner', 'Rayners Lane', 'South Harrow', 'Stanmore', 'Sudbury Hill', 'West Harrow'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">If you left the car near a station, tell us the exact road and the nearest entrance. Station car parks and busy forecourts can look the same on a map.</p>
        <p class="guide-copy">Main roads. Drivers in Harrow talk about the A404, the A312 and the A5. Wikipedia says Watling Street, now the A5, forms part of the borough's eastern boundary. If you are on one of these roads, say which way you were heading and the last junction or landmark you passed.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A404', 'A312', 'A5'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Is Harrow inside the ULEZ?</h2>
        <p class="guide-copy">Yes. Transport for London says the Ultra Low Emission Zone expanded across all London boroughs on 29 August 2023. The daily charge is £12.50 for cars, vans, minibuses and motorcycles that do not meet the standards. Cars, private hire vehicles and vans up to 3.5 tonnes need Euro 4 for petrol and Euro 6 for diesel. Minibuses up to 5 tonnes follow the same standards. Motorcycles need Euro 3. TfL puts the whole zone at 1,500 square kilometres.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">£12.50 a day</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Cars, vans, minibuses and motorcycles that do not meet the standards.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">Euro 4 and Euro 6</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Petrol and diesel standards for cars, private hire vehicles and vans up to 3.5 tonnes.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">Since 29 August 2023</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">The zone covers all London boroughs, including Harrow.</p>
            </div>
        </div>
        <p class="guide-copy">If you are in Harrow, that applies to you. Check your own vehicle on the TfL website before you drive in London. It is a small step that can save money on any trip.</p>
    </article>

    <article class="guide-card">
        <h2>Landmarks that help us find you</h2>
        <p class="guide-copy">When drivers call us, we ask for a landmark. In Harrow these come up again and again:</p>
        <ul class="guide-points">
            <li><strong class="font-display text-ink-950">Harrow School and Harrow on the Hill village.</strong> The hilltop village looks over the town. Say if you are at the top or at the foot.</li>
            <li><strong class="font-display text-ink-950">The Civic Centre on Station Road and the Council Hub on Kenmore Avenue.</strong> Many people park near these when they visit the council.</li>
            <li><strong class="font-display text-ink-950">Bentley Priory and Grim's Dyke.</strong> Both are in the Stanmore area.</li>
            <li><strong class="font-display text-ink-950">Northwick Park Hospital.</strong> Many drivers pull in nearby, so say which side of the hospital you are on.</li>
            <li><strong class="font-display text-ink-950">The Royal National Orthopaedic Hospital in Stanmore.</strong> A major employer in the area, according to Wikipedia.</li>
        </ul>
        <p class="guide-copy">Add the road name, the postcode if you know it, and the nearest station. With those four things, we can find most cars first time.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">Have this ready. It takes under a minute:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Your postcode, or the nearest one you can see on a street sign or a letter.</span></li>
            <li><span class="min-w-0">The road name and the nearest junction or landmark.</span></li>
            <li><span class="min-w-0">The make, model and registration number of your vehicle.</span></li>
            <li><span class="min-w-0">What happened, and what the car or van is doing now.</span></li>
            <li><span class="min-w-0">Whether you are in a private car park, on a driveway or on the road.</span></li>
        </ol>
        <p class="guide-copy">If you are on a driveway or at work, tell us where the vehicle is parked and whether we can reach it. If you are in a private car park, ask the owner or the site manager whether we can work there.</p>
    </article>

    <article class="guide-card">
        <h2>How a call to us works</h2>
        <p class="guide-copy">It helps to know what happens next. You call <a href="{{ $tel }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">{{ config('company.phone') }}</a> and a person answers, day or night. We ask the five questions above. We look at the job and at where our van is. Then we give you a price and an arrival time on the same call.</p>
        <p class="guide-copy">If you are happy with both, we set off. If you are not, you owe us nothing and you can try someone closer. We say that because it is true. Some jobs in Harrow are better served by a local fitter, and an honest answer is worth more to us than one more booking.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Harrow</h2>
        <p class="guide-copy">Here is what we can do for you in Harrow, in plain terms:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'A flat or damaged tyre on a Harrow road at any hour, with the phone answered day and night.', route('services.emergency')],
                ['Tyre replacement', 'New tyres fitted where the vehicle is parked, such as your drive, your work car park or a safe roadside spot.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A repair on the spot where the tyre can be repaired safely.', route('services.puncture')],
                ['Locking wheel nut removal', 'Help when the key is lost, broken or the nut is damaged.', route('services.locking')],
                ['Wheel swaps and spares', 'Spare wheel and wheel swaps, handy for a car parked on a hill or a tight side street.', route('services.wheels')],
                ['Vans and 4x4s', 'Tyres for vans and 4x4s, for work vehicles and family cars alike.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A boost for a flat battery in a car park or on your drive.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'A battery test, with recovery or replacement where needed.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Tell us what has happened when you call, and we say which of these fits. The price is always agreed on the phone before we travel.</p>
    </article>

    <article class="guide-card">
        <h2>If you are stuck on the road in Harrow</h2>
        <p class="guide-copy">Park somewhere safe if you can, switch on your hazard lights and keep everyone away from passing traffic. Do not stand between the car and the traffic. Then call us with your location. If you are in a live lane and cannot move, our <a href="{{ route('services.emergency') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">emergency page</a> explains what to do first.</p>
    </article>

    <article class="guide-card">
        <h2>Pinner, Stanmore, Wealdstone and beyond</h2>
        <p class="guide-copy">Harrow is a big place. Wikipedia lists Barnet to the east, Brent to the south east, Ealing to the south and Hillingdon to the west. To the north are the Hertfordshire districts of Three Rivers and Hertsmere.</p>
        <p class="guide-copy">If you are just over the border in Wembley, Ruislip, Northwood or Edgware, call us. We tell you whether we can reach you and how long it will take.</p>
        <p class="guide-copy">Our <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a> lists the other places we cover.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Pinner', 'Stanmore', 'Wealdstone', 'Barnet', 'Brent', 'Ealing', 'Hillingdon', 'Three Rivers', 'Hertsmere', 'Wembley', 'Ruislip', 'Northwood', 'Edgware'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="harrow-faq">
        <h2>Questions Harrow drivers ask</h2>
        <div class="mt-4 divide-y divide-brand-100 overflow-hidden rounded-xl border border-brand-200" x-data="faq()">
            @foreach($location['faq'] as $index => $faq)
            <div class="bg-white px-4 sm:px-5">
                <button type="button" class="flex w-full items-center justify-between gap-3 py-4 text-left" @click="toggle({{ $index }})" :aria-expanded="active === {{ $index }}">
                    <h3 class="m-0 min-w-0 flex-1 text-left text-base font-semibold leading-snug text-ink-950">{{ $faq['question'] }}</h3>
                    <svg class="h-5 w-5 shrink-0 text-brand-600 transition" :class="active === {{ $index }} && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="active === {{ $index }}" x-transition class="pb-4 text-sm leading-relaxed text-ink-600" style="display: none;">
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>
    </article>

    <article class="guide-card">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <h2>About AK Quick Mobile Tyres</h2>
                <p class="guide-copy">{{ config('company.short_name') }} is a Crawley business that works from a van. Our approach to every call:</p>
                <ul class="guide-points">
                    <li>You get the price on the phone before we set off</li>
                    <li>We say how long we expect to take, and we mean it</li>
                    <li>We say what we see and what your options are</li>
                    <li>We never push work you do not need</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
