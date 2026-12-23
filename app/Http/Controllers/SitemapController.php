<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about-us'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('services'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('locations'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('quote'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (\App\Helpers\ServicesCatalog::all() as $service) {
            $urls[] = [
                'loc' => \App\Helpers\ServicesCatalog::url($service),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (\App\Helpers\LocationsCatalog::all() as $location) {
            $urls[] = [
                'loc' => \App\Helpers\LocationsCatalog::url($location),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        $urls = array_map(function (array $url) {
            $url['loc'] = \App\Helpers\MetaHelper::preferredUrl($url['loc']);

            return $url;
        }, $urls);

        return response()->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
