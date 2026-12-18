@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="container">
        <div class="slide active">
            <p class="tag">STRATEGY • TECHNOLOGY • TRANSFORMATION</p>
            <h1>Building a Smarter Future <span>Together</span></h1>
            <p>We help organizations navigate change, harness technology, and achieve sustainable growth.</p>
        </div>
        <div class="slide">
            <p class="tag">CYBER SECURITY</p>
            <h1>Protecting Your Digital <span>Business</span></h1>
            <p>Strengthen your defenses with expert guidance.</p>
        </div>
        <div class="slide">
            <p class="tag">RISK & COMPLIANCE</p>
            <h1>Manage Risk With <span>Confidence</span></h1>
            <p>Stay compliant and manage risks effectively.</p>
        </div>

        <a class="btn" href="{{ url('/services') }}">Explore Our Services →</a>
        <a class="btn video-btn" href="VIDEO_LINK" target="_blank" rel="noopener">Watch Video</a>

        <div class="dots">
            <button class="dot active" aria-label="Slide 1"></button>
            <button class="dot" aria-label="Slide 2"></button>
            <button class="dot" aria-label="Slide 3"></button>
        </div>
        <div class="arrows">
            <button class="prev" aria-label="Previous">←</button>
            <button class="next" aria-label="Next">→</button>
        </div>
    </div>
</section>

@php $icons = ['fa-shield-halved', 'fa-chart-line', 'fa-magnifying-glass', 'fa-people-group', 'fa-globe']; @endphp

<section class="section">
    <div class="container center">
        <p class="label">Our Services</p>
        <h2>End-to-End Consulting Solutions</h2>
        <p>From strategy to execution, we offer comprehensive services to meet your business needs.</p>

        <div class="service-grid">
            @foreach ($services as $service)
                <div class="card">
                    <i class="icon fa-solid {{ $icons[$loop->index] }}"></i>
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->short_description }}</p>
                    <a href="{{ url('/services/' . $service->slug) }}">Learn More →</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section light" id="about">
    <div class="container about-grid">
        <img src="{{ asset('images/about.jpg') }}" alt="Team meeting" loading="lazy">
        <div>
            <p class="label">About Netrika</p>
            <h2>Trusted Partner for Business Transformation</h2>
            <p>Netrika Consulting helps organizations achieve their goals through innovative solutions, deep expertise and commitment to excellence.</p>
            <a class="btn" href="{{ url('/contact') }}">Learn More About Us →</a>
        </div>
        <div class="stats">
            <p><b>10+</b> Years of Excellence</p>
            <p><b>500+</b> Happy Clients</p>
            <p><b>25+</b> Countries</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container why-grid">
        <div>
            <p class="label">Why Choose Us</p>
            <h2>Your Success, Our Priority</h2>
            <div class="features">
                <div>
                    <i class="icon fa-regular fa-lightbulb"></i>
                    <h3>Expert Team</h3>
                    <p>Professionals with deep domain knowledge.</p>
                </div>
                <div>
                    <i class="icon fa-solid fa-rocket"></i>
                    <h3>Innovative Solutions</h3>
                    <p>Modern strategies for your business growth.</p>
                </div>
                <div>
                    <i class="icon fa-solid fa-shield-halved"></i>
                    <h3>Commitment to Quality</h3>
                    <p>Excellence in every project we undertake.</p>
                </div>
                <div>
                    <i class="icon fa-solid fa-headset"></i>
                    <h3>Dedicated Support</h3>
                    <p>Always here to support you at every step.</p>
                </div>
            </div>
        </div>
        <div class="contact-box">
            <h3>Let's Build Something Great Together</h3>
            <p>Get in touch with our experts today.</p>
            <a class="btn white-btn" href="{{ url('/contact') }}">Contact Us →</a>
        </div>
    </div>
</section>

<section class="section light" id="work">
    <div class="container">
        <p class="label">Our Work</p>
        <h2>Case Studies</h2>
        <div class="post-grid">
            <div class="post">
                <img src="{{ asset('images/case1.jpg') }}" alt="Office buildings" loading="lazy">
                <div>
                    <span class="badge">Risk & Compliance</span>
                    <h3>Enhancing Compliance Framework for a Global Enterprise</h3>
                </div>
            </div>
            <div class="post">
                <img src="{{ asset('images/case2.jpg') }}" alt="Laptop security" loading="lazy">
                <div>
                    <span class="badge">Cyber Security</span>
                    <h3>Strengthening Cyber Defenses for a Financial Firm</h3>
                </div>
            </div>
            <div class="post">
                <img src="{{ asset('images/case3.jpg') }}" alt="Judge hammer" loading="lazy">
                <div>
                    <span class="badge">Forensic Investigation</span>
                    <h3>Digital Forensics for a High-Profile Case</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container center">
        <p class="label">What Our Clients Say</p>
        <h2>Trusted by Businesses Worldwide</h2>
        <div class="review-box">
            <button class="review-prev" aria-label="Previous review">←</button>
            <div class="review active">
                <p>Sample review: their team is professional, responsive and understands our needs.</p>
                <h3>Client Name</h3>
            </div>
            <div class="review">
                <p>Sample review: good support from planning to final delivery.</p>
                <h3>Client Name</h3>
            </div>
            <button class="review-next" aria-label="Next review">→</button>
        </div>
    </div>
</section>

<section class="section light" id="insights">
    <div class="container">
        <p class="label">Latest Insights</p>
        <h2>From Our Blog</h2>
        <div class="post-grid">
            <div class="post">
                <img src="{{ asset('images/case2.jpg') }}" alt="Cyber security" loading="lazy">
                <div>
                    <small>Dec 10, 2026</small>
                    <h3>Top 5 Cyber Security Trends for 2027</h3>
                </div>
            </div>
            <div class="post">
                <img src="{{ asset('images/case3.jpg') }}" alt="Law" loading="lazy">
                <div>
                    <small>Dec 05, 2026</small>
                    <h3>Understanding the Latest Regulatory Changes</h3>
                </div>
            </div>
            <div class="post">
                <img src="{{ asset('images/network.jpg') }}" alt="Technology" loading="lazy">
                <div>
                    <small>Nov 28, 2026</small>
                    <h3>How AI is Transforming Business Consulting</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container">
        <div>
            <h2>Ready to Transform Your Business?</h2>
            <p>Partner with Netrika for expert guidance and innovative solutions.</p>
        </div>
        <a class="btn white-btn" href="{{ url('/contact') }}">Get a Free Consultation →</a>
    </div>
</section>
@endsection