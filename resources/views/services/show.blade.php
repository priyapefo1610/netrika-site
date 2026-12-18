@extends('layouts.app')

@section('title', $service->title . ' | Netrika Consulting')
@section('description', $service->short_description)

@section('content')
<section class="page-banner">
    <div class="container">
        <p><a href="{{ route('home') }}">Home</a> / <a href="{{ url('/services') }}">Services</a> / {{ $service->title }}</p>
        <h1>{{ $service->title }}</h1>
        <p>{{ $service->short_description }}</p>
    </div>
</section>

<section class="section">
    <div class="container detail-grid">
        <div>
            <h2>Overview</h2>
            <p class="description">{{ $service->description }}</p>
        </div>
        @if ($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}">
        @endif
    </div>
</section>

<section class="section light">
    <div class="container">
        <h2>What We Offer</h2>
        <div class="service-list">
            @forelse ($service->subServices as $subService)
                <div class="card">
                    <h3>{{ $subService->title }}</h3>
                    <p>{{ $subService->description }}</p>
                    <a href="{{ url('/services/' . $service->slug . '/' . $subService->slug) }}">View Details →</a>
                </div>
            @empty
                <p>Details coming soon.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Common Questions</h2>
        <details>
            <summary>How do we get started?</summary>
            <p>Send us a message from the contact page and our team will reply to you.</p>
        </details>
        <details>
            <summary>Can the service be customised?</summary>
            <p>Yes, we plan the work according to your business needs.</p>
        </details>
    </div>
</section>
@endsection