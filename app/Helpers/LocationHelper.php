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
}
