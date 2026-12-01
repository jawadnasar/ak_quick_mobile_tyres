<?php

namespace App\Http\Controllers;

use App\Helpers\LocationHelper;

class LocationController extends Controller
{
    public function index()
    {
        try {
            return LocationHelper::index();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function show(string $slug)
    {
        try {
            return LocationHelper::show($slug);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
