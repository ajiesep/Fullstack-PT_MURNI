@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4">
                <i class="fas fa-file-contract me-2"></i>Terms of Service
            </h1>

            <div class="card mb-4">
                <div class="card-body">
                    <p class="text-muted mb-4">
                        <strong>Last Updated:</strong> {{ date('F d, Y') }}
                    </p>
                    <p>
                        Please read these Terms of Service ("Terms") carefully before using the {{ config('app.name', 'Ajiesep App') }} 
                        website and services operated by us.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">1. Acceptance of Terms</h2>
                    <p>
                        By accessing or using our service, you agree to be bound by these Terms. If you disagree with any 
                        part of the terms, then you may not access the service.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">2. Use License</h2>
                    <p>
                        Permission is granted to temporarily access the materials on {{ config('app.name', 'Ajiesep App') }}'s 
                        website for personal, non-commercial transitory viewing only. This is the grant of a license, not a 
                        transfer of title, and under this license you may not:
                    </p>
                    <ul>
                        <li>Modify or copy the materials</li>
                        <li>Use the materials for any commercial purpose or for any public display</li>
                        <li>Attempt to reverse engineer any software contained on the website</li>
                        <li>Remove any copyright or other proprietary notations from the materials</li>
                        <li>Transfer the materials to another person or "mirror" the materials on any other server</li>
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">3. User Accounts</h2>
                    <p>
                        When you create an account with us, you must provide information that is accurate, complete, and 
                        current at all times. You are responsible for safeguarding the password and for all activities that 
                        occur under your account.
                    </p>
                    <p class="mt-3">
                        You agree not to disclose your password to any third party. You must notify us immediately upon 
                        becoming aware of any breach of security or unauthorized use of your account.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">4. User Content</h2>
                    <p>
                        Our service allows you to post, link, store, share and otherwise make available certain information, 
                        text, graphics, or other material. You are responsible for the content that you post to the service, 
                        including its legality, reliability, and appropriateness.
                    </p>
                    <p class="mt-3">
                        By posting content to the service, you grant us the right and license to use, modify, publicly 
                        perform, publicly display, reproduce, and distribute such content on and through the service.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">5. Prohibited Uses</h2>
                    <p>You may not use our service:</p>
                    <ul>
                        <li>In any way that violates any applicable national or international law or regulation</li>
                        <li>To transmit, or procure the sending of, any advertising or promotional material without our prior 
                            written consent</li>
                        <li>To impersonate or attempt to impersonate the company, a company employee, another user, or any 
                            other person or entity</li>
                        <li>In any way that infringes upon the rights of others, or in any way is illegal, threatening, 
                            fraudulent, or harmful</li>
                        <li>To engage in any other conduct that restricts or inhibits anyone's use or enjoyment of the 
                            website</li>
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">6. Intellectual Property</h2>
                    <p>
                        The service and its original content, features, and functionality are and will remain the exclusive 
                        property of {{ config('app.name', 'Ajiesep App') }} and its licensors. The service is protected by 
                        copyright, trademark, and other laws.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">7. Termination</h2>
                    <p>
                        We may terminate or suspend your account and bar access to the service immediately, without prior notice 
                        or liability, under our sole discretion, for any reason whatsoever and without limitation, including 
                        but not limited to a breach of the Terms.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">8. Disclaimer</h2>
                    <p>
                        The information on this website is provided on an "as is" basis. To the fullest extent permitted by 
                        law, this Company excludes all representations, warranties, conditions and terms relating to our 
                        website and the use of this website.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">9. Limitation of Liability</h2>
                    <p>
                        In no event shall {{ config('app.name', 'Ajiesep App') }}, nor its directors, employees, partners, 
                        agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential, or 
                        punitive damages, including without limitation, loss of profits, data, use, goodwill, or other 
                        intangible losses, resulting from your use of the service.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">10. Governing Law</h2>
                    <p>
                        These Terms shall be interpreted and governed by the laws of the jurisdiction in which the Company 
                        operates, without regard to its conflict of law provisions.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h4 mb-3">11. Changes to Terms</h2>
                    <p>
                        We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a 
                        revision is material, we will provide at least 30 days notice prior to any new terms taking effect.
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="h4 mb-3">12. Contact Us</h2>
                    <p>
                        If you have any questions about these Terms of Service, please 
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

