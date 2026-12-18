<div class="space-y-4 sm:space-y-5">
    <div class="guide-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="font-display text-lg font-bold tracking-tight text-ink-950 sm:text-xl">Need help in Portsmouth?</p>
            <p class="mt-1 text-sm leading-relaxed text-ink-600 sm:text-base">Call now. We quote the price before any travel is added, and we give a frank arrival time.</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:justify-end">
            <a href="{{ $tel }}" class="btn-call w-full justify-center sm:w-auto">Call {{ config('company.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn-secondary w-full justify-center sm:w-auto">Send a message</a>
            <a href="{{ route('locations') }}" class="btn-ghost w-full justify-center sm:w-auto">All locations</a>
        </div>
    </div>

    <article class="guide-card">
        <h2>How far is Portsmouth from Crawley?</h2>
        <p class="guide-copy">Rome2rio gives 56.3 miles and 1 hour 9 minutes for the drive between Crawley and Gunwharf Quays in Portsmouth. That is well beyond the 30 to 60 minutes we quote close to our base, so we do not use that figure for Portsmouth.</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">56.3 miles</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Rome2rio gives 1 hour 9 minutes to Gunwharf Quays. That is well beyond the time we quote close to our base.</p>
            </div>
            <div class="rounded-xl border border-brand-200 bg-ink-50 p-4">
                <p class="font-display text-base font-bold leading-snug text-ink-950">A true time on the phone</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">Nothing is booked until a true time is named. A long wait is stated plainly.</p>
            </div>
        </div>
        <p class="guide-copy">Your real wait is set by the spot our vans are working in when you ring, and by the traffic, especially near the M27. A true time is named on the phone before anything is booked. A long wait is stated plainly, and you remain free to wait for us or to try a fitter who lives closer.</p>
    </article>

    <article class="guide-card">
        <h2>Portsmouth in facts</h2>
        <p class="guide-copy">Wikipedia gives these figures and details:</p>
        <ul class="guide-points">
            <li>The 2021 census counted 208,100 residents in the city.</li>
            <li>Most of the city sits on Portsea Island, and Wikipedia calls it the only island city in the United Kingdom.</li>
            <li>Portsbridge Creek separates the island from the mainland. The M275, the A3 and the A2030 cross it.</li>
            <li>Districts include Old Portsmouth, Southsea, Fratton, Landport, Copnor, Hilsea, Stamshaw and Drayton. Cosham lies on the mainland.</li>
            <li>The Royal Navy base is home to two thirds of the UK surface fleet.</li>
            <li>Portsmouth International Port is the second busiest in the UK after Dover, with around three million passengers a year.</li>
        </ul>
        <p class="guide-copy">A dense city with a big port and a naval base fills its roads all day, and a lot of those cars park on the street overnight. Kerbs, potholes and tight parking bays all take a toll on tyres.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Portsea Island', 'Portsbridge Creek', 'M275', 'A3', 'A2030', 'Southsea', 'Cosham'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Places we cover around Portsmouth</h2>
        <p class="guide-copy">Our vans work across the island and the towns on the mainland beside it. The table lists some of them, and you can ask us about any place that is not shown.</p>
        <div class="mt-5 grid gap-2 sm:grid-cols-2">
            @foreach([
                ['Old Portsmouth', 'On Portsea Island', 'Wikipedia calls it the original town'],
                ['Southsea', 'On Portsea Island, by the seafront', 'Southsea Common covers about 480 acres, says Wikipedia'],
                ['Eastney', 'East end of Southsea', 'A ferry links Eastney with Ferry Point on Hayling Island, says Wikipedia'],
                ['Fratton', 'On Portsea Island', 'Has its own railway station, says Wikipedia'],
                ['Landport', 'On Portsea Island', "Listed by Wikipedia as one of the city's districts"],
                ['Copnor', 'On Portsea Island', "Listed by Wikipedia as one of the city's districts"],
                ['Hilsea', 'North of the island', 'Has a railway station on the island, says Wikipedia'],
                ['Cosham', 'On the mainland', 'Wikipedia counts its station as the fifth in the city area'],
                ['Waterlooville', 'About 6 miles north east', 'Population 34,775 in 2021, says Wikipedia'],
                ['Havant', 'East, in south east Hampshire', 'Population 45,826 in 2011, says Wikipedia'],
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
        <h2>Roads we use around Portsmouth</h2>
        <p class="guide-copy">Good directions save you time, so here are the main roads, with details from Wikipedia.</p>
        <p class="guide-copy"><strong class="text-ink-950">M275.</strong> It is 2.0 miles long and is the main route into and out of the city. It opened along its whole length in 1976. Junction 1 at Tipner was completed in April 2014, and junction 2 serves the A3 for Buckland and Fratton. It meets the M27 after 0.7 miles.</p>
        <p class="guide-copy"><strong class="text-ink-950">M27.</strong> It is 27.9 miles long and runs from Cadnam in the New Forest to Portsmouth. Junction 11 is Fareham, and junction 12 is the link to the M275 and Portsmouth. At its east end it becomes the A27 towards Havant.</p>
        <p class="guide-copy"><strong class="text-ink-950">A3.</strong> The old London to Portsmouth road runs through Waterlooville into the city. Wikipedia says the town formed around it.</p>
        <p class="guide-copy">If a road is shut, tell us when you call. We plan a different way and give you a fresh arrival time.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['M275', 'M27', 'A3', 'Tipner', 'Fareham', 'Waterlooville', 'Havant'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>The port and the ferries</h2>
        <p class="guide-copy">Wikipedia says ferries run from Portsmouth to Caen, Cherbourg, St Malo and Le Havre in France, to Santander and Bilbao in Spain and to the Channel Islands. Brittany Ferries and DFDS operate them.</p>
        <p class="guide-copy">Portsmouth Harbour has passenger ferries to Gosport and the Isle of Wight. Wightlink sails to Ryde and Fishbourne. Southsea Hoverport runs the hovercraft to Ryde, which Wikipedia calls the world's only regular hovercraft service.</p>
        <p class="guide-copy">Drivers often leave a car for a few hours or a few days near the port. If you come back to a flat tyre, tell us the car park name, the level and the nearest gate or sign. We will find you.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Portsmouth Harbour', 'Gosport', 'Isle of Wight', 'Ryde', 'Fishbourne', 'Southsea Hoverport'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Dockyard, harbour and the Spinnaker Tower</h2>
        <p class="guide-copy">Portsmouth Historic Dockyard is part of the naval base and open to visitors. HMS Victory has been in dry dock there since 1922, says Wikipedia. HMS Warrior was launched in 1860 and the Mary Rose, which sank in 1545, was raised in 1982.</p>
        <p class="guide-copy">Gunwharf Quays stands on the old HMS Vernon site, and redevelopment began in 2001. The Spinnaker Tower is 170 metres tall and can be seen from 23 miles away in clear weather. Construction ran from 2001 to the summer of 2005 and cost £36 million.</p>
        <p class="guide-copy">Big attractions bring big crowds and busy car parks. Give us the car park, the row if you know it and any closing time on the gate.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Portsmouth Historic Dockyard', 'HMS Victory', 'HMS Warrior', 'Mary Rose', 'Gunwharf Quays', 'Spinnaker Tower'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Southsea and the seafront</h2>
        <p class="guide-copy">Southsea Common stretches about 480 acres along the shore from Clarence Pier to Southsea Castle. Wikipedia says the common was created by draining marshland in 1820. Clarence Pier dates from 1861 and South Parade Pier from 1879. Southsea Castle was built in 1544 by Henry VIII.</p>
        <p class="guide-copy">Palmerston Road is the main shopping street, and Albert Road has bars, restaurants and the Kings Theatre, built in 1907. The D Day Story sits on the seafront near the castle.</p>
        <p class="guide-copy">Parking here is tight, and summer weekends are the worst. If you find a soft tyre, tell us the street name, a nearby shop or pub and which side of the road you parked on.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Southsea Common', 'Clarence Pier', 'Southsea Castle', 'Palmerston Road', 'Albert Road', 'The D Day Story'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Stations and commuters</h2>
        <p class="guide-copy">Many people in the city travel by train and leave a car near a station, sometimes for the whole day.</p>
        <p class="guide-copy">Wikipedia lists four stations on Portsea Island: Hilsea, Fratton, Portsmouth and Southsea, and Portsmouth Harbour. Cosham is a fifth on the mainland.</p>
        <p class="guide-copy">Portsmouth Harbour station opened on 2 October 1876. It has five platforms, and four are in use. Off peak, there are three trains an hour to London Waterloo, two via Guildford and one via Basingstoke. The Office of Rail and Road counted 2.115 million entries and exits there in 2025 to 2026.</p>
        <p class="guide-copy">Back from the office to find a flat? Name the station and the road or car park, and our driver can find your car quickly.</p>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach(['Hilsea', 'Fratton', 'Portsmouth and Southsea', 'Portsmouth Harbour', 'Cosham'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card">
        <h2>Before a drive on the M27</h2>
        <p class="guide-copy">Ten minutes with your car before a trip can spare you hours at the roadside.</p>
        <ul class="guide-points">
            <li>Measure the tread depth. The legal minimum on GOV.UK is 1.6 mm over the middle three quarters of the tyre.</li>
            <li>Use a gauge on every tyre, and on the spare if one is stowed in the boot.</li>
            <li>Scan the sidewalls for cuts, lumps and nails.</li>
            <li>Keep your locking wheel nut key where you can grab it.</li>
            <li>If you are heading for a ferry, check your tyres the day before, not at the gate.</li>
        </ul>
    </article>

    <article class="guide-card">
        <h2>If a tyre fails on a motorway or fast road</h2>
        <p class="guide-copy">The motto from National Highways is go left, get safe, get help. On the M27 or the M275, get every passenger out of the car and away from the traffic before you do anything else. Then ring us and tell us the junction or marker you passed last. Never change a wheel on a live carriageway.</p>
    </article>

    <article class="guide-card">
        <h2>What our van does in Portsmouth</h2>
        <p class="guide-copy">We cover eight jobs:</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach([
                ['Emergency callout', 'A driver sets off for you when a tyre packs up near home, at work or on a main road.', route('services.emergency')],
                ['Tyre replacement', 'Brand new tyres in your size, fitted exactly where the car is parked.', route('services.show', 'tyre-replacement')],
                ['Puncture repair', 'A small puncture sealed on the spot, when the hole and the location allow.', route('services.puncture')],
                ['Locking wheel nut removal', 'A stubborn locked nut taken off gently, key or no key.', route('services.locking')],
                ['Wheel swaps and spares', 'Your spare mounted, or a damaged wheel exchanged for a sound one.', route('services.wheels')],
                ['Vans and 4x4s', 'The heavier tyres that vans and rugged off road cars carry.', route('services.show', 'vans-4x4s')],
                ['Jump start', 'A dead battery coaxed back to life so you can drive off.', route('services.show', 'jumpstart')],
                ['Battery recovery', 'Support when a flat battery has left the car stuck in place.', route('services.show', 'battery-recovery')],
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
            <li><span class="min-w-0">The car's location: a street name, a postcode or something we can spot on a map.</span></li>
            <li><span class="min-w-0">Make, model and number plate.</span></li>
            <li><span class="min-w-0">The numbers printed on the tyre wall, or a line on what happened.</span></li>
            <li><span class="min-w-0">If a spare wheel and a locking nut key are in the car.</span></li>
            <li><span class="min-w-0">A name, a phone number and a note on how safe the place feels.</span></li>
        </ol>
    </article>

    <article class="guide-card">
        <h2>Other places we help nearby</h2>
        <p class="guide-copy">Ask us about Gosport, Fareham, Portchester, Havant, Hayling Island and Emsworth. The time for each place is agreed over the phone.</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach(['Gosport', 'Fareham', 'Portchester', 'Havant', 'Hayling Island', 'Emsworth'] as $place)
            <li class="place-chip">{{ $place }}</li>
            @endforeach
        </ul>
    </article>

    <article class="guide-card" id="portsmouth-faq">
        <h2>Questions Portsmouth drivers ask</h2>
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
                    <li>Times for Hampshire agreed on the phone</li>
                </ul>
            </div>
            <a href="{{ $tel }}" class="btn-call w-full shrink-0 justify-center sm:w-auto">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                Call now
            </a>
        </div>
    </article>
</div>
