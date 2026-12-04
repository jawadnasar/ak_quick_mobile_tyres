<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help at Gatwick?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. You hear the price and an arrival time before we set off.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>Gatwick is in West Sussex, and we are next door</h2>
        <p class="guide-copy">Wikipedia places Gatwick Airport in Crawley, West Sussex, about 30 miles south of central London. Some tyre websites blur the picture. One competitor page names Gatwick in West Sussex but lists a London address and talks about the Home Counties. That does not help a driver who is standing in a car park.</p>
        <p class="guide-copy">We work from Crawley, so Gatwick is part of our everyday patch. Rome2rio lists the trip from Gatwick to Crawley at 4.9 miles and about 8 minutes by taxi. A short distance like that lets us give you a real arrival time, not a guess.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">4.9 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio lists the trip from Gatwick to Crawley at about 8 minutes by taxi.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">30 to 60 minutes</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Our usual arrival time. We confirm it on the phone before we set off.</p>
            </div>
        </div>
    </article>

    <article class="guide-card">
        <h2>Gatwick at a glance</h2>
        <p class="guide-copy">Gatwick says it is the busiest single runway airport in Europe, and it handled 42.8 million passengers in 2025. Its main runway is 3,316 metres long. Wikipedia says the current airport opened in 1958, and that a first terminal, known as the Beehive, was built in 1935.</p>
        <p class="guide-copy">The airport has two terminals, North and South. Wikipedia says a landside people mover about 0.75 miles long links them. Gatwick says its own railway station has a direct mainline link, and trains reach central London in about 30 minutes.</p>
        <p class="guide-copy">All of that means a lot of cars come and go every day, and a lot of them sit for days or weeks.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['North Terminal', 'South Terminal', 'The Beehive', 'Gatwick station'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Where we help around Gatwick</h2>
        <p class="guide-copy">We cover the airport and the area around it. Here is how we picture the map:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['South Terminal', 'South side of the airport', 'The railway station is about 70 metres from it, says Wikiwand'],
                ['North Terminal', 'North side of the airport', 'Linked to the station by the people mover'],
                ['Airport car parks', 'Around both terminals', 'Short stay and long stay areas'],
                ['M23 spur and junction 9A', 'North east of the terminals', 'The road that serves the airport'],
                ['Horley', 'North of the airport', 'RH6, in Surrey'],
                ['Charlwood', 'North west of the airport', 'A village with country lanes'],
                ['Crawley', 'South of the airport', 'Our home town'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Your place is not in the table? Ring us. In a minute we can say whether the van can reach you.</p>
    </article>

    <article class="guide-card">
        <h2>Roads that lead to Gatwick</h2>
        <p class="guide-copy">Wikipedia says the M23 spur serves the airport at junction 9A, and that junction 9 on the main M23 is about a mile east. The M23 meets the M25 about 9 miles to the north. The A23 runs north to Horley and Redhill and south to Crawley and Brighton. The A217 heads north to Reigate.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['M23', 'Junction 9A', 'Junction 9', 'M25', 'A23', 'A217'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">When you call from one of these roads, tell us:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">The road and which way you are heading.</span></li>
            <li><span class="min-w-0">The last junction, roundabout or sign you passed.</span></li>
            <li><span class="min-w-0">Whether you are on the main road, a slip road or a side road.</span></li>
        </ol>
        <p class="guide-copy">At a big junction, that one detail can save us many minutes.</p>
    </article>

    <article class="guide-card">
        <h2>Gatwick station and the people mover</h2>
        <p class="guide-copy">Wikiwand says Gatwick Airport railway station has seven platforms and is served by Southern, Gatwick Express, Thameslink and Great Western Railway. The platforms sit about 70 metres east of the South Terminal, and the people mover links the station to the North Terminal. Wikipedia adds that the North Terminal opened in March 1988.</p>
        <p class="guide-copy">Many drivers park near the station and take the train. If you left your car in a car park by either terminal, tell us which one, and which entrance you used. Two terminals and one station is easy to mix up when you are tired from a trip.</p>
    </article>

    <article class="guide-card">
        <h2>Stuck in an airport car park</h2>
        <p class="guide-copy">Many calls come from drivers who have just come home. Kwik Fit says a battery loses charge when a car sits unused, so a car left for a week or two can refuse to start. A tyre can also lose air slowly while the car stands. We see both.</p>
        <p class="guide-copy">If your car is in a car park, tell us:</p>
        <ul class="guide-points">
            <li>Which terminal you used, North or South</li>
            <li>The name or zone of the car park, and the level or row</li>
            <li>The nearest sign, bay number or shuttle stop</li>
            <li>Whether the car can be reached by van</li>
        </ul>
        <p class="guide-copy">Gatwick says express pick up areas are in the short stay car parks. If you are in a short stay car park, say so. Airport car parks have their own rules, so ask the operator whether outside help is allowed before we arrive. We tell you on the call if we need anything from you.</p>
    </article>

    <article class="guide-card">
        <h2>Leaving for a flight with a flat tyre</h2>
        <p class="guide-copy">A bad tyre before a trip is stressful. Do not wait until the last minute. Ring as soon as you see the problem, and give us your flight time and the car park. We cannot promise to beat a check in desk. We do tell you plainly when we expect to arrive, so you can decide whether to book a taxi.</p>
        <p class="guide-copy">If you are close to leaving, do not drive on a flat tyre. It can ruin the tyre and make the car hard to steer.</p>
        <p class="guide-copy">Gatwick says a minimum charge of £10 applies for dropping passengers off directly outside the terminal buildings. If you have to leave the car and go by taxi, check the airport website first.</p>
    </article>

    <article class="guide-card">
        <h2>Before you leave the car for a long trip</h2>
        <p class="guide-copy">A quick check saves a bad homecoming. Look at each tyre for nails, bulges or low pressure before you park. Make sure you know where your locking wheel nut key is, and keep it inside the car. If your battery is old, an early test can help, because a car that sits unused loses charge, says Kwik Fit.</p>
        <p class="guide-copy">None of this is a promise, but it takes two minutes. If something looks wrong on the day you leave, ring us before you head to the airport, not after.</p>
    </article>

    <article class="guide-card">
        <h2>Airport staff, hotels and local workplaces</h2>
        <p class="guide-copy">Gatwick is a big employer, and people park near it for long shifts. If your tyre goes at work, tell us the gate, the car park and the nearest building. A hotel car park can have levels, barriers and tight bays, so name the hotel and say where the car is.</p>
        <p class="guide-copy">If you work shifts, we answer the phone at any hour. That includes the early morning, when many staff start work and a flat tyre is the last thing you need.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers near Gatwick</h2>
        <p class="guide-copy">These are the jobs Gatwick drivers call us about:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'A flat tyre at 4am or 4pm, and a person who picks up.', route('services.emergency')],
                ['Tyre replacement', 'New tyres fitted where the car stands, from a car park to a hotel drive.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A roadside fix when the tyre is safe to keep.', route('services.puncture')],
                ['Locking wheel nut removal', 'A lost key or a damaged nut, sorted on site.', route('services.locking')],
                ['Wheel swaps and spares', 'Putting on the spare, or swapping wheels to get you moving.', route('services.wheels')],
                ['Vans and 4x4s', 'Tyres for work vans and family 4x4s.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A boost for a flat battery after a holiday.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'A test, then recovery or a new battery where it is needed.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Explain the trouble and we choose the right job from this list. You hear the cost on the call, before the van moves.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">Clear details get the van to you sooner. Keep these in mind:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">The terminal or road, plus the car park name if you know it.</span></li>
            <li><span class="min-w-0">Make, model and registration plate.</span></li>
            <li><span class="min-w-0">A short note on what went wrong.</span></li>
            <li><span class="min-w-0">Whether the car is on a road, in a car park or on a private drive.</span></li>
            <li><span class="min-w-0">A phone number that works if the line drops.</span></li>
        </ol>
        <p class="guide-copy">If you are abroad or on a roaming number, give us a second contact if you have one.</p>
    </article>

    <article class="guide-card">
        <h2>If you are on the M23 or a slip road</h2>
        <p class="guide-copy">Safety comes first. National Highways says to go left, get safe and get help. Move everyone out on the side away from traffic, and keep well back from the carriageway. Do not try to change a wheel in a live lane. Once you are safe, ring us with your road and your last junction.</p>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">Drivers in Horley, Redhill, Reigate, Charlwood, Pease Pottage, Three Bridges, Pound Hill, Maidenbower and Tilgate call us as well. If you are further out, we say so on the phone and tell you what we can do.</p>
        <p class="guide-copy">Our <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a> lists every other area we cover.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Horley', 'Redhill', 'Reigate', 'Charlwood', 'Pease Pottage', 'Three Bridges', 'Pound Hill', 'Maidenbower', 'Tilgate'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="gatwick-faq">
        <h2>Questions Gatwick drivers ask</h2>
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
                <p class="guide-copy">Our van lives in Crawley, so airport traffic is part of every week for us. This is what you get:</p>
                <ul class="guide-points">
                    <li>A price quoted on the call, not after the job</li>
                    <li>Plain words about what we find</li>
                    <li>A set arrival time that we work hard to meet</li>
                    <li>Only the work your vehicle needs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
