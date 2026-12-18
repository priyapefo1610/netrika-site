@extends('layouts.app')

@section('title', 'Contact Us | Netrika Consulting')

@section('content')
<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Tell us what you need and our team will reply.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="contact-form" method="POST" action="{{ route('contact') }}">
            @csrf

            @if (session('success'))
                <p class="success">{{ session('success') }}</p>
            @endif

            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="phone">Phone (optional)</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
            @error('phone') <p class="error">{{ $message }}</p> @enderror

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
            @error('message') <p class="error">{{ $message }}</p> @enderror

            <button class="btn" type="submit">Send Message</button>
        </form>
    </div>
</section>
@endsection