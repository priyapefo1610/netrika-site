<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Netrika Consulting')</title>
    <meta name="description" content="@yield('description', 'Strategy, technology and transformation consulting.')">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="top-line">
        <div class="container">
            <span><i class="fa-solid fa-phone"></i> +91 98765 43210</span>
            <span><i class="fa-regular fa-envelope"></i> info@netrika.com</span>
            <span><i class="fa-solid fa-location-dot"></i> Gurugram, India</span>
            <span class="social">
                <i class="fa-brands fa-linkedin-in"></i>
                <i class="fa-brands fa-x-twitter"></i>
                <i class="fa-brands fa-youtube"></i>
                <i class="fa-brands fa-facebook-f"></i>
            </span>
        </div>
    </div>

    <header class="header">
        <div class="container">
            <a class="logo" href="{{ route('home') }}"><b>N</b> Netrika <small>Consulting</small></a>
            <button class="menu-btn" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            <nav class="menu">
                <a href="{{ route('home') }}">Home</a>
                <div class="dropdown">
                    <a href="{{ url('/services') }}">Services <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="dropdown-list">
                        @foreach ($menuServices as $item)
                            <a href="{{ url('/services/' . $item->slug) }}">{{ $item->title }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ url('/#about') }}">About Us</a>
                <a href="{{ url('/#insights') }}">Insights</a>
                <a href="{{ url('/contact') }}">Careers</a>
                <a href="{{ url('/contact') }}">Contact Us</a>
                <a class="btn" href="{{ url('/contact') }}">Get a Quote →</a>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <a class="logo" href="{{ route('home') }}"><b>N</b> Netrika <small>Consulting</small></a>
                <p>Strategy. Technology. Transformation.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ url('/services') }}">Services</a>
                <a href="{{ url('/contact') }}">Contact Us</a>
            </div>
            <div>
                <h4>Our Services</h4>
                @foreach ($menuServices as $item)
                    <a href="{{ url('/services/' . $item->slug) }}">{{ $item->title }}</a>
                @endforeach
            </div>
            <div>
                <h4>Connect With Us</h4>
                <span class="social">
                    <i class="fa-brands fa-linkedin-in"></i>
                    <i class="fa-brands fa-x-twitter"></i>
                    <i class="fa-brands fa-youtube"></i>
                    <i class="fa-brands fa-facebook-f"></i>
                </span>
                <p>info@netrika.com</p>
                <p>+91 98765 43210</p>
            </div>
            <div>
                <h4>Subscribe to Our Newsletter</h4>
                <input type="email" placeholder="Your Email Address" aria-label="Email">
                <button class="btn" type="button">Subscribe</button>
            </div>
        </div>
        <p class="copyright">© {{ date('Y') }} Netrika Consulting. All rights reserved.</p>
    </footer>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>