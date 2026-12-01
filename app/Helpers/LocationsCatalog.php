<?php

namespace App\Helpers;

class LocationsCatalog
{
    public static function all(): array
    {
        return config('locations_catalog');
    }

    public static function find(string $slug): ?array
    {
        return collect(self::all())->firstWhere('slug', $slug);
    }

    public static function url(array $location): string
    {
        return route('locations.show', $location['slug']);
    }
}
