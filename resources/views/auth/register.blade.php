<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ============================================
    META TAGS
    ============================================ -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <title>How Would You Like to Use BuildWise?</title>
    <meta name="description" content="Join BuildWise Africa - Choose your account type and get started with Africa's trusted construction platform." />
    <meta name="robots" content="index, follow" />
    <meta name="theme-color" content="#0D452B" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/register') }}" />
    <meta property="og:title" content="How Would You Like to Use BuildWise?" />
    <meta property="og:description" content="Join BuildWise Africa - Choose your account type and get started with Africa's trusted construction platform." />
    <meta property="og:site_name" content="BuildWise Africa" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="How Would You Like to Use BuildWise?" />

    <link rel="canonical" href="{{ url('/register') }}" />
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%230D452B'/%3E%3Ctext x='50' y='68' font-family='Arial' font-size='48' font-weight='900' fill='%23FDFDFD' text-anchor='middle'%3EBW%3C/text%3E%3Crect x='20' y='80' width='60' height='6' rx='3' fill='%23C7B68B'/%3E%3C/svg%3E" />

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
            --color-primary-light: #1a6b44;
            --color-secondary: #1A1A1A;
            --color-accent: #C7B68B;
            --color-accent-light: #e0d4b8;
            --color-accent-dark: #a8946a;
            --color-white: #FDFDFD;
            --color-cream: #F8F6F0;
            --color-slate: #5A6A62;
            --color-charcoal: #1E1E1E;
            --color-muted: #E8E5DC;
            --font-heading: 'Outfit', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --shadow-soft: 0 4px 24px rgba(13, 69, 43, 0.06);
            --shadow-medium: 0 12px 48px rgba(13, 69, 43, 0.10);
            --shadow-strong: 0 24px 72px rgba(13, 69, 43, 0.15);
            --transition: 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* ============================================
        RESET & BASE
        ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: var(--color-cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ============================================
        MAIN CONTAINER
        ============================================ */
        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 90vh;
            background: var(--color-white);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-strong);
            margin: 0 auto;
        }

        /* LEFT SECTION */
        .auth-left {
            flex: 1;
            background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: var(--color-white);
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -30%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(199, 182, 139, 0.08) 0%, transparent 70%);
            pointer-events: none;
            border-radius: 50%;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -20%;
            width: 60%;
            height: 60%;
            background: radial-gradient(circle, rgba(199, 182, 139, 0.05) 0%, transparent 70%);
            pointer-events: none;
            border-radius: 50%;
        }

        .auth-left .brand {
            position: relative;
            z-index: 1;
        }

        .auth-left .brand .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-family: var(--font-heading);
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--color-white);
            margin-bottom: 2rem;
        }

        .auth-left .brand .logo .logo-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--color-primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            font-size: 1.2rem;
            position: relative;
            overflow: hidden;
        }

        .auth-left .brand .logo .logo-box::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--color-accent), transparent 60%);
            opacity: 0.2;
            border-radius: inherit;
        }

        .auth-left .brand .logo .logo-box i {
            position: relative;
            z-index: 2;
        }

        .auth-left .brand .logo .highlight {
            color: var(--color-accent);
        }

        .auth-left .brand h1 {
            font-family: var(--font-heading);
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.8rem;
        }

        .auth-left .brand p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 360px;
            line-height: 1.7;
        }

        .auth-left .features {
            position: relative;
            z-index: 1;
            margin: 2rem 0;
        }

        .auth-left .features .feature-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .auth-left .features .feature-item .icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-accent);
            font-size: 0.9rem;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .auth-left .testimonial {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            padding: 1.5rem 1.8rem;
            border: 1px solid rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(4px);
        }

        .auth-left .testimonial .stars {
            color: #f5a623;
            font-size: 0.8rem;
            margin-bottom: 0.4rem;
            letter-spacing: 2px;
        }

        .auth-left .testimonial p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.7;
            font-style: italic;
            margin-bottom: 0.8rem;
        }

        .auth-left .testimonial .author {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .auth-left .testimonial .author .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-accent), var(--color-primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--color-white);
        }

        .auth-left .testimonial .author .name {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--color-white);
        }

        .auth-left .testimonial .author .role {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.5);
            display: block;
        }

        .auth-left .bottom-text {
            position: relative;
            z-index: 1;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.3);
            text-align: center;
            margin-top: 1.5rem;
        }

        /* RIGHT SECTION */
        .auth-right {
            flex: 1.4;
            padding: 2.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            background: var(--color-white);
            overflow-y: auto;
            max-height: 90vh;
        }

        .auth-right::-webkit-scrollbar {
            width: 4px;
        }
        .auth-right::-webkit-scrollbar-track {
            background: var(--color-cream);
        }
        .auth-right::-webkit-scrollbar-thumb {
            background: var(--color-accent);
            border-radius: 4px;
        }

        .mobile-brand {
            display: none;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .mobile-brand .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-family: var(--font-heading);
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--color-secondary);
        }

        .mobile-brand .logo .logo-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--color-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-white);
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .mobile-brand .logo .logo-box::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--color-accent), transparent 60%);
            opacity: 0.2;
            border-radius: inherit;
        }

        .mobile-brand .logo .logo-box i {
            position: relative;
            z-index: 2;
        }

        .mobile-brand .logo .highlight {
            color: var(--color-primary);
        }

        .mobile-brand p {
            font-size: 0.85rem;
            color: var(--color-slate);
            margin-top: 0.3rem;
        }

        /* ============================================
        ACCOUNT TYPE SELECTION CARDS
        ============================================ */
        .account-type-section {
            margin-bottom: 1.5rem;
        }

        .account-type-section .section-title {
            font-family: var(--font-heading);
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--color-secondary);
            margin-bottom: 0.3rem;
        }

        .account-type-section .section-subtitle {
            font-size: 0.95rem;
            color: var(--color-slate);
            margin-bottom: 1.2rem;
        }

        .account-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .account-card {
            border: 2px solid var(--color-muted);
            border-radius: 16px;
            padding: 1.2rem 0.8rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            background: var(--color-cream);
            position: relative;
        }

        .account-card:hover {
            border-color: var(--color-primary);
            transform: translateY(-4px);
            box-shadow: var(--shadow-soft);
        }

        .account-card.active {
            border-color: var(--color-primary);
            background: rgba(13, 69, 43, 0.04);
            box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
        }

        .account-card .card-icon {
            font-size: 1.8rem;
            color: var(--color-primary);
            display: block;
            margin-bottom: 0.4rem;
        }

        .account-card .card-title {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--color-secondary);
            display: block;
            margin-bottom: 0.2rem;
        }

        .account-card .card-desc {
            font-size: 0.7rem;
            color: var(--color-slate);
            display: block;
            line-height: 1.4;
        }

        .account-card .card-check {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--color-primary);
            color: var(--color-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
            opacity: 0;
            transform: scale(0.5);
            transition: var(--transition);
        }

        .account-card.active .card-check {
            opacity: 1;
            transform: scale(1);
        }

        /* ============================================
        FORM STYLES
        ============================================ */
        .form-section {
            display: none;
            animation: fadeInUp 0.5s ease forwards;
        }

        .form-section.active {
            display: block;
        }

        .form-section .form-section-title {
            font-family: var(--font-heading);
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-secondary);
            margin-bottom: 0.2rem;
        }

        .form-section .form-section-subtitle {
            font-size: 0.85rem;
            color: var(--color-slate);
            margin-bottom: 1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--color-secondary);
            margin-bottom: 0.3rem;
        }

        .form-group label .required {
            color: #d14545;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--color-cream);
            border-radius: 12px;
            border: 2px solid var(--color-muted);
            transition: var(--transition);
        }

        .input-wrapper:focus-within {
            border-color: var(--color-primary);
            background: var(--color-white);
            box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 0.8rem;
            color: var(--color-slate);
            font-size: 0.95rem;
            transition: color 0.25s ease;
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--color-primary);
        }

        .input-wrapper input,
        .input-wrapper select {
            width: 100%;
            padding: 0.8rem 0.8rem 0.8rem 2.8rem;
            border: none;
            background: transparent;
            font-size: 0.95rem;
            font-family: var(--font-body);
            outline: none;
            color: var(--color-secondary);
        }

        .input-wrapper select {
            appearance: none;
            cursor: pointer;
            padding-right: 2.5rem;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23999' stroke-width='2' fill='none'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.8rem center;
        }

        .input-wrapper .toggle-password {
            position: absolute;
            right: 0.6rem;
            background: none;
            border: none;
            color: var(--color-slate);
            cursor: pointer;
            font-size: 1rem;
            padding: 0.3rem;
            border-radius: 6px;
            transition: var(--transition);
        }

        .input-wrapper .toggle-password:hover {
            color: var(--color-secondary);
            background: rgba(0, 0, 0, 0.03);
        }

        .input-wrapper.success {
            border-color: #16a34a;
            background: rgba(22, 163, 74, 0.03);
        }

        .input-wrapper.success .input-icon {
            color: #16a34a;
        }

        .input-wrapper.error {
            border-color: #dc2626;
            background: rgba(220, 38, 38, 0.03);
        }

        .input-wrapper.error .input-icon {
            color: #dc2626;
        }

        .validation-message {
            font-size: 0.75rem;
            margin-top: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            min-height: 1.2rem;
        }

        .validation-message.success {
            color: #16a34a;
        }

        .validation-message.error {
            color: #dc2626;
        }

        .password-hint {
            font-size: 0.75rem;
            color: var(--color-slate);
            margin-top: 0.15rem;
        }

        /* ============================================
        PROGRESS BAR
        ============================================ */
        .progress-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            padding: 0.5rem 0;
        }

        .progress-step {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
        }

        .progress-step .step-number {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--color-muted);
            color: var(--color-slate);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.75rem;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .progress-step.active .step-number {
            background: var(--color-primary);
            color: var(--color-white);
        }

        .progress-step.completed .step-number {
            background: #16a34a;
            color: var(--color-white);
        }

        .progress-step .step-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--color-slate);
            white-space: nowrap;
        }

        .progress-step.active .step-label {
            color: var(--color-primary);
        }

        .progress-step.completed .step-label {
            color: #16a34a;
        }

        .progress-line {
            flex: 1;
            height: 2px;
            background: var(--color-muted);
            min-width: 20px;
        }

        .progress-line.completed {
            background: #16a34a;
        }

        /* ============================================
        CHECKBOX (Interests) - FIXED
        ============================================ */
        .interests-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.6rem;
            margin: 0.8rem 0;
        }

        .interest-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 0.8rem;
            border: 2px solid var(--color-muted);
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            background: var(--color-cream);
            font-size: 0.85rem;
            color: var(--color-slate);
            user-select: none;
        }

        .interest-item:hover {
            border-color: var(--color-primary);
            background: rgba(13, 69, 43, 0.03);
        }

        .interest-item.active {
            border-color: var(--color-primary);
            background: rgba(13, 69, 43, 0.06);
            color: var(--color-secondary);
        }

        .interest-item input[type="checkbox"] {
            display: none;
        }

        .interest-item .check-icon {
            width: 18px;
            height: 18px;
            border: 2px solid var(--color-muted);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
            background: var(--color-white);
            font-size: 0.6rem;
            color: transparent;
        }

        .interest-item.active .check-icon {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: var(--color-white);
        }

        /* ============================================
        BUTTONS
        ============================================ */
        .btn-primary {
            padding: 0.9rem 2rem;
            background: var(--color-primary);
            color: var(--color-white);
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-family: var(--font-body);
            width: 100%;
            justify-content: center;
        }

        .btn-primary:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-outline {
            padding: 0.9rem 2rem;
            background: transparent;
            color: var(--color-primary);
            border: 2px solid var(--color-primary);
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-family: var(--font-body);
            width: 100%;
            justify-content: center;
        }

        .btn-outline:hover {
            background: var(--color-primary);
            color: var(--color-white);
            transform: translateY(-2px);
        }

        .btn-back {
            background: none;
            border: none;
            color: var(--color-slate);
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-family: var(--font-body);
            padding: 0.5rem 0;
            transition: var(--transition);
        }

        .btn-back:hover {
            color: var(--color-primary);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .form-actions .btn-primary,
        .form-actions .btn-outline {
            flex: 1;
        }

        /* ============================================
        SOCIAL AUTH
        ============================================ */
        .social-auth {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.8rem;
            margin: 1rem 0 0.8rem;
        }

        .social-btn {
            padding: 0.8rem;
            border: 2px solid var(--color-muted);
            border-radius: 12px;
            background: var(--color-white);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            color: var(--color-secondary);
            font-family: var(--font-body);
        }

        .social-btn:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-soft);
        }

        .social-btn.google i {
            color: #ea4335;
            font-size: 1.1rem;
        }

        .social-btn.facebook i {
            color: #1877f2;
            font-size: 1.1rem;
        }

        .social-btn.linkedin i {
            color: #0a66c2;
            font-size: 1.1rem;
        }

        .social-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0.5rem 0 0.8rem;
            color: var(--color-slate);
            font-size: 0.75rem;
        }

        .social-divider::before,
        .social-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--color-muted);
        }

        /* ============================================
        VERIFICATION OPTIONS
        ============================================ */
        .verification-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.6rem;
            margin-bottom: 1rem;
        }

        .verification-option {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 0.8rem;
            border: 2px solid var(--color-muted);
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            background: var(--color-cream);
            font-size: 0.85rem;
            color: var(--color-slate);
        }

        .verification-option:hover {
            border-color: var(--color-primary);
            background: rgba(13, 69, 43, 0.03);
        }

        .verification-option.active {
            border-color: var(--color-primary);
            background: rgba(13, 69, 43, 0.06);
            color: var(--color-secondary);
        }

        .verification-option .check-icon {
            width: 18px;
            height: 18px;
            border: 2px solid var(--color-muted);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
            background: var(--color-white);
            font-size: 0.6rem;
            color: transparent;
        }

        .verification-option.active .check-icon {
            background: var(--color-primary);
            border-color: var(--color-primary);
            color: var(--color-white);
        }

        /* ============================================
        CHECKBOX (Consent)
        ============================================ */
        .form-checkbox {
            margin: 0.6rem 0;
        }

        .checkbox-label {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            cursor: pointer;
            font-size: 0.85rem;
            color: var(--color-slate);
            line-height: 1.5;
        }

        .checkbox-label input[type="checkbox"] {
            display: none;
        }

        .checkbox-label .checkmark {
            width: 18px;
            height: 18px;
            border: 2px solid var(--color-muted);
            border-radius: 4px;
            display: inline-block;
            position: relative;
            flex-shrink: 0;
            margin-top: 1px;
            transition: var(--transition);
            background: var(--color-white);
        }

        .checkbox-label input[type="checkbox"]:checked+.checkmark {
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .checkbox-label input[type="checkbox"]:checked+.checkmark::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 5px;
            height: 10px;
            border: solid var(--color-white);
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .checkbox-label a {
            color: var(--color-primary);
            font-weight: 600;
        }

        .checkbox-label a:hover {
            text-decoration: underline;
        }

        /* ============================================
        SUCCESS SCREEN
        ============================================ */
        .auth-success {
            display: none;
            text-align: center;
            padding: 2rem 0;
            animation: fadeInUp 0.6s ease forwards;
        }

        .auth-success.show {
            display: block;
        }

        .auth-success .success-icon {
            font-size: 4rem;
            color: #16a34a;
            margin-bottom: 0.8rem;
        }

        .auth-success h2 {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--color-secondary);
            margin-bottom: 0.3rem;
        }

        .auth-success p {
            color: var(--color-slate);
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 450px;
            margin: 0 auto;
        }

        .auth-success .next-steps {
            margin: 1.5rem 0;
            text-align: left;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            background: var(--color-cream);
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
        }

        .auth-success .next-steps li {
            list-style: none;
            padding: 0.4rem 0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.9rem;
            color: var(--color-secondary);
        }

        .auth-success .next-steps li i {
            color: var(--color-primary);
            font-size: 1.1rem;
        }

        .auth-success .btn-primary {
            width: auto;
            padding: 0.8rem 3rem;
            margin: 0 auto;
        }

        .auth-footer {
            text-align: center;
            margin-top: 0.8rem;
            font-size: 0.9rem;
            color: var(--color-slate);
        }

        .auth-footer a {
            color: var(--color-primary);
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 1024px) {
            .account-grid {
                grid-template-columns: 1fr 1fr 1fr 1fr;
                gap: 0.6rem;
            }
            .account-card {
                padding: 1rem 0.5rem;
            }
            .account-card .card-icon {
                font-size: 1.4rem;
            }
            .account-card .card-title {
                font-size: 0.75rem;
            }
            .account-card .card-desc {
                font-size: 0.6rem;
            }
            .interests-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .verification-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        @media (max-width: 992px) {
            body { padding: 1rem; }
            .auth-left { display: none; }
            .auth-right {
                flex: 1;
                padding: 2rem 2rem;
                max-height: none;
                min-height: 100vh;
                justify-content: flex-start;
                padding-top: 2.5rem;
                border-radius: 24px;
            }
            .mobile-brand { display: block; }
            .account-grid {
                grid-template-columns: 1fr 1fr 1fr 1fr;
            }
            .social-auth {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            body { padding: 0.5rem; }
            .auth-wrapper { border-radius: 20px; min-height: 100vh; }
            .auth-right {
                padding: 1.8rem 1.2rem;
                padding-top: 2rem;
                min-height: 100vh;
                border-radius: 16px;
            }
            .mobile-brand .logo { font-size: 1.6rem; }
            .mobile-brand .logo .logo-box { width: 40px; height: 40px; font-size: 1.1rem; }
            .mobile-brand p { font-size: 0.95rem; }
            
            .account-type-section .section-title { font-size: 1.4rem; }
            .account-type-section .section-subtitle { font-size: 0.9rem; }
            
            .account-grid {
                grid-template-columns: 1fr 1fr 1fr 1fr;
                gap: 0.4rem;
            }
            .account-card { padding: 0.8rem 0.3rem; border-radius: 12px; }
            .account-card .card-icon { font-size: 1.2rem; }
            .account-card .card-title { font-size: 0.7rem; }
            .account-card .card-desc { font-size: 0.55rem; }
            .account-card .card-check { width: 16px; height: 16px; font-size: 0.5rem; top: 0.3rem; right: 0.3rem; }

            .form-row { grid-template-columns: 1fr; gap: 0; }
            .form-section .form-section-title { font-size: 1.1rem; }
            .form-section .form-section-subtitle { font-size: 0.85rem; }
            .form-group label { font-size: 0.9rem; }
            .input-wrapper input,
            .input-wrapper select { font-size: 1rem; padding: 0.9rem 0.9rem 0.9rem 2.8rem; }
            .input-wrapper .input-icon { font-size: 1rem; left: 0.9rem; }
            .btn-primary { font-size: 0.95rem; padding: 0.9rem; }
            
            /* SOCIAL AUTH - 2 COLUMNS ON MOBILE */
            .social-auth {
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
            }
            .social-btn {
                font-size: 0.85rem;
                padding: 0.7rem;
            }
            .social-btn i { font-size: 1rem; }

            .interests-grid { grid-template-columns: repeat(2, 1fr); }
            .interest-item { font-size: 0.8rem; padding: 0.5rem 0.6rem; }

            .verification-grid {
                grid-template-columns: 1fr 1fr 1fr;
                gap: 0.4rem;
            }
            .verification-option { font-size: 0.75rem; padding: 0.5rem 0.4rem; }
            
            .social-divider { font-size: 0.8rem; margin: 0.5rem 0; }
            .password-hint { font-size: 0.8rem; }
            .validation-message { font-size: 0.8rem; }
            
            .progress-step .step-label { display: none; }
            .progress-step .step-number { width: 28px; height: 28px; font-size: 0.65rem; }
            
            .form-actions { flex-direction: column; }
            .form-actions .btn-primary,
            .form-actions .btn-outline { width: 100%; }

            .auth-success h2 { font-size: 1.4rem; }
            .auth-success p { font-size: 0.9rem; }
            .auth-success .success-icon { font-size: 3rem; }
            .auth-success .next-steps { padding: 1rem; }
            .auth-success .next-steps li { font-size: 0.85rem; }
        }

        @media (max-width: 480px) {
            .auth-right { padding: 1.2rem 0.8rem; padding-top: 1.5rem; }
            .auth-wrapper { border-radius: 12px; }
            
            .mobile-brand .logo { font-size: 1.4rem; }
            .mobile-brand .logo .logo-box { width: 34px; height: 34px; font-size: 1rem; }
            .mobile-brand p { font-size: 0.85rem; }
            
            .account-type-section .section-title { font-size: 1.2rem; }
            .account-type-section .section-subtitle { font-size: 0.8rem; }
            
            .account-grid {
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
            }
            .account-card { padding: 0.8rem 0.5rem; }
            .account-card .card-icon { font-size: 1.4rem; }
            .account-card .card-title { font-size: 0.8rem; }
            .account-card .card-desc { font-size: 0.6rem; }
            
            .interests-grid { grid-template-columns: 1fr 1fr; gap: 0.4rem; }
            .interest-item { font-size: 0.75rem; padding: 0.4rem 0.5rem; }
            .interest-item .check-icon { width: 16px; height: 16px; font-size: 0.5rem; }
            
            .verification-grid { grid-template-columns: 1fr 1fr 1fr; gap: 0.3rem; }
            .verification-option { font-size: 0.65rem; padding: 0.4rem 0.2rem; }
            .verification-option .check-icon { width: 14px; height: 14px; font-size: 0.4rem; }
            
            .social-auth {
                grid-template-columns: 1fr 1fr;
                gap: 0.4rem;
            }
            .social-btn {
                font-size: 0.75rem;
                padding: 0.6rem;
                border-radius: 10px;
            }
            .social-btn i { font-size: 0.9rem; }
            
            .input-wrapper input,
            .input-wrapper select { font-size: 0.95rem; padding: 0.8rem 0.8rem 0.8rem 2.5rem; }
            .input-wrapper .input-icon { font-size: 0.95rem; left: 0.7rem; }
            .btn-primary { font-size: 0.9rem; padding: 0.8rem; border-radius: 10px; }
            
            .auth-success h2 { font-size: 1.2rem; }
            .auth-success p { font-size: 0.85rem; }
            .auth-success .success-icon { font-size: 2.5rem; }
            
            .auth-divider { font-size: 0.7rem; margin: 0.5rem 0; }
            
            .progress-step .step-number { width: 24px; height: 24px; font-size: 0.6rem; }
            
            .checkbox-label { font-size: 0.8rem; }
            .auth-footer { font-size: 0.8rem; }
        }

        @media (max-width: 360px) {
            .account-grid { grid-template-columns: 1fr 1fr; gap: 0.3rem; }
            .account-card { padding: 0.6rem 0.2rem; }
            .account-card .card-icon { font-size: 1.2rem; }
            .account-card .card-title { font-size: 0.7rem; }
            .account-card .card-desc { font-size: 0.5rem; }
            .interests-grid { grid-template-columns: 1fr 1fr; }
            .social-auth { grid-template-columns: 1fr 1fr; gap: 0.3rem; }
            .social-btn { font-size: 0.7rem; padding: 0.5rem; }
            .auth-right { padding: 1rem 0.6rem; }
            .verification-grid { grid-template-columns: 1fr 1fr 1fr; }
            .verification-option { font-size: 0.6rem; padding: 0.3rem 0.2rem; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- LEFT SECTION -->
        <div class="auth-left">
            <div class="brand">
                <div class="logo">
                    <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
                    <span>Build<span class="highlight">Wise</span></span>
                </div>
                <h1>Building Africa's<br />Construction Future</h1>
                <p>Join Africa's trusted construction platform and connect with suppliers, professionals, and opportunities across the built environment.</p>
            </div>

            <div class="features">
                <div class="feature-item">
                    <div class="icon"><i class="fa-solid fa-chart-line"></i></div>
                    <span>Real-time material prices &amp; market intelligence</span>
                </div>
                <div class="feature-item">
                    <div class="icon"><i class="fa-solid fa-handshake"></i></div>
                    <span>Connect with verified suppliers &amp; professionals</span>
                </div>
                <div class="feature-item">
                    <div class="icon"><i class="fa-solid fa-robot"></i></div>
                    <span>AI-powered construction assistant 24/7</span>
                </div>
                <div class="feature-item">
                    <div class="icon"><i class="fa-solid fa-users"></i></div>
                    <span>Join a thriving community of 10,000+ members</span>
                </div>
            </div>

            <div class="testimonial">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p>"BuildWise has completely transformed how I source materials and find clients."</p>
                <div class="author">
                    <div class="avatar">GO</div>
                    <div>
                        <span class="name">Engr. Grace Obi</span>
                        <span class="role">Civil Engineer, Lagos</span>
                    </div>
                </div>
            </div>

            <div class="bottom-text">
                &copy; 2026 BuildWise Africa. All rights reserved.
            </div>
        </div>

        <!-- RIGHT SECTION -->
        <div class="auth-right">
            <!-- Mobile Brand -->
            <div class="mobile-brand">
                <div class="logo">
                    <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
                    <span>Build<span class="highlight">Wise</span></span>
                </div>
                <p>Africa's #1 Construction Platform</p>
            </div>

            <!-- PROGRESS BAR -->
            <div class="progress-bar" id="progressBar">
                <div class="progress-step active" data-step="1">
                    <span class="step-number">1</span>
                    <span class="step-label">Account Type</span>
                </div>
                <div class="progress-line" data-line="1"></div>
                <div class="progress-step" data-step="2">
                    <span class="step-number">2</span>
                    <span class="step-label">Personal Info</span>
                </div>
                <div class="progress-line" data-line="2"></div>
                <div class="progress-step" data-step="3">
                    <span class="step-number">3</span>
                    <span class="step-label">Interests</span>
                </div>
                <div class="progress-line" data-line="3"></div>
                <div class="progress-step" data-step="4">
                    <span class="step-number">4</span>
                    <span class="step-label">Verify</span>
                </div>
            </div>

            <!-- STEP 1: ACCOUNT TYPE SELECTION -->
            <div class="account-type-section" id="step1">
                <div class="section-title">How Would You Like To Use BuildWise?</div>
                <div class="section-subtitle">Select your account type to get started</div>

                <div class="account-grid" id="accountGrid">
                    <div class="account-card active" data-account="homeowner" onclick="selectAccount('homeowner')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-house"></i></span>
                        <span class="card-title">Homeowner</span>
                        <span class="card-desc">Building or renovating</span>
                    </div>
                    <div class="account-card" data-account="supplier" onclick="selectAccount('supplier')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-warehouse"></i></span>
                        <span class="card-title">Supplier</span>
                        <span class="card-desc">Selling materials</span>
                    </div>
                    <div class="account-card" data-account="contractor" onclick="selectAccount('contractor')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-hard-hat"></i></span>
                        <span class="card-title">Contractor</span>
                        <span class="card-desc">Construction company</span>
                    </div>
                    <div class="account-card" data-account="engineer" onclick="selectAccount('engineer')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-helmet-safety"></i></span>
                        <span class="card-title">Engineer</span>
                        <span class="card-desc">Civil/Structural</span>
                    </div>
                    <div class="account-card" data-account="architect" onclick="selectAccount('architect')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-building-columns"></i></span>
                        <span class="card-title">Architect</span>
                        <span class="card-desc">Design &amp; planning</span>
                    </div>
                    <div class="account-card" data-account="quantity_surveyor" onclick="selectAccount('quantity_surveyor')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-calculator"></i></span>
                        <span class="card-title">QS</span>
                        <span class="card-desc">Quantity Surveyor</span>
                    </div>
                    <div class="account-card" data-account="developer" onclick="selectAccount('developer')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-city"></i></span>
                        <span class="card-title">Developer</span>
                        <span class="card-desc">Real estate development</span>
                    </div>
                    <div class="account-card" data-account="interior_designer" onclick="selectAccount('interior_designer')">
                        <span class="card-check"><i class="fa-solid fa-check"></i></span>
                        <span class="card-icon"><i class="fa-solid fa-palette"></i></span>
                        <span class="card-title">Interior Designer</span>
                        <span class="card-desc">Design &amp; finishing</span>
                    </div>
                </div>

                <button class="btn-primary" onclick="goToStep(2)">
                    Continue as <span id="selectedAccountLabel">Homeowner</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

            <!-- STEP 2: PERSONAL INFORMATION -->
            <div class="form-section" id="step2">
                <div class="form-section-title">Personal Information</div>
                <div class="form-section-subtitle">Tell us about yourself</div>

                <form id="registerForm" action="{{ route('register') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" id="account_type" name="account_type" value="homeowner">
                    <input type="hidden" id="interests_hidden" name="interests" value="">

                    @if ($errors->any())
                        <div class="alert alert-danger" style="background: #fef5f5; border: 1px solid #dc2626; border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem;">
                            <div style="color: #dc2626; font-weight: 700; margin-bottom: 0.3rem;">
                                <i class="fa-solid fa-circle-exclamation"></i> Please fix the following errors:
                            </div>
                            <ul style="list-style: none; padding: 0; margin: 0; color: #dc2626; font-size: 0.9rem;">
                                @foreach ($errors->all() as $error)
                                    <li style="padding: 0.2rem 0;">• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name <span class="required">*</span></label>
                            <div class="input-wrapper @error('first_name') error @enderror">
                                <i class="fa-solid fa-user input-icon"></i>
                                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="Enter your first name" required />
                            </div>
                            @error('first_name')
                                <div class="validation-message error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name <span class="required">*</span></label>
                            <div class="input-wrapper @error('last_name') error @enderror">
                                <i class="fa-solid fa-user input-icon"></i>
                                <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="Enter your last name" required />
                            </div>
                            @error('last_name')
                                <div class="validation-message error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <div class="input-wrapper @error('email') error @enderror">
                            <i class="fa-solid fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" required />
                        </div>
                        @error('email')
                            <div class="validation-message error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrapper @error('phone') error @enderror">
                                <i class="fa-solid fa-phone input-icon"></i>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number" />
                            </div>
                            @error('phone')
                                <div class="validation-message error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group" id="companyField" style="display:none;">
                            <label for="company_name">Company Name <span class="required" id="companyRequired" style="display:none;">*</span></label>
                            <div class="input-wrapper @error('company_name') error @enderror">
                                <i class="fa-solid fa-building input-icon"></i>
                                <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder="Enter your company name" />
                            </div>
                            @error('company_name')
                                <div class="validation-message error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <div class="input-wrapper @error('password') error @enderror">
                                <i class="fa-solid fa-lock input-icon"></i>
                                <input type="password" id="password" name="password" placeholder="Create a strong password" required minlength="8" />
                                <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="validation-message error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div class="password-hint">Must be at least 8 characters</div>
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-check-circle input-icon"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required minlength="8" />
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-outline" onclick="goToStep(1)">
                            <i class="fa-solid fa-arrow-left"></i> Back
                        </button>
                        <button type="button" class="btn-primary" onclick="goToStep(3)">
                            Continue <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- STEP 3: INTERESTS - FIXED VERSION -->
            <div class="form-section" id="step3">
                <div class="form-section-title">What Are You Interested In?</div>
                <div class="form-section-subtitle">Select all that apply to personalize your experience</div>

                <div class="interests-grid" id="interestsGrid">
                    <div class="interest-item" data-value="doors" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="doors" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Doors
                    </div>
                    <div class="interest-item" data-value="tiles" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="tiles" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Tiles
                    </div>
                    <div class="interest-item" data-value="roofing" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="roofing" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Roofing
                    </div>
                    <div class="interest-item" data-value="cement" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="cement" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Cement
                    </div>
                    <div class="interest-item" data-value="plumbing" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="plumbing" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Plumbing
                    </div>
                    <div class="interest-item" data-value="electrical" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="electrical" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Electrical
                    </div>
                    <div class="interest-item" data-value="paint" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="paint" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Paint
                    </div>
                    <div class="interest-item" data-value="furniture" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="furniture" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Furniture
                    </div>
                    <div class="interest-item" data-value="pop" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="pop" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        POP
                    </div>
                    <div class="interest-item" data-value="smart_home" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="smart_home" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Smart Home
                    </div>
                    <div class="interest-item" data-value="security_doors" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="security_doors" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Security Doors
                    </div>
                    <div class="interest-item" data-value="granite" onclick="toggleInterest(this)">
                        <input type="checkbox" name="interests[]" value="granite" />
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        Granite
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-outline" onclick="goToStep(2)">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn-primary" onclick="goToStep(4)">
                        Continue <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 4: VERIFICATION & CONSENT -->
            <div class="form-section" id="step4">
                <div class="form-section-title">Verify Your Account</div>
                <div class="form-section-subtitle">Choose your preferred verification method</div>

                <div class="verification-grid">
                    <div class="verification-option active" onclick="toggleVerification(this)">
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        <span>Email</span>
                    </div>
                    <div class="verification-option" onclick="toggleVerification(this)">
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        <span>SMS</span>
                    </div>
                    <div class="verification-option" onclick="toggleVerification(this)">
                        <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                        <span>WhatsApp</span>
                    </div>
                </div>

                <div class="form-checkbox" style="margin: 0.6rem 0;">
                    <label class="checkbox-label">
                        <input type="checkbox" id="terms" name="terms" required checked />
                        <span class="checkmark"></span>
                        <span>I agree to the <a href="{{ route('terms') }}">Terms &amp; Conditions</a></span>
                    </label>
                </div>

                <div class="form-checkbox">
                    <label class="checkbox-label">
                        <input type="checkbox" id="updates" name="updates" checked />
                        <span class="checkmark"></span>
                        <span>I agree to receive updates from BuildWise</span>
                    </label>
                </div>

                <div class="form-checkbox">
                    <label class="checkbox-label">
                        <input type="checkbox" id="privacy" name="privacy" required checked />
                        <span class="checkmark"></span>
                        <span>I agree to the <a href="{{ route('privacy') }}">Privacy Policy</a></span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-outline" onclick="goToStep(3)">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </button>
                    <button class="btn-primary" id="createAccountBtn" onclick="submitRegistration()">
                        <i class="fa-solid fa-user-plus"></i> Create My BuildWise Account
                    </button>
                </div>
            </div>

            <!-- SOCIAL AUTH -->
            <div class="social-divider"><span>or continue with</span></div>

            <div class="social-auth">
                <button type="button" class="social-btn google" onclick="alert('Google sign up coming soon!')">
                    <i class="fa-brands fa-google"></i> Google
                </button>
                <button type="button" class="social-btn facebook" onclick="alert('Facebook sign up coming soon!')">
                    <i class="fa-brands fa-facebook-f"></i> Facebook
                </button>
                <button type="button" class="social-btn linkedin" onclick="alert('LinkedIn sign up coming soon!')">
                    <i class="fa-brands fa-linkedin-in"></i> LinkedIn
                </button>
            </div>

            <!-- SUCCESS SCREEN -->
            <div class="auth-success" id="authSuccess">
                <div class="success-icon"><i class="fa-regular fa-circle-check"></i></div>
                <h2>Welcome To BuildWise!</h2>
                <p>Your account has been created successfully.</p>
                <div class="next-steps">
                    <ul>
                        <li><i class="fa-solid fa-1"></i> Complete your profile</li>
                        <li><i class="fa-solid fa-2"></i> Verify your account</li>
                        <li><i class="fa-solid fa-3"></i> Explore the platform</li>
                        <li><i class="fa-solid fa-4"></i> Connect with businesses</li>
                    </ul>
                </div>
                <a href="#" class="btn-primary" id="dashboardRedirectBtn" style="width:auto; padding: 0.8rem 3rem; margin: 0 auto;">
                    <i class="fa-solid fa-house"></i> Go to Dashboard
                </a>
            </div>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Log In</a>
            </div>
        </div>
    </div>

    <script>
        // ==========================================
        // ACCOUNT TYPE SELECTION
        // ==========================================
        let selectedAccount = 'homeowner';
        const accountLabels = {
            homeowner: 'Homeowner',
            supplier: 'Supplier',
            contractor: 'Contractor',
            engineer: 'Engineer',
            architect: 'Architect',
            quantity_surveyor: 'Quantity Surveyor',
            developer: 'Developer',
            interior_designer: 'Interior Designer'
        };

        // Role to dashboard route mapping
        const dashboardRoutes = {
            homeowner: 'dashboard.homeowner',
            supplier: 'dashboard.supplier',
            contractor: 'dashboard.contractor',
            engineer: 'dashboard.engineer',
            architect: 'dashboard.architect',
            quantity_surveyor: 'dashboard.quantity-surveyor',
            developer: 'dashboard.developer',
            interior_designer: 'dashboard.interior-designer'
        };

        function selectAccount(type) {
            selectedAccount = type;
            document.querySelectorAll('.account-card').forEach(card => {
                card.classList.toggle('active', card.dataset.account === type);
            });
            document.getElementById('selectedAccountLabel').textContent = accountLabels[type] || 'Homeowner';
            document.getElementById('account_type').value = type;

            // Show/hide company field for business accounts
            const businessAccounts = ['supplier', 'contractor', 'engineer', 'architect', 'quantity_surveyor', 'developer', 'interior_designer'];
            const companyField = document.getElementById('companyField');
            const companyRequired = document.getElementById('companyRequired');
            const companyInput = document.getElementById('company_name');

            if (businessAccounts.includes(type)) {
                companyField.style.display = 'block';
                companyRequired.style.display = 'inline';
                companyInput.setAttribute('required', 'required');
            } else {
                companyField.style.display = 'none';
                companyRequired.style.display = 'none';
                companyInput.removeAttribute('required');
            }
        }

        // ==========================================
        // STEP NAVIGATION
        // ==========================================
        let currentStep = 1;

        function goToStep(step) {
            // Hide all form sections
            document.querySelectorAll('.form-section').forEach(el => el.classList.remove('active'));

            // Show selected step
            const stepElement = document.getElementById('step' + step);
            if (stepElement) {
                stepElement.classList.add('active');
            }

            // Update progress bar
            document.querySelectorAll('.progress-step').forEach((el, index) => {
                const num = index + 1;
                el.classList.remove('active', 'completed');
                if (num === step) el.classList.add('active');
                else if (num < step) el.classList.add('completed');
            });

            document.querySelectorAll('.progress-line').forEach((el, index) => {
                const num = index + 1;
                el.classList.toggle('completed', num < step);
            });

            currentStep = step;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // ==========================================
        // INTERESTS TOGGLE - FIXED
        // ==========================================
        function toggleInterest(element) {
            // Toggle active class
            element.classList.toggle('active');
            
            // Toggle checkbox
            const checkbox = element.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                console.log('Interest toggled:', checkbox.value, checkbox.checked);
            }
        }

        // ==========================================
        // GET SELECTED INTERESTS
        // ==========================================
        function getSelectedInterests() {
            const checkboxes = document.querySelectorAll('#interestsGrid input[type="checkbox"]:checked');
            const interests = [];
            checkboxes.forEach(cb => {
                interests.push(cb.value);
            });
            return interests;
        }

        // ==========================================
        // VERIFICATION TOGGLE
        // ==========================================
        function toggleVerification(element) {
            document.querySelectorAll('.verification-option').forEach(el => {
                el.classList.remove('active');
            });
            element.classList.add('active');
        }

        // ==========================================
        // TOGGLE PASSWORD
        // ==========================================
        function togglePassword(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'fa-regular fa-eye-slash';
            } else {
                field.type = 'password';
                icon.className = 'fa-regular fa-eye';
            }
        }

        // ==========================================
        // REGISTRATION SUBMISSION - FIXED
        // ==========================================
        function submitRegistration() {
            const btn = document.getElementById('createAccountBtn');
            const form = document.getElementById('registerForm');
            
            // Get selected interests
            const interests = getSelectedInterests();
            
            // Set interests hidden field
            document.getElementById('interests_hidden').value = JSON.stringify(interests);
            
            // Add interests as hidden inputs
            interests.forEach(interest => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'interests[]';
                input.value = interest;
                form.appendChild(input);
            });

            // Disable button and show loading
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Creating Account...';
            btn.disabled = true;

            // Submit the form
            form.submit();
        }

        // ==========================================
        // HANDLE REGISTRATION RESPONSE
        // ==========================================
        document.addEventListener('DOMContentLoaded', function() {
            // Check if we have a success message
            @if(session('success'))
                const successMessage = "{{ session('success') }}";
                console.log('Registration success:', successMessage);
                
                // Hide registration form
                document.getElementById('step4').classList.remove('active');
                document.querySelector('.progress-bar').style.display = 'none';
                document.querySelector('.social-divider').style.display = 'none';
                document.querySelector('.social-auth').style.display = 'none';
                document.querySelector('.auth-footer').style.display = 'none';
                
                // Show success screen
                const successEl = document.getElementById('authSuccess');
                successEl.classList.add('show');
                
                // Update redirect button based on user role
                const userRole = "{{ Auth::user()->role ?? 'homeowner' }}";
                const dashboardUrl = "{{ route('dashboard.homeowner') }}";
                const redirectBtn = document.getElementById('dashboardRedirectBtn');
                
                // Get the correct dashboard route
                const roleRoutes = {
                    homeowner: "{{ route('dashboard.homeowner') }}",
                    supplier: "{{ route('dashboard.supplier') }}",
                    contractor: "{{ route('dashboard.contractor') }}",
                    engineer: "{{ route('dashboard.engineer') }}",
                    architect: "{{ route('dashboard.architect') }}",
                    quantity_surveyor: "{{ route('dashboard.quantity-surveyor') }}",
                    developer: "{{ route('dashboard.developer') }}",
                    interior_designer: "{{ route('dashboard.interior-designer') }}"
                };
                
                if (redirectBtn && roleRoutes[userRole]) {
                    redirectBtn.href = roleRoutes[userRole];
                }
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
            @endif

            // Initialize - default to homeowner
            selectAccount('homeowner');
            goToStep(1);
        });

        // ==========================================
        // LOGOUT FUNCTION (if needed)
        // ==========================================
        function logout() {
            document.getElementById('logout-form').submit();
        }

        console.log('🏗️ BuildWise Registration Page Loaded');
        console.log('💡 Click on interests to select them, then proceed to verification.');
    </script>
</body>
</html>