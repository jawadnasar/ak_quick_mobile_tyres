<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Worthing?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. You hear the price and a believable arrival time before we drive off.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Worthing from Crawley?</h2>
        <p class="guide-copy">Be clear about this from the start. Worthing is not on our doorstep. Rome2rio lists the drive from Crawley to Worthing at 27.8 miles and about 38 minutes. That is before any traffic on the A24 or the A27, and before we have even left the yard.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">27.8 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio lists the drive at about 38 minutes, before traffic on the A24 or the A27.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">A time we can keep</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">We check where the van is today. If the wait is too long, we tell you openly.</p>
            </div>
        </div>
        <p class="guide-copy">So we do not repeat a short time that only suits towns near Crawley. On the phone, we check where the van is today and give a time we can keep. Should that be longer than you can wait, we tell you openly. You can then choose to wait or to ring a fitter nearer to you.</p>
    </article>

    <article class="guide-card">
        <h2>Worthing at a glance</h2>
        <p class="guide-copy">Wikipedia places Worthing in West Sussex, 49 miles south of London and 18 miles east of Chichester. It counted more than 110,000 people at the 2021 census. The town has about five miles of coastline, and its Art Deco pier was named the best in Britain in 2019.</p>
        <p class="guide-copy">Its northern edge reaches into the South Downs National Park. Cissbury Ring rises to 184 metres, and together with the Worthing Downland Estate it forms a 145 hectare open access area, says Wikipedia.</p>
        <p class="guide-copy">Some Worthing pages promise 15 to 60 minutes and never mention a distance. We would rather you knew the facts before you decide.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['West Sussex', 'South Downs', 'Cissbury Ring', 'Chichester'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Worthing</h2>
        <p class="guide-copy">The table below lists the Worthing districts we are asked about most:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Worthing town centre', 'Near the seafront', 'Shops, the station and the pier'],
                ['East Worthing', 'East of the centre', 'Has its own railway station'],
                ['West Worthing', 'West of the centre', 'Has its own railway station'],
                ['Broadwater', 'North of the centre', 'A former parish'],
                ['Durrington', 'North west of the centre', 'Durrington on Sea station opened in 1937'],
                ['Goring by Sea', 'West of the town', 'Has its own railway station'],
                ['West Tarring', 'North west of the centre', 'A former parish'],
                ['Salvington and High Salvington', 'North of the town', 'Close to the Downs'],
                ['Findon Valley', 'North of the town', 'Roads rising towards the Downs'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Not in the list? Phone us anyway, and we will say straight away whether the van can come.</p>
    </article>

    <article class="guide-card">
        <h2>Roads around Worthing</h2>
        <p class="guide-copy">Three roads carry most of the traffic. Wikipedia says the A27 runs east to Brighton and west to Chichester, Portsmouth and the M27. The A24 runs north to London through Horsham and links Worthing with the M25. The A259 follows the coast between Hampshire and Kent.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A27', 'A24', 'A259', 'M25', 'M27'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">Ringing from one of these roads? Please say:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Which road it is and your direction.</span></li>
            <li><span class="min-w-0">The roundabout or junction you passed last.</span></li>
            <li><span class="min-w-0">Whether you are on a dual carriageway, a ramp or a quiet street.</span></li>
        </ol>
        <p class="guide-copy">Good answers here save us time on a long road.</p>
    </article>

    <article class="guide-card">
        <h2>The seafront and the pier</h2>
        <p class="guide-copy">Worthing has a long seafront, and many cars park along it on sunny days. The pier is a well known landmark, and Wikipedia says the Dome Cinema, which opened in 1922, is one of the oldest working cinemas in Britain. It also lists the Connaught Theatre, the Pavilion Theatre and the Assembly Hall.</p>
        <p class="guide-copy">If a tyre fails by the sea, give us the road and the side you are on. Add a landmark, such as the pier, the Dome or a cafe. Beach roads fill quickly in summer, so a clear picture helps us choose a safe place for the van.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Worthing Pier', 'Dome Cinema', 'Connaught Theatre', 'Pavilion Theatre', 'Assembly Hall'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Worthing stations</h2>
        <p class="guide-copy">Worthing has five railway stations on the West Coastway Line, and Southern runs the trains, says Wikipedia. They are East Worthing, Worthing, West Worthing, Durrington on Sea and Goring by Sea. Worthing station opened on 24 November 1845, and its present building dates from 1909.</p>
        <p class="guide-copy">Five stations in one town means names get confused. Parked near one? Tell us which, then the road or car park, and we will not drive to the wrong end of town.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['East Worthing', 'Worthing', 'West Worthing', 'Durrington on Sea', 'Goring by Sea'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The Downs and the lanes around them</h2>
        <p class="guide-copy">Roads north of the town climb towards the South Downs. Tight lanes, tall hedges and a lack of lay bys are normal there. Rough edges and flints can cut a tyre fast, and signal often fades in the dips.</p>
        <p class="guide-copy">Gateways look alike, so describe yours with:</p>
        <ul class="guide-points">
            <li>The lane name, when a sign gave it</li>
            <li>A pub, chapel, farm or house close by</li>
            <li>Which way you were heading</li>
            <li>A broad verge or gate with room to park</li>
        </ul>
        <p class="guide-copy">Sending a map pin helps a great deal. After dark, mention it if the road is unlit.</p>
    </article>

    <article class="guide-card">
        <h2>Heading home from the coast</h2>
        <p class="guide-copy">Shoreham Airport lies about 5 miles east of Worthing, says Wikipedia. It describes the airfield as the first licensed airfield in Britain, dating from 1911. Gatwick is about 28 miles north east. Drivers going to either place with a worn tyre are asking for trouble, so ring us the day before, not the morning of the flight.</p>
        <p class="guide-copy">If you are stuck far from home, say so. Tell us where you are going and when you must be there. We will say whether the van can reach you in time, and what you could do if it cannot.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Shoreham Airport', 'Gatwick'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Walkers and riders on the Downs</h2>
        <p class="guide-copy">Open land draws walkers, riders and cyclists all year. The Cissbury Ring area is a 145 hectare open access site, says Wikipedia, so cars often stand for hours near its edges. Rough tracks and gateway parking can be hard on tyres, and a cold battery may refuse to start after a long walk.</p>
        <p class="guide-copy">If you are at a trail head, name the place, the nearest gate and the track you used. A cafe, a sign or a farm is a good landmark. If the ground is soft, say so, and we will bring what we need and choose a firm spot for the van.</p>
    </article>

    <article class="guide-card">
        <h2>Parks, gardens and day visitors</h2>
        <p class="guide-copy">Many cars in Worthing belong to visitors. Wikipedia lists Highdown Gardens, Beach House Park and the Splash Point Leisure Centre as well known places. It also names Castle Goring as a Grade I listed building. People park for a few hours and come back to a soft tyre or a flat battery.</p>
        <p class="guide-copy">Kwik Fit notes that an old battery can fail after a cold morning, and a car parked for hours can also collect a nail. In a car park, tell us the park name, the closest gate and the row. Ask the owner or manager whether outside help is allowed, since some sites make their own rules.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Highdown Gardens', 'Beach House Park', 'Splash Point', 'Castle Goring'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a long drive from Worthing</h2>
        <p class="guide-copy">Two minutes of checking beats a long wait by the road. Circle the car and look at every tyre for nails, bulges or low pressure. Keep the locking wheel nut key inside the car. An old battery deserves a test before winter.</p>
        <p class="guide-copy">Spot a problem? Ring us before you leave. Mending a tyre on your drive is far easier than doing it on the A27.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Worthing</h2>
        <p class="guide-copy">These are the jobs Worthing drivers ring us about:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'Help for a flat on the A27 at night or a burst on a Downs lane by day.', route('services.emergency')],
                ['Tyre replacement', 'Fresh tyres fitted on your drive, at the office or in a car park.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A repair on the spot if the hole can be mended.', route('services.puncture')],
                ['Locking wheel nut removal', 'For a lost key or a damaged nut.', route('services.locking')],
                ['Wheel swaps and spares', 'The spare goes on, or wheels are moved so you can carry on.', route('services.wheels')],
                ['Vans and 4x4s', 'Tyres for tradesmen\'s vans, pickups and family 4x4s.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'Power for a flat battery at home or near the pier.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'We test, then bring the battery back or supply a new one when the old one has died.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Say what went wrong and we pick the right job. The cost is agreed on the call before we leave.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">Better details mean a faster arrival. Have these to hand when you ring:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Your location, described as best you can.</span></li>
            <li><span class="min-w-0">Vehicle make, model and number plate.</span></li>
            <li><span class="min-w-0">A brief note about the fault.</span></li>
            <li><span class="min-w-0">Whether the vehicle is on the road, in a car park or on private land.</span></li>
            <li><span class="min-w-0">A backup phone number.</span></li>
        </ol>
        <p class="guide-copy">Signal can be poor on the Downs. If we lose you, we call back.</p>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">People in Lancing, Sompting, Shoreham by Sea, Ferring, Rustington, Findon and Steyning also ring us, along with callers from Horsham, Crawley and Pease Pottage. Right at the edge of our area? We say so on the call and talk through what you can do.</p>
        <p class="guide-copy">The rest of our coverage is on our <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a>.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Lancing', 'Sompting', 'Shoreham by Sea', 'Ferring', 'Rustington', 'Findon', 'Steyning', 'Horsham', 'Crawley', 'Pease Pottage'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="worthing-faq">
        <h2>Questions Worthing drivers ask</h2>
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
                <p class="guide-copy">We work from Crawley, so we say plainly when a job means a longer drive. This is how we work:</p>
                <ul class="guide-points">
                    <li>You hear the cost during the call</li>
                    <li>We describe what we find in simple words</li>
                    <li>We promise a time and aim to hit it</li>
                    <li>We recommend only what the vehicle needs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
