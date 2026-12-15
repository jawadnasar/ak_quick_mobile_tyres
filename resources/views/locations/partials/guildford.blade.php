<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Guildford?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. You hear the price and a realistic arrival time before the van moves.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Guildford from Crawley?</h2>
        <p class="guide-copy">Guildford is not around the corner, and we will not pretend it is. Rome2rio lists the drive from Crawley to Guildford at 26.6 miles and about 43 minutes. That is before any slow traffic on the A3 or the A25.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">26.6 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio lists the drive at about 43 minutes, before traffic on the A3 or the A25.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">A time we can meet</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">We check where the van is that day. If the wait is too long, we say so.</p>
            </div>
        </div>
        <p class="guide-copy">Other pages for Guildford promise 20 to 30 minutes, and some of them list a London base. We would rather not promise a time the road cannot deliver. On the call we check where the van is that day and name a time we can meet. If it is longer than you can wait, we say so, and you can choose to hold on or ring a closer fitter.</p>
    </article>

    <article class="guide-card">
        <h2>Guildford at a glance</h2>
        <p class="guide-copy">Wikipedia describes Guildford as the county town of Surrey, about 27 miles south west of central London. It counted 77,057 people in the town at the 2011 census, and the wider borough had around 152,000 in 2025. The River Wey runs through the centre, and the Surrey Hills rise around the town on three sides.</p>
        <p class="guide-copy">Those hills shape the roads. Steep streets, narrow lanes and a busy one way system all affect how we plan a visit.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Surrey', 'River Wey', 'Surrey Hills'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Guildford</h2>
        <p class="guide-copy">This table shows the districts of Guildford we hear from most:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Guildford town centre', 'By the River Wey', 'High Street, castle and station'],
                ['Merrow', 'East of the centre', 'A former village, now a large suburb'],
                ['Burpham', 'North east of the centre', 'A former village, now a large suburb'],
                ['Onslow Village', 'West of the centre', 'Planned as a garden city in 1920'],
                ['Park Barn', 'West of the centre', 'Home to the Royal Surrey County Hospital'],
                ['Stoke', 'North of the centre', 'Contains Stoke Park'],
                ['Westborough', 'South west of the centre', 'Built in the 1920s'],
                ['Bellfields and Slyfield', 'North of the town', 'Slyfield is the largest industrial estate'],
                ["Jacob's Well", 'North of the town', 'A former village, now a suburb'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Cannot see your area? Ring us regardless. Within a minute we can tell you if we can get there.</p>
    </article>

    <article class="guide-card">
        <h2>Roads around Guildford</h2>
        <p class="guide-copy">Wikipedia says the Guildford bypass section of the A3 opened in 1934, and that the A3 and A31 run beside Onslow Village. The A31 climbs over the Hog's Back, a ridge with long views. The A25, the A246 and the A281 also feed traffic into the town.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A3', 'A31', "Hog's Back", 'A25', 'A246', 'A281'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">Calling from a main road? Help us by naming:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">The road and the way you are facing.</span></li>
            <li><span class="min-w-0">The last roundabout or junction behind you.</span></li>
            <li><span class="min-w-0">Whether you are on a dual carriageway, a slip road or a town street.</span></li>
        </ol>
        <p class="guide-copy">Those details matter most on a fast road.</p>
    </article>

    <article class="guide-card">
        <h2>The High Street, the castle and the markets</h2>
        <p class="guide-copy">Wikipedia says the High Street is still paved with granite setts. Guildford Castle sits south of the modern centre, and its keep dates from the mid 12th century. Castle Arch was built in 1256, and the borough bought the grounds in 1885 and opened them to the public in 1888.</p>
        <p class="guide-copy">Wikipedia adds that a street market runs on Fridays and Saturdays, with a farmers' market on the first Tuesday of the month. Side streets fill up on those days. If a tyre fails in the centre, give us the street name and your side of the road, plus a shop or building close by. That lets us find a safe place to park the van.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['High Street', 'Guildford Castle', 'Castle Arch'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Guildford railway station</h2>
        <p class="guide-copy">Guildford station opened in 1845, says Wikipedia, and it lies north west of the town centre. It has eight platforms, seven of them in use. Trains run on the Portsmouth Direct Line, the North Downs Line and the New Guildford Line. South Western Railway and Great Western Railway run the services, including trains to Gatwick Airport and Redhill. The Office of Rail and Road estimated 6.645 million passengers for 2025 to 2026.</p>
        <p class="guide-copy">Wikipedia also names a second station, London Road, to the north east of the centre. If you left the car at either one, tell us which station and which road or car park. Commuters often park all day, and a car left that long can pick up a nail or lose charge in the cold.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Guildford station', 'London Road', 'Portsmouth Direct Line', 'North Downs Line'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The river and the one way system</h2>
        <p class="guide-copy">The River Wey runs through the centre of Guildford, and Wikipedia says its navigation opened in 1653. Roads cross and follow the river, and the one way system can send a driver round in circles when a tyre is going soft. If you are unsure where you are, read us the nearest street sign, a shop name or a bridge. We can work out the rest on the phone and guide you to a safe place to stop.</p>
    </article>

    <article class="guide-card">
        <h2>The cathedral, the university and the hospital</h2>
        <p class="guide-copy">Guildford Cathedral was designed by Edward Maufe. Its foundation stone was laid in 1936, and it was consecrated on 17 May 1961. The University of Surrey received its Royal Charter in September 1966. The Royal Surrey County Hospital opened in stages from 1980 at Park Barn, and Wikipedia calls it the nearest hospital with an A&E to the town centre.</p>
        <p class="guide-copy">These sites have big car parks with their own rules. At one of them, give us the car park name, the closest entrance and the level or row. Check with the site manager or security that outside help is allowed. If we need anything from you, we say so on the call.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Guildford Cathedral', 'University of Surrey', 'Royal Surrey County Hospital', 'Park Barn'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Parks, events and day visitors</h2>
        <p class="guide-copy">Stoke Park hosts GuilFest, a music festival that returned in summer 2024 after a ten year break, says Wikipedia. The town also has a lido, the Yvonne Arnaud Theatre and the Electric Theatre, which opened in 1997. Visitors park near all of them, often for hours.</p>
        <p class="guide-copy">Kwik Fit says an old battery can struggle in the cold, and a car parked for hours may also pick up a nail. At an event, tell us the venue, the gate and the car park. Mention it if the ground is soft.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Stoke Park', 'GuilFest', 'Yvonne Arnaud Theatre', 'Electric Theatre'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The Hog's Back and the Surrey Hills</h2>
        <p class="guide-copy">Beyond the town, roads climb and twist. The Hog's Back is a high ridge with fast traffic, and the lanes past it are often narrow, with hedges, bends and few lay bys. A flint or a pothole can cut a tyre in seconds, and signal can drop in the valleys.</p>
        <p class="guide-copy">Gateways look much the same. Describe yours with:</p>
        <ul class="guide-points">
            <li>The lane name, if a sign showed it</li>
            <li>A pub, chapel, barn or house close by</li>
            <li>Which way you were heading</li>
            <li>A wide verge or gate with space to park</li>
        </ul>
        <p class="guide-copy">A map pin from your phone is a real help. After dark, say if the road is unlit.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(["Hog's Back", 'Surrey Hills'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a long drive from Guildford</h2>
        <p class="guide-copy">A quick walk round the car beats a long wait at the roadside. Check each tyre for nails, bulges and low pressure. Keep the locking wheel nut key in the glovebox. Have an old battery tested before winter.</p>
        <p class="guide-copy">See a fault? Ring us before you set off. It is much easier to mend a tyre at home than on the A3.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Guildford</h2>
        <p class="guide-copy">These are the jobs Guildford drivers ring us about:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'Rescue for a flat on the A3 after dark or a blowout on a lane in daylight.', route('services.emergency')],
                ['Tyre replacement', 'Fresh rubber fitted on your drive, at work or in a retail car park.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A mend on the spot when the damage is small enough.', route('services.puncture')],
                ['Locking wheel nut removal', 'The key has gone or the nut has been chewed.', route('services.locking')],
                ['Wheel swaps and spares', 'We put the spare on or rotate wheels to get you home.', route('services.wheels')],
                ['Vans and 4x4s', 'Rubber for trade vans, pickups and family 4x4s.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'Power for a dead battery at home or by the station.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'A proper test, then a revival or a replacement if the battery has failed.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Explain the problem and we choose the right job. The cost is agreed by phone before we go.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">Clear facts speed up our arrival. When you ring, please give us:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Where you are, as clearly as you can.</span></li>
            <li><span class="min-w-0">The make, model and registration plate.</span></li>
            <li><span class="min-w-0">A short description of what happened.</span></li>
            <li><span class="min-w-0">If you are on a public road, in a car park or on private land.</span></li>
            <li><span class="min-w-0">A second number we can try.</span></li>
        </ol>
        <p class="guide-copy">Coverage fades in some valleys. If the line drops, we ring you straight back.</p>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">We also hear from Godalming, Woking, Farnham, Cranleigh, Shalford and Bramley, and from Dorking, Horsham and Crawley. If you are right at the edge of our area, we say so on the call and discuss your choices.</p>
        <p class="guide-copy">You can see the rest of our coverage on the <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a>.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Godalming', 'Woking', 'Farnham', 'Cranleigh', 'Shalford', 'Bramley', 'Dorking', 'Horsham', 'Crawley'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="guildford-faq">
        <h2>Questions Guildford drivers ask</h2>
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
                <p class="guide-copy">Crawley is our base, so we say openly when a job is a long drive. Our promise:</p>
                <ul class="guide-points">
                    <li>You get the cost on the call</li>
                    <li>You get findings in plain English</li>
                    <li>We set a time and work to meet it</li>
                    <li>We suggest only the work your vehicle needs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
