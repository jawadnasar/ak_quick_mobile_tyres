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

        $meta = MetaHelper::make(
            $location['title'] . ' | ' . config('company.short_name'),
            $location['short_description']
        );

        return view('locations.show', compact('location', 'services', 'meta'));
    }
}
