@extends('layouts.app')

@section('title', $subService->title . ' | Netrika Consulting')
@section('description', $subService->description)

@section('content')
<section class="page-banner">
    <div class="container">
        <p><a href="{{ url('/services') }}">Services</a> / <a href="{{ url('/services/' . $service->slug) }}">{{ $service->title }}</a> / {{ $subService->title }}</p>
        <h1>{{ $subService->title }}</h1>
    </div>
</section>

<section class="section">
    <div class="container detail-grid">
        <div>
            <h2>Overview</h2>
            <p class="description">{{ $subService->description }}</p>
            <a class="btn" href="{{ url('/contact') }}">Talk to an Expert →</a>
        </div>
        <div class="card">
            <h3>More in {{ $service->title }}</h3>
            @foreach ($service->subServices as $item)
                <p><a href="{{ url('/services/' . $service->slug . '/' . $item->slug) }}">{{ $item->title }}</a></p>
            @endforeach
        </div>
    </div>
</section>
@endsection