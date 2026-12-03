<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Dorking?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. You hear the price and an arrival time before the van leaves.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Dorking from Crawley?</h2>
        <p class="guide-copy">Rome2rio puts the drive from Crawley to Dorking at about 14 miles and 27 minutes. That is a short run for a van. A slow bus, a tractor or roadworks on a lane can still stretch it. So we never read out a stock figure. When you ring, we check where the van is, think about the route and name a time we expect to keep.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">About 14 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio puts the drive at about 27 minutes. Traffic and lanes can add to that.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">A time we expect to keep</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">We check where the van is before we name an arrival time.</p>
            </div>
        </div>
        <p class="guide-copy">If that time is longer than you can wait, we tell you plainly, and you choose what to do next.</p>
    </article>

    <article class="guide-card">
        <h2>Dorking at a glance</h2>
        <p class="guide-copy">Wikipedia describes Dorking as a Surrey town in the Mole Valley district. It sits in the Surrey Hills, a protected stretch of chalk grassland, heath and woodland. The Surrey Hills website names Dorking among its towns, next to Farnham, Guildford, Reigate and Oxted. It also lists Box Hill, the Devil's Punch Bowl, Newlands Corner and the North Downs Way among the area's well known places.</p>
        <p class="guide-copy">Leith Hill, near Dorking, rises to 294 metres. The National Trust calls Denbies Hillside, also near Dorking, a chalk escarpment with wide views.</p>
        <p class="guide-copy">Hills and views draw visitors, and they also mean steep roads and tight bends. That shapes how we find you and how we plan the drive.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Dorking', 'Farnham', 'Guildford', 'Reigate', 'Oxted', 'Box Hill', "Devil's Punch Bowl", 'Newlands Corner', 'North Downs Way', 'Leith Hill', 'Denbies Hillside'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Villages and places around Dorking</h2>
        <p class="guide-copy">Our van works across the town and its surrounding villages. This table shows the main places we get calls from:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Dorking town centre', 'The heart of the town', 'RH4 postcode, shops, cafes and station car parks'],
                ['Westcott', 'West of the town', 'Village streets and lanes'],
                ['Brockham', 'East of the town', 'A village green and country lanes'],
                ['Westhumble', 'North of the town', 'Close to the foot of Box Hill'],
                ['North Holmwood', 'South of the town', 'Homes and woodland edges'],
                ['Box Hill', 'North of the town', 'Hill roads and National Trust car parks'],
                ['Leith Hill', 'South west of the town', 'Woodland car parks and narrow lanes'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Your village missing from the table? Phone us regardless. Within a minute we can tell you if the van can get there and how long the drive will take.</p>
    </article>

    <article class="guide-card">
        <h2>Can you reach me on a country lane near Dorking?</h2>
        <p class="guide-copy">Yes. Lanes, lay bys and hill car parks are everyday places for us. A lane does need a little help from you, because one lane looks much like the next.</p>
        <p class="guide-copy">Tyres Anywhere points out that narrow lanes are hard on sidewalls. A kerb, a pothole or a sharp flint can damage a tyre in a second. When it happens, a clear description of the spot gets the van to you faster. Please tell us:</p>
        <ul class="guide-points">
            <li>The name of the lane or road, even if you only caught it on a sign.</li>
            <li>The nearest village, pub, church or house name.</li>
            <li>Which way you were driving.</li>
            <li>Whether there is a gateway, a lay by or a wide verge where we can park.</li>
        </ul>
        <p class="guide-copy">A map pin sent by text helps as well. We will still ask a few questions on the phone, so we know what to bring.</p>
    </article>

    <article class="guide-card">
        <h2>Roads and hills around Dorking</h2>
        <p class="guide-copy">Two main roads matter most. The A24 passes Dorking on its way between Leatherhead and Horsham. The A25 runs along the foot of the hills between Reigate and Guildford. Most calls from the town itself come from one of these two roads or from streets just off them.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A24', 'A25', 'Leatherhead', 'Horsham', 'Reigate', 'Guildford'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">Away from the main roads the lanes climb, twist and narrow. Many have no pavement and few places to pull over. In winter, wet leaves and frost make them harder still. If a tyre has gone on a slope, do not try to limp on. Stop where it is safe, switch on your hazard lights and ring us.</p>
    </article>

    <article class="guide-card">
        <h2>Hill car parks and trail heads</h2>
        <p class="guide-copy">The Surrey Hills website lists Newlands Corner, the Devil's Punch Bowl and the North Downs Way among its best known places. Walkers and riders leave cars at trail heads like these for hours. A car that sits all day on rough ground can pick up a nail or a flint. A cold battery may also refuse to start.</p>
        <p class="guide-copy">If your car is at a trail head, tell us the name of the place, the car park and which entrance you used. A cafe, a toilet block or an information board is a good landmark. If the ground is soft or the track is rough, say so, so we bring the right kit and know where to park.</p>
    </article>

    <article class="guide-card">
        <h2>Before you drive on a hill road</h2>
        <p class="guide-copy">A low tyre on a downhill road is a risk. Brakes and steering both work harder on a slope, and a soft tyre can overheat. If a warning light has come on, or the car pulls to one side, find the nearest safe place and stop. Do not drive on towards the next village in the hope it will hold.</p>
        <p class="guide-copy">If you must wait on a lane, keep everyone away from the traffic side of the car. Wear a bright top if you have one. Then ring us and describe where you are.</p>
    </article>

    <article class="guide-card">
        <h2>Getting around Dorking</h2>
        <p class="guide-copy">Dorking has three railway stations: Dorking, Dorking Deepdene and Dorking West. Wikipedia says the main station opened on 11 March 1867 and sits on the Mole Valley line, with Southern and South Western Railway running trains there.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Dorking', 'Dorking Deepdene', 'Dorking West'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">Three stations in one town means the name matters. If you left the car near one, tell us which station, then the road or car park. That one detail saves a wrong turn.</p>
    </article>

    <article class="guide-card">
        <h2>Walkers, cyclists and day visitors</h2>
        <p class="guide-copy">Plenty of cars in Dorking belong to visitors. The National Trust looks after Box Hill, which it places in Tadworth, and Leith Hill, which it places in Dorking. It also lists Denbies Hillside near Dorking. People park for a morning walk and come back to a car that will not start or a tyre that has gone soft.</p>
        <p class="guide-copy">Kwik Fit notes that a battery loses charge while a car stands idle, and an ageing battery can fail after a chilly few hours on a hilltop. If that is you, give us the car park name, the nearest entrance and a landmark such as a cafe or a trail sign.</p>
        <p class="guide-copy">Car parks on National Trust and council land set their own rules. Ask the owner or the staff whether outside help is allowed on site. If we need anything from you, we say so on the call.</p>
    </article>

    <article class="guide-card">
        <h2>Town streets and shopping</h2>
        <p class="guide-copy">In town the streets can be tight. West Street is one of Dorking's best known roads, and the High Street is busy for much of the day. A parked car on a narrow street leaves a van little space, so tell us which side of the road you are on and the nearest shop. In a town centre car park, give us the level or the bay.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Dorking</h2>
        <p class="guide-copy">These are the jobs Dorking drivers ring us about:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'A flat tyre on a hill at midnight or a lane at lunchtime.', route('services.emergency')],
                ['Tyre replacement', 'New tyres fitted wherever the vehicle stands, from a drive to a farm gate.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A roadside mend when the tyre is safe to keep.', route('services.puncture')],
                ['Locking wheel nut removal', 'The key has vanished or the nut is chewed up.', route('services.locking')],
                ['Wheel swaps and spares', 'Fitting the spare, or swapping wheels so you can keep moving.', route('services.wheels')],
                ['Vans and 4x4s', 'Tyres for trade vans and country 4x4s.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A boost for a flat battery at a trailhead or at home.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'A battery test, then recovery or a replacement where needed.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Describe the trouble and we pick the right job from the list. The price is settled on the call, not after the work.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">The clearer your call, the quicker we arrive. Keep these to hand:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Where you are, in your own words.</span></li>
            <li><span class="min-w-0">The make, model and registration of the vehicle.</span></li>
            <li><span class="min-w-0">A short description of what went wrong.</span></li>
            <li><span class="min-w-0">Whether you are on a lane, in a car park or on a drive.</span></li>
            <li><span class="min-w-0">A number we can ring back if the signal drops.</span></li>
        </ol>
        <p class="guide-copy">Mobile signal can be weak in the hills. If the call cuts out, we ring you back on the number you gave.</p>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">Drivers in Leatherhead, Reigate, Redhill, Horley, Horsham and Crawley call us too, along with villages such as Capel, Ockley and Newdigate. If you sit right at the outer edge of our area, we are open about that on the call and explain the options.</p>
        <p class="guide-copy">Our <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a> lists every other area we cover.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Leatherhead', 'Reigate', 'Redhill', 'Horley', 'Horsham', 'Crawley', 'Capel', 'Ockley', 'Newdigate'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="dorking-faq">
        <h2>Questions Dorking drivers ask</h2>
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
                <p class="guide-copy">We run {{ config('company.short_name') }} from a van based in Crawley, and winding lanes are part of the job. Here is our promise:</p>
                <ul class="guide-points">
                    <li>You hear the price while we are still on the phone</li>
                    <li>We explain what we see in plain words</li>
                    <li>We name a time and try hard to hit it</li>
                    <li>We only suggest work your vehicle needs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
