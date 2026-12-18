<?php

namespace App\Helpers;

class LocationHelper
{
    public static function index()
    {
        $locations = LocationsCatalog::all();

        $meta = MetaHelper::make(
            'Locations | ' . config('company.name'),
            'Mobile tyre fitting, puncture repair and battery help in the areas we cover, including Harrow, London. We come to you, 24 hours a day.'
        );

        return view('locations', compact('locations', 'meta'));
    }

    public static function show(string $slug)
    {
        $location = LocationsCatalog::find($slug);

        if (!$location) {
            abort(404);
        }

        $services = ServicesCatalog::all();

        if ($slug === 'harrow-london') {
            $meta = MetaHelper::make(
                'Mobile Tyre Fitting Harrow | 24/7 Callout | AK Quick Tyres',
                'Flat tyre in Harrow? Our Crawley mobile team covers HA postcodes. Price and arrival time confirmed before we set off. Call 07405 726167, 24/7.',
                schema: self::harrowSchema($location['faq'] ?? [])
            );
        } elseif ($slug === 'dorking') {
            $meta = MetaHelper::make(
                'Flat Tyre in Dorking? Call 24/7 | Mobile Tyre Fitting',
                'Stuck in Dorking with a flat? Our mobile tyre van comes to you. Price and arrival time agreed before we set off. Call 07405 726167 now, 24/7!',
                schema: self::dorkingSchema($location['faq'] ?? [])
            );
        } elseif ($slug === 'gatwick') {
            $meta = MetaHelper::make(
                'Don\'t Miss Your Flight: Gatwick Mobile Tyre Help 24/7',
                'Flat tyre or dead battery at Gatwick? We come to your car, usually in 30–60 mins. Price agreed first. Call 07405 726167 now, 24/7!',
                schema: self::gatwickSchema($location['faq'] ?? [])
            );
        } elseif ($slug === 'horsham') {
            $meta = MetaHelper::make(
                'Flat Tyre in Horsham? Mobile Fitting 24/7 | Call Now',
                'Stuck with a flat tyre in Horsham? We fit & repair tyres 24/7, usually arriving in 30-60 mins. Cost confirmed first. Call 07405 726167 now!',
                schema: self::horshamSchema()
            );
        } elseif ($slug === 'redhill') {
            $meta = MetaHelper::make(
                'Redhill Tyre Help Before Your Gatwick Run | Call 24/7',
                'Tyre trouble in Redhill, Earlswood or Merstham? Mobile fitting 24/7 from Crawley. We give price and arrival time before the van moves. Call 07405 726167',
                schema: self::redhillSchema()
            );
        } elseif ($slug === 'worthing') {
            $meta = MetaHelper::make(
                'Mobile Tyre Fitting Worthing | A27, Seafront & Downs 24/7',
                'Flat tyre in Worthing, on the A27 or up on the Downs? We\'re 27.8 miles away, so we give a true arrival time and agree on the price first. Call 24/7: 07405 726167',
                schema: self::worthingSchema()
            );
        } elseif ($slug === 'guildford') {
            $meta = MetaHelper::make(
                'Emergency Mobile Tyre Fitting Guildford | 24/7 Service',
                'Stuck with a flat tyre in Guildford? AK Quick Mobile Tyres comes to your location for tyre fitting and puncture repairs. Get a price and ETA on 07405 726167.',
                schema: self::guildfordSchemas($location['faq'] ?? [])
            );
        } elseif ($slug === 'maidstone') {
            $meta = MetaHelper::make(
                'Mobile Tyre Fitting Maidstone | Home & Roadside 24/7',
                'Skip the trip to a tyre garage in Maidstone. We bring mobile tyre fitting and puncture repairs to your home, workplace or roadside. Call 07405 726167.',
                schema: self::maidstoneSchemas($location['faq'] ?? [])
            );
        } elseif ($slug === 'eastbourne') {
            $meta = MetaHelper::make(
                'Mobile Tyre Fitting Eastbourne | 24/7 Call-Out Service',
                'Need a tyre changed in Eastbourne? Get mobile tyre fitting at home, work or roadside, with clear pricing and an honest ETA. Call AK Quick Mobile Tyres on 07405 726167.',
                schema: self::eastbourneSchemas($location['faq'] ?? [])
            );
        } else {
            $meta = MetaHelper::make(
                $location['title'] . ' | ' . config('company.short_name'),
                $location['short_description']
            );
        }

        return view('locations.show', compact('location', 'services', 'meta'));
    }

    /**
     * Harrow location schema. Visible FAQs are the source for the FAQ block.
     */
    private static function harrowSchema(array $faqs): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/harrow-london';
        $faq = MetaHelper::faqSchema($faqs);
        unset($faq['@context']);
        $faq['@id'] = $page.'#faq';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'TireShop',
                    '@id' => 'https://akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres Crawley',
                    'url' => 'https://akquickmobiletyres.co.uk',
                    'telephone' => '+447405726167',
                    'logo' => 'https://akquickmobiletyres.co.uk/front-theme/assets/img/logo.png',
                    'image' => 'https://akquickmobiletyres.co.uk/front-theme/assets/img/hero-carousel/hero-carousel-1.webp',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Crawley',
                        'addressRegion' => 'West Sussex',
                        'addressCountry' => 'GB',
                    ],
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                ],
                [
                    '@type' => 'Service',
                    '@id' => $page.'#service',
                    'name' => 'Mobile Tyre Fitting in Harrow',
                    'serviceType' => 'Mobile tyre fitting and puncture repair',
                    'provider' => ['@id' => 'https://akquickmobiletyres.co.uk/#business'],
                    'areaServed' => [
                        ['@type' => 'AdministrativeArea', 'name' => 'London Borough of Harrow'],
                        ['@type' => 'Place', 'name' => 'Pinner'],
                        ['@type' => 'Place', 'name' => 'Stanmore'],
                        ['@type' => 'Place', 'name' => 'Wealdstone'],
                        ['@type' => 'Place', 'name' => 'South Harrow'],
                        ['@type' => 'Place', 'name' => 'Harrow Weald'],
                        ['@type' => 'Place', 'name' => 'Hatch End'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Mobile tyre services',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency callout']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Tyre replacement']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Puncture repair']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Locking wheel nut removal']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Wheel swaps and spares']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Van and 4x4 tyres']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Jump start']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Battery recovery']],
                        ],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $page.'#webpage',
                    'url' => $page,
                    'name' => 'Mobile Tyre Fitting Harrow | 24/7 Callout | AK Quick Tyres',
                    'inLanguage' => 'en-GB',
                    'about' => ['@id' => $page.'#service'],
                    'breadcrumb' => ['@id' => $page.'#breadcrumb'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $page.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://akquickmobiletyres.co.uk'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://akquickmobiletyres.co.uk/locations'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Harrow London', 'item' => $page],
                    ],
                ],
                $faq,
            ],
        ];
    }

    /**
     * Dorking location schema. Visible FAQs are the source for the FAQ block.
     */
    private static function dorkingSchema(array $faqs): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/dorking';
        $faq = MetaHelper::faqSchema($faqs);
        unset($faq['@context']);
        $faq['@id'] = $page.'#faq';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'TireShop',
                    '@id' => 'https://akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres Crawley',
                    'url' => 'https://akquickmobiletyres.co.uk',
                    'telephone' => '+447405726167',
                    'logo' => 'https://akquickmobiletyres.co.uk/front-theme/assets/img/logo.png',
                    'image' => 'https://akquickmobiletyres.co.uk/front-theme/assets/img/hero-carousel/hero-carousel-1.webp',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Crawley',
                        'addressRegion' => 'West Sussex',
                        'addressCountry' => 'GB',
                    ],
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                ],
                [
                    '@type' => 'Service',
                    '@id' => $page.'#service',
                    'name' => 'Mobile Tyre Fitting in Dorking',
                    'serviceType' => 'Mobile tyre fitting and puncture repair',
                    'provider' => ['@id' => 'https://akquickmobiletyres.co.uk/#business'],
                    'areaServed' => [
                        ['@type' => 'Place', 'name' => 'Dorking'],
                        ['@type' => 'Place', 'name' => 'Westcott'],
                        ['@type' => 'Place', 'name' => 'Brockham'],
                        ['@type' => 'Place', 'name' => 'Westhumble'],
                        ['@type' => 'Place', 'name' => 'North Holmwood'],
                        ['@type' => 'Place', 'name' => 'Box Hill'],
                        ['@type' => 'Place', 'name' => 'Leith Hill'],
                        ['@type' => 'Place', 'name' => 'Capel'],
                        ['@type' => 'Place', 'name' => 'Ockley'],
                        ['@type' => 'Place', 'name' => 'Newdigate'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Mobile tyre services',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency callout']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Tyre replacement']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Puncture repair']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Locking wheel nut removal']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Wheel swaps and spares']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Van and 4x4 tyres']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Jump start']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Battery recovery']],
                        ],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $page.'#webpage',
                    'url' => $page,
                    'name' => 'Dorking | AK Quick Mobile Tyres',
                    'description' => 'Mobile tyre fitting in Dorking, Westcott, Brockham and the villages around them. You hear the price and an arrival time before we set off.',
                    'inLanguage' => 'en-GB',
                    'about' => ['@id' => $page.'#service'],
                    'breadcrumb' => ['@id' => $page.'#breadcrumb'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $page.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://akquickmobiletyres.co.uk'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://akquickmobiletyres.co.uk/locations'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Dorking', 'item' => $page],
                    ],
                ],
                $faq,
            ],
        ];
    }

    /**
     * Gatwick location schema. Visible FAQs are the source for the FAQ block.
     */
    private static function gatwickSchema(array $faqs): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/gatwick';
        $faq = MetaHelper::faqSchema($faqs);
        unset($faq['@context']);
        $faq['@id'] = $page.'#faq';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'TireShop',
                    '@id' => 'https://akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres Crawley',
                    'url' => 'https://akquickmobiletyres.co.uk',
                    'telephone' => '+447405726167',
                    'logo' => 'https://akquickmobiletyres.co.uk/front-theme/assets/img/logo.png',
                    'image' => 'https://akquickmobiletyres.co.uk/front-theme/assets/img/hero-carousel/hero-carousel-1.webp',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Crawley',
                        'addressRegion' => 'West Sussex',
                        'addressCountry' => 'GB',
                    ],
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                ],
                [
                    '@type' => 'Service',
                    '@id' => $page.'#service',
                    'name' => 'Mobile Tyre Fitting at Gatwick',
                    'serviceType' => 'Mobile tyre fitting and puncture repair',
                    'provider' => ['@id' => 'https://akquickmobiletyres.co.uk/#business'],
                    'areaServed' => [
                        ['@type' => 'Place', 'name' => 'Gatwick Airport'],
                        ['@type' => 'Place', 'name' => 'Horley'],
                        ['@type' => 'Place', 'name' => 'Charlwood'],
                        ['@type' => 'Place', 'name' => 'Crawley'],
                        ['@type' => 'Place', 'name' => 'Redhill'],
                        ['@type' => 'Place', 'name' => 'Reigate'],
                        ['@type' => 'Place', 'name' => 'Pease Pottage'],
                        ['@type' => 'Place', 'name' => 'Three Bridges'],
                        ['@type' => 'Place', 'name' => 'Pound Hill'],
                        ['@type' => 'Place', 'name' => 'Maidenbower'],
                        ['@type' => 'Place', 'name' => 'Tilgate'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Mobile tyre services',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency callout']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Tyre replacement']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Puncture repair']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Locking wheel nut removal']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Wheel swaps and spares']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Van and 4x4 tyres']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Jump start']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Battery recovery']],
                        ],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $page.'#webpage',
                    'url' => $page,
                    'name' => 'Flat Tyre at Gatwick? Call 24/7 | Mobile Tyre Fitting',
                    'description' => 'Flat tyre or dead battery at Gatwick? We come to your car, usually in 30–60 mins. Price agreed first. Call 07405 726167 now, 24/7!',
                    'inLanguage' => 'en-GB',
                    'about' => ['@id' => $page.'#service'],
                    'breadcrumb' => ['@id' => $page.'#breadcrumb'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $page.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://akquickmobiletyres.co.uk'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://akquickmobiletyres.co.uk/locations'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Gatwick', 'item' => $page],
                    ],
                ],
                $faq,
            ],
        ];
    }

    /**
     * Horsham location schema. Matches the page brief, including WebPage name and description.
     */
    private static function horshamSchema(): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/horsham';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $page.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://akquickmobiletyres.co.uk/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://akquickmobiletyres.co.uk/locations'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Horsham', 'item' => $page],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $page.'#webpage',
                    'url' => $page,
                    'name' => 'Mobile Tyre Fitting Horsham | 24/7 Call 07405 726167',
                    'description' => 'Flat tyre in Horsham? Mobile tyre fitting & puncture repair 24/7. We usually arrive in 30-60 mins and confirm the cost first. Call 07405 726167 now!',
                    'breadcrumb' => ['@id' => $page.'#breadcrumb'],
                    'about' => ['@id' => 'https://akquickmobiletyres.co.uk/#business'],
                    'inLanguage' => 'en-GB',
                ],
                [
                    '@type' => 'AutomotiveBusiness',
                    '@id' => 'https://akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres Crawley',
                    'url' => 'https://akquickmobiletyres.co.uk/',
                    'telephone' => '+447405726167',
                    'email' => 'ahmadkhan01201233@gmail.com',
                    'description' => 'Emergency mobile tyre fitting and puncture repair. We come to you 24/7 at the roadside, at home or at work.',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Crawley',
                        'addressRegion' => 'West Sussex',
                        'addressCountry' => 'GB',
                    ],
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                    'areaServed' => [
                        ['@type' => 'City', 'name' => 'Horsham'],
                        ['@type' => 'Place', 'name' => 'Roffey'],
                        ['@type' => 'Place', 'name' => 'Littlehaven'],
                        ['@type' => 'Place', 'name' => 'Broadbridge Heath'],
                        ['@type' => 'Place', 'name' => 'Southwater'],
                        ['@type' => 'Place', 'name' => 'Warnham'],
                        ['@type' => 'Place', 'name' => 'Rusper'],
                        ['@type' => 'Place', 'name' => 'Slinfold'],
                        ['@type' => 'Place', 'name' => 'Billingshurst'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Mobile tyre services in Horsham',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency tyre callout']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Tyre replacement']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Puncture repair']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Locking wheel nut removal']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Wheel swaps and spares']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Van and 4x4 tyres']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Jump start']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Battery recovery']],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Redhill location schema. Matches the page brief, including WebPage name and description.
     */
    private static function redhillSchema(): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/redhill';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $page.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://akquickmobiletyres.co.uk/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://akquickmobiletyres.co.uk/locations'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Redhill', 'item' => $page],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $page.'#webpage',
                    'url' => $page,
                    'name' => 'Flat Tyre in Redhill? Mobile Fitting 24/7 | Call Now',
                    'description' => 'Stuck with a flat tyre in Redhill? We fit & repair tyres 24/7, usually arriving in 30-60 mins. Price agreed first. Call 07405 726167 now!',
                    'breadcrumb' => ['@id' => $page.'#breadcrumb'],
                    'about' => ['@id' => 'https://akquickmobiletyres.co.uk/#business'],
                    'inLanguage' => 'en-GB',
                ],
                [
                    '@type' => 'AutomotiveBusiness',
                    '@id' => 'https://akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres Crawley',
                    'url' => 'https://akquickmobiletyres.co.uk/',
                    'telephone' => '+447405726167',
                    'email' => 'ahmadkhan01201233@gmail.com',
                    'description' => 'Emergency mobile tyre fitting and puncture repair. We come to you 24/7 at the roadside, at home or at work.',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Crawley',
                        'addressRegion' => 'West Sussex',
                        'addressCountry' => 'GB',
                    ],
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                    'areaServed' => [
                        ['@type' => 'City', 'name' => 'Redhill'],
                        ['@type' => 'Place', 'name' => 'Earlswood'],
                        ['@type' => 'Place', 'name' => 'Merstham'],
                        ['@type' => 'Place', 'name' => 'Whitebushes'],
                        ['@type' => 'Place', 'name' => 'Meadvale'],
                        ['@type' => 'Place', 'name' => 'Holmethorpe'],
                        ['@type' => 'Place', 'name' => 'Salfords'],
                        ['@type' => 'Place', 'name' => 'Nutfield'],
                        ['@type' => 'Place', 'name' => 'Bletchingley'],
                        ['@type' => 'City', 'name' => 'Reigate'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Mobile tyre services in Redhill',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency tyre callout']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Tyre replacement']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Puncture repair']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Locking wheel nut removal']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Wheel swaps and spares']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Van and 4x4 tyres']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Jump start']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Battery recovery']],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Worthing location schema. Matches the page brief, including WebPage name and description.
     */
    private static function worthingSchema(): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/worthing';

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $page.'#breadcrumb',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://akquickmobiletyres.co.uk/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => 'https://akquickmobiletyres.co.uk/locations'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Worthing', 'item' => $page],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $page.'#webpage',
                    'url' => $page,
                    'name' => 'Mobile Tyre Fitting Worthing | A27, Seafront & Downs 24/7',
                    'description' => 'Flat tyre in Worthing, on the A27 or up on the Downs? We\'re 27.8 miles away, so we give a true arrival time and agree the price first. Call 24/7: 07405 726167',
                    'breadcrumb' => ['@id' => $page.'#breadcrumb'],
                    'about' => ['@id' => 'https://akquickmobiletyres.co.uk/#business'],
                    'inLanguage' => 'en-GB',
                ],
                [
                    '@type' => 'AutomotiveBusiness',
                    '@id' => 'https://akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres Crawley',
                    'url' => 'https://akquickmobiletyres.co.uk/',
                    'telephone' => '+447405726167',
                    'email' => 'ahmadkhan01201233@gmail.com',
                    'description' => 'Emergency mobile tyre fitting and puncture repair. We come to you 24/7 at the roadside, at home or at work.',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Crawley',
                        'addressRegion' => 'West Sussex',
                        'addressCountry' => 'GB',
                    ],
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                    'areaServed' => [
                        ['@type' => 'City', 'name' => 'Worthing'],
                        ['@type' => 'Place', 'name' => 'East Worthing'],
                        ['@type' => 'Place', 'name' => 'West Worthing'],
                        ['@type' => 'Place', 'name' => 'Broadwater'],
                        ['@type' => 'Place', 'name' => 'Durrington'],
                        ['@type' => 'Place', 'name' => 'Goring-by-Sea'],
                        ['@type' => 'Place', 'name' => 'West Tarring'],
                        ['@type' => 'Place', 'name' => 'Salvington'],
                        ['@type' => 'Place', 'name' => 'Findon Valley'],
                        ['@type' => 'Place', 'name' => 'Lancing'],
                        ['@type' => 'Place', 'name' => 'Sompting'],
                        ['@type' => 'Place', 'name' => 'Shoreham-by-Sea'],
                        ['@type' => 'Place', 'name' => 'Ferring'],
                        ['@type' => 'Place', 'name' => 'Rustington'],
                        ['@type' => 'Place', 'name' => 'Findon'],
                        ['@type' => 'Place', 'name' => 'Steyning'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Mobile tyre services in Worthing',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency tyre callout']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Tyre replacement']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Puncture repair']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Locking wheel nut removal']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Wheel swaps and spares']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Van and 4x4 tyres']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Jump start']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Battery recovery']],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Guildford location schemas. FAQ answers come from the visible page FAQs.
     */
    private static function guildfordSchemas(array $faqs): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/guildford';
        $faq = MetaHelper::faqSchema($faqs);
        $faq['@id'] = $page.'#faq';

        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                '@id' => $page.'#service',
                'name' => 'Mobile Tyre Fitting in Guildford',
                'serviceType' => 'Mobile tyre service',
                'description' => 'Mobile tyre fitting, new tyres and puncture repair in Guildford, Surrey, from AK Quick Mobile Tyres in Crawley. Price and honest arrival time given before we travel. Phone answered 24 hours a day.',
                'url' => $page,
                'provider' => [
                    '@type' => 'TireShop',
                    '@id' => 'https://www.akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres',
                    'url' => 'https://www.akquickmobiletyres.co.uk/',
                    'telephone' => '+447405726167',
                    'areaServed' => [
                        '@type' => 'City',
                        'name' => 'Crawley',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
                'areaServed' => [
                    ['@type' => 'City', 'name' => 'Guildford'],
                    ['@type' => 'Place', 'name' => 'Merrow'],
                    ['@type' => 'Place', 'name' => 'Burpham'],
                    ['@type' => 'Place', 'name' => 'Onslow Village'],
                    ['@type' => 'Place', 'name' => 'Park Barn'],
                    ['@type' => 'Place', 'name' => 'Stoke'],
                    ['@type' => 'Place', 'name' => 'Westborough'],
                    ['@type' => 'Place', 'name' => 'Bellfields'],
                    ['@type' => 'Place', 'name' => 'Slyfield'],
                    ['@type' => 'Place', 'name' => 'Jacob\'s Well'],
                ],
                'availableChannel' => [
                    '@type' => 'ServiceChannel',
                    'servicePhone' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+447405726167',
                        'contactType' => 'customer service',
                    ],
                    'serviceLocation' => [
                        '@type' => 'Place',
                        'name' => 'Customer location in Guildford',
                    ],
                ],
            ],
            $faq,
        ];
    }

    /**
     * Maidstone location schemas. FAQ answers come from the visible page FAQs.
     */
    private static function maidstoneSchemas(array $faqs): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/maidstone';
        $faq = MetaHelper::faqSchema($faqs);
        $faq['@id'] = $page.'#faq';

        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                '@id' => $page.'#service',
                'name' => 'Mobile Tyre Fitting in Maidstone',
                'serviceType' => 'Mobile tyre service',
                'description' => 'Mobile tyre fitting, new tyres and puncture repair in Maidstone, Kent, from AK Quick Mobile Tyres in Crawley. Price and honest arrival time given before we travel. Phone answered 24 hours a day.',
                'url' => $page,
                'provider' => [
                    '@type' => 'TireShop',
                    '@id' => 'https://www.akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres',
                    'url' => 'https://www.akquickmobiletyres.co.uk/',
                    'telephone' => '+447405726167',
                    'areaServed' => [
                        '@type' => 'City',
                        'name' => 'Crawley',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
                'areaServed' => [
                    ['@type' => 'City', 'name' => 'Maidstone'],
                    ['@type' => 'Place', 'name' => 'Bearsted'],
                    ['@type' => 'Place', 'name' => 'Allington'],
                    ['@type' => 'Place', 'name' => 'Barming'],
                    ['@type' => 'Place', 'name' => 'Tovil'],
                    ['@type' => 'Place', 'name' => 'Sandling'],
                    ['@type' => 'Place', 'name' => 'Boughton Monchelsea'],
                    ['@type' => 'Place', 'name' => 'Detling'],
                    ['@type' => 'Place', 'name' => 'Lenham'],
                    ['@type' => 'Place', 'name' => 'Yalding'],
                    ['@type' => 'Place', 'name' => 'Aylesford'],
                    ['@type' => 'Place', 'name' => 'Larkfield'],
                    ['@type' => 'Place', 'name' => 'West Malling'],
                    ['@type' => 'Place', 'name' => 'Kings Hill'],
                    ['@type' => 'Place', 'name' => 'Coxheath'],
                ],
                'availableChannel' => [
                    '@type' => 'ServiceChannel',
                    'servicePhone' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+447405726167',
                        'contactType' => 'customer service',
                    ],
                    'serviceLocation' => [
                        '@type' => 'Place',
                        'name' => 'Customer location in Maidstone',
                    ],
                ],
            ],
            $faq,
        ];
    }

    /**
     * Eastbourne location schemas. FAQ answers come from the visible page FAQs.
     */
    private static function eastbourneSchemas(array $faqs): array
    {
        $page = 'https://akquickmobiletyres.co.uk/locations/eastbourne';
        $faq = MetaHelper::faqSchema($faqs);
        $faq['@id'] = $page.'#faq';

        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                '@id' => $page.'#service',
                'name' => 'Mobile Tyre Fitting in Eastbourne',
                'serviceType' => 'Mobile tyre service',
                'description' => 'Mobile tyre fitting, new tyres and puncture repair in Eastbourne, East Sussex, from AK Quick Mobile Tyres in Crawley. Price and honest arrival time given before we travel. Phone answered 24 hours a day.',
                'url' => $page,
                'provider' => [
                    '@type' => 'TireShop',
                    '@id' => 'https://www.akquickmobiletyres.co.uk/#business',
                    'name' => 'AK Quick Mobile Tyres',
                    'url' => 'https://www.akquickmobiletyres.co.uk/',
                    'telephone' => '+447405726167',
                    'areaServed' => [
                        '@type' => 'City',
                        'name' => 'Crawley',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
                'areaServed' => [
                    ['@type' => 'City', 'name' => 'Eastbourne'],
                    ['@type' => 'Place', 'name' => 'Old Town'],
                    ['@type' => 'Place', 'name' => 'Meads'],
                    ['@type' => 'Place', 'name' => 'Hampden Park'],
                    ['@type' => 'Place', 'name' => 'Langney'],
                    ['@type' => 'Place', 'name' => 'Sovereign Harbour'],
                    ['@type' => 'Place', 'name' => 'Willingdon'],
                    ['@type' => 'Place', 'name' => 'Polegate'],
                    ['@type' => 'Place', 'name' => 'Hailsham'],
                    ['@type' => 'Place', 'name' => 'Pevensey'],
                    ['@type' => 'Place', 'name' => 'Seaford'],
                    ['@type' => 'Place', 'name' => 'Bexhill on Sea'],
                    ['@type' => 'Place', 'name' => 'Hastings'],
                ],
                'availableChannel' => [
                    '@type' => 'ServiceChannel',
                    'servicePhone' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+447405726167',
                        'contactType' => 'customer service',
                    ],
                    'serviceLocation' => [
                        '@type' => 'Place',
                        'name' => 'Customer location in Eastbourne',
                    ],
                ],
            ],
            $faq,
        ];
    }
}
