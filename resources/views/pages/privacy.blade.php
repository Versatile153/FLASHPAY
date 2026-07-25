@extends('layouts.app')

@section('title', 'Privacy Policy - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    PRIVACY POLICY PAGE STYLES
    ============================================ */
    
    :root {
        --privacy-primary: #0D452B;
        --privacy-primary-dark: #072e1d;
        --privacy-accent: #C7B68B;
        --privacy-accent-dark: #a8946a;
        --privacy-white: #FDFDFD;
        --privacy-cream: #F8F6F0;
        --privacy-slate: #6B7A8A;
        --privacy-charcoal: #1E1E2A;
        --privacy-success: #0d8c3c;
        --privacy-warning: #f5a623;
        --privacy-danger: #dc2626;
        --privacy-shadow: 0 2px 16px rgba(0,0,0,0.04);
        --privacy-shadow-hover: 0 12px 48px rgba(0,0,0,0.08);
        --privacy-radius: 16px;
        --privacy-radius-sm: 10px;
        --privacy-transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .privacy-page {
        padding-top: 0;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HERO SECTION
    ============================================ */
    .privacy-hero {
        background: linear-gradient(145deg, var(--privacy-primary) 0%, var(--privacy-primary-dark) 100%);
        padding: clamp(50px, 8vw, 80px) 20px clamp(40px, 5vw, 60px);
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .privacy-hero::before {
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

    .privacy-hero::after {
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

    .privacy-hero-content {
        position: relative;
        z-index: 1;
        max-width: 850px;
        margin: 0 auto;
    }

    .privacy-hero-content .privacy-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 6px 22px;
        border-radius: 50px;
        font-size: clamp(12px, 1.2vw, 14px);
        font-weight: 600;
        color: var(--privacy-accent);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
        letter-spacing: 0.5px;
    }

    .privacy-hero-content .privacy-badge i {
        margin-right: 6px;
    }

    .privacy-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(32px, 6vw, 52px);
        font-weight: 800;
        margin-bottom: 8px;
        line-height: 1.1;
    }

    .privacy-hero-content h1 .highlight {
        color: var(--privacy-accent);
    }

    .privacy-hero-content .last-updated {
        display: inline-block;
        padding: 4px 20px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50px;
        font-size: clamp(13px, 1vw, 15px);
        color: rgba(255, 255, 255, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.04);
        margin-top: 8px;
    }

    .privacy-hero-stats {
        display: flex;
        justify-content: center;
        gap: clamp(30px, 5vw, 60px);
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .privacy-hero-stats .stat {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .privacy-hero-stats .stat .number {
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        color: var(--privacy-accent);
    }

    .privacy-hero-stats .stat .label {
        font-size: clamp(12px, 1vw, 14px);
        color: rgba(255, 255, 255, 0.5);
    }

    /* ============================================
    PRIVACY LAYOUT
    ============================================ */
    .privacy-layout {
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
    .privacy-sidebar {
        position: sticky;
        top: 100px;
        background: #fff;
        border-radius: var(--privacy-radius);
        padding: clamp(20px, 2vw, 28px);
        box-shadow: var(--privacy-shadow);
        border: 1px solid #f0f0f5;
    }

    .privacy-sidebar .sidebar-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(16px, 1.3vw, 18px);
        font-weight: 700;
        color: var(--privacy-charcoal);
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f5;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .privacy-sidebar .sidebar-title i {
        color: var(--privacy-primary);
    }

    .privacy-nav {
        list-style: none;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .privacy-nav li a {
        display: block;
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1vw, 16px);
        border-radius: var(--privacy-radius-sm);
        font-size: clamp(13px, 0.8vw, 14px);
        font-weight: 500;
        color: var(--privacy-slate);
        transition: var(--privacy-transition);
        text-decoration: none;
        border-left: 3px solid transparent;
    }

    .privacy-nav li a:hover {
        color: var(--privacy-primary);
        background: rgba(13, 69, 43, 0.04);
    }

    .privacy-nav li a.active {
        color: var(--privacy-primary);
        background: rgba(13, 69, 43, 0.06);
        border-left-color: var(--privacy-primary);
        font-weight: 600;
    }

    /* ============================================
    MAIN CONTENT
    ============================================ */
    .privacy-content {
        background: #fff;
        border-radius: var(--privacy-radius);
        padding: clamp(30px, 4vw, 48px);
        box-shadow: var(--privacy-shadow);
        border: 1px solid #f0f0f5;
    }

    .privacy-content .intro-box {
        background: var(--privacy-cream);
        border-radius: var(--privacy-radius-sm);
        padding: clamp(20px, 2vw, 28px) clamp(20px, 2.5vw, 32px);
        margin-bottom: 32px;
        border-left: 4px solid var(--privacy-primary);
    }

    .privacy-content .intro-box p {
        font-size: clamp(15px, 1vw, 17px);
        color: var(--privacy-charcoal);
        line-height: 1.8;
        margin: 0;
    }

    .privacy-content .intro-box p strong {
        color: var(--privacy-primary);
    }

    /* ============================================
    PRIVACY SECTIONS
    ============================================ */
    .privacy-section {
        margin-bottom: 32px;
        padding-bottom: 32px;
        border-bottom: 1px solid #f0f0f5;
        scroll-margin-top: 100px;
    }

    .privacy-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .privacy-section .section-number {
        display: inline-block;
        font-family: 'Outfit', sans-serif;
        font-size: clamp(12px, 0.8vw, 14px);
        font-weight: 700;
        color: var(--privacy-accent);
        background: rgba(199, 182, 139, 0.1);
        padding: 2px 12px;
        border-radius: 50px;
        margin-bottom: 6px;
    }

    .privacy-section h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(22px, 2.5vw, 30px);
        font-weight: 800;
        color: var(--privacy-charcoal);
        margin-bottom: 12px;
    }

    .privacy-section h3 {
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        color: var(--privacy-charcoal);
        margin-top: 16px;
        margin-bottom: 8px;
    }

    .privacy-section p {
        font-size: clamp(14px, 0.9vw, 16px);
        color: var(--privacy-slate);
        line-height: 1.8;
        margin-bottom: 12px;
    }

    .privacy-section ul {
        list-style: none;
        padding: 0;
        margin-bottom: 12px;
    }

    .privacy-section ul li {
        padding: clamp(4px, 0.4vw, 6px) 0 clamp(4px, 0.4vw, 6px) 24px;
        position: relative;
        font-size: clamp(14px, 0.9vw, 16px);
        color: var(--privacy-slate);
        line-height: 1.7;
    }

    .privacy-section ul li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--privacy-primary);
        font-weight: bold;
    }

    .privacy-section ul li strong {
        color: var(--privacy-charcoal);
    }

    .privacy-section .highlight-box {
        background: #e8f5ed;
        border-radius: var(--privacy-radius-sm);
        padding: clamp(16px, 1.5vw, 20px) clamp(20px, 2vw, 24px);
        margin: 12px 0;
        border: 1px solid rgba(13, 140, 60, 0.1);
    }

    .privacy-section .highlight-box p {
        margin: 0;
        color: var(--privacy-charcoal);
    }

    .privacy-section .highlight-box i {
        color: var(--privacy-success);
        margin-right: 8px;
    }

    /* ============================================
    CONTACT DETAILS
    ============================================ */
    .contact-details {
        background: var(--privacy-cream);
        border-radius: var(--privacy-radius-sm);
        padding: clamp(16px, 1.5vw, 20px) clamp(20px, 2vw, 24px);
        margin-top: 8px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 20px;
    }

    .contact-details p {
        margin: 0;
        font-size: clamp(14px, 0.9vw, 15px);
        color: var(--privacy-charcoal);
    }

    .contact-details p strong {
        color: var(--privacy-charcoal);
    }

    .contact-details a {
        color: var(--privacy-primary);
        font-weight: 600;
        text-decoration: none;
        transition: var(--privacy-transition);
    }

    .contact-details a:hover {
        color: var(--privacy-accent);
        text-decoration: underline;
    }

    /* ============================================
    PRIVACY ACTIONS
    ============================================ */
    .privacy-actions {
        display: flex;
        gap: clamp(12px, 1.5vw, 16px);
        flex-wrap: wrap;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #f0f0f5;
    }

    .privacy-actions .btn {
        padding: clamp(10px, 1vw, 14px) clamp(20px, 2vw, 28px);
        border-radius: var(--privacy-radius-sm);
        font-weight: 600;
        font-size: clamp(13px, 0.8vw, 14px);
        cursor: pointer;
        transition: var(--privacy-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .privacy-actions .btn.outline {
        background: transparent;
        color: var(--privacy-primary);
        border: 2px solid var(--privacy-primary);
    }

    .privacy-actions .btn.outline:hover {
        background: var(--privacy-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    .privacy-actions .btn.accent {
        background: var(--privacy-accent);
        color: var(--privacy-primary);
    }

    .privacy-actions .btn.accent:hover {
        background: var(--privacy-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(199, 182, 139, 0.3);
    }

    /* ============================================
    ACCEPTANCE FOOTER
    ============================================ */
    .privacy-acceptance {
        margin-top: 24px;
        padding: clamp(20px, 2vw, 28px);
        background: linear-gradient(135deg, #e8f5ed, #d0ebe0);
        border-radius: var(--privacy-radius-sm);
        text-align: center;
        border: 1px solid rgba(13, 140, 60, 0.1);
    }

    .privacy-acceptance p {
        font-size: clamp(15px, 1vw, 17px);
        color: var(--privacy-charcoal);
        margin-bottom: 4px;
    }

    .privacy-acceptance p:last-child {
        margin-bottom: 0;
    }

    .privacy-acceptance i {
        color: var(--privacy-success);
        margin-right: 8px;
    }

    .privacy-acceptance .privacy-date {
        font-size: clamp(12px, 0.7vw, 14px);
        color: var(--privacy-slate);
        margin-top: 4px;
        display: block;
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .privacy-layout {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .privacy-sidebar {
            position: static;
            display: none;
        }
        .contact-details {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .privacy-hero {
            padding: 36px 16px 28px;
        }
        .privacy-hero-content h1 {
            font-size: clamp(24px, 5vw, 30px);
        }

        .privacy-content {
            padding: 20px 16px;
        }
        .privacy-content .intro-box {
            padding: 16px;
        }
        .privacy-content .intro-box p {
            font-size: 14px;
        }

        .privacy-section {
            margin-bottom: 24px;
            padding-bottom: 24px;
        }
        .privacy-section h2 {
            font-size: clamp(20px, 4vw, 24px);
        }
        .privacy-section h3 {
            font-size: 15px;
        }
        .privacy-section p,
        .privacy-section ul li {
            font-size: 14px;
        }

        .privacy-actions {
            flex-direction: column;
        }
        .privacy-actions .btn {
            width: 100%;
            justify-content: center;
        }

        .privacy-hero-stats {
            gap: 20px;
        }
        .privacy-hero-stats .stat .number {
            font-size: 24px;
        }
        .privacy-hero-stats .stat .label {
            font-size: 11px;
        }

        .contact-details {
            padding: 14px 16px;
        }
        .contact-details p {
            font-size: 13px;
        }

        .privacy-acceptance {
            padding: 16px;
        }
        .privacy-acceptance p {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .privacy-hero-stats {
            gap: 14px;
        }
        .privacy-hero-stats .stat .number {
            font-size: 20px;
        }
        .privacy-hero-stats .stat .label {
            font-size: 10px;
        }

        .privacy-content {
            padding: 16px 12px;
        }
        .privacy-section h2 {
            font-size: 18px;
        }
        .privacy-section p,
        .privacy-section ul li {
            font-size: 13px;
        }
        .privacy-section ul li {
            padding-left: 20px;
        }

        .contact-details {
            grid-template-columns: 1fr;
            padding: 12px;
        }
        .contact-details p {
            font-size: 12px;
        }

        .privacy-actions .btn {
            font-size: 13px;
            padding: 10px 16px;
        }

        .privacy-acceptance p {
            font-size: 13px;
        }
    }

    /* ============================================
    PRINT STYLES
    ============================================ */
    @media print {
        .header,
        .footer,
        .privacy-sidebar,
        .privacy-hero,
        .privacy-actions {
            display: none !important;
        }
        .privacy-page {
            padding-top: 0 !important;
        }
        .privacy-content {
            box-shadow: none !important;
            padding: 20px !important;
            border: none !important;
        }
        .privacy-hero-content h1 {
            color: var(--privacy-charcoal) !important;
        }
        .privacy-hero-content .last-updated {
            color: var(--privacy-slate) !important;
            background: transparent !important;
            border: none !important;
        }
        .privacy-section {
            page-break-inside: avoid !important;
        }
        .privacy-acceptance {
            border: 1px solid #e8eaed !important;
        }
        .privacy-layout {
            padding: 0 !important;
        }
    }
</style>

<!-- ==========================================
PRIVACY POLICY PAGE
========================================== -->
<div class="privacy-page">

    <!-- ===== HERO SECTION ===== -->
    <div class="privacy-hero">
        <div class="privacy-hero-content">
            <div class="privacy-badge">
                <i class="fa-solid fa-shield-halved"></i> Your Privacy Matters
            </div>
            <h1>Privacy <span class="highlight">Policy</span></h1>
            <span class="last-updated"><i class="fa-regular fa-calendar"></i> Last Updated: July 23, 2026</span>
            <div class="privacy-hero-stats">
                <div class="stat">
                    <span class="number">100%</span>
                    <span class="label">Data Protection</span>
                </div>
                <div class="stat">
                    <span class="number">GDPR</span>
                    <span class="label">Compliant</span>
                </div>
                <div class="stat">
                    <span class="number">NDPR</span>
                    <span class="label">Compliant</span>
                </div>
                <div class="stat">
                    <span class="number">24/7</span>
                    <span class="label">Data Monitoring</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PRIVACY LAYOUT ===== -->
    <div class="privacy-layout">

        <!-- ===== SIDEBAR ===== -->
        <aside class="privacy-sidebar" id="privacySidebar">
            <div class="sidebar-title">
                <i class="fa-regular fa-list"></i> Contents
            </div>
            <ul class="privacy-nav">
                <li><a href="#section-1" class="active">1. Introduction</a></li>
                <li><a href="#section-2">2. Information We Collect</a></li>
                <li><a href="#section-3">3. How We Use Your Information</a></li>
                <li><a href="#section-4">4. BuildWise AI</a></li>
                <li><a href="#section-5">5. Cookies & Analytics</a></li>
                <li><a href="#section-6">6. Data Security</a></li>
                <li><a href="#section-7">7. Who Can See Your Information</a></li>
                <li><a href="#section-8">8. Information We Do Not Sell</a></li>
                <li><a href="#section-9">9. Third-Party Services</a></li>
                <li><a href="#section-10">10. Your Rights</a></li>
                <li><a href="#section-11">11. Account Deletion</a></li>
                <li><a href="#section-12">12. Children's Privacy</a></li>
                <li><a href="#section-13">13. International Users</a></li>
                <li><a href="#section-14">14. Procurement Disclaimer</a></li>
                <li><a href="#section-15">15. Policy Updates</a></li>
                <li><a href="#section-16">16. Contact Us</a></li>
                <li><a href="#section-17">17. User Consent</a></li>
            </ul>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <div class="privacy-content">

            <!-- Introduction -->
            <div class="intro-box">
                <p>
                    <strong>Your Privacy Matters.</strong> At BuildWise Africa, we are committed to protecting your privacy and ensuring that your personal and business information is handled securely and transparently.
                </p>
                <p style="margin-top: 12px;">
                    This Privacy Policy explains what information we collect, why we collect it, how we use it, how we protect it, and your rights regarding your data. By using BuildWise Africa, you agree to the practices described in this Privacy Policy.
                </p>
            </div>

            <!-- SECTION 1: INTRODUCTION -->
            <div class="privacy-section" id="section-1">
                <span class="section-number">Section 1</span>
                <h2>Introduction</h2>
                <p>At BuildWise Africa, we take your privacy seriously. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal information when you use our platform. Please read this policy carefully to understand our practices regarding your personal data.</p>
                <p>BuildWise Africa is a technology platform that connects homeowners, suppliers, contractors, and professionals in the construction industry. We are committed to transparency and trust in all our data handling practices.</p>
            </div>

            <!-- SECTION 2: INFORMATION WE COLLECT -->
            <div class="privacy-section" id="section-2">
                <span class="section-number">Section 2</span>
                <h2>Information We Collect</h2>

                <h3>Personal Information</h3>
                <p>We may collect the following personal information:</p>
                <ul>
                    <li><strong>Full name</strong> - For account identification and personalization</li>
                    <li><strong>Email address</strong> - For account verification and communication</li>
                    <li><strong>Phone number</strong> - For verification and support</li>
                    <li><strong>Location</strong> - To personalize your experience and match you with local services</li>
                    <li><strong>Profession</strong> - To categorize your account type</li>
                    <li><strong>Company information</strong> - If you register as a business</li>
                    <li><strong>Profile photographs</strong> - To personalize your profile</li>
                </ul>

                <h3>Business Information</h3>
                <p>For businesses and suppliers, we may collect:</p>
                <ul>
                    <li><strong>Business name</strong> - Your registered business name</li>
                    <li><strong>Registration details</strong> - Business registration numbers and documents</li>
                    <li><strong>Verification documents</strong> - For supplier verification</li>
                    <li><strong>Product information</strong> - Details of products and services you offer</li>
                    <li><strong>Business addresses</strong> - Physical and operational locations</li>
                </ul>

                <h3>Construction Project Information</h3>
                <p>We may collect project-related information:</p>
                <ul>
                    <li><strong>Project details</strong> - Descriptions and specifications</li>
                    <li><strong>Construction budgets</strong> - Estimated project costs</li>
                    <li><strong>Bills of Quantities (BOQs)</strong> - Detailed material lists</li>
                    <li><strong>Architectural drawings</strong> - Design and plan documents</li>
                    <li><strong>Procurement requests</strong> - Material and service requirements</li>
                    <li><strong>Quotations</strong> - Supplier pricing and proposals</li>
                    <li><strong>Delivery information</strong> - Logistics and timing details</li>
                </ul>

                <h3>Payment Information</h3>
                <p>We may collect payment-related information:</p>
                <ul>
                    <li><strong>Transaction references</strong> - Payment identifiers</li>
                    <li><strong>Subscription details</strong> - Plan and billing information</li>
                    <li><strong>Payment history</strong> - Transaction records</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-check"></i> Please note that BuildWise does not store your debit or credit card details directly. Payments are securely processed by our payment partners.</p>
                </div>
            </div>

            <!-- SECTION 3: HOW WE USE YOUR INFORMATION -->
            <div class="privacy-section" id="section-3">
                <span class="section-number">Section 3</span>
                <h2>How We Use Your Information</h2>
                <p>Your information may be used to:</p>
                <ul>
                    <li><strong>Provide BuildWise services</strong> - Delivering the core platform functionality</li>
                    <li><strong>Match users with suppliers and professionals</strong> - Connecting the right people</li>
                    <li><strong>Generate AI-powered recommendations</strong> - Personalizing your experience</li>
                    <li><strong>Improve procurement experiences</strong> - Enhancing the platform</li>
                    <li><strong>Process subscriptions and payments</strong> - Managing billing</li>
                    <li><strong>Personalize user experiences</strong> - Tailoring content and recommendations</li>
                    <li><strong>Send notifications and updates</strong> - Keeping you informed</li>
                    <li><strong>Improve platform security and performance</strong> - Protecting your data</li>
                </ul>
            </div>

            <!-- SECTION 4: BUILDWISE AI -->
            <div class="privacy-section" id="section-4">
                <span class="section-number">Section 4</span>
                <h2>BuildWise AI</h2>
                <p>BuildWise AI may process information provided by users to:</p>
                <ul>
                    <li><strong>Generate cost estimates</strong> - Helping you plan your budget</li>
                    <li><strong>Recommend suppliers</strong> - Finding the right partners</li>
                    <li><strong>Compare quotations</strong> - Making informed decisions</li>
                    <li><strong>Answer construction-related questions</strong> - Providing expert insights</li>
                    <li><strong>Provide project insights</strong> - Keeping you on track</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-triangle-exclamation" style="color: var(--privacy-warning);"></i> Users are advised not to submit confidential information unless necessary. BuildWise AI should be considered a decision-support tool and not a substitute for professional construction advice.</p>
                </div>
            </div>

            <!-- SECTION 5: COOKIES AND ANALYTICS -->
            <div class="privacy-section" id="section-5">
                <span class="section-number">Section 5</span>
                <h2>Cookies & Analytics</h2>
                <p>We may use cookies and analytics tools to:</p>
                <ul>
                    <li><strong>Improve website performance</strong> - Making the platform faster</li>
                    <li><strong>Understand user behavior</strong> - Learning how users interact with BuildWise</li>
                    <li><strong>Personalize recommendations</strong> - Tailoring content to your needs</li>
                    <li><strong>Optimize marketing campaigns</strong> - Reaching the right audience</li>
                </ul>
                <p>Examples of cookies we use include:</p>
                <ul>
                    <li><strong>Session cookies</strong> - For login and authentication</li>
                    <li><strong>Authentication cookies</strong> - Keeping you logged in</li>
                    <li><strong>Analytics cookies</strong> - Understanding usage patterns</li>
                </ul>
                <p>Users may disable cookies through their browser settings, although some features may not function properly.</p>
            </div>

            <!-- SECTION 6: DATA SECURITY -->
            <div class="privacy-section" id="section-6">
                <span class="section-number">Section 6</span>
                <h2>Data Security</h2>
                <p>We take reasonable measures to protect your information through:</p>
                <ul>
                    <li><strong>Data encryption</strong> - Protecting data in transit and at rest</li>
                    <li><strong>Secure authentication systems</strong> - Verifying user identities</li>
                    <li><strong>Role-based access controls</strong> - Limiting data access</li>
                    <li><strong>Secure payment gateways</strong> - Protecting financial information</li>
                    <li><strong>Infrastructure best practices</strong> - Industry-standard security</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-shield-halved"></i> While we strive to protect user information, no online platform can guarantee absolute security. We encourage users to take appropriate measures to protect their account credentials.</p>
                </div>
            </div>

            <!-- SECTION 7: WHO CAN SEE YOUR INFORMATION -->
            <div class="privacy-section" id="section-7">
                <span class="section-number">Section 7</span>
                <h2>Who Can See Your Information?</h2>

                <h3>Homeowners</h3>
                <p>Homeowners' information may be visible to:</p>
                <ul>
                    <li><strong>Suppliers</strong> - Responding to quotation requests</li>
                    <li><strong>Professionals</strong> - Selected by the user</li>
                </ul>

                <h3>Suppliers</h3>
                <p>Suppliers' information may be visible to:</p>
                <ul>
                    <li><strong>Potential customers</strong> - Homeowners and businesses</li>
                    <li><strong>Authorized BuildWise administrators</strong> - Platform management</li>
                </ul>

                <h3>Professionals</h3>
                <p>Professionals' information may be visible to:</p>
                <ul>
                    <li><strong>Users</strong> - Seeking professional services</li>
                </ul>
                <p>Users control what information is publicly displayed within their profiles. You can manage your privacy settings at any time.</p>
            </div>

            <!-- SECTION 8: INFORMATION WE DO NOT SELL -->
            <div class="privacy-section" id="section-8">
                <span class="section-number">Section 8</span>
                <h2>Information We Do Not Sell</h2>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-circle-check"></i> <strong>BuildWise Africa does not sell users' personal information to third parties.</strong></p>
                </div>
                <p>We will never sell:</p>
                <ul>
                    <li><strong>Phone numbers</strong> - Your contact information</li>
                    <li><strong>Email addresses</strong> - Your primary contact method</li>
                    <li><strong>Construction project information</strong> - Your sensitive project data</li>
                    <li><strong>Payment details</strong> - Your financial information</li>
                    <li><strong>Supplier data</strong> - Your business information</li>
                </ul>
            </div>

            <!-- SECTION 9: THIRD-PARTY SERVICES -->
            <div class="privacy-section" id="section-9">
                <span class="section-number">Section 9</span>
                <h2>Third-Party Services</h2>
                <p>BuildWise may integrate with trusted third-party services, including:</p>
                <ul>
                    <li><strong>Payment processors</strong> - For secure transactions</li>
                    <li><strong>Cloud hosting providers</strong> - For data storage and infrastructure</li>
                    <li><strong>Analytics providers</strong> - For understanding user behavior</li>
                    <li><strong>Communication tools</strong> - For notifications and support</li>
                    <li><strong>AI service providers</strong> - For AI-powered features</li>
                </ul>
                <p>These services may have their own privacy policies and terms of use. We encourage you to review them.</p>
            </div>

            <!-- SECTION 10: YOUR RIGHTS -->
            <div class="privacy-section" id="section-10">
                <span class="section-number">Section 10</span>
                <h2>Your Rights</h2>
                <p>Users have the right to:</p>
                <ul>
                    <li><strong>Access their information</strong> - Request a copy of your data</li>
                    <li><strong>Update their information</strong> - Correct inaccurate data</li>
                    <li><strong>Delete their accounts</strong> - Request account deletion</li>
                    <li><strong>Export their data</strong> - Download your information</li>
                    <li><strong>Opt out of marketing communications</strong> - Manage email preferences</li>
                    <li><strong>Request corrections to inaccurate information</strong> - Fix errors in your data</li>
                </ul>
                <p>To exercise any of these rights, please contact us at <a href="mailto:privacy@buildwise.africa" style="color: var(--privacy-primary); font-weight: 600;">privacy@buildwise.africa</a></p>
            </div>

            <!-- SECTION 11: ACCOUNT DELETION -->
            <div class="privacy-section" id="section-11">
                <span class="section-number">Section 11</span>
                <h2>Account Deletion</h2>
                <p>Users may request account deletion at any time.</p>
                <p>Please note that:</p>
                <ul>
                    <li><strong>Transactional records</strong> - Certain records may be retained for legal and accounting purposes</li>
                    <li><strong>Recovery</strong> - Deleted accounts may not be recoverable</li>
                </ul>
                <p>To request account deletion, please contact our support team at <a href="mailto:support@buildwise.africa" style="color: var(--privacy-primary); font-weight: 600;">support@buildwise.africa</a></p>
            </div>

            <!-- SECTION 12: CHILDREN'S PRIVACY -->
            <div class="privacy-section" id="section-12">
                <span class="section-number">Section 12</span>
                <h2>Children's Privacy</h2>
                <p>BuildWise Africa is not intended for individuals under the age of 18 without parental or guardian supervision. We do not knowingly collect personal information from children.</p>
                <p>If we discover that we have collected information from a child, we will take steps to delete that information promptly.</p>
            </div>

            <!-- SECTION 13: INTERNATIONAL USERS -->
            <div class="privacy-section" id="section-13">
                <span class="section-number">Section 13</span>
                <h2>International Users</h2>
                <p>As BuildWise expands across Africa and internationally, users acknowledge that their information may be processed in countries where our technology infrastructure operates.</p>
                <p>We will take reasonable measures to comply with applicable data protection regulations, including the Nigeria Data Protection Regulation (NDPR) and international standards.</p>
            </div>

            <!-- SECTION 14: PROCUREMENT DISCLAIMER -->
            <div class="privacy-section" id="section-14">
                <span class="section-number">Section 14</span>
                <h2>Procurement Disclaimer</h2>
                <p>BuildWise acts as a technology platform that connects users with suppliers and professionals.</p>
                <p>While we strive to verify businesses and professionals, BuildWise does not guarantee:</p>
                <ul>
                    <li><strong>Product quality</strong> - The condition of materials</li>
                    <li><strong>Delivery timelines</strong> - Shipping and arrival dates</li>
                    <li><strong>Construction outcomes</strong> - Results of projects</li>
                    <li><strong>Professional workmanship</strong> - Quality of services</li>
                </ul>
                <div class="highlight-box">
                    <p><i class="fa-regular fa-triangle-exclamation" style="color: var(--privacy-warning);"></i> Users are encouraged to conduct their own due diligence before making procurement or construction decisions.</p>
                </div>
            </div>

            <!-- SECTION 15: POLICY UPDATES -->
            <div class="privacy-section" id="section-15">
                <span class="section-number">Section 15</span>
                <h2>Policy Updates</h2>
                <p>We may update this Privacy Policy periodically. Users will be notified of significant changes through:</p>
                <ul>
                    <li><strong>Email</strong> - Direct communication</li>
                    <li><strong>Platform notifications</strong> - In-app alerts</li>
                    <li><strong>Website announcements</strong> - Public notice</li>
                </ul>
                <p>We encourage you to review this Privacy Policy periodically to stay informed about how we protect your information.</p>
            </div>

            <!-- SECTION 16: CONTACT US -->
            <div class="privacy-section" id="section-16">
                <span class="section-number">Section 16</span>
                <h2>Contact Us</h2>
                <p>If you have questions, concerns, or requests regarding this Privacy Policy, please contact us:</p>
                <div class="contact-details">
                    <p><strong>Email:</strong> <a href="mailto:privacy@buildwise.africa">privacy@buildwise.africa</a></p>
                    <p><strong>Support Email:</strong> <a href="mailto:support@buildwise.africa">support@buildwise.africa</a></p>
                    <p><strong>Phone:</strong> <a href="tel:+2349066862336">+234 906 686 2336</a></p>
                    <p><strong>Address:</strong> Abuja, Nigeria</p>
                </div>
                <p>We respond to all privacy inquiries within 48 hours.</p>
            </div>

            <!-- SECTION 17: USER CONSENT -->
            <div class="privacy-section" id="section-17">
                <span class="section-number">Section 17</span>
                <h2>User Consent</h2>
                <p>By using BuildWise Africa, you confirm that:</p>
                <ul>
                    <li><strong>You have read this Privacy Policy</strong> - You understand our practices</li>
                    <li><strong>You understand how your information is used</strong> - You are aware of our data handling</li>
                    <li><strong>You consent to the collection and processing of your information</strong> - In accordance with this policy</li>
                </ul>
            </div>

            <!-- ===== PRIVACY ACTIONS ===== -->
            <div class="privacy-actions">
                <button class="btn outline" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Print Policy
                </button>
                <button class="btn outline" id="downloadPrivacy">
                    <i class="fa-solid fa-download"></i> Download PDF
                </button>
                <a href="{{ route('terms') }}" class="btn outline">
                    <i class="fa-solid fa-file-contract"></i> Terms & Conditions
                </a>
                <a href="{{ route('help') }}" class="btn accent">
                    <i class="fa-regular fa-circle-question"></i> Help Center
                </a>
            </div>

            <!-- ===== ACCEPTANCE FOOTER ===== -->
            <div class="privacy-acceptance">
                <p><i class="fa-regular fa-circle-check"></i> By using BuildWise, you agree to this Privacy Policy.</p>
                <span class="privacy-date">Last reviewed: July 23, 2026</span>
            </div>

        </div>
    </div>

</div>

<script>
    // ==========================================
    // SIDEBAR NAVIGATION - ACTIVE SECTION
    // ==========================================
    document.querySelectorAll('.privacy-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                document.querySelectorAll('.privacy-nav a').forEach(l => l.classList.remove('active'));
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
    const sections = document.querySelectorAll('.privacy-section');
    const navLinks = document.querySelectorAll('.privacy-nav a');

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
    // DOWNLOAD PRIVACY POLICY
    // ==========================================
    document.getElementById('downloadPrivacy')?.addEventListener('click', function() {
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

    console.log('📋 BuildWise Privacy Policy loaded successfully!');
    console.log('🔒 Protecting your data is our priority.');
</script>
@endsection