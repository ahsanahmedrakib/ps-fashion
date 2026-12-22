@extends('layouts.app')

@section('title', 'Sister Concern | '.config('site.name'))
@section('meta_description', 'Krishnachura Fashions Ltd. is our 100% export-oriented knitwear sister concern in Narayanganj, Bangladesh - 30 production lines, 1,10,000 sq ft and a 10,00,000 piece monthly capacity.')

@section('content')
    @php
        $contacts = [
            ['name' => 'Mr. Prosad Kumar Saha', 'role' => 'Managing Director', 'mobile' => '+880 1711 686994', 'email' => 'pksaha@krishnachura-group.com'],
            ['name' => 'Ms. Nandita Saha', 'role' => 'Chairman', 'mobile' => '+880 1712 917423', 'email' => 'nanditasaha@krishnachura-group.com'],
            ['name' => 'Mr. Anup Kanti Saha', 'role' => 'Chief Executive Officer', 'mobile' => '+880 1552 465954', 'email' => 'anup@krishnachura-group.com'],
        ];

        $facts = [
            ['label' => 'Factory floor space', 'value' => '1,10,000 sq ft'],
            ['label' => 'Production lines', 'value' => '30 lines'],
            ['label' => 'Monthly capacity', 'value' => '10,00,000 pcs'],
            ['label' => 'Total workforce', 'value' => '1,000 people'],
            ['label' => 'Staff & executives', 'value' => '120'],
            ['label' => 'Export experience', 'value' => '25+ years'],
        ];

        $addresses = [
            ['icon' => 'factory', 'label' => 'Factory', 'lines' => ['359-360, Siddhirganj, Adamjee Road', 'Narayanganj, Bangladesh'], 'phone' => '880-2-7693821, 7691331', 'email' => 'bksaha@krishnachura-group.com'],
            ['icon' => 'office', 'label' => 'Dhaka Office', 'lines' => ['House No. 13, Road No. 10, Sector 6', 'Uttara Model Town, Dhaka, Bangladesh'], 'phone' => '880-2-58953374, 58951193', 'email' => 'pksaha@krishnachura-group.com'],
        ];

        $products = ['T-Shirt', 'Polo Shirt', 'Ladies T-Shirt', 'Tank Top', 'Muscle Shirt', '1x1 Rib', 'Interlock', 'Polar Fleece', 'Sweat Shirt', 'Other knit items'];

        $buyers = [
            ['country' => 'France', 'buyer' => "Solo Invest (Sol's)"],
            ['country' => 'Spain', 'buyer' => 'Gor Factory (Roly)'],
            ['country' => 'Italy', 'buyer' => 'Piazza Italia'],
            ['country' => 'Canada', 'buyer' => 'Miltex Sportswear'],
            ['country' => 'USA', 'buyer' => 'Teestyled'],
            ['country' => 'Poland', 'buyer' => 'LPP S.A.'],
            ['country' => 'Netherlands', 'buyer' => 'W. Fashion'],
        ];

        $machines = [
            ['4 Thread Over Lock Machine', '275'],
            ['3 Thread Auto Back Letching Machine', '24'],
            ['3 Needle Flat Bed Machine', '40'],
            ['3 Needle Cylinder Bed Machine', '92'],
            ['4 Thread Back Tape Machine', '24'],
            ['1 Needle Plain Machine', '225'],
            ['2 Needle Feed Of The Arm Machine', '18'],
            ['2 Needle Plain Machine', '-'],
            ['Auto Back Tape Cutting Machine', '8'],
            ['PMD Machine', '6'],
            ['Fusing Machine', '10'],
            ['Bartack Machine', '2'],
            ['Hole Button Machine', '6'],
            ['Snap Button Machine', '10'],
            ['Metal Detector Machine', '8'],
            ['CAD Machine', '2'],
            ['Rib Cutting Machine', '1'],
            ['Cutting Machine', '8'],
            ['Circular Knitting Machine', '12'],
            ['Circular Knitting Machine (Rib)', '25'],
            ['Generator', '10'],
        ];

        $productionGroups = [
            [
                'title' => 'Factory & cutting',
                'description' => 'The factory building, cutting floor and compliance boards.',
                'images' => [
                    ['images/sister-concern/factory-building.jpg', 'Factory building'],
                    ['images/sister-concern/cutting-facility.jpg', 'Cutting facility'],
                    ['images/sister-concern/cutting-1.jpg', 'Cutting floor'],
                    ['images/sister-concern/cutting-2.jpg', 'Cutting floor'],
                    ['images/sister-concern/cutting-3.jpg', 'Cutting tables'],
                    ['images/sister-concern/compliance-board.jpg', 'Compliance & notice boards'],
                ],
            ],
            [
                'title' => 'Sewing floor',
                'description' => 'Thirty production lines running through the sewing hall.',
                'images' => [
                    ['images/sister-concern/sewing-facility.jpg', 'Sewing floor'],
                    ['images/sister-concern/sewing-1.jpg', 'Sewing line'],
                    ['images/sister-concern/sewing-2.jpg', 'Sewing line'],
                    ['images/sister-concern/sewing-3.jpg', 'Sewing line'],
                    ['images/sister-concern/sewing-4.jpg', 'Sewing line'],
                    ['images/sister-concern/sewing-5.jpg', 'Sewing line'],
                ],
            ],
            [
                'title' => 'Finishing & ironing',
                'description' => 'Finishing tables, checking and the ironing station.',
                'images' => [
                    ['images/sister-concern/finishing-facility.jpg', 'Finishing and ironing'],
                    ['images/sister-concern/finishing-1.jpg', 'Finishing tables'],
                    ['images/sister-concern/finishing-2.jpg', 'Finishing tables'],
                    ['images/sister-concern/finishing-3.jpg', 'Finishing floor'],
                    ['images/sister-concern/finishing-4.jpg', 'Finishing floor'],
                    ['images/sister-concern/finishing-5.jpg', 'Ironing station'],
                ],
            ],
            [
                'title' => 'Finished goods & warehouse',
                'description' => 'Packing, cartons and the finished-goods warehouse.',
                'images' => [
                    ['images/sister-concern/finished-goods.jpg', 'Finished goods area'],
                    ['images/sister-concern/warehouse.jpg', 'Warehouse and packing'],
                    ['images/sister-concern/goods-1.jpg', 'Packed cartons'],
                    ['images/sister-concern/goods-2.jpg', 'Packed cartons'],
                    ['images/sister-concern/goods-3.jpg', 'Warehouse stock'],
                    ['images/sister-concern/goods-4.jpg', 'Warehouse stock'],
                ],
            ],
        ];

        $welfareGallery = [
            ['images/sister-concern/welfare-dining.jpg', 'Workers dining hall'],
            ['images/sister-concern/welfare-medical.jpg', 'Medical facility'],
            ['images/sister-concern/welfare-fire-1.jpg', 'Fire safety'],
            ['images/sister-concern/welfare-fire-2.jpg', 'Fire safety'],
            ['images/sister-concern/welfare-fire-3.jpg', 'Fire safety'],
            ['images/sister-concern/welfare-fire-4.jpg', 'Fire safety equipment'],
            ['images/sister-concern/welfare-water.jpg', 'Pure drinking water'],
            ['images/sister-concern/welfare-first-aid.jpg', 'First aid'],
        ];

        $certifications = [
            [
                'icon' => 'recycle',
                'name' => 'Global Recycled Standard',
                'standard' => 'GRS 4.0',
                'valid' => '16 Feb 2026',
                'description' => 'Scope certification for recycled-content knitted and manufactured apparel, audited by GCL International Ltd.',
                'details' => [
                    'Certificate' => 'GCL-302452-GRS-2025',
                    'Scope' => 'Knitting & manufacturing',
                    'Products' => "Men's & women's apparel",
                ],
                'file' => '302452_GRS_CERTIFICATE_20250223080231.pdf',
            ],
            [
                'icon' => 'shield',
                'name' => 'amfori BSCI',
                'standard' => 'Social audit',
                'valid' => '31 Aug 2027',
                'description' => 'Full amfori BSCI social compliance audit of the factory, covering labour rights, health, safety and business ethics.',
                'details' => [
                    'Monitoring ID' => '26-0427209',
                    'amfori ID' => '050-001910-000',
                    'Audit partner' => 'TÜV SÜD',
                ],
                'file' => 'BSCI AUDIT REPORT OF KRISHNACHURA.pdf',
            ],
            [
                'icon' => 'leaf',
                'name' => 'OEKO-TEX STANDARD 100',
                'standard' => 'Product class I',
                'valid' => '31 Mar 2027',
                'description' => 'Certified safe knitted ready-made garments, tested for harmful substances to the strictest baby-article class.',
                'details' => [
                    'Certificate' => 'DH000 236358',
                    'Issued by' => 'OETI, Vienna',
                    'Scope' => 'Knitted garments',
                ],
                'file' => 'OEKO-TEX Certificate of Krishnachura Fashion.pdf',
            ],
        ];
    @endphp

    <x-page-hero
        title="Krishnachura Fashions Ltd."
        eyebrow="Sister concern"
        current="Sister Concern"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="Our 100% export-oriented knitwear factory in Narayanganj - 30 production lines, 1,10,000 sq ft of floor space and a 10,00,000 piece monthly capacity."
        image="images/sister-concern/factory-building.jpg"
    />

    {{-- Profile --}}
    <section class="section paper-texture">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left relative">
                <div class="overflow-hidden rounded-sm">
                    <img src="{{ asset('images/sister-concern/sewing-facility.jpg') }}" alt="Krishnachura Fashions Ltd. knitwear sewing floor" loading="lazy" class="aspect-4/5 w-full object-cover">
                </div>
                <div class="absolute -right-4 -bottom-4 h-28 w-28 rounded-sm border border-gold-400/50"></div>
                <div class="absolute bottom-6 left-6 rounded-sm bg-brand-950/90 px-4 py-3 text-white backdrop-blur">
                    <p class="font-display text-2xl leading-none text-gold-300">25+</p>
                    <p class="mt-1 text-[0.58rem] font-bold tracking-[0.14em] text-white/50 uppercase">Years exporting knitwear</p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">The factory behind the buying house</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Knitwear built at real scale.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Krishnachura Fashions Ltd. is a 100% export-oriented knit garments factory and our sister concern. From its base in Siddhirganj, Narayanganj, the factory produces T-shirts, polo shirts, ladies' tees, tank tops, sweat shirts and a wide range of other knit items.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    The sponsors have been associated with 100% export-oriented hosiery units for the last 25 years and have exported knit apparel to the EEC, Europe, USA and Canada without interruption. The group operates two units: Krishnachura Fashions Ltd. and Krishnachura Designs Ltd.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    With 30 production lines, a 1,10,000 sq ft factory and a workforce of around 1,000 people, the unit gives our buying team dependable, in-house capacity close to the port and the country's knitwear supply chain.
                </p>

                <div class="mt-7 grid grid-cols-2 gap-4 border-t border-line pt-6">
                    @foreach (array_slice($facts, 0, 4) as $fact)
                        <div>
                            <p class="font-display text-2xl leading-none text-brand-900">{{ $fact['value'] }}</p>
                            <p class="mt-1.5 text-[0.62rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">{{ $fact['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- At a glance --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">At a glance</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Capacity you can plan around.
                </h2>
            </div>

            <div class="mt-10 grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facts as $fact)
                    <div class="reveal reveal-up bg-cream p-7" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <p class="font-display text-3xl leading-none text-brand-900">{{ $fact['value'] }}</p>
                        <p class="mt-2 text-[0.64rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">{{ $fact['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Factory gallery --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Inside the factory</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    From cutting floor to finished goods.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    A look at the real production facilities at Krishnachura Fashions Ltd.
                </p>
            </div>

            <div class="mt-10 space-y-12">
                @foreach ($productionGroups as $group)
                    <div class="reveal reveal-up">
                        <div class="flex flex-col gap-1 border-b border-line pb-4 sm:flex-row sm:items-end sm:justify-between">
                            <h3 class="font-display text-2xl font-medium text-ink">{{ $group['title'] }}</h3>
                            <p class="text-sm text-slate-500">{{ $group['description'] }}</p>
                        </div>
                        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3" data-gallery="production">
                            @foreach ($group['images'] as $image)
                                <figure class="group relative overflow-hidden rounded-sm">
                                    <img src="{{ asset($image[0]) }}" alt="{{ $image[1] }} at Krishnachura Fashions Ltd." loading="lazy" class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                                    <figcaption class="absolute inset-x-0 bottom-0 bg-linear-to-t from-brand-950/85 via-brand-950/30 to-transparent p-3 text-xs font-medium text-white">{{ $image[1] }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Welfare & safety --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Welfare & safety</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Care for the people who make it.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Dining, medical, fire-safety, drinking-water and first-aid facilities on site.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" data-gallery="welfare">
                @foreach ($welfareGallery as $image)
                    <figure class="reveal reveal-up group relative overflow-hidden rounded-sm" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <img src="{{ asset($image[0]) }}" alt="{{ $image[1] }} at Krishnachura Fashions Ltd." loading="lazy" class="aspect-square w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                        <figcaption class="absolute inset-x-0 bottom-0 bg-linear-to-t from-brand-950/85 to-transparent p-3 text-xs font-medium text-white">{{ $image[1] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Locations & bank --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Where we operate</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Factory, office and banking.
                </h2>
            </div>

            <div class="mt-10 grid gap-5 lg:grid-cols-3">
                @foreach ($addresses as $address)
                    <div class="reveal reveal-up rounded-xl border border-line bg-cream p-7" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                            <x-icon :name="$address['icon']" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-medium text-ink">{{ $address['label'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            @foreach ($address['lines'] as $line)
                                {{ $line }}<br>
                            @endforeach
                        </p>
                        <div class="mt-4 space-y-1.5 border-t border-line pt-4 text-sm text-slate-500">
                            <p class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4 text-gold-600" /> <span dir="ltr">{{ $address['phone'] }}</span></p>
                            <p class="flex items-center gap-2"><x-icon name="mail" class="h-4 w-4 text-gold-600" /> <span class="break-all">{{ $address['email'] }}</span></p>
                        </div>
                    </div>
                @endforeach

                <div class="reveal reveal-up rounded-xl border border-line bg-cream p-7" style="--reveal-delay: 140ms">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                        <x-icon name="briefcase" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-5 font-display text-xl font-medium text-ink">Banking</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        Agrani Bank<br>
                        Court Road Branch, Narayanganj, Bangladesh
                    </p>
                    <div class="mt-4 space-y-1.5 border-t border-line pt-4 text-sm text-slate-500">
                        <p>Phone: <span dir="ltr">00880-2-7631930, 7631808</span></p>
                        <p>Swift: <span dir="ltr">AGBKBDDH010</span></p>
                        <p>A/C: <span dir="ltr">0200000654546</span></p>
                    </div>
                </div>
            </div>

            <p class="reveal reveal-up mt-6 max-w-3xl text-xs leading-relaxed text-slate-400">
                L/C and T/T can be transmitted to Agrani Bank as detailed above, mentioning the factory address. L/C is required 45 to 60 days before each shipment.
            </p>

            <div class="reveal reveal-up mt-10 overflow-hidden rounded-xl border border-line p-1.5">
                <iframe
                    title="Krishnachura Fashions Ltd. location on Google Maps"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4371.951395883139!2d90.51121807592641!3d23.690244091082615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b708a130aef5%3A0x43c9242021050391!2sKrishnachura%20Fashions%20Ltd!5e1!3m2!1sen!2sbd!4v1796102870228!5m2!1sen!2sbd"
                    class="h-85 w-full rounded-lg sm:h-105"
                    style="border:0;"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="strict-origin-when-cross-origin"
                ></iframe>
            </div>
        </div>
    </section>

    {{-- Products & markets --}}
    <section class="section bg-cream">
        <div class="shell grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left">
                <span class="eyebrow">What we produce</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    A knitwear range, end to end.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Monthly capacity of around 10,00,000 pieces across the following categories.
                </p>
                <ul class="mt-6 grid gap-2.5 border-t border-line pt-5 sm:grid-cols-2">
                    @foreach ($products as $product)
                        <li class="flex items-start gap-2.5 text-sm text-slate-500">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold-50 text-gold-600">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            {{ $product }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">Who we export to</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Buyers across Europe and North America.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Long-standing overseas buyers in France, Spain, Italy, Canada, the USA, Poland and the Netherlands.
                </p>
                <div class="mt-6 grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2">
                    @foreach ($buyers as $buyer)
                        <div class="bg-cream px-5 py-4">
                            <p class="text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">{{ $buyer['country'] }}</p>
                            <p class="mt-1 text-sm font-medium text-brand-900">{{ $buyer['buyer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Certifications --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Certifications & compliance</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Audited, certified and traceable.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Krishnachura Fashions Ltd. holds independent social and product certifications. Open any certificate below to review the full document.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($certifications as $certification)
                    <article class="reveal reveal-up flex flex-col rounded-xl border border-line bg-cream p-7" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                                <x-icon :name="$certification['icon']" class="h-5 w-5" />
                            </span>
                            <span class="rounded-full border border-gold-300 bg-gold-50 px-2.5 py-1 text-[0.56rem] font-bold tracking-widest text-gold-700 uppercase">Valid to {{ $certification['valid'] }}</span>
                        </div>
                        <h3 class="mt-5 font-display text-xl leading-snug font-medium text-ink">{{ $certification['name'] }}</h3>
                        <p class="mt-1 text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">{{ $certification['standard'] }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $certification['description'] }}</p>

                        <dl class="mt-5 space-y-1.5 border-t border-line pt-4 text-xs">
                            @foreach ($certification['details'] as $label => $value)
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-400">{{ $label }}</dt>
                                    <dd class="text-right font-medium text-brand-800">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <a href="{{ asset('files/sister-concern/'.rawurlencode($certification['file'])) }}" target="_blank" rel="noopener noreferrer" class="link-underline mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-800">
                            View certificate (PDF)
                            <x-icon name="external" class="h-4 w-4" />
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contacts --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">Key contacts</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                    The people behind the factory.
                </h2>
            </div>

            <div class="mt-12 grid gap-px overflow-hidden rounded-xl border border-white/10 bg-white/10 md:grid-cols-3">
                @foreach ($contacts as $contact)
                    <div class="reveal reveal-up bg-brand-950 p-7" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-white/5 text-gold-300">
                            <x-icon name="users" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-medium text-white">{{ $contact['name'] }}</h3>
                        <p class="mt-1 text-[0.62rem] font-bold tracking-[0.14em] text-gold-300 uppercase">{{ $contact['role'] }}</p>
                        <div class="mt-4 space-y-1.5 text-sm text-white/60">
                            <a href="tel:{{ preg_replace('/\s+/', '', $contact['mobile']) }}" class="flex items-center gap-2 transition hover:text-white">
                                <x-icon name="phone" class="h-4 w-4 text-gold-400" />
                                <span dir="ltr">{{ $contact['mobile'] }}</span>
                            </a>
                            <a href="mailto:{{ $contact['email'] }}" class="flex items-center gap-2 break-all transition hover:text-white">
                                <x-icon name="mail" class="h-4 w-4 shrink-0 text-gold-400" />
                                {{ $contact['email'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="reveal reveal-up mt-8 text-center text-sm text-white/50">
                Website: <a href="https://www.krishnachuragroup.com" target="_blank" rel="noopener noreferrer" class="text-gold-300 transition hover:text-white">www.krishnachuragroup.com</a>
            </p>
        </div>
    </section>

    {{-- Machinery --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow">Installed machinery</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                        Capital equipment on the floor.
                    </h2>
                </div>
                <p class="text-sm font-semibold text-brand-800">Total: 810 pcs</p>
            </div>

            <div class="reveal reveal-up mt-10 overflow-x-auto rounded-xl border border-line">
                <table class="w-full text-left text-sm">
                    <thead class="bg-cream text-[0.62rem] font-bold tracking-[0.12em] text-slate-400 uppercase">
                        <tr>
                            <th class="w-14 px-5 py-4">S/L</th>
                            <th class="px-5 py-4">Description of machines</th>
                            <th class="w-24 px-5 py-4 text-right">Qty</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($machines as [$machine, $qty])
                            <tr class="bg-paper">
                                <td class="px-5 py-3 text-slate-400">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-3 text-brand-900">{{ $machine }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-brand-800">{{ $qty }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            title="Factory capacity, backed by a buying team."
            description="Talk to us about knitwear programmes, sampling and production slots at Krishnachura Fashions Ltd."
            primaryLabel="Talk to our team"
            secondaryLabel="Explore our services"
            :secondaryHref="route('services')"
        />
    </div>
@endsection
