<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form');
    }

    public function store(Request $request)
    {
        Service::create($this->getData($request));
        return redirect()->route('services.index');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->getData($request, $service->id));
        return redirect()->route('services.index');
    }

    private function getData($request, $id = null)
    {
        $request->merge(['slug' => Str::slug($request->title)]);

        $data = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:services,slug,' . $id,
            'short_description' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        return $data;
    }
}
