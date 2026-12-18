<?php

namespace App\Http\Controllers;
use App\Models\Service;

use Illuminate\Http\Request;

class ServicePageController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return view('services.show', compact('service'));
    }

    public function subService($slug, $subSlug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $subService = $service->subServices()->where('slug', $subSlug)->firstOrFail();
        return view('services.sub', compact('service', 'subService'));
    }
}
