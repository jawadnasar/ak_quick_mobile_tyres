<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Redhill?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. We tell you the price and our expected arrival time before the van moves.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Redhill from Crawley?</h2>
        <p class="guide-copy">Rome2rio lists the drive from Crawley to Redhill at 10.4 miles and about 18 minutes. The A23 is the main route, and it slows at busy times. Because of that, we do not recite a fixed number. During the call we see where the van is and name a time we can meet.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">10.4 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio lists the drive at about 18 minutes. The A23 slows at busy times.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">30 to 60 minutes</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Most arrivals take this long. We name a time we can meet on the call.</p>
            </div>
        </div>
        <p class="guide-copy">Should the wait be too long for you, we say so honestly and you decide how to proceed.</p>
    </article>

    <article class="guide-card">
        <h2>Redhill at a glance</h2>
        <p class="guide-copy">Wikipedia places Redhill in Surrey, in the Reigate and Banstead borough. It lists 18,163 residents at the 2011 census, and 34,498 for the built up area that includes Merstham. The town lies 19.5 miles from London and adjoins Reigate to the west. Its postcode district is RH1.</p>
        <p class="guide-copy">The borough council says Redhill and Reigate are the central towns of the borough, with Banstead in the north and Horley in the south. It also says about 70% of the borough is Green Belt. That means open land and country roads sit close to the town centre.</p>
        <p class="guide-copy">Gatwick Airport is about 7 miles south, says Wikipedia, so drivers heading to a flight call us often.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Surrey', 'RH1', 'Reigate', 'Banstead', 'Horley', 'Gatwick'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Redhill</h2>
        <p class="guide-copy">Here are the places around Redhill that call us most often:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Redhill town centre', 'The middle of the town', 'The Belfry Shopping Centre and a pedestrianised High Street'],
                ['Earlswood', 'South of the centre', 'An adjoining community'],
                ['Merstham', 'North of the centre', 'Part of the wider built up area'],
                ['Whitebushes', 'Next to the centre', 'A residential area'],
                ['Meadvale', 'West of the centre', 'Part of a council ward with Redhill West'],
                ['Holmethorpe', 'North of the town', 'Homes and industrial units'],
                ['Salfords', 'Between Redhill and Horley', 'Close to the A23'],
                ['Nutfield and Bletchingley', 'East of Redhill', 'Small villages in Tandridge District'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Is your area missing? Phone us anyway, and we will say right away if the van can reach you.</p>
    </article>

    <article class="guide-card">
        <h2>Roads around Redhill</h2>
        <p class="guide-copy">Wikipedia says the A23 from London to Brighton and the A25 from Guildford to Sevenoaks meet at Redhill. The M25 passes close by, with junction 8 for Reigate to the west and junction 6 for Godstone to the east. Most of our calls come from these roads or from streets just off them.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A23', 'A25', 'M25', 'Junction 8', 'Junction 6'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">Calling from a main road? These details help us most:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">The road name and your direction.</span></li>
            <li><span class="min-w-0">The previous roundabout or junction.</span></li>
            <li><span class="min-w-0">Whether you are on the carriageway, a slip road or a side street.</span></li>
        </ol>
        <p class="guide-copy">Getting these right can cut minutes off a rescue at a busy junction.</p>
    </article>

    <article class="guide-card">
        <h2>The town centre and the Belfry</h2>
        <p class="guide-copy">Wikipedia says the Belfry Shopping Centre adjoins the pedestrianised High Street. Warwick Quadrant has the Harlequin Theatre, the public library and a Sainsbury's. The town grew from a settlement first called Warwick Town. It took the name Redhill in 1856, when the post office moved from Red Hill Common.</p>
        <p class="guide-copy">Shoppers fill the car parks around the centre, and the side streets get busy. If a tyre fails nearby, name the street, say which side you are on and mention a shop close to you. That lets us pick a safe place for the van.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Belfry Shopping Centre', 'High Street', 'Warwick Quadrant', 'Harlequin Theatre'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Redhill station, three lines in one place</h2>
        <p class="guide-copy">Redhill railway station sits where the Brighton Main Line, the North Downs Line and the line to Tonbridge meet, says Wikipedia. The first station opened on 12 July 1841, and the present site opened on 15 April 1844. It has four platforms, numbered 0 to 3. Southern, Thameslink and Great Western Railway run services, and trains go to London Victoria, Gatwick Airport, Tonbridge, Horsham, Guildford and Reading.</p>
        <p class="guide-copy">Many commuters leave cars near the station all day. A car left for ten hours can pick up a nail or lose battery charge in the cold. Parked near the station? Tell us the road or car park, and which entrance you used.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Brighton Main Line', 'North Downs Line', 'Tonbridge', 'Platforms 0 to 3'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Work, hospital and airfield</h2>
        <p class="guide-copy">Holmethorpe has homes and industrial units. The borough council says it has over 1,200 retail outlets, 800 offices and 350 industrial units. It also says more than 27,000 people travel into the borough to work. The same page says about 34,000 residents travel out of the borough each day. Either way, a lot of cars sit on business estates, station roads and office car parks.</p>
        <p class="guide-copy">When a tyre fails at work, give us the unit number, the gate and the car park. At a larger site, check with the site manager that outside help is allowed. Redhill Aerodrome lies about 1.73 miles south east of the town, says Wikipedia, and East Surrey Hospital is in the area too. If you are visiting either, tell us which entrance and car park you used.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Holmethorpe', 'East Surrey Hospital', 'Redhill Aerodrome'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Reigate, Merstham and the A217</h2>
        <p class="guide-copy">Reigate adjoins Redhill on its west side, so many drivers cross between the two towns in a few minutes. Wikipedia says Merstham is part of the same built up area, with 34,498 people counted across both. Wikipedia also says the A217 runs north from the Gatwick area to Reigate, which is another road we often hear about.</p>
        <p class="guide-copy">If you are between towns, tell us which one you left and which one you were heading for. That one detail tells us which way to come from and where to look.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Reigate', 'Merstham', 'A217'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Quiet lanes and open country</h2>
        <p class="guide-copy">With so much Green Belt around, open country starts close to town. Lanes towards Nutfield and Bletchingley can be tight, with hedges, bends and few places to pull in. Debris or a rough edge can ruin a tyre quickly.</p>
        <p class="guide-copy">One gateway looks very like another. Help us find you with:</p>
        <ul class="guide-points">
            <li>The lane name, when a sign showed it</li>
            <li>A nearby pub, church, farm or house</li>
            <li>Your direction of travel</li>
            <li>A wide verge or gateway where we can park</li>
        </ul>
        <p class="guide-copy">Sending a map pin from your phone is very useful. At night, say if there are no street lights.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Nutfield', 'Bletchingley', 'Green Belt'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a long drive or an airport run</h2>
        <p class="guide-copy">Gatwick is close, so many Redhill drivers call before a trip. A two minute check can save a stressful morning. Walk round the car and look at each tyre for nails, bulges or low pressure. Know where your locking wheel nut key lives, and keep it in the car. If your battery is old, an early test helps, because a car that sits unused loses charge, says Kwik Fit.</p>
        <p class="guide-copy">If something looks wrong on the day, ring us before you leave, not on the way to the airport.</p>
    </article>

    <article class="guide-card">
        <h2>If a tyre goes on the M25 or a busy road</h2>
        <p class="guide-copy">Your safety matters most. On a motorway, National Highways advises you to go left, get safe and get help. Let everyone out on the side away from traffic and keep clear of the carriageway. Never change a wheel beside fast vehicles. When you are in a safe spot, ring us and give the road and last junction.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Redhill</h2>
        <p class="guide-copy">These are the jobs Redhill drivers ring us about:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'Fast help for a flat on the A23 after dark or a burst tyre on a lane.', route('services.emergency')],
                ['Tyre replacement', 'New tyres put on at home, at the office or in a shop car park.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A kerbside repair if the damage is small enough to mend.', route('services.puncture')],
                ['Locking wheel nut removal', 'The key is gone or the nut is chewed up.', route('services.locking')],
                ['Wheel swaps and spares', 'We fit the spare or move wheels around so you can drive home.', route('services.wheels')],
                ['Vans and 4x4s', 'Rubber for work vans, pickups and family 4x4s.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A boost for a dead battery at home or near the station.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'A proper test first, then a revival or a new battery if the old one is finished.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Describe the problem and we match it to the right job. You agree the cost on the phone before we go.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">A fuller picture means a quicker arrival. Before you ring, gather this:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Where you are, in your own words.</span></li>
            <li><span class="min-w-0">Make, model and registration of the vehicle.</span></li>
            <li><span class="min-w-0">A short account of what went wrong.</span></li>
            <li><span class="min-w-0">Whether it is on the road, in a car park or on private ground.</span></li>
            <li><span class="min-w-0">Another phone number, in case yours drops out.</span></li>
        </ol>
        <p class="guide-copy">Coverage is patchy on some lanes. If the line dies, we ring you back.</p>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">Drivers in Reigate, Horley, Crawley, Three Bridges, Pound Hill, Dorking and Horsham call us too. If you are near the outer limit of our area, we are upfront about it on the call and go through your options.</p>
        <p class="guide-copy">Our <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a> lists the rest of our coverage.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Reigate', 'Horley', 'Crawley', 'Three Bridges', 'Pound Hill', 'Dorking', 'Horsham'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="redhill-faq">
        <h2>Questions Redhill drivers ask</h2>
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
                <p class="guide-copy">Our van starts from Crawley, so the A23 is part of our week. Here is our approach:</p>
                <ul class="guide-points">
                    <li>The cost is stated on the phone</li>
                    <li>Findings are explained in plain speech</li>
                    <li>We commit to a time and work to meet it</li>
                    <li>We suggest only what the vehicle really needs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
