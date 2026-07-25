<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Coming Soon | BuildWise Africa</title>
    <meta name="description" content="Something big is coming to BuildWise Africa. Join the waitlist for early access to new features." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <style>
        /* ============================================
        CSS VARIABLES
        ============================================ */
        :root {
            --color-primary: #0D452B;
            --color-primary-dark: #072e1d;
            --color-accent: #C7B68B;
            --color-accent-dark: #a8946a;
            --color-white: #FDFDFD;
            --color-cream: #F8F6F0;
            --color-slate: #5A6A62;
            --color-charcoal: #1E1E1E;
            --color-muted: #E8E5DC;
            --color-success: #0d8c3c;
            --color-warning: #f5a623;
            --font-heading: 'Outfit', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --shadow-soft: 0 4px 24px rgba(13, 69, 43, 0.06);
            --shadow-medium: 0 12px 48px rgba(13, 69, 43, 0.10);
            --shadow-strong: 0 24px 72px rgba(13, 69, 43, 0.15);
            --transition: 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            --radius: 16px;
            --radius-sm: 10px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: var(--color-cream);
            color: var(--color-charcoal);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ============================================
        COMING SOON PAGE CONTAINER
        ============================================ */
        .coming-soon-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: clamp(20px, 4vw, 60px) clamp(16px, 3vw, 40px);
            min-height: 100vh;
        }

        /* ============================================
        HERO SECTION
        ============================================ */
        .hero-section {
            text-align: center;
            margin-bottom: clamp(40px, 6vw, 60px);
        }

        .hero-section .hero-badge {
            display: inline-block;
            padding: 6px 20px;
            background: rgba(13, 69, 43, 0.06);
            border-radius: 50px;
            font-size: clamp(12px, 1vw, 14px);
            font-weight: 600;
            color: var(--color-primary);
            margin-bottom: 16px;
            border: 1px solid rgba(13, 69, 43, 0.08);
        }

        .hero-section .hero-badge i {
            margin-right: 6px;
        }

        .hero-section .coming-soon-text {
            font-family: var(--font-heading);
            font-size: clamp(60px, 12vw, 120px);
            font-weight: 900;
            color: var(--color-primary);
            line-height: 1;
            letter-spacing: -0.03em;
            opacity: 0.05;
            user-select: none;
            margin-bottom: -20px;
            position: relative;
        }

        .hero-section .coming-soon-text .sub {
            font-size: clamp(14px, 2vw, 24px);
            font-weight: 600;
            color: var(--color-accent);
            opacity: 1;
            display: block;
            letter-spacing: 0.1em;
            margin-top: -10px;
        }

        .hero-section h1 {
            font-family: var(--font-heading);
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 800;
            color: var(--color-charcoal);
        }

        .hero-section p {
            font-size: clamp(16px, 1.5vw, 20px);
            color: var(--color-slate);
            max-width: 600px;
            margin: 12px auto 0;
            line-height: 1.7;
        }

        /* ============================================
        UPCOMING FEATURES
        ============================================ */
        .features-section {
            margin-bottom: clamp(40px, 6vw, 60px);
        }

        .features-section .section-title {
            text-align: center;
            font-family: var(--font-heading);
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            color: var(--color-charcoal);
            margin-bottom: 8px;
        }

        .features-section .section-subtitle {
            text-align: center;
            font-size: clamp(14px, 1.2vw, 17px);
            color: var(--color-slate);
            margin-bottom: clamp(24px, 3vw, 36px);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
            gap: clamp(16px, 2vw, 24px);
        }

        .feature-card {
            background: #fff;
            border-radius: var(--radius);
            padding: clamp(20px, 2.5vw, 28px);
            box-shadow: var(--shadow-soft);
            border: 1px solid transparent;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
            opacity: 0;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-medium);
            border-color: var(--color-accent);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card .feature-icon {
            font-size: clamp(32px, 3.5vw, 44px);
            display: block;
            margin-bottom: 10px;
        }

        .feature-card .feature-name {
            font-family: var(--font-heading);
            font-size: clamp(16px, 1.3vw, 19px);
            font-weight: 700;
            color: var(--color-charcoal);
        }

        .feature-card .feature-desc {
            font-size: clamp(13px, 0.9vw, 15px);
            color: var(--color-slate);
            margin-top: 4px;
            line-height: 1.6;
        }

        .feature-card .feature-status {
            display: inline-block;
            margin-top: 10px;
            padding: 3px 14px;
            border-radius: 50px;
            font-size: clamp(11px, 0.7vw, 13px);
            font-weight: 600;
        }

        .feature-status.soon {
            background: #fef5e8;
            color: var(--color-warning);
        }

        .feature-status.coming {
            background: #e8f5ed;
            color: var(--color-success);
        }

        .feature-status.future {
            background: #f0f0f5;
            color: var(--color-slate);
        }

        /* ============================================
        WAITLIST SECTION
        ============================================ */
        .waitlist-section {
            background: #fff;
            border-radius: var(--radius);
            padding: clamp(24px, 4vw, 40px);
            box-shadow: var(--shadow-soft);
            margin-bottom: clamp(40px, 6vw, 60px);
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .waitlist-section h2 {
            font-family: var(--font-heading);
            font-size: clamp(22px, 2.5vw, 30px);
            font-weight: 800;
            text-align: center;
            color: var(--color-charcoal);
        }

        .waitlist-section p {
            text-align: center;
            color: var(--color-slate);
            font-size: clamp(14px, 1vw, 16px);
            margin-bottom: 20px;
        }

        .waitlist-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .waitlist-form .full-width {
            grid-column: 1 / -1;
        }

        .waitlist-form .form-group label {
            display: block;
            font-weight: 600;
            font-size: clamp(12px, 0.8vw, 14px);
            color: var(--color-charcoal);
            margin-bottom: 4px;
        }

        .waitlist-form .form-group label .required {
            color: var(--color-danger);
        }

        .waitlist-form .form-group input,
        .waitlist-form .form-group select {
            width: 100%;
            padding: clamp(10px, 1vw, 14px) clamp(12px, 1.2vw, 16px);
            border: 2px solid var(--color-muted);
            border-radius: var(--radius-sm);
            font-family: var(--font-body);
            font-size: clamp(13px, 0.9vw, 15px);
            outline: none;
            transition: var(--transition);
            background: var(--color-cream);
            color: var(--color-charcoal);
        }

        .waitlist-form .form-group input:focus,
        .waitlist-form .form-group select:focus {
            border-color: var(--color-primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
        }

        .waitlist-form .btn-submit {
            grid-column: 1 / -1;
            padding: clamp(12px, 1.2vw, 16px);
            background: var(--color-primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: clamp(15px, 1.1vw, 17px);
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .waitlist-form .btn-submit:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
        }

        /* ============================================
        FEATURE VOTING
        ============================================ */
        .voting-section {
            margin-bottom: clamp(40px, 6vw, 60px);
        }

        .voting-section .section-title {
            text-align: center;
            font-family: var(--font-heading);
            font-size: clamp(22px, 2.5vw, 30px);
            font-weight: 800;
            color: var(--color-charcoal);
            margin-bottom: 8px;
        }

        .voting-section .section-subtitle {
            text-align: center;
            font-size: clamp(14px, 1.2vw, 17px);
            color: var(--color-slate);
            margin-bottom: clamp(20px, 3vw, 28px);
        }

        .voting-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
            gap: clamp(12px, 1.5vw, 18px);
        }

        .vote-item {
            background: #fff;
            border-radius: var(--radius-sm);
            padding: clamp(14px, 1.5vw, 20px);
            text-align: center;
            box-shadow: var(--shadow-soft);
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .vote-item:hover {
            border-color: var(--color-accent);
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }

        .vote-item .vote-name {
            font-weight: 700;
            font-size: clamp(14px, 1vw, 16px);
            color: var(--color-charcoal);
            display: block;
        }

        .vote-item .vote-count {
            font-size: clamp(12px, 0.8vw, 14px);
            color: var(--color-slate);
            margin: 4px 0;
        }

        .vote-item .vote-btn {
            padding: clamp(6px, 0.6vw, 10px) clamp(16px, 1.5vw, 24px);
            border-radius: var(--radius-sm);
            border: 2px solid var(--color-primary);
            background: transparent;
            color: var(--color-primary);
            font-weight: 600;
            font-size: clamp(12px, 0.8vw, 14px);
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
        }

        .vote-item .vote-btn:hover {
            background: var(--color-primary);
            color: #fff;
            transform: scale(1.05);
        }

        .vote-item .vote-btn.voted {
            background: var(--color-primary);
            color: #fff;
        }

        /* ============================================
        TIMELINE SECTION
        ============================================ */
        .timeline-section {
            margin-bottom: clamp(40px, 6vw, 60px);
        }

        .timeline-section .section-title {
            text-align: center;
            font-family: var(--font-heading);
            font-size: clamp(22px, 2.5vw, 30px);
            font-weight: 800;
            color: var(--color-charcoal);
            margin-bottom: 8px;
        }

        .timeline-section .section-subtitle {
            text-align: center;
            font-size: clamp(14px, 1.2vw, 17px);
            color: var(--color-slate);
            margin-bottom: clamp(24px, 3vw, 32px);
        }

        .timeline-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
            gap: clamp(16px, 2vw, 24px);
        }

        .timeline-item {
            background: #fff;
            border-radius: var(--radius);
            padding: clamp(20px, 2.5vw, 28px);
            text-align: center;
            box-shadow: var(--shadow-soft);
            border-top: 4px solid var(--color-accent);
            transition: var(--transition);
        }

        .timeline-item:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }

        .timeline-item .timeline-phase {
            font-size: clamp(11px, 0.7vw, 13px);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--color-accent);
        }

        .timeline-item .timeline-feature {
            font-family: var(--font-heading);
            font-size: clamp(16px, 1.3vw, 19px);
            font-weight: 700;
            color: var(--color-charcoal);
            margin: 4px 0;
        }

        .timeline-item .timeline-status {
            font-size: clamp(12px, 0.8vw, 14px);
            color: var(--color-slate);
        }

        /* ============================================
        FOUNDING MEMBERS
        ============================================ */
        .founding-section {
            background: linear-gradient(145deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            border-radius: var(--radius);
            padding: clamp(30px, 4vw, 48px);
            color: #fff;
            text-align: center;
            margin-bottom: clamp(40px, 6vw, 60px);
            position: relative;
            overflow: hidden;
        }

        .founding-section::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 40%;
            height: 80%;
            background: radial-gradient(circle, rgba(199, 182, 139, 0.06), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .founding-section .content {
            position: relative;
            z-index: 1;
        }

        .founding-section h2 {
            font-family: var(--font-heading);
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 800;
            margin-bottom: 8px;
        }

        .founding-section h2 i {
            color: var(--color-warning);
        }

        .founding-section p {
            color: rgba(255,255,255,0.7);
            font-size: clamp(14px, 1.2vw, 17px);
            max-width: 600px;
            margin: 0 auto 16px;
        }

        .founding-benefits {
            display: flex;
            justify-content: center;
            gap: clamp(12px, 1.5vw, 24px);
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .founding-benefits span {
            background: rgba(255,255,255,0.06);
            padding: clamp(4px, 0.5vw, 8px) clamp(12px, 1.2vw, 20px);
            border-radius: 50px;
            font-size: clamp(12px, 0.9vw, 14px);
            color: rgba(255,255,255,0.8);
            border: 1px solid rgba(255,255,255,0.04);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .founding-benefits span i {
            color: var(--color-warning);
        }

        .founding-section .btn {
            padding: clamp(12px, 1.2vw, 16px) clamp(28px, 3vw, 40px);
            background: var(--color-accent);
            color: var(--color-primary);
            border: none;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: clamp(15px, 1.1vw, 17px);
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .founding-section .btn:hover {
            background: var(--color-accent-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
        }

        /* ============================================
        SOCIAL PROOF
        ============================================ */
        .social-proof {
            display: flex;
            justify-content: center;
            gap: clamp(30px, 5vw, 60px);
            flex-wrap: wrap;
            margin-bottom: clamp(40px, 6vw, 60px);
            padding: clamp(20px, 2vw, 30px);
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--shadow-soft);
        }

        .social-proof .proof-item {
            text-align: center;
        }

        .social-proof .proof-item .proof-number {
            font-family: var(--font-heading);
            font-size: clamp(24px, 3vw, 36px);
            font-weight: 800;
            color: var(--color-primary);
            display: block;
        }

        .social-proof .proof-item .proof-label {
            font-size: clamp(12px, 0.8vw, 14px);
            color: var(--color-slate);
            font-weight: 500;
        }

        /* ============================================
        PROCUREMENT CONCIERGE
        ============================================ */
        .concierge-section {
            background: linear-gradient(145deg, var(--color-cream), var(--color-white));
            border-radius: var(--radius);
            padding: clamp(24px, 4vw, 40px);
            text-align: center;
            border: 2px solid var(--color-accent);
            margin-bottom: clamp(40px, 6vw, 60px);
        }

        .concierge-section h3 {
            font-family: var(--font-heading);
            font-size: clamp(20px, 2.5vw, 28px);
            font-weight: 800;
            color: var(--color-charcoal);
        }

        .concierge-section p {
            font-size: clamp(14px, 1.2vw, 17px);
            color: var(--color-slate);
            max-width: 600px;
            margin: 4px auto 16px;
        }

        .concierge-section .btn {
            padding: clamp(10px, 1.2vw, 14px) clamp(24px, 3vw, 36px);
            background: var(--color-primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: clamp(14px, 1vw, 16px);
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font-body);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .concierge-section .btn:hover {
            background: var(--color-primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
        }

        /* ============================================
        SHARE SECTION
        ============================================ */
        .share-section {
            text-align: center;
            margin-bottom: clamp(20px, 3vw, 30px);
        }

        .share-section h3 {
            font-family: var(--font-heading);
            font-size: clamp(18px, 2vw, 22px);
            font-weight: 700;
            color: var(--color-charcoal);
        }

        .share-section p {
            font-size: clamp(14px, 1vw, 16px);
            color: var(--color-slate);
            margin-bottom: 12px;
        }

        .share-buttons {
            display: flex;
            gap: clamp(10px, 1.5vw, 16px);
            justify-content: center;
            flex-wrap: wrap;
        }

        .share-buttons .share-btn {
            width: clamp(44px, 5vw, 56px);
            height: clamp(44px, 5vw, 56px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: clamp(18px, 2vw, 24px);
            color: #fff;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .share-buttons .share-btn:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .share-buttons .share-btn.whatsapp { background: #25D366; }
        .share-buttons .share-btn.linkedin { background: #0a66c2; }
        .share-buttons .share-btn.facebook { background: #1877f2; }
        .share-buttons .share-btn.twitter { background: #000; }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 768px) {
            .waitlist-form {
                grid-template-columns: 1fr;
            }
            .waitlist-form .full-width {
                grid-column: 1;
            }
            .waitlist-form .btn-submit {
                grid-column: 1;
            }
            .founding-benefits {
                flex-direction: column;
                align-items: center;
            }
            .voting-grid {
                grid-template-columns: 1fr 1fr;
            }
            .social-proof {
                gap: 20px;
            }
            .timeline-grid {
                grid-template-columns: 1fr 1fr;
            }
            .hero-section .coming-soon-text {
                font-size: 40px;
            }
            .hero-section .coming-soon-text .sub {
                font-size: 12px;
                margin-top: -6px;
            }
        }

        @media (max-width: 480px) {
            .voting-grid {
                grid-template-columns: 1fr;
            }
            .timeline-grid {
                grid-template-columns: 1fr;
            }
            .social-proof {
                flex-direction: column;
                align-items: center;
            }
            .features-grid {
                grid-template-columns: 1fr 1fr;
            }
            .hero-section .coming-soon-text {
                font-size: 32px;
            }
            .hero-section .coming-soon-text .sub {
                font-size: 10px;
            }
            .share-buttons .share-btn {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }

        @media (max-width: 360px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="coming-soon-page">

        <!-- ===== HERO SECTION ===== -->
        <div class="hero-section">
            <div class="hero-badge">
                <i class="fa-regular fa-clock"></i> Coming Soon
            </div>
            <div class="coming-soon-text">
                COMING SOON
                <span class="sub">LAUNCHING SOON.</span>
            </div>
            <h1>Something Big Is Coming To BuildWise Africa</h1>
            <p>We're building the future of construction and procurement in Africa.</p>
        </div>

        <!-- ===== UPCOMING FEATURES ===== -->
        <div class="features-section">
            <div class="section-title">🚀 Upcoming Features</div>
            <div class="section-subtitle">Here's what we're building to transform construction in Africa.</div>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">🤖</span>
                    <div class="feature-name">BuildWise AI Pro</div>
                    <div class="feature-desc">Advanced construction intelligence with real-time insights and predictive analytics.</div>
                    <span class="feature-status coming">Coming Soon</span>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🛎️</span>
                    <div class="feature-name">Procurement Concierge</div>
                    <div class="feature-desc">Let BuildWise handle procurement for your projects from start to finish.</div>
                    <span class="feature-status soon">Launching Soon</span>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">📊</span>
                    <div class="feature-name">BOQ Generator</div>
                    <div class="feature-desc">Generate accurate Bills of Quantities in minutes, not days.</div>
                    <span class="feature-status coming">Coming Soon</span>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">💰</span>
                    <div class="feature-name">Construction Financing</div>
                    <div class="feature-desc">Flexible financing solutions for construction projects of all sizes.</div>
                    <span class="feature-status future">Future Roadmap</span>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">📱</span>
                    <div class="feature-name">Mobile Applications</div>
                    <div class="feature-desc">BuildWise on Android and iOS — manage projects on the go.</div>
                    <span class="feature-status coming">Coming Soon</span>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🏢</span>
                    <div class="feature-name">Enterprise Procurement Suite</div>
                    <div class="feature-desc">Built for large organizations and government projects.</div>
                    <span class="feature-status future">Future Roadmap</span>
                </div>
            </div>
        </div>

        <!-- ===== WAITLIST SECTION ===== -->
        <div class="waitlist-section">
            <h2>📬 Get Notified Before Everyone Else</h2>
            <p>Join the waitlist and be the first to know when new features launch.</p>
            <form class="waitlist-form" onsubmit="submitWaitlist(event)">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" id="waitlistName" placeholder="Enter your full name" required />
                </div>
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" id="waitlistEmail" placeholder="Enter your email" required />
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" id="waitlistPhone" placeholder="Enter your phone number" />
                </div>
                <div class="form-group">
                    <label>Profession <span class="required">*</span></label>
                    <select id="waitlistProfession" required>
                        <option value="">Select your profession</option>
                        <option value="homeowner">Homeowner</option>
                        <option value="supplier">Supplier</option>
                        <option value="contractor">Contractor</option>
                        <option value="engineer">Engineer</option>
                        <option value="architect">Architect</option>
                        <option value="quantity_surveyor">Quantity Surveyor</option>
                        <option value="developer">Developer</option>
                        <option value="interior_designer">Interior Designer</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fa-regular fa-bell"></i> Notify Me When It's Ready
                </button>
            </form>
        </div>

        <!-- ===== FEATURE VOTING ===== -->
        <div class="voting-section">
            <div class="section-title">🗳️ Vote For What You Want First</div>
            <div class="section-subtitle">Help us prioritize what to build next by voting for your most wanted feature.</div>
            <div class="voting-grid">
                <div class="vote-item">
                    <span class="vote-name">Procurement Concierge</span>
                    <span class="vote-count">342 votes</span>
                    <button class="vote-btn" onclick="voteFeature(this, 'Procurement Concierge')">Vote Now</button>
                </div>
                <div class="vote-item">
                    <span class="vote-name">Construction Financing</span>
                    <span class="vote-count">287 votes</span>
                    <button class="vote-btn" onclick="voteFeature(this, 'Construction Financing')">Vote Now</button>
                </div>
                <div class="vote-item">
                    <span class="vote-name">Mobile App</span>
                    <span class="vote-count">215 votes</span>
                    <button class="vote-btn" onclick="voteFeature(this, 'Mobile App')">Vote Now</button>
                </div>
                <div class="vote-item">
                    <span class="vote-name">BOQ Generator</span>
                    <span class="vote-count">189 votes</span>
                    <button class="vote-btn" onclick="voteFeature(this, 'BOQ Generator')">Vote Now</button>
                </div>
                <div class="vote-item">
                    <span class="vote-name">AI Pro</span>
                    <span class="vote-count">156 votes</span>
                    <button class="vote-btn" onclick="voteFeature(this, 'AI Pro')">Vote Now</button>
                </div>
                <div class="vote-item">
                    <span class="vote-name">Enterprise Suite</span>
                    <span class="vote-count">98 votes</span>
                    <button class="vote-btn" onclick="voteFeature(this, 'Enterprise Suite')">Vote Now</button>
                </div>
            </div>
        </div>

        <!-- ===== TIMELINE ===== -->
        <div class="timeline-section">
            <div class="section-title">📅 Launch Timeline</div>
            <div class="section-subtitle">Here's when you can expect our new features to arrive.</div>
            <div class="timeline-grid">
                <div class="timeline-item">
                    <div class="timeline-phase">Coming This Quarter</div>
                    <div class="timeline-feature">Procurement Concierge</div>
                    <div class="timeline-status">Q3 2026</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-phase">Coming Next Quarter</div>
                    <div class="timeline-feature">Mobile Apps</div>
                    <div class="timeline-status">Q4 2026</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-phase">Coming Soon</div>
                    <div class="timeline-feature">Construction Financing</div>
                    <div class="timeline-status">Q1 2027</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-phase">Future Roadmap</div>
                    <div class="timeline-feature">Enterprise Solutions</div>
                    <div class="timeline-status">2027</div>
                </div>
            </div>
        </div>

        <!-- ===== FOUNDING MEMBERS ===== -->
        <div class="founding-section">
            <div class="content">
                <h2><i class="fa-solid fa-crown"></i> Become a Founding Member</h2>
                <p>Join the first 100 members and get exclusive benefits for life.</p>
                <div class="founding-benefits">
                    <span><i class="fa-solid fa-gift"></i> Lifetime Discount</span>
                    <span><i class="fa-solid fa-rocket"></i> Early Feature Access</span>
                    <span><i class="fa-solid fa-medal"></i> Founder Badge</span>
                    <span><i class="fa-regular fa-envelope"></i> Exclusive Invitations</span>
                    <span><i class="fa-regular fa-headset"></i> Priority Support</span>
                </div>
                <button class="btn" onclick="becomeFoundingMember()">
                    <i class="fa-solid fa-crown"></i> Become A Founding Member
                </button>
            </div>
        </div>

        <!-- ===== SOCIAL PROOF ===== -->
        <div class="social-proof">
            <div class="proof-item">
                <span class="proof-number">10,000+</span>
                <span class="proof-label">Trusted Professionals</span>
            </div>
            <div class="proof-item">
                <span class="proof-number">1,000+</span>
                <span class="proof-label">Verified Suppliers</span>
            </div>
            <div class="proof-item">
                <span class="proof-number">98%</span>
                <span class="proof-label">Platform Satisfaction</span>
            </div>
            <div class="proof-item">
                <span class="proof-number">15+</span>
                <span class="proof-label">Countries Reached</span>
            </div>
        </div>

        <!-- ===== PROCUREMENT CONCIERGE PRE-LAUNCH ===== -->
        <div class="concierge-section">
            <h3>🛎️ Don't Want to Wait?</h3>
            <p>BuildWise can already help you procure materials for your construction projects right now.</p>
            <button class="btn" onclick="contactProcurement()">
                <i class="fa-regular fa-handshake"></i> Speak To Our Procurement Team
            </button>
        </div>

        <!-- ===== SHARE SECTION ===== -->
        <div class="share-section">
            <h3>🌍 Help Us Build Africa's Construction Operating System</h3>
            <p>Share BuildWise with your network and help us grow.</p>
            <div class="share-buttons">
                <button class="share-btn whatsapp" onclick="shareOnWhatsApp()"><i class="fa-brands fa-whatsapp"></i></button>
                <button class="share-btn linkedin" onclick="shareOnLinkedIn()"><i class="fa-brands fa-linkedin-in"></i></button>
                <button class="share-btn facebook" onclick="shareOnFacebook()"><i class="fa-brands fa-facebook-f"></i></button>
                <button class="share-btn twitter" onclick="shareOnTwitter()"><i class="fa-brands fa-x-twitter"></i></button>
            </div>
        </div>

    </div>

    <script>
        // ==========================================
        // WAITLIST SUBMISSION
        // ==========================================
        function submitWaitlist(e) {
            e.preventDefault();
            const name = document.getElementById('waitlistName').value.trim();
            const email = document.getElementById('waitlistEmail').value.trim();
            const phone = document.getElementById('waitlistPhone').value.trim();
            const profession = document.getElementById('waitlistProfession').value;

            if (!name || !email || !profession) {
                alert('Please fill in all required fields.');
                return;
            }

            if (!isValidEmail(email)) {
                alert('Please enter a valid email address.');
                return;
            }

            alert('✅ Thank you! You\'ve been added to the waitlist. We\'ll notify you when BuildWise launches new features.');
            e.target.reset();
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // ==========================================
        // FEATURE VOTING
        // ==========================================
        function voteFeature(btn, feature) {
            if (btn.classList.contains('voted')) {
                btn.textContent = 'Vote Now';
                btn.classList.remove('voted');
                alert('🗳️ You removed your vote for: ' + feature);
                return;
            }

            btn.textContent = '✓ Voted';
            btn.classList.add('voted');

            // Update vote count
            const countEl = btn.closest('.vote-item').querySelector('.vote-count');
            if (countEl) {
                const current = parseInt(countEl.textContent) || 0;
                countEl.textContent = (current + 1) + ' votes';
            }

            alert('🗳️ Thank you for voting for: ' + feature + '!');
        }

        // ==========================================
        // FOUNDING MEMBERS
        // ==========================================
        function becomeFoundingMember() {
            alert('👑 Thank you for your interest! A founding member representative will contact you shortly.');
        }

        // ==========================================
        // PROCUREMENT
        // ==========================================
        function contactProcurement() {
            window.location.href = '{{ route('contact') }}';
        }

        // ==========================================
        // SHARE FUNCTIONS
        // ==========================================
        function shareOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('🚀 Something big is coming to BuildWise Africa! Join the waitlist:');
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
        }

        function shareOnLinkedIn() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank');
        }

        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('🚀 Something big is coming to BuildWise Africa!');
            window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank');
        }

        // ==========================================
        // TOAST NOTIFICATION (for dynamic updates)
        // ==========================================
        function showToast(message) {
            let toast = document.querySelector('.toast-notification');
            if (!toast) {
                toast = document.createElement('div');
                toast.className = 'toast-notification';
                toast.style.cssText = `
                    position: fixed;
                    bottom: 100px;
                    left: 50%;
                    transform: translateX(-50%);
                    background: #0D452B;
                    color: #fff;
                    padding: 14px 28px;
                    border-radius: 12px;
                    font-weight: 600;
                    font-size: 14px;
                    box-shadow: 0 8px 40px rgba(13, 69, 43, 0.25);
                    z-index: 9999;
                    opacity: 0;
                    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
                    pointer-events: none;
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    max-width: 90%;
                    text-align: center;
                `;
                document.body.appendChild(toast);
            }

            toast.textContent = message;
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(-50%) translateY(0)';

            clearTimeout(toast._timeout);
            toast._timeout = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(20px)';
            }, 4000);
        }
    </script>
</body>
</html>