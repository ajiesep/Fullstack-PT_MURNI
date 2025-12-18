@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4">
                <i class="fas fa-shield-alt me-2"></i>Privacy Policy
            </h1>

            <div class="card mb-4">
                <div class="card-body">
                    <p class="text-muted mb-4">
                        <strong>Last Updated:</strong> {{ date('F d, Y') }}
                    </p>
                    <p>
                        At {{ config('app.name', 'Ajiesep App') }}, we take your privacy seriously. This Privacy Policy 
                        explains how we collect, use, disclose, and safeguard your information when you use our website 
                        and services.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">1. Information We Collect</h2>
                    <h5 class="h6 mb-2">Personal Information</h5>
                    <p>
                        We may collect personal information that you voluntarily provide to us when you:
                    </p>
                    <ul>
                        <li>Register for an account</li>
                        <li>Use our contact form</li>
                        <li>Subscribe to our newsletter</li>
                        <li>Make a purchase or transaction</li>
                    </ul>
                    <p class="mt-3">
                        This information may include your name, email address, phone number, and other contact details.
                    </p>

                    <h5 class="h6 mb-2 mt-4">Automatically Collected Information</h5>
                    <p>
                        When you visit our website, we may automatically collect certain information about your device, 
                        including information about your web browser, IP address, time zone, and some of the cookies that 
                        are installed on your device.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">2. How We Use Your Information</h2>
                    <p>We use the information we collect to:</p>
                    <ul>
                        <li>Provide, maintain, and improve our services</li>
                        <li>Process your transactions and send related information</li>
                        <li>Send you technical notices, updates, and support messages</li>
                        <li>Respond to your comments, questions, and requests</li>
                        <li>Monitor and analyze trends, usage, and activities</li>
                        <li>Detect, prevent, and address technical issues</li>
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">3. Information Sharing and Disclosure</h2>
                    <p>
                        We do not sell, trade, or rent your personal information to third parties. We may share your 
                        information only in the following circumstances:
                    </p>
                    <ul>
                        <li><strong>Service Providers:</strong> We may share information with third-party service providers 
                            who perform services on our behalf.</li>
                        <li><strong>Legal Requirements:</strong> We may disclose your information if required to do so by 
                            law or in response to valid requests by public authorities.</li>
                        <li><strong>Business Transfers:</strong> If we are involved in a merger, acquisition, or asset sale, 
                            your information may be transferred.</li>
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">4. Data Security</h2>
                    <p>
                        We implement appropriate technical and organizational security measures to protect your personal 
                        information against unauthorized access, alteration, disclosure, or destruction. However, no method 
                        of transmission over the Internet or electronic storage is 100% secure.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">5. Your Rights</h2>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access and receive a copy of your personal data</li>
                        <li>Rectify inaccurate or incomplete data</li>
                        <li>Request deletion of your personal data</li>
                        <li>Object to processing of your personal data</li>
                        <li>Request restriction of processing your personal data</li>
                        <li>Request transfer of your personal data</li>
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">6. Cookies</h2>
                    <p>
                        We use cookies and similar tracking technologies to track activity on our website and hold certain 
                        information. You can instruct your browser to refuse all cookies or to indicate when a cookie is 
                        being sent.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">7. Changes to This Privacy Policy</h2>
                    <p>
                        We may update our Privacy Policy from time to time. We will notify you of any changes by posting 
                        the new Privacy Policy on this page and updating the "Last Updated" date.
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="h4 mb-3">8. Contact Us</h2>
                    <p>
                        If you have any questions about this Privacy Policy, please 
                        @if(Route::has('contact.index'))
                        <a href="{{ route('contact.index') }}">contact us</a>.
                        @else
                        contact us.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

