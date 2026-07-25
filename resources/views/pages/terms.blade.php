@extends('layouts.app')

@section('title', 'Terms & Conditions - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    TERMS & CONDITIONS PAGE STYLES
    ============================================ */
    
    :root {
        --terms-primary: #0D452B;
        --terms-primary-dark: #072e1d;
        --terms-accent: #C7B68B;
        --terms-accent-dark: #a8946a;
        --terms-white: #FDFDFD;
        --terms-cream: #F8F6F0;
        --terms-slate: #6B7A8A;
        --terms-charcoal: #1E1E2A;
        --terms-success: #0d8c3c;
        --terms-warning: #f5a623;
        --terms-danger: #dc2626;
        --terms-shadow: 0 2px 16px rgba(0,0,0,0.04);
        --terms-shadow-hover: 0 12px 48px rgba(0,0,0,0.08);
        --terms-radius: 16px;
        --terms-radius-sm: 10px;
        --terms-transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .terms-page {
        padding-top: 0;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HERO SECTION
    ============================================ */
    .terms-hero {
        background: linear-gradient(145deg, var(--terms-primary) 0%, var(--terms-primary-dark) 100%);
        padding: clamp(50px, 8vw, 80px) 20px clamp(40px, 5vw, 60px);
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .terms-hero::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -20%;
        width: 60%;
        height: 150%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.05) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .terms-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -20%;
        width: 50%;
        height: 100%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.03) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .terms-hero-content {
        position: relative;
        z-index: 1;
        max-width: 850px;
        margin: 0 auto;
    }

    .terms-hero-content .terms-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 6px 22px;
        border-radius: 50px;
        font-size: clamp(12px, 1.2vw, 14px);
        font-weight: 600;
        color: var(--terms-accent);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
        letter-spacing: 0.5px;
    }

    .terms-hero-content .terms-badge i {
        margin-right: 6px;
    }

    .terms-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(32px, 6vw, 52px);
        font-weight: 800;
        margin-bottom: 8px;
        line-height: 1.1;
    }

    .terms-hero-content h1 .highlight {
        color: var(--terms-accent);
    }

    .terms-hero-content .last-updated {
        display: inline-block;
        padding: 4px 20px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50px;
        font-size: clamp(13px, 1vw, 15px);
        color: rgba(255, 255, 255, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.04);
        margin-top: 8px;
    }

    .terms-hero-stats {
        display: flex;
        justify-content: center;
        gap: clamp(30px, 5vw, 60px);
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .terms-hero-stats .stat {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .terms-hero-stats .stat .number {
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        color: var(--terms-accent);
    }

    .terms-hero-stats .stat .label {
        font-size: clamp(12px, 1vw, 14px);
        color: rgba(255, 255, 255, 0.5);
    }

    /* ============================================
    TERMS LAYOUT
    ============================================ */
    .terms-layout {
        max-width: 1280px;
        margin: 0 auto;
        padding: clamp(30px, 5vw, 50px) 20px;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: clamp(30px, 4vw, 50px);
        align-items: start;
    }

    /* ============================================
    SIDEBAR NAVIGATION
    ============================================ */
    .terms-sidebar {
        position: sticky;
        top: 100px;
        background: #fff;
        border-radius: var(--terms-radius);
        padding: clamp(20px, 2vw, 28px);
        box-shadow: var(--terms-shadow);
        border: 1px solid #f0f0f5;
    }

    .terms-sidebar .sidebar-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(16px, 1.3vw, 18px);
        font-weight: 700;
        color: var(--terms-charcoal);
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f5;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .terms-sidebar .sidebar-title i {
        color: var(--terms-primary);
    }

    .terms-nav {
        list-style: none;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .terms-nav li a {
        display: block;
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1vw, 16px);
        border-radius: var(--terms-radius-sm);
        font-size: clamp(13px, 0.8vw, 14px);
        font-weight: 500;
        color: var(--terms-slate);
        transition: var(--terms-transition);
        text-decoration: none;
        border-left: 3px solid transparent;
    }

    .terms-nav li a:hover {
        color: var(--terms-primary);
        background: rgba(13, 69, 43, 0.04);
    }

    .terms-nav li a.active {
        color: var(--terms-primary);
        background: rgba(13, 69, 43, 0.06);
        border-left-color: var(--terms-primary);
        font-weight: 600;
    }

    /* ============================================
    MAIN CONTENT
    ============================================ */
    .terms-content {
        background: #fff;
        border-radius: var(--terms-radius);
        padding: clamp(30px, 4vw, 48px);
        box-shadow: var(--terms-shadow);
        border: 1px solid #f0f0f5;
    }

    .terms-content .intro-box {
        background: var(--terms-cream);
        border-radius: var(--terms-radius-sm);
        padding: clamp(20px, 2vw, 28px) clamp(20px, 2.5vw, 32px);
        margin-bottom: 32px;
        border-left: 4px solid var(--terms-primary);
    }

    .terms-content .intro-box p {
        font-size: clamp(15px, 1vw, 17px);
        color: var(--terms-charcoal);
        line-height: 1.8;
        margin: 0;
    }

    .terms-content .intro-box p strong {
        color: var(--terms-primary);
    }

    .terms-content .intro-box .applicable-users {
        margin-top: 12px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .terms-content .intro-box .applicable-users .user-tag {
        padding: 4px 14px;
        background: rgba(13, 69, 43, 0.06);
        border-radius: 50px;
        font-size: clamp(12px, 0.8vw, 13px);
        color: var(--terms-primary);
        font-weight: 500;
    }

    /* ============================================
    TERMS SECTIONS
    ============================================ */
    .terms-section {
        margin-bottom: 32px;
        padding-bottom: 32px;
        border-bottom: 1px solid #f0f0f5;
        scroll-margin-top: 100px;
    }

    .terms-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .terms-section .section-number {
        display: inline-block;
        font-family: 'Outfit', sans-serif;
        font-size: clamp(12px, 0.8vw, 14px);
        font-weight: 700;
        color: var(--terms-accent);
        background: rgba(199, 182, 139, 0.1);
        padding: 2px 12px;
        border-radius: 50px;
        margin-bottom: 6px;
    }

    .terms-section h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 800;
        color: var(--terms-charcoal);
        margin-bottom: 12px;
    }

    .terms-section h3 {
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        color: var(--terms-charcoal);
        margin-top: 16px;
        margin-bottom: 8px;
    }

    .terms-section p {
        font-size: clamp(14px, 0.9vw, 16px);
        color: var(--terms-slate);
        line-height: 1.8;
        margin-bottom: 12px;
    }

    .terms-section ul {
        list-style: none;
        padding: 0;
        margin-bottom: 12px;
    }

    .terms-section ul li {
        padding: clamp(4px, 0.4vw, 6px) 0 clamp(4px, 0.4vw, 6px) 24px;
        position: relative;
        font-size: clamp(14px, 0.9vw, 16px);
        color: var(--terms-slate);
        line-height: 1.7;
    }

    .terms-section ul li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--terms-primary);
        font-weight: bold;
    }

    .terms-section ul li strong {
        color: var(--terms-charcoal);
    }

    .terms-section .highlight-box {
        background: #e8f5ed;
        border-radius: var(--terms-radius-sm);
        padding: clamp(16px, 1.5vw, 20px) clamp(20px, 2vw, 24px);
        margin: 12px 0;
        border: 1px solid rgba(13, 140, 60, 0.1);
    }

    .terms-section .highlight-box p {
        margin: 0;
        color: var(--terms-charcoal);
    }

    .terms-section .highlight-box i {
        color: var(--terms-success);
        margin-right: 8px;
    }

    .terms-section .warning-box {
        background: #fef5e8;
        border-radius: var(--terms-radius-sm);
        padding: clamp(16px, 1.5vw, 20px) clamp(20px, 2vw, 24px);
        margin: 12px 0;
        border: 1px solid rgba(245, 166, 35, 0.15);
    }

    .terms-section .warning-box p {
        margin: 0;
        color: var(--terms-charcoal);
    }

    .terms-section .warning-box i {
        color: var(--terms-warning);
        margin-right: 8px;
    }

    /* ============================================
    CONTACT DETAILS
    ============================================ */
    .contact-details {
        background: var(--terms-cream);
        border-radius: var(--terms-radius-sm);
        padding: clamp(16px, 1.5vw, 20px) clamp(20px, 2vw, 24px);
        margin-top: 8px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 20px;
    }

    .contact-details p {
        margin: 0;
        font-size: clamp(14px, 0.9vw, 15px);
        color: var(--terms-charcoal);
    }

    .contact-details p strong {
        color: var(--terms-charcoal);
    }

    .contact-details a {
        color: var(--terms-primary);
        font-weight: 600;
        text-decoration: none;
        transition: var(--terms-transition);
    }

    .contact-details a:hover {
        color: var(--terms-accent);
        text-decoration: underline;
    }

    /* ============================================
    TERMS ACTIONS
    ============================================ */
    .terms-actions {
        display: flex;
        gap: clamp(12px, 1.5vw, 16px);
        flex-wrap: wrap;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #f0f0f5;
    }

    .terms-actions .btn {
        padding: clamp(10px, 1vw, 14px) clamp(20px, 2vw, 28px);
        border-radius: var(--terms-radius-sm);
        font-weight: 600;
        font-size: clamp(13px, 0.8vw, 14px);
        cursor: pointer;
        transition: var(--terms-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .terms-actions .btn.outline {
        background: transparent;
        color: var(--terms-primary);
        border: 2px solid var(--terms-primary);
    }

    .terms-actions .btn.outline:hover {
        background: var(--terms-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    .terms-actions .btn.accent {
        background: var(--terms-accent);
        color: var(--terms-primary);
    }

    .terms-actions .btn.accent:hover {
        background: var(--terms-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(199, 182, 139, 0.3);
    }

    /* ============================================
    ACCEPTANCE FOOTER
    ============================================ */
    .terms-acceptance {
        margin-top: 24px;
        padding: clamp(20px, 2vw, 28px);
        background: linear-gradient(135deg, #e8f5ed, #d0ebe0);
        border-radius: var(--terms-radius-sm);
        text-align: center;
        border: 1px solid rgba(13, 140, 60, 0.1);
    }

    .terms-acceptance p {
        font-size: clamp(15px, 1vw, 17px);
        color: var(--terms-charcoal);
        margin-bottom: 4px;
    }

    .terms-acceptance p:last-child {
        margin-bottom: 0;
    }

    .terms-acceptance i {
        color: var(--terms-success);
        margin-right: 8px;
    }

    .terms-acceptance .terms-date {
        font-size: clamp(12px, 0.7vw, 14px);
        color: var(--terms-slate);
        margin-top: 4px;
        display: block;
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .terms-layout {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .terms-sidebar {
            position: static;
            display: none;
        }
        .contact-details {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .terms-hero {
            padding: 36px 16px 28px;
        }
        .terms-hero-content h1 {
            font-size: clamp(24px, 5vw, 30px);
        }

        .terms-content {
            padding: 20px 16px;
        }
        .terms-content .intro-box {
            padding: 16px;
        }
        .terms-content .intro-box p {
            font-size: 14px;
        }
        .terms-content .intro-box .applicable-users .user-tag {
            font-size: 11px;
            padding: 3px 10px;
        }

        .terms-section {
            margin-bottom: 24px;
            padding-bottom: 24px;
        }
        .terms-section h2 {
            font-size: clamp(20px, 4vw, 24px);
        }
        .terms-section h3 {
            font-size: 15px;
        }
        .terms-section p,
        .terms-section ul li {
            font-size: 14px;
        }

        .terms-actions {
            flex-direction: column;
        }
        .terms-actions .btn {
            width: 100%;
            justify-content: center;
        }

        .terms-hero-stats {
            gap: 20px;
        }
        .terms-hero-stats .stat .number {
            font-size: 24px;
        }
        .terms-hero-stats .stat .label {
            font-size: 11px;
        }

        .contact-details {
            padding: 14px 16px;
        }
        .contact-details p {
            font-size: 13px;
        }

        .terms-acceptance {
            padding: 16px;
        }
        .terms-acceptance p {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .terms-hero-stats {
            gap: 14px;
        }
        .terms-hero-stats .stat .number {
            font-size: 20px;
        }
        .terms-hero-stats .stat .label {
            font-size: 10px;
        }

        .terms-content {
            padding: 16px 12px;
        }
        .terms-section h2 {
            font-size: 18px;
        }
        .terms-section p,
        .terms-section ul li {
            font-size: 13px;
        }
        .terms-section ul li {
            padding-left: 20px;
        }

        .contact-details {
            grid-template-columns: 1fr;
            padding: 12px;
        }
        .contact-details p {
            font-size: 12px;
        }

        .terms-actions .btn {
            font-size: 13px;
            padding: 10px 16px;
        }

        .terms-acceptance p {
            font-size: 13px;
        }

        .terms-content .intro-box .applicable-users .user-tag {
            font-size: 10px;
            padding: 2px 8px;
        }
    }

    /* ============================================
    PRINT STYLES
    ============================================ */
    @media print {
        .header,
        .footer,
        .terms-sidebar,
        .terms-hero,
        .terms-actions {
            display: none !important;
        }
        .terms-page {
            padding-top: 0 !important;
        }
        .terms-content {
            box-shadow: none !important;
            padding: 20px !important;
            border: none !important;
        }
        .terms-hero-content h1 {
            color: var(--terms-charcoal) !important;
        }
        .terms-hero-content .last-updated {
            color: var(--terms-slate) !important;
            background: transparent !important;
            border: none !important;
        }
        .terms-section {
            page-break-inside: avoid !important;
        }
        .terms-acceptance {
            border: 1px solid #e8eaed !important;
        }
        .terms-layout {
            padding: 0 !important;
        }
    }
</style>

<!-- ==========================================
TERMS & CONDITIONS PAGE
========================================== -->
<div class="terms-page">

    <!-- ===== HERO SECTION ===== -->
    <div class="terms-hero">
        <div class="terms-hero-content">
            <div class="terms-badge">
                <i class="fa-solid fa-file-contract"></i> Terms & Conditions
            </div>
            <h1>Terms <span class="highlight">&amp; Conditions</span></h1>
            <span class="last-updated"><i class="fa-regular fa-calendar"></i> Last Updated: July 23, 2026</span>
            <div class="terms-hero-stats">
                <div class="stat">
                    <span class="number">1</span>
                    <span class="label">Version</span>
                </div>
                <div class="stat">
                    <span class="number">24</span>
                    <span class="label">Sections</span>
                </div>
                <div class="stat">
                    <span class="number">100%</span>
                    <span class="label">Transparent</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TERMS LAYOUT ===== -->
    <div class="terms-layout">

        <!-- ===== SIDEBAR ===== -->
        <aside class="terms-sidebar" id="termsSidebar">
            <div class="sidebar-title">
                <i class="fa-regular fa-list"></i> Contents
            </div>
            <ul class="terms-nav">
                <li><a href="#section-1" class="active">1. Acceptance of Terms</a></li>
                <li><a href="#section-2">2. About BuildWise Africa</a></li>
                <li><a href="#section-3">3. User Eligibility</a></li>
                <li><a href="#section-4">4. User Accounts</a></li>
                <li><a href="#section-5">5. Marketplace Terms</a></li>
                <li><a href="#section-6">6. Procurement Services</a></li>
                <li><a href="#section-7">7. Supplier Terms</a></li>
                <li><a href="#section-8">8. Supplier Verification Disclaimer</a></li>
                <li><a href="#section-9">9. Professional Services Disclaimer</a></li>
                <li><a href="#section-10">10. BuildWise AI Disclaimer</a></li>
                <li><a href="#section-11">11. International Procurement Services</a></li>
                <li><a href="#section-12">12. Payments and Subscriptions</a></li>
                <li><a href="#section-13">13. Procurement Concierge Services</a></li>
                <li><a href="#section-14">14. User-Generated Content</a></li>
                <li><a href="#section-15">15. Intellectual Property</a></li>
                <li><a href="#section-16">16. Prohibited Activities</a></li>
                <li><a href="#section-17">17. Limitation of Liability</a></li>
                <li><a href="#section-18">18. Future Services</a></li>
                <li><a href="#section-19">19. Account Termination</a></li>
                <li><a href="#section-20">20. Force Majeure</a></li>
                <li><a href="#section-21">21. Governing Law</a></li>
                <li><a href="#section-22">22. Changes to These Terms</a></li>
                <li><a href="#section-23">23. Contact Information</a></li>
                <li><a href="#section-24">24. User Acknowledgement</a></li>
            </ul>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <div class="terms-content">

            <!-- Introduction -->
            <div class="intro-box">
                <p>
                    <strong>Welcome to BuildWise Africa.</strong> These Terms &amp; Conditions govern your access to and use of BuildWise Africa's website, applications, marketplace, procurement services, and digital products.
                </p>
                <p style="margin-top: 12px;">
                    By creating an account or using any BuildWise service, you agree to comply with these Terms &amp; Conditions.
                </p>
                <p style="margin-top: 12px;">
                    <strong>These Terms apply to all users of the platform, including:</strong>
                </p>
                <div class="applicable-users">
                    <span class="user-tag">🏠 Homeowners</span>
                    <span class="user-tag">🏗️ Contractors</span>
                    <span class="user-tag">🏪 Suppliers</span>
                    <span class="user-tag">👷 Architects</span>
                    <span class="user-tag">🔧 Engineers</span>
                    <span class="user-tag">📐 Quantity Surveyors</span>
                    <span class="user-tag">🏢 Construction Companies</span>
                    <span class="user-tag">🏘️ Real Estate Developers</span>
                    <span class="user-tag">📊 Procurement Professionals</span>
                    <span class="user-tag">🏭 Manufacturers</span>
                    <span class="user-tag">🌍 International Suppliers</span>
                    <span class="user-tag">💼 Enterprise Clients</span>
                    <span class="user-tag">🤝 Investors &amp; Strategic Partners</span>
                </div>
                <p style="margin-top: 12px;">
                    If you do not agree with these Terms, please do not use BuildWise Africa.
                </p>
            </div>

            <!-- SECTION 1: ACCEPTANCE OF TERMS -->
            <div class="terms-section" id="section-1">
                <span class="section-number">Section 1</span>
                <h2>Acceptance of Terms</h2>
                <p>By creating an account, accessing, or using the BuildWise platform, you agree to comply with and be bound by these Terms and Conditions. These Terms apply to all users, including visitors, registered users, professionals, and suppliers.</p>
                <p>We reserve the right to update or modify these Terms at any time without prior notice. Your continued use of the platform following any changes constitutes your acceptance of the new Terms.</p>
            </div>

            <!-- SECTION 2: ABOUT BUILDWISE AFRICA -->
            <div class="terms-section" id="section-2">
                <span class="section-number">Section 2</span>
                <h2>About BuildWise Africa</h2>
                <p>BuildWise Africa is a Construction Technology and Procurement Infrastructure Company building the digital infrastructure for Africa's construction industry.</p>
                <h3>What We Provide</h3>
                <ul>
                    <li><strong>Construction procurement services</strong> - End-to-end procurement support</li>
                    <li><strong>Supplier discovery and verification</strong> - Finding and vetting trusted suppliers</li>
                    <li><strong>AI-powered construction tools</strong> - Intelligent construction assistance</li>
                    <li><strong>Project management solutions</strong> - Tools to manage your projects</li>
                    <li><strong>Market intelligence and pricing data</strong> - Real-time market insights</li>
                    <li><strong>Construction marketplace services</strong> - Connecting buyers and sellers</li>
                    <li><strong>Professional directories</strong> - Finding the right professionals</li>
                    <li><strong>Procurement Concierge Services</strong> - Premium procurement support</li>
                    <li><strong>Enterprise procurement solutions</strong> - Tailored for large organizations</li>
                    <li><strong>International supplier sourcing services</strong> - Global procurement</li>
                    <li><strong>Subscription-based software solutions</strong> - Premium platform features</li>
                </ul>
                <p><strong>Depending on the service being used, BuildWise may act as:</strong> A technology platform, procurement facilitator, procurement partner, marketplace operator, market intelligence provider, project management service provider, or business services provider.</p>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Certain BuildWise services may be governed by additional agreements, Statements of Work (SOWs), Service Level Agreements (SLAs), or Procurement Service Agreements.</p>
                </div>
            </div>

            <!-- SECTION 3: USER ELIGIBILITY -->
            <div class="terms-section" id="section-3">
                <span class="section-number">Section 3</span>
                <h2>User Eligibility</h2>
                <p>Users must:</p>
                <ul>
                    <li><strong>Be at least 18 years old</strong> - Age requirement for platform use</li>
                    <li><strong>Provide accurate and complete information</strong> - Truthful registration</li>
                    <li><strong>Maintain the security of their accounts</strong> - Protect your credentials</li>
                    <li><strong>Comply with applicable laws and regulations</strong> - Legal compliance</li>
                    <li><strong>Use BuildWise only for lawful purposes</strong> - Appropriate platform use</li>
                </ul>
                <p>Businesses and organizations are responsible for ensuring that the individuals creating and managing accounts are duly authorized to act on their behalf.</p>
            </div>

            <!-- SECTION 4: USER ACCOUNTS -->
            <div class="terms-section" id="section-4">
                <span class="section-number">Section 4</span>
                <h2>User Accounts</h2>
                <h3>User Responsibilities</h3>
                <ul>
                    <li><strong>Keeping their login credentials secure</strong> - Protect your account</li>
                    <li><strong>Maintaining accurate account information</strong> - Keep your profile updated</li>
                    <li><strong>Updating profile information when necessary</strong> - Stay current</li>
                    <li><strong>Reporting unauthorized access immediately</strong> - Security awareness</li>
                </ul>
                <h3>Account Suspension</h3>
                <p>BuildWise reserves the right to suspend or terminate accounts that:</p>
                <ul>
                    <li>Violate these Terms</li>
                    <li>Provide false information</li>
                    <li>Engage in fraudulent activities</li>
                    <li>Abuse other users or the platform</li>
                </ul>
            </div>

            <!-- SECTION 5: MARKETPLACE TERMS -->
            <div class="terms-section" id="section-5">
                <span class="section-number">Section 5</span>
                <h2>Marketplace Terms</h2>
                <p>BuildWise facilitates connections between buyers, suppliers, manufacturers, and professionals.</p>
                <p><strong>Users acknowledge that:</strong></p>
                <ul>
                    <li><strong>Product availability may vary</strong> - Inventory changes</li>
                    <li><strong>Market prices may fluctuate</strong> - Price volatility</li>
                    <li><strong>Supplier information is provided based on available data</strong> - Information accuracy</li>
                    <li><strong>Procurement decisions remain the responsibility of users</strong> - User accountability</li>
                </ul>
                <div class="warning-box">
                    <p><i class="fa-regular fa-triangle-exclamation"></i> BuildWise does not guarantee that every listed product or service will meet the specific requirements of every user.</p>
                </div>
            </div>

            <!-- SECTION 6: PROCUREMENT SERVICES -->
            <div class="terms-section" id="section-6">
                <span class="section-number">Section 6</span>
                <h2>Procurement Services</h2>
                <p>BuildWise offers different levels of procurement support depending on the service selected by the user.</p>
                <h3>Services May Include</h3>
                <ul>
                    <li><strong>Supplier sourcing</strong> - Finding the right suppliers</li>
                    <li><strong>Procurement facilitation</strong> - Guiding the procurement process</li>
                    <li><strong>Procurement management</strong> - Full procurement oversight</li>
                    <li><strong>Quote comparison services</strong> - Evaluating proposals</li>
                    <li><strong>Bulk procurement services</strong> - Volume purchasing</li>
                    <li><strong>International procurement services</strong> - Global sourcing</li>
                    <li><strong>Procurement Concierge Services</strong> - Premium support</li>
                    <li><strong>Enterprise procurement solutions</strong> - Organization-wide procurement</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Where BuildWise acts solely as a technology platform or facilitator, procurement decisions remain the responsibility of the user.</p>
                </div>
                <p>Where BuildWise is expressly engaged as a procurement partner or service provider, the engagement shall be governed by separate agreements specifying scope of work, responsibilities, deliverables, timelines, fees, payment schedules, warranties, liabilities, and dispute resolution procedures.</p>
            </div>

            <!-- SECTION 7: SUPPLIER TERMS -->
            <div class="terms-section" id="section-7">
                <span class="section-number">Section 7</span>
                <h2>Supplier Terms</h2>
                <h3>Suppliers Agree To</h3>
                <ul>
                    <li><strong>Provide accurate product information</strong> - Truthful listings</li>
                    <li><strong>Publish truthful pricing information</strong> - Transparent pricing</li>
                    <li><strong>Maintain professional conduct</strong> - Business professionalism</li>
                    <li><strong>Deliver products as agreed</strong> - Fulfill commitments</li>
                    <li><strong>Comply with applicable laws and industry regulations</strong> - Legal compliance</li>
                </ul>
                <h3>Suppliers Must Not</h3>
                <ul>
                    <li>Misrepresent products</li>
                    <li>Engage in price manipulation</li>
                    <li>Provide counterfeit goods</li>
                    <li>Engage in fraudulent procurement practices</li>
                    <li>Publish misleading advertisements or quotations</li>
                </ul>
                <div class="warning-box">
                    <p><i class="fa-regular fa-triangle-exclamation"></i> BuildWise reserves the right to suspend or permanently remove suppliers that violate these standards.</p>
                </div>
            </div>

            <!-- SECTION 8: SUPPLIER VERIFICATION DISCLAIMER -->
            <div class="terms-section" id="section-8">
                <span class="section-number">Section 8</span>
                <h2>Supplier Verification Disclaimer</h2>
                <p>BuildWise may verify suppliers using internal verification processes and available documentation.</p>
                <p><strong>Supplier verification does not constitute a guarantee of:</strong></p>
                <ul>
                    <li>Product quality</li>
                    <li>Financial stability</li>
                    <li>Manufacturing capacity</li>
                    <li>Regulatory compliance</li>
                    <li>Delivery performance</li>
                    <li>Construction outcomes</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Users are encouraged to conduct their own due diligence before entering into commercial agreements.</p>
                </div>
            </div>

            <!-- SECTION 9: PROFESSIONAL SERVICES DISCLAIMER -->
            <div class="terms-section" id="section-9">
                <span class="section-number">Section 9</span>
                <h2>Professional Services Disclaimer</h2>
                <p>Construction professionals listed on BuildWise are independent service providers.</p>
                <p><strong>BuildWise does not guarantee:</strong></p>
                <ul>
                    <li>Professional competence</li>
                    <li>Construction outcomes</li>
                    <li>Licensing status beyond submitted documentation</li>
                    <li>Service quality</li>
                    <li>Project delivery timelines</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Users are advised to independently evaluate professionals before engaging their services.</p>
                </div>
            </div>

            <!-- SECTION 10: BUILDWISE AI DISCLAIMER -->
            <div class="terms-section" id="section-10">
                <span class="section-number">Section 10</span>
                <h2>BuildWise AI Disclaimer</h2>
                <p>BuildWise AI is designed to provide:</p>
                <ul>
                    <li>Cost estimates</li>
                    <li>Supplier recommendations</li>
                    <li>Construction insights</li>
                    <li>Market intelligence</li>
                    <li>Procurement guidance</li>
                    <li>Project recommendations</li>
                </ul>
                <p><strong>BuildWise AI:</strong></p>
                <ul>
                    <li>Is not a licensed architect or engineer</li>
                    <li>Does not provide legal or financial advice</li>
                    <li>Does not replace professional construction services</li>
                    <li>May occasionally generate inaccurate or incomplete responses</li>
                </ul>
                <div class="warning-box">
                    <p><i class="fa-regular fa-triangle-exclamation"></i> Users are responsible for validating AI-generated recommendations before making procurement or construction decisions.</p>
                </div>
            </div>

            <!-- SECTION 11: INTERNATIONAL PROCUREMENT SERVICES -->
            <div class="terms-section" id="section-11">
                <span class="section-number">Section 11</span>
                <h2>International Procurement Services</h2>
                <p>BuildWise may facilitate procurement transactions involving manufacturers, exporters, distributors, international suppliers, and logistics partners.</p>
                <p><strong>International procurement may involve:</strong></p>
                <ul>
                    <li>Customs duties</li>
                    <li>Import taxes</li>
                    <li>Shipping costs</li>
                    <li>Foreign exchange fluctuations</li>
                    <li>Regulatory compliance requirements</li>
                    <li>Logistics delays</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> BuildWise shall not be liable for customs or regulatory issues unless expressly stated in a Procurement Services Agreement.</p>
                </div>
            </div>

            <!-- SECTION 12: PAYMENTS AND SUBSCRIPTIONS -->
            <div class="terms-section" id="section-12">
                <span class="section-number">Section 12</span>
                <h2>Payments and Subscriptions</h2>
                <p><strong>Users agree that:</strong></p>
                <ul>
                    <li><strong>Subscription fees are payable according to selected plans</strong> - Plan-based pricing</li>
                    <li><strong>Premium services may require advance payment</strong> - Upfront payments</li>
                    <li><strong>Failure to make payments may result in suspension or termination of services</strong> - Non-payment consequences</li>
                    <li><strong>Pricing may change with prior notice</strong> - Price updates</li>
                </ul>
                <p><strong>BuildWise reserves the right to introduce:</strong></p>
                <ul>
                    <li>New subscription plans</li>
                    <li>Enterprise pricing</li>
                    <li>Procurement service fees</li>
                    <li>International sourcing fees</li>
                    <li>Consulting fees</li>
                    <li>Premium marketplace services</li>
                </ul>
            </div>

            <!-- SECTION 13: PROCUREMENT CONCIERGE SERVICES -->
            <div class="terms-section" id="section-13">
                <span class="section-number">Section 13</span>
                <h2>Procurement Concierge Services</h2>
                <p>Procurement Concierge Services are premium offerings designed for clients seeking end-to-end procurement support.</p>
                <p><strong>Services may include:</strong></p>
                <ul>
                    <li>Supplier sourcing</li>
                    <li>Procurement planning</li>
                    <li>Quote comparison</li>
                    <li>Product recommendations</li>
                    <li>Delivery coordination</li>
                    <li>Procurement management</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> All Procurement Concierge engagements shall be governed by separate service agreements outlining scope of services, pricing, payment schedules, deliverables, responsibilities, and dispute resolution mechanisms.</p>
                </div>
            </div>

            <!-- SECTION 14: USER-GENERATED CONTENT -->
            <div class="terms-section" id="section-14">
                <span class="section-number">Section 14</span>
                <h2>User-Generated Content</h2>
                <p>Users retain ownership of content uploaded to BuildWise, including:</p>
                <ul>
                    <li>Product listings</li>
                    <li>Images</li>
                    <li>Project information</li>
                    <li>Reviews</li>
                    <li>Construction documents</li>
                    <li>BOQs and quotations</li>
                </ul>
                <p>By uploading content, users grant BuildWise a non-exclusive license to display, store, process, and promote such content for the purpose of operating and improving the platform.</p>
            </div>

            <!-- SECTION 15: INTELLECTUAL PROPERTY -->
            <div class="terms-section" id="section-15">
                <span class="section-number">Section 15</span>
                <h2>Intellectual Property</h2>
                <p>All intellectual property associated with BuildWise Africa, including logos, software, AI tools, platform designs, databases, documents, content, and branding, remain the exclusive property of BuildWise Africa unless otherwise stated.</p>
                <div class="warning-box">
                    <p><i class="fa-regular fa-triangle-exclamation"></i> Unauthorized use is strictly prohibited.</p>
                </div>
            </div>

            <!-- SECTION 16: PROHIBITED ACTIVITIES -->
            <div class="terms-section" id="section-16">
                <span class="section-number">Section 16</span>
                <h2>Prohibited Activities</h2>
                <p><strong>Users must not:</strong></p>
                <ul>
                    <li>Engage in fraud</li>
                    <li>Publish false information</li>
                    <li>Manipulate quotations or pricing</li>
                    <li>Upload malicious software</li>
                    <li>Abuse or harass other users</li>
                    <li>Circumvent payment systems</li>
                    <li>Misrepresent products or services</li>
                    <li>Violate applicable laws</li>
                </ul>
                <p><strong>Violations may result in:</strong></p>
                <ul>
                    <li>Account suspension</li>
                    <li>Permanent bans</li>
                    <li>Legal action where appropriate</li>
                </ul>
            </div>

            <!-- SECTION 17: LIMITATION OF LIABILITY -->
            <div class="terms-section" id="section-17">
                <span class="section-number">Section 17</span>
                <h2>Limitation of Liability</h2>
                <p>BuildWise's liability shall be limited to the specific obligations undertaken under the applicable subscription plan or service agreement.</p>
                <p><strong>BuildWise shall not be liable for losses arising from:</strong></p>
                <ul>
                    <li>Supplier misconduct</li>
                    <li>Professional negligence by third parties</li>
                    <li>Construction defects</li>
                    <li>User misconduct</li>
                    <li>AI-generated inaccuracies</li>
                    <li>Regulatory or customs issues</li>
                    <li>Force majeure events</li>
                    <li>Third-party service failures</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Nothing in these Terms excludes liability that cannot lawfully be excluded under applicable law.</p>
                </div>
            </div>

            <!-- SECTION 18: FUTURE SERVICES -->
            <div class="terms-section" id="section-18">
                <span class="section-number">Section 18</span>
                <h2>Future Services</h2>
                <p>BuildWise reserves the right to introduce additional services including, but not limited to:</p>
                <ul>
                    <li>Construction financing solutions</li>
                    <li>Construction insurance products</li>
                    <li>International procurement services</li>
                    <li>Market intelligence subscriptions</li>
                    <li>Enterprise procurement solutions</li>
                    <li>Software integrations and APIs</li>
                    <li>White-label procurement services</li>
                    <li>Construction investment products</li>
                    <li>Digital construction tools</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Additional services may be governed by separate agreements and policies.</p>
                </div>
            </div>

            <!-- SECTION 19: ACCOUNT TERMINATION -->
            <div class="terms-section" id="section-19">
                <span class="section-number">Section 19</span>
                <h2>Account Termination</h2>
                <p>BuildWise reserves the right to suspend or terminate accounts that:</p>
                <ul>
                    <li>Violate these Terms</li>
                    <li>Engage in unlawful conduct</li>
                    <li>Abuse the platform</li>
                    <li>Provide false information</li>
                    <li>Fail to comply with payment obligations</li>
                </ul>
                <p>Users may terminate their accounts at any time, subject to outstanding obligations.</p>
            </div>

            <!-- SECTION 20: FORCE MAJEURE -->
            <div class="terms-section" id="section-20">
                <span class="section-number">Section 20</span>
                <h2>Force Majeure</h2>
                <p>BuildWise shall not be liable for delays or failures resulting from events beyond its reasonable control, including:</p>
                <ul>
                    <li>Natural disasters</li>
                    <li>Government actions</li>
                    <li>Internet outages</li>
                    <li>Payment gateway disruptions</li>
                    <li>Third-party service interruptions</li>
                    <li>Political instability</li>
                    <li>International shipping disruptions</li>
                </ul>
            </div>

            <!-- SECTION 21: GOVERNING LAW -->
            <div class="terms-section" id="section-21">
                <span class="section-number">Section 21</span>
                <h2>Governing Law</h2>
                <p>These Terms &amp; Conditions shall be governed by the laws of the Federal Republic of Nigeria.</p>
                <p>Any disputes arising under these Terms shall be subject to the jurisdiction of the competent courts of Nigeria unless otherwise specified in a separate agreement.</p>
            </div>

            <!-- SECTION 22: CHANGES TO THESE TERMS -->
            <div class="terms-section" id="section-22">
                <span class="section-number">Section 22</span>
                <h2>Changes to These Terms</h2>
                <p>BuildWise may update these Terms &amp; Conditions from time to time.</p>
                <p><strong>Users will be notified of material changes through:</strong></p>
                <ul>
                    <li>Platform notifications</li>
                    <li>Email communications</li>
                    <li>Website announcements</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-info"></i> Continued use of BuildWise constitutes acceptance of any updated Terms.</p>
                </div>
            </div>

            <!-- SECTION 23: CONTACT INFORMATION -->
            <div class="terms-section" id="section-23">
                <span class="section-number">Section 23</span>
                <h2>Contact Information</h2>
                <p>If you have any questions about these Terms, please contact us at:</p>
                <div class="contact-details">
                    <p><strong>Email:</strong> <a href="mailto:legal@buildwise.africa">legal@buildwise.africa</a></p>
                    <p><strong>Support Email:</strong> <a href="mailto:support@buildwise.africa">support@buildwise.africa</a></p>
                    <p><strong>Phone:</strong> <a href="tel:+2349066862336">+234 906 686 2336</a></p>
                    <p><strong>Address:</strong> Abuja, Nigeria</p>
                </div>
            </div>

            <!-- SECTION 24: USER ACKNOWLEDGEMENT -->
            <div class="terms-section" id="section-24">
                <span class="section-number">Section 24</span>
                <h2>User Acknowledgement</h2>
                <p>By accessing or using BuildWise Africa, you acknowledge that:</p>
                <ul>
                    <li><strong>You have read and understood these Terms &amp; Conditions</strong> - Understanding of the agreement</li>
                    <li><strong>You agree to comply with all applicable policies and agreements</strong> - Commitment to compliance</li>
                    <li><strong>You understand the risks associated with procurement and construction activities</strong> - Risk awareness</li>
                    <li><strong>You accept that BuildWise's role may vary depending on the service being provided</strong> - Role understanding</li>
                    <li><strong>You agree to conduct appropriate due diligence before making construction or procurement decisions</strong> - Due diligence responsibility</li>
                </ul>
            </div>

            <!-- ===== TERMS ACTIONS ===== -->
            <div class="terms-actions">
                <button class="btn outline" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Print Terms
                </button>
                <button class="btn outline" id="downloadTerms">
                    <i class="fa-solid fa-download"></i> Download PDF
                </button>
                <a href="{{ route('privacy') }}" class="btn outline">
                    <i class="fa-solid fa-lock"></i> Privacy Policy
                </a>
                <a href="{{ route('help') }}" class="btn accent">
                    <i class="fa-regular fa-circle-question"></i> Help Center
                </a>
            </div>

            <!-- ===== ACCEPTANCE FOOTER ===== -->
            <div class="terms-acceptance">
                <p><i class="fa-regular fa-circle-check"></i> By using BuildWise, you agree to these Terms and Conditions.</p>
                <span class="terms-date">Last reviewed: July 23, 2026</span>
            </div>

        </div>
    </div>

</div>

<script>
    // ==========================================
    // SIDEBAR NAVIGATION - ACTIVE SECTION
    // ==========================================
    document.querySelectorAll('.terms-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                document.querySelectorAll('.terms-nav a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                const headerHeight = document.querySelector('.header')?.offsetHeight || 80;
                const targetPosition = target.offsetTop - headerHeight - 20;
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ==========================================
    // UPDATE ACTIVE NAV ON SCROLL
    // ==========================================
    const sections = document.querySelectorAll('.terms-section');
    const navLinks = document.querySelectorAll('.terms-nav a');

    function updateActiveNav() {
        const scrollPos = window.scrollY + 150;
        const headerHeight = document.querySelector('.header')?.offsetHeight || 80;

        sections.forEach(section => {
            const top = section.offsetTop - headerHeight - 20;
            const bottom = top + section.offsetHeight;
            if (scrollPos >= top && scrollPos < bottom) {
                const id = section.getAttribute('id');
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + id) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (!scrollTimeout) {
            scrollTimeout = setTimeout(() => {
                updateActiveNav();
                scrollTimeout = null;
            }, 100);
        }
    });

    // ==========================================
    // DOWNLOAD TERMS (PDF Simulation)
    // ==========================================
    document.getElementById('downloadTerms')?.addEventListener('click', function() {
        alert('📄 PDF download will be available soon. You can use "Print" and select "Save as PDF" to download a PDF version.');
    });

    // ==========================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ==========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const headerHeight = document.querySelector('.header')?.offsetHeight || 80;
                    const targetPosition = target.offsetTop - headerHeight - 20;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // ==========================================
    // INITIAL ACTIVE STATE
    // ==========================================
    setTimeout(updateActiveNav, 500);

    console.log('📋 BuildWise Terms & Conditions loaded successfully!');
    console.log('⚖️ Transparent and fair terms for all users.');
</script>
@endsection