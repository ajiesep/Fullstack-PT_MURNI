@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4">
                <i class="fas fa-info-circle me-2"></i>About Us
            </h1>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Welcome to {{ config('app.name', 'Ajiesep App') }}</h2>
                    <p class="lead">
                        {{ config('app.name', 'Ajiesep App') }} is a modern, modular web application built with Laravel. 
                        Our platform provides a flexible and scalable solution for managing content, products, and user interactions.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Our Mission</h2>
                    <p>
                        Our mission is to provide a powerful, yet easy-to-use platform that enables businesses and individuals 
                        to create and manage their online presence effectively. We believe in building software that is both 
                        feature-rich and user-friendly.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Key Features</h2>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h5><i class="fas fa-puzzle-piece text-primary me-2"></i>Modular Architecture</h5>
                            <p class="text-muted">
                                Our application is built with a modular architecture, allowing you to enable or disable 
                                features as needed. Each module is self-contained and can be managed independently.
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5><i class="fas fa-shield-alt text-success me-2"></i>Secure & Reliable</h5>
                            <p class="text-muted">
                                We implement industry-standard security practices with role-based access control and 
                                comprehensive permission management to keep your data safe.
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5><i class="fas fa-mobile-alt text-info me-2"></i>Responsive Design</h5>
                            <p class="text-muted">
                                Our platform is fully responsive and works seamlessly on desktop, tablet, and mobile devices, 
                                ensuring a great user experience across all devices.
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h5><i class="fas fa-cogs text-warning me-2"></i>Easy Management</h5>
                            <p class="text-muted">
                                With our intuitive admin panel, managing your content, users, and settings has never been easier. 
                                Everything you need is just a click away.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">Technology Stack</h2>
                    <p>This application is built using modern web technologies:</p>
                    <ul>
                        <li><strong>Laravel 10.x</strong> - A powerful PHP framework for web artisans</li>
                        <li><strong>Bootstrap 5</strong> - The world's most popular front-end framework</li>
                        <li><strong>Font Awesome</strong> - Beautiful icons for your web projects</li>
                        <li><strong>MySQL/PostgreSQL</strong> - Robust database solutions</li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="h4 mb-3">Contact Us</h2>
                    <p>
                        If you have any questions, suggestions, or need support, please don't hesitate to 
                        @if(Route::has('contact.index'))
                        <a href="{{ route('contact.index') }}">contact us</a>.
                        @else
                        contact us.
                        @endif
                        We're here to help!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

