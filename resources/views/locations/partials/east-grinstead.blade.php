<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in East Grinstead?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. We state the price before we add any travel, and our usual arrival here is 30 to 60 minutes.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is East Grinstead from Crawley?</h2>
        <p class="guide-copy">Rome2rio puts the road from Crawley to East Grinstead at 9.3 miles, roughly 15 minutes of driving. The town is near our base, so our normal 30 to 60 minute arrival fits.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">9.3 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio puts the drive at roughly 15 minutes. The town is near our base.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">30 to 60 minutes</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">That window runs from your phone call to the moment the van parks beside you.</p>
            </div>
        </div>
        <p class="guide-copy">That window runs from your phone call to the moment the van parks beside you. It stretches when other customers are ahead of you or when traffic is heavy. We quote the real figure during the call, and we warn you if it will run longer than normal.</p>
    </article>

    <article class="guide-card">
        <h2>East Grinstead at a glance</h2>
        <p class="guide-copy">The facts below come from Wikipedia:</p>
        <ul class="guide-points">
            <li>The 2011 census counted 26,383 people.</li>
            <li>It sits in the north east corner of West Sussex, next to the Surrey border, and lies in the Mid Sussex district.</li>
            <li>The town was in East Sussex until 1974.</li>
            <li>Ashdown Forest lies to the south east.</li>
            <li>The A22 and the A264 meet at the town.</li>
            <li>Felbridge, a village in Surrey, joins the town on its north west side.</li>
        </ul>
        <p class="guide-copy">The town council's tourism page says four counties meet here: East Sussex, Kent, Surrey and West Sussex. It describes a medieval market town, 20 minutes from Gatwick Airport.</p>
        <p class="guide-copy">Old streets, hills and forest lanes bring tight parking and steep drives. Tyres feel every bit of it.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['West Sussex', 'Mid Sussex', 'Ashdown Forest', 'A22', 'A264', 'Felbridge', 'Gatwick Airport'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around East Grinstead</h2>
        <p class="guide-copy">Our van serves the town and the places beside it. These are a few of them, and you can ask about any other spot.</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['High Street', 'Town centre', 'Has one of the longest runs of 14th century timber framed buildings in England, says Wikipedia'],
                ['Sackville College', 'Town centre', 'Built as almshouses in 1609, says Wikipedia'],
                ['Imberhorne', 'Part of the town', 'Imberhorne School is where East Grinstead Athletic Club trains, says Wikipedia'],
                ['Felbridge', 'North west, in Surrey', 'A village that runs on from the town, says Wikipedia'],
                ['Forest Row', 'About 3 miles south east', 'Had 4,954 people in 2011, says Wikipedia'],
                ['Hammerwood', 'About 3 miles east', 'Hammerwood Park was built in 1792, says Wikipedia'],
                ['Standen', 'Edge of the town', 'A National Trust house in the Kingscote Valley, says the town council'],
                ['Saint Hill', 'South west edge of the town', 'Wikipedia places Saint Hill Manor there'],
                ['East Court', 'In the town', 'The Greenwich Meridian crosses its parkland, says the town council'],
                ['Crawley Down', 'On the Crawley side', 'Listed in the RH10 postcode area by Blackcircles'],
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
        <h2>Roads we use around East Grinstead</h2>
        <p class="guide-copy">These are the roads we use most when we drive to you.</p>
        <p class="guide-copy"><strong class="text-ink-950">A22.</strong> Wikipedia says it runs 48.3 miles from Eastbourne to Purley in London, and meets the A264 near East Grinstead. It crosses Ashdown Forest to the south.</p>
        <p class="guide-copy"><strong class="text-ink-950">A264.</strong> It runs east to west from Pembury in Kent to Five Oaks in West Sussex, and passes through Tunbridge Wells, East Grinstead, Felbridge, Crawley and Horsham. West of the town it shares the road with the A22 as far as Felbridge. Since the late 1980s it has used the Copthorne Link Road to reach M23 junction 10.</p>
        <p class="guide-copy">That link matters to us. It is the road we take from our base to your door.</p>
        <p class="guide-copy">Is your road closed or jammed? Say so on the call, and we will pick another route and update your arrival time.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A22', 'A264', 'Ashdown Forest', 'Felbridge', 'Copthorne Link Road', 'M23'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The High Street and the hospital</h2>
        <p class="guide-copy">Wikipedia says the High Street holds one of the longest continuous runs of 14th century timber framed buildings in England. The town council describes a conservation area of Tudor and medieval buildings, with independent shops, bars and cafes.</p>
        <p class="guide-copy">Sackville College was built in 1609 as an almshouse. John Mason Neale, its warden, wrote "Good King Wenceslas" in 1853. St Swithun's Church holds his tomb, says the town council.</p>
        <p class="guide-copy">The Queen Victoria Hospital is known for its burns unit, led by Sir Archibald McIndoe, which treated RAF and allied aircrew. The Guinea Pig Club formed in 1941. A statue of McIndoe stands in the High Street. East Grinstead Museum holds the hospital's collections, says the town council. A plaque at the war memorial honours Private Sidney Godley, who the council says was the first non commissioned soldier to win the Victoria Cross, in 1914. The Chequer Mead Theatre and Arts Centre also runs a regular programme, which brings evening visitors into town.</p>
        <p class="guide-copy">Kerbside spaces are scarce and visitors leave cars for hours. Back at a soft tyre? Give us the street, the closest shop and the side of the road you chose.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['High Street', 'Sackville College', 'Queen Victoria Hospital', 'East Grinstead Museum', 'Chequer Mead'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The station and the Bluebell Railway</h2>
        <p class="guide-copy">Wikipedia says the main station is run by Southern. Off peak, there are normally two trains an hour to London Victoria via Oxted. It became a terminus in 1967, and the Bluebell Railway link began paid service on 23 March 2013.</p>
        <p class="guide-copy">The town council says Bluebell steam trains run 20 miles return to Sheffield Park, and that the town centre is about 15 minutes on foot from the Bluebell and mainline stations.</p>
        <p class="guide-copy">Commuters and day trippers park near the station all day. If your tyre is flat on your return, name the car park or road and our driver will track it down.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['East Grinstead station', 'Bluebell Railway', 'Sheffield Park', 'Oxted'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Ashdown Forest and the lanes</h2>
        <p class="guide-copy">Ashdown Forest lies about 30 miles south of London. Wikipedia gives its public common land as 2,472 hectares, or about 6,100 acres. The highest point is 732 feet. A. A. Milne's stories about Winnie the Pooh were inspired by the forest, says Wikipedia.</p>
        <p class="guide-copy">The A22 crosses the forest, and country lanes branch off it in every direction. Flints, thorns and potholes lurk on them, and mobile signal can fade under the trees.</p>
        <p class="guide-copy">Out there, give us the road, the car park and any sign you can read. If the call cuts out, we ring you back.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Ashdown Forest', 'A22', 'Winnie the Pooh'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Standen, East Court and events</h2>
        <p class="guide-copy">The town has plenty to see beyond the High Street, and visitors arrive by car from all around.</p>
        <p class="guide-copy">Standen is a National Trust house in the Kingscote Valley with William Morris wallpapers and textiles, says the town council. The East Court parkland carries the Greenwich Meridian.</p>
        <p class="guide-copy">The council's events list includes the May Fair, the Donkey Derby and a Christmas period with "The Big Reveal" in November. Event days fill the car parks and side streets.</p>
        <p class="guide-copy">Visiting for the day? Glance at your tyres before the drive home.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Standen', 'East Court', 'May Fair', 'Donkey Derby'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a drive from East Grinstead</h2>
        <p class="guide-copy">Five minutes on the driveway can spare you an hour by the road.</p>
        <ul class="guide-points">
            <li>Measure the tread. GOV.UK gives the legal minimum as 1.6 mm over the middle three quarters of the tyre.</li>
            <li>Put a gauge on every tyre, plus the spare if there is one in the boot.</li>
            <li>Run a hand over each sidewall to feel for cuts and lumps, and look for nails.</li>
            <li>Store the locking wheel nut key where you can grab it.</li>
            <li>Check again after a drive along forest lanes, where flints and branches do the damage.</li>
        </ul>
    </article>

    <article class="guide-card">
        <h2>If a tyre fails on a fast road</h2>
        <p class="guide-copy">If a tyre goes on the A22 or the A264, ease off the speed and steer into a layby or a quiet side road. Put your hazards on and move your passengers well clear of the traffic. For motorways, National Highways says go left, get safe, get help, and that calm order suits any fast road too. Phone us once everyone is safe. A wheel must never be changed on a live carriageway.</p>
    </article>

    <article class="guide-card">
        <h2>What our van does in East Grinstead</h2>
        <p class="guide-copy">Here is the full list of what the van does:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'A technician heads out when a tyre gives up outside your house, your job or on a busy road.', route('services.emergency')],
                ['Tyre replacement', 'New rubber in the right size, mounted right where the car stands.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A small hole repaired there and then, when the damage and the setting are right.', route('services.puncture')],
                ['Locking wheel nut removal', 'A locked nut released carefully when the key is gone.', route('services.locking')],
                ['Wheel swaps and spares', 'The spare put on, or a bent wheel exchanged for a sound one.', route('services.wheels')],
                ['Vans and 4x4s', 'Heavy duty tyres for work vans and rough terrain cars.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A flat battery brought back so the engine turns over.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'Support when a drained battery has left the car stranded.', route('services.show', 'battery-recovery')],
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
            <li><span class="min-w-0">Your position: a street name, a postcode or a nearby landmark.</span></li>
            <li><span class="min-w-0">The car's make, model and number plate.</span></li>
            <li><span class="min-w-0">The figures on the tyre wall, or a short description of the fault.</span></li>
            <li><span class="min-w-0">Whether the boot holds a spare and the locking nut key.</span></li>
            <li><span class="min-w-0">Your name, a contact number and whether it is safe where you are.</span></li>
        </ol>
    </article>

    <article class="guide-card">
        <h2>Other places we help nearby</h2>
        <p class="guide-copy">You can also ask about Crawley Down, Copthorne, Felbridge, Forest Row, Lingfield, Dormansland, Ashurst Wood and Hartfield. The call is where we settle the timing for each one.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Crawley Down', 'Copthorne', 'Felbridge', 'Forest Row', 'Lingfield', 'Dormansland', 'Ashurst Wood', 'Hartfield'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="east-grinstead-faq">
        <h2>Questions East Grinstead drivers ask</h2>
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
                    <li>Call 07405 726167 at any time</li>
                    <li>Price shared before travel is added</li>
                    <li>Usual arrival 30 to 60 minutes near Crawley</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
