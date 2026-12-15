<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Maidstone?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. We tell you the price before we add any travel, and give an honest arrival time.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Maidstone from Crawley?</h2>
        <p class="guide-copy">Rome2rio lists the drive from Crawley to Maidstone at 43.7 miles and 48 minutes. That is a proper trip, so we do not promise the "30 to 60 minutes" we quote for streets close to our base.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">43.7 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio lists the drive at 48 minutes. That is a proper trip from Crawley.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">Exact time on the call</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">We do not promise a standard Maidstone time. You get the real figure when you ring.</p>
            </div>
        </div>
        <p class="guide-copy">The real arrival time depends on where our vans are when you ring and how busy the roads are. We give you the exact time on the phone, before you agree to anything. If the wait is long, we say so plainly. You can then decide whether to wait for us or call a fitter closer to you.</p>
    </article>

    <article class="guide-card">
        <h2>Maidstone at a glance</h2>
        <p class="guide-copy">Wikipedia gives these facts about the town:</p>
        <ul class="guide-points">
            <li>It is the largest town in Kent and the county town, about 32 miles east south east of London.</li>
            <li>The 2021 population was 109,490.</li>
            <li>The River Medway runs through the centre and links the town with Rochester and the Thames Estuary.</li>
            <li>The town is split into 12 local government wards.</li>
            <li>It has three railway stations: Maidstone East, Maidstone West and Maidstone Barracks.</li>
            <li>Most residents work in retail, administration and services.</li>
            <li>The town charter was granted in 1549.</li>
        </ul>
        <p class="guide-copy">A town this size puts a lot of cars on the road every day. Kerbs, potholes and builders' nails do the rest. That is why a tyre call from Maidstone is never a surprise to us.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Kent', 'River Medway', 'Maidstone East', 'Maidstone West', 'Maidstone Barracks'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Maidstone</h2>
        <p class="guide-copy">We work across the town and the villages around it. The table lists some of them. If your place is not here, ring us and ask.</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Maidstone town centre', 'On the River Medway', 'Maidstone Museum and Art Gallery holds over 600,000 objects and is free to enter, says Wikipedia'],
                ['Bearsted', 'East of the town', 'Its village green cricket ground is said to be one of the oldest in Kent, says Visit Maidstone'],
                ['Allington', 'North of the centre', 'Wikipedia lists it as part of the built up town'],
                ['Barming', 'West of the centre', 'Wikipedia lists it as part of the built up town'],
                ['Tovil', 'South west of the centre', 'Wikipedia lists it as part of the built up town'],
                ['Sandling', 'North of the centre', 'Home to Kent Life, an open air rural museum, says Wikipedia'],
                ['Boughton Monchelsea', 'South east of the town', "St Peter's Church dates from the 13th century, says Visit Maidstone"],
                ['Detling', 'North east, on the Pilgrim Way', 'Home of the Kent County Showground, says Visit Maidstone'],
                ['Lenham', 'East, near M20 junction 8', 'Its market square has held markets for many hundreds of years, says Visit Maidstone'],
                ['Yalding', 'South west', 'Three rivers meet here and three medieval bridges cross them, says Visit Maidstone'],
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
        <h2>Roads we use around Maidstone</h2>
        <p class="guide-copy">Good directions save time, so here are the roads we know best, with facts from Wikipedia.</p>
        <p class="guide-copy"><strong class="text-ink-950">M20.</strong> It is 50.6 miles long and runs from the M25 near Swanley to Folkestone. Four junctions serve Maidstone. Junction 5 is for Aylesford and the A20. Junction 6 is for Maidstone and Chatham on the A229. Junction 7 is for Maidstone and Sheerness on the A249. Junction 8 is for Maidstone East and Lenham on the A20. The Roadchef services at junction 8 opened in 1997.</p>
        <p class="guide-copy"><strong class="text-ink-950">A229.</strong> It runs about 29 miles from Rochester to near Hurst Green in East Sussex. It follows the Medway into the town centre. Wikipedia calls Maidstone a major bottleneck on this road, with long daily queues, and says the two bridges gyratory was upgraded in 2016. Blue Bell Hill, where the road drops down the North Downs, sits to the north.</p>
        <p class="guide-copy"><strong class="text-ink-950">A249.</strong> It runs 18.6 miles from Maidstone to Sheerness and climbs over Detling Hill.</p>
        <p class="guide-copy">Wikipedia also notes that parts of the M20 have been closed and used as a lorry park under Operation Stack, when ferries or the Channel Tunnel stop. If your road is shut, tell us. We will plan another way to reach you.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['M20', 'A229', 'A249', 'A20', 'Blue Bell Hill', 'Detling Hill'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The town centre and the river</h2>
        <p class="guide-copy">Most of the town centre sits beside the Medway. Roads here are busy and parking is tight, so a tyre problem on a high street is hard to fix safely. If you can, drive slowly to a quiet side road or a car park before you call. Do not drive far on a flat tyre, because it can wreck the wheel.</p>
        <p class="guide-copy">Tell us the street name, the nearest shop or the car park name. A pin dropped in a map app also helps a lot. We can usually fit tyres on level ground in a car park, but ask the car park owner first if you need permission.</p>
    </article>

    <article class="guide-card">
        <h2>Stations and parked cars</h2>
        <p class="guide-copy">Wikipedia lists three stations in the town. They matter to us because commuters often leave cars nearby all day.</p>
        <p class="guide-copy"><strong class="text-ink-950">Maidstone East</strong> opened in 1874 and was renamed in 1899. It has 3 platforms. Off peak, there is one train an hour to London Victoria and one to London Charing Cross.</p>
        <p class="guide-copy"><strong class="text-ink-950">Maidstone West</strong> opened in 1844 and sits on the Medway Valley Line. It has two trains an hour to Strood and to Paddock Wood off peak.</p>
        <p class="guide-copy"><strong class="text-ink-950">Maidstone Barracks</strong> opened in 1874. It has been unstaffed since 1989 and handled 0.283 million passengers in 2025 to 2026, says the Office of Rail and Road via Wikipedia.</p>
        <p class="guide-copy">Come back from work to a flat tyre? Call us, give the station name and the car park or road, and we will find you.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Maidstone East', 'Maidstone West', 'Maidstone Barracks', 'Medway Valley Line'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Mote Park and Leeds Castle</h2>
        <p class="guide-copy">Big days out bring big car parks, and car parks bring punctures.</p>
        <p class="guide-copy">Mote Park is the town's largest park. Wikipedia gives its size as 440 acres, with a lake of about 30 acres made by damming the River Len between 1793 and 1800. Maidstone Borough Council bought most of the estate in 1929 for £50,000. The Kent County Show ran there from 1946 to 1963, and Radio 1's Big Weekend came in May 2008.</p>
        <p class="guide-copy">Leeds Castle stands about 7 miles south east of the town. Wikipedia says it drew 468,574 visitors in 2025, according to the Association of Leading Visitor Attractions. The castle is Grade I listed and has a maze of 2,400 yew trees.</p>
        <p class="guide-copy">If you park at either place and find a soft tyre afterwards, call us. Tell us which car park and which row, and say if the gate has a closing time.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Mote Park', 'Leeds Castle', 'River Len'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Villages and the Kent Downs</h2>
        <p class="guide-copy">The roads east and north of Maidstone climb into the Kent Downs. Visit Maidstone describes several villages up there.</p>
        <p class="guide-copy">Detling sits on the ancient Pilgrim Way. The Kent Downs site links it with a walk on the North Downs Way from Detling to Lenham.</p>
        <p class="guide-copy">Lenham has a market square that still hosts a monthly country market.</p>
        <p class="guide-copy">Hollingbourne is known for an earthquake in 1382 that damaged its church.</p>
        <p class="guide-copy">Yalding sits where the Beult, Teise and Medway meet.</p>
        <p class="guide-copy">Country lanes bring flints, thorns and potholes. They also bring poor phone signal. If you are on a lane, tell us the nearest house name, the village and any sign you can read. If your signal drops, we will ring you back.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Kent Downs', 'Detling', 'Lenham', 'Hollingbourne', 'Yalding', 'Pilgrim Way'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a long drive on Kent roads</h2>
        <p class="guide-copy">A short check at home can save a long wait later.</p>
        <ul class="guide-points">
            <li>Look at the tread. GOV.UK says the legal minimum is 1.6 mm across the central three quarters of the tyre.</li>
            <li>Check the pressure on all four tyres, and on the spare if you carry one.</li>
            <li>Look for bulges, cuts and nails in the sidewall and tread.</li>
            <li>Find your locking wheel nut key. Keep it somewhere you can reach.</li>
        </ul>
    </article>

    <article class="guide-card">
        <h2>If a tyre fails on a busy road</h2>
        <p class="guide-copy">National Highways tells drivers on motorways to go left, get safe, get help. On the M20 or any fast road, get everyone out and away from traffic before you do anything else. Then call us and tell us which junction or marker you passed last. Do not try to change a wheel on a live carriageway.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Maidstone</h2>
        <p class="guide-copy">Our one van covers all of this:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'We come to you when a tyre fails at home, at work or on the road.', route('services.emergency')],
                ['Tyre replacement', 'We fit new tyres in your size on your drive or at your workplace.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'We mend a small puncture on the spot when it is safe to do so.', route('services.puncture')],
                ['Locking wheel nut removal', 'We take off a stuck or keyless locking nut with care for the wheel.', route('services.locking')],
                ['Wheel swaps and spares', 'We put your spare on or swap a damaged wheel for a good one.', route('services.wheels')],
                ['Vans and 4x4s', 'We handle the larger tyres that work vans and off road cars need.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'We get a flat battery turning again.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'We help when a dead battery has left your car stuck.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <ol class="guide-steps">
            <li><span class="min-w-0">Where the car is: street, postcode or landmark.</span></li>
            <li><span class="min-w-0">Your car make, model and registration.</span></li>
            <li><span class="min-w-0">The tyre size on the sidewall, or just what went wrong.</span></li>
            <li><span class="min-w-0">Do you have the locking wheel nut key and a spare?</span></li>
            <li><span class="min-w-0">Your name, your number and whether the spot is safe.</span></li>
        </ol>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">Ask us about Aylesford, Larkfield, West Malling, Kings Hill and Coxheath. We will tell you the arrival time for each on the phone.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Aylesford', 'Larkfield', 'West Malling', 'Kings Hill', 'Coxheath'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="maidstone-faq">
        <h2>Questions Maidstone drivers ask</h2>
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
                    <li>Based in Crawley, West Sussex</li>
                    <li>Phone 07405 726167, answered day and night</li>
                    <li>Price given before travel</li>
                    <li>Arrival times for Kent confirmed on the call</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
