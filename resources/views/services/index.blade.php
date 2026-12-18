@extends('layouts.app')

@section('title', 'Our Services | Netrika Consulting')

@section('content')
<section class="page-banner">
    <div class="container">
        <h1>Our Services</h1>
        <p>From strategy to execution, we support your business.</p>
    </div>
</section>

<section class="section">
    <div class="container service-list">
        @foreach ($services as $service)
            <div class="card">
                @if ($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" loading="lazy">
                @endif
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->short_description }}</p>
                <a href="{{ url('/services/' . $service->slug) }}">Learn More →</a>
            </div>
        @endforeach
    </div>
</section>
@endsection