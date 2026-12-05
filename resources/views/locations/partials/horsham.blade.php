<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Horsham?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. You know the cost and the time we expect to arrive before we leave.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Horsham from Crawley?</h2>
        <p class="guide-copy">Rome2rio lists the drive from Crawley to Horsham at about 8 miles and 13 minutes. That is one of the shortest runs on our map. Traffic on the A264 can change it, and so can the school run. We never read out a canned figure. On the phone we look at where the van is today and give you a time we can meet.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">About 8 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio lists the drive at about 13 minutes. Traffic on the A264 can change it.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">30 to 60 minutes</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">We usually arrive within this time, and we give you a time we can meet.</p>
            </div>
        </div>
        <p class="guide-copy">If the time is too long for you, we say so, and you decide what to do next.</p>
    </article>

    <article class="guide-card">
        <h2>Horsham at a glance</h2>
        <p class="guide-copy">Wikipedia describes Horsham as a town in West Sussex and the administrative centre of Horsham District. It puts the population at 50,934 in a 2018 estimate and says the town lies 31 miles south south west of London. Brighton is 18.5 miles to the south east, and Gatwick Airport is about 12 miles away.</p>
        <p class="guide-copy">Many tyre websites list Horsham but give no real travel time. We can, because we are close. Crawley sits to the north east of Horsham, and the A264 joins the two towns.</p>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Horsham</h2>
        <p class="guide-copy">Our van works across the town and the villages around it. This table shows the places we hear from most:</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Horsham town centre', 'The middle of the town', 'The Carfax, shops and market days'],
                ['Roffey', 'North east of the centre', "Its own church, All Saints'"],
                ['Littlehaven', 'North east of the centre', 'Has its own railway station'],
                ['Broadbridge Heath', 'West of the town', 'Close to the A264'],
                ['Southwater', 'South of the town', 'A separate parish'],
                ["Christ's Hospital", 'West of the town', 'A school and a railway station'],
                ['Warnham', 'West of the centre', 'Near Field Place, about two miles out'],
            ] as $row)
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">{{ $row[0] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-700">{{ $row[1] }}</p>
                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $row[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="guide-copy">Horsham addresses use RH12 and RH13 postcodes. If your village is not in the table, ring anyway. We tell you at once whether the van can reach you.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['RH12', 'RH13'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Roads around Horsham</h2>
        <p class="guide-copy">Three main roads cover most of our calls. Wikipedia says the A24 is a dual carriageway that runs north to south from London and Dorking to Worthing. The A264 links Horsham to Crawley and the M23 in the east, and to the A29 in the west. The A281 runs between Guildford and Brighton.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['A24', 'A264', 'A281', 'A29', 'M23'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
        <p class="guide-copy">If you ring from one of these roads, it helps to know:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Which road you are on, and which way the car points.</span></li>
            <li><span class="min-w-0">The last roundabout or junction behind you.</span></li>
            <li><span class="min-w-0">Whether you are on the main carriageway, a slip road or a side street.</span></li>
        </ol>
        <p class="guide-copy">Those three facts can save many minutes on a dual carriageway.</p>
    </article>

    <article class="guide-card">
        <h2>The town centre and the Carfax</h2>
        <p class="guide-copy">Wikipedia calls the Carfax the central junction of Horsham. It holds markets on Thursday and Saturday, and it has a war memorial and a bandstand. The name probably comes from Norman French and means a place where four roads meet. Cars park all round it, and traffic can be slow on market days.</p>
        <p class="guide-copy">Horsham Park covers about 24 hectares and has formal gardens, a maze and The Pavilions leisure centre. Horsham Museum sits on the Causeway. If your tyre goes in or near any of these places, tell us the street, the side of the road and a shop or building close by. Space is tight in places, and a clear description helps us pick a safe spot to park.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['The Carfax', 'Horsham Park', 'The Pavilions', 'Horsham Museum', 'The Causeway'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Getting around Horsham</h2>
        <p class="guide-copy">Horsham railway station opened on 14 February 1848, says Wikipedia. It has four platforms on the Arun Valley Line, and Southern and Thameslink run the trains. Services go to London Victoria, either through Gatwick Airport or through Epsom and Sutton. Wikipedia also names Littlehaven station to the north east and Christ's Hospital station in the west of Horsham.</p>
        <p class="guide-copy">Horsham has three stations, so the name is important. Say which one you used, then give the road or the car park. Station car parks look alike from the street.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Horsham', 'Littlehaven', "Christ's Hospital"] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Country lanes around Horsham</h2>
        <p class="guide-copy">Beyond the town, the roads get narrower. Villages such as Rusper, Slinfold, Faygate, Itchingfield and Billingshurst are a short drive from Horsham, and many of the roads between them are single track in places.</p>
        <p class="guide-copy">Hedges hide the view, and one gateway looks very like the next. To help us find you, give us:</p>
        <ul class="guide-points">
            <li>The lane name, if a sign gave it</li>
            <li>The closest pub, church, farm or house name</li>
            <li>The way you were travelling</li>
            <li>A gateway, lay by or wide verge with room for the van</li>
        </ul>
        <p class="guide-copy">A pin from your phone map is a big help. At night, tell us if the spot has no street lights, so we come prepared.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Rusper', 'Slinfold', 'Faygate', 'Itchingfield', 'Billingshurst'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Schools, parks and day visitors</h2>
        <p class="guide-copy">Horsham has plenty of places where cars sit for hours. Wikipedia says Christ's Hospital school was founded in 1552 by Edward VI. Parents, visitors and staff park near it and near the town's other schools. Others leave the car at Horsham Park for a walk or a swim at The Pavilions.</p>
        <p class="guide-copy">A car parked all day can collect a nail, and a weak battery may fail after a cold morning. In a car park, give us the name of the park or school, the closest gate and the row. Check with the owner or site manager that outside help is allowed, because some sites set their own rules.</p>
    </article>

    <article class="guide-card">
        <h2>Winter, frost and wet leaves</h2>
        <p class="guide-copy">Country roads around Horsham can be slick in autumn and icy in winter. A tyre that is low or worn grips less on a wet lane. If you see a warning light or feel the car drift to one side, slow down and stop in a safe place. Do not wait for the next village.</p>
        <p class="guide-copy">Check your tyres for nails and bulges now and then, and look at the pressure before a long drive. If something looks wrong, ring us before the trip, not after. Two minutes of checking can save a cold wait at the roadside.</p>
    </article>

    <article class="guide-card">
        <h2>If a tyre goes on a busy road</h2>
        <p class="guide-copy">Keep yourself safe before the car. Pull onto the verge or into a lay by if you can, put your hazard lights on and let passengers out on the side away from the road. Stand well back. Never change a wheel beside fast traffic. Once you are clear, ring us and name the road and the last junction.</p>
        <p class="guide-copy">If the tyre is flat and the car is in a live lane, keep the engine off and stay clear until help arrives. We tell you on the phone what we can do and when.</p>
    </article>

    <article class="guide-card">
        <h2>How we help drivers in Horsham</h2>
        <p class="guide-copy">These are the jobs Horsham drivers ring us about:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'Rescue for a blowout on the A24 at midnight or a soft tyre on a lane at noon.', route('services.emergency')],
                ['Tyre replacement', 'Fresh rubber fitted on your drive, at your desk or in a car park.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A mend by the roadside if the tyre can be saved.', route('services.puncture')],
                ['Locking wheel nut removal', 'For a missing key or a nut with rounded edges.', route('services.locking')],
                ['Wheel swaps and spares', 'The spare fitted, or wheels moved round so you can get home.', route('services.wheels')],
                ['Vans and 4x4s', 'Tyres for trade vans, pickups and family 4x4s.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'Power for a dead battery at home or in a town car park.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'We test it, then revive it or fit a new one if it is beyond saving.', route('services.show', 'battery-recovery')],
            ] as $item)
            <a href="{{ $item[2] }}" class="service-card group flex h-full flex-col">
                <h3 class="mt-0 font-display text-base font-bold leading-snug text-ink-950">{{ $item[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $item[1] }}</p>
            </a>
            @endforeach
        </div>
        <p class="guide-copy">Tell us what happened and we choose the job that fits. The cost is agreed on the phone before we drive.</p>
    </article>

    <article class="guide-card">
        <h2>What to tell us when you call</h2>
        <p class="guide-copy">The more we know, the faster we arrive. Please have this ready:</p>
        <ol class="guide-steps">
            <li><span class="min-w-0">Your position, described any way you can.</span></li>
            <li><span class="min-w-0">The car or van: make, model and number plate.</span></li>
            <li><span class="min-w-0">What happened, in a sentence or two.</span></li>
            <li><span class="min-w-0">Whether the vehicle is on a public road, in a car park or on private land.</span></li>
            <li><span class="min-w-0">A second number we can try if the first line fails.</span></li>
        </ol>
        <p class="guide-copy">Mobile signal can fade on the lanes. If we lose you, we call straight back.</p>
    </article>

    <article class="guide-card">
        <h2>Nearby places we also help</h2>
        <p class="guide-copy">Drivers in Crawley, Pease Pottage, Handcross, Southwater, Billingshurst, Horley, Three Bridges and Tilgate call us too. If you are right at the limit of our area, we tell you honestly and talk through your options.</p>
        <p class="guide-copy">Every other area we cover is listed on our <a href="{{ route('home') }}" class="font-semibold text-ink-950 underline decoration-brand-400 underline-offset-2">homepage</a>.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Crawley', 'Pease Pottage', 'Handcross', 'Southwater', 'Billingshurst', 'Horley', 'Three Bridges', 'Tilgate'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="horsham-faq">
        <h2>Questions Horsham drivers ask</h2>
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
                <p class="guide-copy">The A264 is a road we drive often, because our van is based in Crawley. Here is how we work:</p>
                <ul class="guide-points">
                    <li>We state the cost during the call</li>
                    <li>We explain what we find in everyday words</li>
                    <li>We give a time and try hard to keep it</li>
                    <li>We only recommend work the vehicle needs</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
