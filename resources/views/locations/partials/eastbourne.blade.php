<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Eastbourne?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. You hear the price before we add any travel, and a straight answer on timing.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Eastbourne from Crawley?</h2>
        <p class="guide-copy">Rome2rio puts the drive from Crawley to Eastbourne at 40.2 miles and 56 minutes. Streets near our base get the "30 to 60 minutes" we usually quote. Eastbourne sits outside that circle, so we do not use that line here.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">40.2 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio puts the drive at 56 minutes. Eastbourne sits outside our near-base circle.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">A real time on the phone</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Nothing is booked until you say so. If it is a long wait, we tell you.</p>
            </div>
        </div>
        <p class="guide-copy">How long you wait is set by the position of our vans at that moment and by the roads. We name a real time on the phone first, and nothing is booked until you say so. If it is a long wait, we tell you so, and you can choose to wait or call a fitter nearer to you.</p>
    </article>

    <article class="guide-card">
        <h2>Eastbourne in numbers and places</h2>
        <p class="guide-copy">Here is what Wikipedia says about the town:</p>
        <ul class="guide-points">
            <li>The 2021 census counted 101,689 people, up from 99,412 in 2011.</li>
            <li>It is a borough in East Sussex, and the borough council meets at the Town Hall on Grove Road.</li>
            <li>Beachy Head lies just west of the town. Wikipedia calls it the highest chalk sea cliff in Great Britain.</li>
            <li>The South Downs rise behind the town. The Eastbourne Downland Estate covers 4,000 acres under a 1926 Act.</li>
            <li>The A22 links the town to London, and the A27 links it to Brighton and Hastings.</li>
        </ul>
        <p class="guide-copy">A coastal town with hills behind it means steep roads, salt air and a lot of parked cars on narrow streets. Tyres take a beating in all three.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['East Sussex', 'Beachy Head', 'South Downs', 'A22', 'A27'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Eastbourne</h2>
        <p class="guide-copy">Our vans work in the town and in the places around it. The table shows a sample, and you can ask about any spot that is not listed.</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Town centre', 'Close to the station and the seafront', 'Eastbourne railway station sits in the town centre, says Wikipedia'],
                ['Old Town', 'North west of the centre', "Once called Bourne, with the medieval St Mary's Church, says Wikipedia"],
                ['Meads', 'West, towards Beachy Head', 'Beachy Head is just west of the town, says Wikipedia'],
                ['Hampden Park', 'North of the centre', "Its park was the town's first public park and opened on 12 August 1902, says Wikipedia"],
                ['Langney', 'East of the centre', 'Wikipedia describes it as a housing estate'],
                ['Sovereign Harbour', 'East, on the coast', 'Wikipedia says there are over 3,500 homes around the harbour'],
                ['Polegate', 'North, on the A22', "Home to Ovenden's Mill, a tower windmill built in 1817, says Wikipedia"],
                ['Hailsham', 'About 7 miles north', 'Had a market charter from Henry III in 1252, says Wikipedia'],
                ['Willingdon', 'Between the town and Polegate', 'Wikipedia says Polegate is gradually merging with it'],
                ['Pevensey', 'East, along the coast', 'Sits next to Sovereign Harbour, which lies between Eastbourne and Pevensey Bay, says Wikipedia'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
    </article>

    <article class="guide-card">
        <h2>Roads we use around Eastbourne</h2>
        <p class="guide-copy">Wikipedia describes the two main roads this way.</p>
        <p class="guide-copy"><strong class="text-ink-950">A22.</strong> It is 48.3 miles long and runs from Eastbourne to Purley in London. It begins at the A2280 and A2290 junction in Eastbourne. The A27 shares the road from 2.1 to 3.8 miles. At 5.6 miles it meets the A295 near Hailsham. It meets the A26 at Uckfield, and the A264 near East Grinstead.</p>
        <p class="guide-copy"><strong class="text-ink-950">A27.</strong> Wikipedia calls it the only east to west trunk road south of the M25. It passes Polegate, which the page names as one of its bottlenecks. The A22 junction gives the link to Eastbourne and Hailsham.</p>
        <p class="guide-copy">If a road is jammed or shut, tell us when you call. We plan around it and give you a fresh arrival time.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A22', 'A27', 'A2280', 'A2290', 'Polegate', 'Hailsham'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The seafront and the pier</h2>
        <p class="guide-copy">Eastbourne pier was built between 1866 and 1872 and is roughly 300 metres long, says Wikipedia. A fire on 30 July 2014 badly damaged a third of it. The Eastbourne Redoubt stands on Royal Parade and dates from 1805 to 1807.</p>
        <p class="guide-copy">Beside the seafront you will find the Congress Theatre, built in 1963, and the Towner Gallery, which opened next to it in 2009. Devonshire Park hosts the Eastbourne International tennis, held since 1974 as a warm up for Wimbledon. In August the town stages the Airbourne air show.</p>
        <p class="guide-copy">Big events fill the streets with parked cars, and summer weekends are the worst. Kerbs are tight and drivers leave cars for hours. If you come back to a soft tyre, tell us the road name, the nearest landmark and which side of the street you parked on.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Eastbourne Pier', 'Eastbourne Redoubt', 'Congress Theatre', 'Towner Gallery', 'Devonshire Park', 'Airbourne'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Beachy Head and the Downs</h2>
        <p class="guide-copy">Beachy Head rises 162 metres, or 531 feet, above the sea, says Wikipedia. The Seven Sisters cliffs run west from it, and the page names Birling Gap on that stretch. Eastbourne Borough Council owns the land as part of the Downland Estate.</p>
        <p class="guide-copy">Walkers and drivers park at the top of these hills and come back hours later. Gates and lanes can be narrow, and phone signal is patchy in places. Give us the car park, the road you drove in on and any sign or building you can see. If the line cuts out, we call you back.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Beachy Head', 'Seven Sisters', 'Birling Gap', 'Downland Estate'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Sovereign Harbour</h2>
        <p class="guide-copy">This is the newest part of the town, built on shingle and marsh between Eastbourne and Pevensey Bay. Wikipedia says the commercial area began trading in 1993.</p>
        <p class="guide-copy">Wikipedia says Sovereign Harbour was once the Crumbles. It is now a marina area that the page calls Britain's largest composite marina. Five basins hold the boats: North, South, West, Outer and Inner Harbour. Restaurants, coffee shops and a chandlery line the western shore of the Inner Harbour.</p>
        <p class="guide-copy">Residents here park on driveways and in shared bays. We can fit tyres on a driveway or a quiet bay. Check with your landlord or management company if the bays are shared.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Sovereign Harbour', 'Pevensey Bay', 'The Crumbles'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The station and daily commuters</h2>
        <p class="guide-copy">Wikipedia says trains to London Victoria take about 1 hour 35 minutes. That is a long day for a commuter who then finds a flat tyre.</p>
        <p class="guide-copy">Eastbourne station opened in 1849 as a branch from Polegate, and the present building dates from 1886, says Wikipedia. It is Grade II listed and has 3 platforms. Off peak, there are two trains an hour to London Victoria via Gatwick Airport, two to Brighton via Lewes, and three to Ore via Hastings. The Office of Rail and Road counted 3.755 million entries and exits in 2024 to 2025.</p>
        <p class="guide-copy">Many people leave a car near the station all day. If you come back to a flat tyre, give us the car park name or the street, and we will find you.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Eastbourne station', 'Polegate', 'Gatwick Airport', 'Lewes', 'Hastings'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a long drive on the South Coast</h2>
        <p class="guide-copy">A few minutes at home can save you a long wait.</p>
        <ul class="guide-points">
            <li>Measure the tread. GOV.UK sets the legal minimum at 1.6 mm over the central three quarters of the tyre.</li>
            <li>Test the air in each of the four tyres, plus the spare if you have one.</li>
            <li>Scan the sidewalls for cuts, bulges and nails.</li>
            <li>Keep the locking wheel nut key within reach, not lost in a drawer.</li>
            <li>Park on level ground when you can, because it makes any later fitting quicker.</li>
        </ul>
    </article>

    <article class="guide-card">
        <h2>If a tyre fails on a fast road</h2>
        <p class="guide-copy">On the A22 or A27, slow down gently and pull into a lay by or a quiet side road if you can. Put your hazard lights on. Get everyone out and away from the traffic. For motorways, National Highways uses the phrase go left, get safe, get help. The same calm order suits any fast road. Ring us when you are safe. A wheel should never be changed on a live carriageway.</p>
    </article>

    <article class="guide-card">
        <h2>What our van does in Eastbourne</h2>
        <p class="guide-copy">Eight jobs, one visit:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'A van sets off when a tyre gives up on your street, outside work or on a main road.', route('services.emergency')],
                ['Tyre replacement', 'New tyres in your size, fitted on your drive or in your work car park.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A small hole sealed where you stand, if the spot is safe and the damage allows it.', route('services.puncture')],
                ['Locking wheel nut removal', 'A locked nut removed carefully when the key has gone missing.', route('services.locking')],
                ['Wheel swaps and spares', 'Your spare fitted, or a damaged wheel swapped for a good one.', route('services.wheels')],
                ['Vans and 4x4s', 'The larger tyres that work vans and rugged off road cars carry.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A flat battery brought back to life so you can drive away.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'Help when a dead battery has left the car going nowhere.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
    </article>

    <article class="guide-card">
        <h2>What helps us when you ring</h2>
        <ol class="guide-steps">
            <li><span class="min-w-0">Your location: a street, a postcode or a landmark you can see.</span></li>
            <li><span class="min-w-0">The make, model and plate of the car.</span></li>
            <li><span class="min-w-0">The size printed on the tyre wall, or a short note of what happened.</span></li>
            <li><span class="min-w-0">Whether a spare and a locking nut key are in the car.</span></li>
            <li><span class="min-w-0">A name, a callback number and a word on whether the spot is safe.</span></li>
        </ol>
    </article>

    <article class="guide-card">
        <h2>Other places along the coast</h2>
        <p class="guide-copy">You can also ask about Hailsham, Polegate, Willingdon, Pevensey, Seaford, Bexhill on Sea and Hastings. Each one gets its own arrival time on the phone, because the drive differs.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Hailsham', 'Polegate', 'Willingdon', 'Pevensey', 'Seaford', 'Bexhill on Sea', 'Hastings'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="eastbourne-faq">
        <h2>Questions Eastbourne drivers ask</h2>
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
                <ul class="guide-points">
                    <li>Home base: Crawley, West Sussex</li>
                    <li>Call 07405 726167 at any hour</li>
                    <li>You see the price before travel is added</li>
                    <li>Coastal arrival times agreed on the phone</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
