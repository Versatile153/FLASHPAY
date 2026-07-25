<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ============================================
    META TAGS
    ============================================ -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <title>Log In - BuildWise Africa</title>
    <meta name="description" content="Log in to BuildWise Africa - The leading construction intelligence, procurement, and professional network for the African construction industry." />
    <meta name="robots" content="index, follow" />
    <meta name="theme-color" content="#0D452B" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/login') }}" />
    <meta property="og:title" content="Log In - BuildWise Africa" />
    <meta property="og:description" content="Log in to BuildWise Africa - The leading construction intelligence platform." />
    <meta property="og:site_name" content="BuildWise Africa" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Log In - BuildWise Africa" />

    <link rel="canonical" href="{{ url('/login') }}" />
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
            padding: 1rem;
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
            max-width: 1160px;
            min-height: 90vh;
            background: var(--color-white);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-strong);
            margin: 0 auto;
        }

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

        /* ============================================
        RIGHT SECTION - FIXED VISIBILITY
        ============================================ */
        .auth-right {
            flex: 1.2;
            padding: 2.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--color-white);
            overflow-y: auto;
            max-height: 90vh;
            min-height: 100%;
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

        .form-header {
            margin-bottom: 1.5rem;
        }

        .form-header h2 {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--color-secondary);
            margin-bottom: 0.2rem;
        }

        .form-header p {
            color: var(--color-slate);
            font-size: 0.9rem;
        }

        /* ============================================
        SOCIAL AUTH - 3 COLUMNS
        ============================================ */
        .social-auth {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.8rem;
            margin-bottom: 1.2rem;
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

        .social-btn.apple i {
            color: #000;
            font-size: 1.2rem;
        }

        .social-btn.linkedin i {
            color: #0a66c2;
            font-size: 1.1rem;
        }

        /* ============================================
        QUICK ACCESS CARDS
        ============================================ */
        .quick-access {
            margin: 1rem 0;
            padding: 1rem;
            background: var(--color-cream);
            border-radius: 12px;
            border: 1px solid var(--color-muted);
        }

        .quick-access .quick-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--color-slate);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .quick-access-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.5rem;
        }

        .quick-access-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.6rem;
            background: var(--color-white);
            border-radius: 8px;
            border: 1px solid var(--color-muted);
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--color-slate);
            transition: var(--transition);
            cursor: default;
        }

        .quick-access-item .icon {
            font-size: 0.9rem;
            color: var(--color-primary);
        }

        .quick-access-item:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
        }

        /* ============================================
        SECURITY MESSAGE
        ============================================ */
        .security-message {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.6rem 0;
            font-size: 0.75rem;
            color: var(--color-slate);
        }

        .security-message i {
            color: #16a34a;
            font-size: 0.9rem;
        }

        /* ============================================
        FOOTER LINKS
        ============================================ */
        .auth-footer-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: var(--color-slate);
            flex-wrap: wrap;
        }

        .auth-footer-links a:hover {
            color: var(--color-primary);
            text-decoration: underline;
        }

        /* ============================================
        FORM STYLES
        ============================================ */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1rem 0;
            color: var(--color-slate);
            font-size: 0.75rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--color-muted);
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

        .input-wrapper input {
            width: 100%;
            padding: 0.8rem 0.8rem 0.8rem 2.8rem;
            border: none;
            background: transparent;
            font-size: 0.95rem;
            font-family: var(--font-body);
            outline: none;
            color: var(--color-secondary);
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
            color: #dc2626;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0.8rem 0 1.2rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.85rem;
            color: var(--color-slate);
        }

        .remember-me input[type="checkbox"] {
            display: none;
        }

        .remember-me .checkmark {
            width: 18px;
            height: 18px;
            border: 2px solid var(--color-muted);
            border-radius: 4px;
            display: inline-block;
            position: relative;
            flex-shrink: 0;
            transition: var(--transition);
            background: var(--color-white);
        }

        .remember-me input[type="checkbox"]:checked+.checkmark {
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .remember-me input[type="checkbox"]:checked+.checkmark::after {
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

        .forgot-link {
            font-size: 0.85rem;
            color: var(--color-primary);
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background: var(--color-primary);
            color: var(--color-white);
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            font-family: var(--font-body);
            position: relative;
            overflow: hidden;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), transparent);
            pointer-events: none;
        }

        .btn-submit:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.2rem;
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
        RESPONSIVE - FIXED MOBILE VISIBILITY
        ============================================ */
        @media (max-width: 1024px) {
            .social-auth {
                grid-template-columns: 1fr 1fr 1fr;
            }
            .quick-access-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        @media (max-width: 992px) {
            body { padding: 0.8rem; }
            .auth-left { display: none; }
            .auth-right {
                flex: 1;
                padding: 2rem 2rem;
                max-height: none;
                min-height: 100vh;
                justify-content: flex-start;
                padding-top: 2.5rem;
                border-radius: 24px;
                overflow-y: visible;
            }
            .mobile-brand { display: block; }
            
            .mobile-brand .logo { font-size: 1.6rem; }
            .mobile-brand p { font-size: 0.95rem; }
            .form-header h2 { font-size: 2rem; }
            .form-header p { font-size: 0.95rem; }
            .form-group label { font-size: 0.9rem; }
            .input-wrapper input { font-size: 1rem; padding: 0.9rem 0.9rem 0.9rem 2.8rem; }
            .input-wrapper .input-icon { font-size: 1rem; }
            .btn-submit { font-size: 1.05rem; padding: 0.9rem; }
            .auth-footer { font-size: 0.95rem; }
            .social-btn { font-size: 0.9rem; padding: 0.8rem; }
            .remember-me { font-size: 0.9rem; }
            .forgot-link { font-size: 0.9rem; }
            
            .social-auth {
                grid-template-columns: 1fr 1fr 1fr;
            }
            .quick-access-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            body { padding: 0.5rem; }
            .auth-wrapper { border-radius: 20px; min-height: 100vh; }
            .auth-right {
                padding: 1.8rem 1.5rem;
                min-height: 100vh;
                border-radius: 16px;
                justify-content: flex-start;
                padding-top: 2rem;
                overflow-y: visible;
            }
            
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

            .quick-access-grid {
                grid-template-columns: 1fr 1fr 1fr;
                gap: 0.4rem;
            }
            .quick-access-item {
                font-size: 0.65rem;
                padding: 0.4rem 0.4rem;
            }
            .quick-access-item .icon {
                font-size: 0.8rem;
            }

            .mobile-brand .logo { font-size: 1.8rem; }
            .mobile-brand .logo .logo-box { width: 40px; height: 40px; font-size: 1.1rem; }
            .mobile-brand p { font-size: 1rem; }
            
            .form-header h2 { font-size: 1.8rem; }
            .form-header p { font-size: 0.95rem; }
            
            .form-group label { font-size: 0.95rem; }
            .form-group { margin-bottom: 1.2rem; }
            
            .input-wrapper input { 
                font-size: 1.05rem; 
                padding: 1rem 1rem 1rem 3rem; 
            }
            .input-wrapper .input-icon { font-size: 1.05rem; left: 0.9rem; }
            .input-wrapper { border-radius: 14px; }
            
            .btn-submit { 
                font-size: 1.1rem; 
                padding: 1rem; 
                border-radius: 14px; 
            }
            
            .auth-footer { font-size: 1rem; }
            
            .auth-divider { font-size: 0.85rem; margin: 0.8rem 0; }
            .remember-me { font-size: 0.9rem; }
            .remember-me .checkmark { width: 20px; height: 20px; }
            .forgot-link { font-size: 0.9rem; }
            .validation-message { font-size: 0.85rem; }
            
            .form-options { 
                flex-direction: column; 
                align-items: flex-start; 
                gap: 0.5rem; 
            }
            .form-options .forgot-link { align-self: flex-start; }

            .security-message { font-size: 0.7rem; }
            .auth-footer-links { gap: 1rem; font-size: 0.7rem; }
        }

        @media (max-width: 480px) {
            .auth-wrapper { border-radius: 12px; }
            .auth-right { 
                padding: 1.5rem 1rem; 
                padding-top: 1.5rem; 
                overflow-y: visible;
            }
            
            .mobile-brand .logo { font-size: 1.6rem; }
            .mobile-brand .logo .logo-box { width: 36px; height: 36px; font-size: 1rem; }
            .mobile-brand p { font-size: 0.9rem; }
            
            .form-header h2 { font-size: 1.5rem; }
            .form-header p { font-size: 0.9rem; }
            
            .form-group label { font-size: 0.9rem; }
            .form-group { margin-bottom: 1rem; }
            
            .input-wrapper input { 
                font-size: 1rem; 
                padding: 0.9rem 0.9rem 0.9rem 2.8rem; 
            }
            .input-wrapper .input-icon { font-size: 1rem; left: 0.8rem; }
            .input-wrapper { border-radius: 12px; }
            
            .btn-submit { 
                font-size: 1rem; 
                padding: 0.9rem; 
                border-radius: 12px; 
            }
            
            .auth-footer { font-size: 0.9rem; }
            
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

            .quick-access-grid {
                grid-template-columns: 1fr 1fr 1fr;
                gap: 0.3rem;
            }
            .quick-access-item {
                font-size: 0.55rem;
                padding: 0.3rem 0.2rem;
            }
            .quick-access-item .icon {
                font-size: 0.7rem;
            }
            
            .auth-divider { font-size: 0.8rem; margin: 0.7rem 0; }
            .remember-me { font-size: 0.85rem; }
            .remember-me .checkmark { width: 18px; height: 18px; }
            .forgot-link { font-size: 0.85rem; }
            .validation-message { font-size: 0.8rem; }

            .security-message { font-size: 0.65rem; }
            .auth-footer-links { gap: 0.8rem; font-size: 0.65rem; }
        }

        @media (max-width: 360px) {
            .auth-right { padding: 1rem 0.8rem; padding-top: 1.2rem; }
            
            .mobile-brand .logo { font-size: 1.4rem; }
            .mobile-brand .logo .logo-box { width: 32px; height: 32px; font-size: 0.9rem; }
            
            .form-header h2 { font-size: 1.3rem; }
            
            .input-wrapper input { 
                font-size: 0.95rem; 
                padding: 0.8rem 0.8rem 0.8rem 2.5rem; 
            }
            .input-wrapper .input-icon { font-size: 0.95rem; left: 0.7rem; }
            
            .btn-submit { font-size: 0.95rem; padding: 0.8rem; }
            
            .social-auth {
                grid-template-columns: 1fr 1fr;
                gap: 0.3rem;
            }
            .social-btn {
                font-size: 0.7rem;
                padding: 0.5rem;
            }
            .social-btn i { font-size: 0.8rem; }
            
            .quick-access-grid {
                grid-template-columns: 1fr 1fr 1fr;
                gap: 0.2rem;
            }
            .quick-access-item {
                font-size: 0.5rem;
                padding: 0.2rem 0.1rem;
                flex-direction: column;
                text-align: center;
            }
            .quick-access-item .icon {
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <!-- ==========================================
    MAIN CONTAINER
    ========================================== -->
    <div class="auth-wrapper">
        <!-- LEFT SECTION (DESKTOP ONLY) -->
        <div class="auth-left">
            <div class="brand">
                <div class="logo">
                    <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
                    <span>Build<span class="highlight">Wise</span></span>
                </div>
                <h1>Welcome Back to<br />Africa's Construction<br />Future</h1>
                <p>Log in to continue building, connecting, and growing with thousands of construction professionals.</p>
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

        <!-- RIGHT SECTION (FORM) -->
        <div class="auth-right">
            <!-- Mobile Brand -->
            <div class="mobile-brand">
                <div class="logo">
                    <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
                    <span>Build<span class="highlight">Wise</span></span>
                </div>
                <p>Africa's #1 Construction Platform</p>
            </div>

            <!-- Form Header - WELCOME BACK VISIBLE ON MOBILE -->
            <div class="form-header">
                <h2>Welcome Back</h2>
                <p>Log in to your account to continue building.</p>
            </div>

            <!-- Display Error Messages -->
            @if ($errors->any())
                <div style="background: #fef5f5; border: 1px solid #dc2626; border-radius: 12px; padding: 1rem; margin-bottom: 1rem;">
                    <div style="color: #dc2626; font-weight: 700; margin-bottom: 0.3rem;">
                        <i class="fa-solid fa-circle-exclamation"></i> Login failed:
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0; color: #dc2626; font-size: 0.9rem;">
                        @foreach ($errors->all() as $error)
                            <li style="padding: 0.1rem 0;">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Social Auth -->
            <div class="social-auth">
                <button type="button" class="social-btn google" onclick="alert('Google login coming soon!')">
                    <i class="fa-brands fa-google"></i> Google
                </button>
                <button type="button" class="social-btn apple" onclick="alert('Apple login coming soon!')">
                    <i class="fa-brands fa-apple"></i> Apple
                </button>
                <button type="button" class="social-btn linkedin" onclick="alert('LinkedIn login coming soon!')">
                    <i class="fa-brands fa-linkedin-in"></i> LinkedIn
                </button>
            </div>

            <div class="auth-divider"><span>or log in with email</span></div>

            <!-- Form -->
            <form id="loginForm" action="{{ route('login') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="login">Email or Phone <span class="required">*</span></label>
                    <div class="input-wrapper @error('login') error @enderror" id="loginWrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="Enter your email or phone number" required />
                    </div>
                    <div id="loginValidation" class="validation-message">
                        @error('login')
                            <span class="error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <div class="input-wrapper @error('password') error @enderror" id="passwordWrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required />
                        <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordValidation" class="validation-message">
                        @error('password')
                            <span class="error"><i class="fa-regular fa-circle-xmark"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }} />
                        <span class="checkmark"></span>
                        Remember me
                    </label>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Log In
                </button>
            </form>

            <!-- Quick Access -->
            <div class="quick-access">
                <div class="quick-label">Quick Access</div>
                <div class="quick-access-grid">
                    <div class="quick-access-item">
                        <span class="icon"><i class="fa-solid fa-house"></i></span>
                        Homeowner
                    </div>
                    <div class="quick-access-item">
                        <span class="icon"><i class="fa-solid fa-warehouse"></i></span>
                        Supplier
                    </div>
                    <div class="quick-access-item">
                        <span class="icon"><i class="fa-solid fa-user-tie"></i></span>
                        Professional
                    </div>
                </div>
            </div>

            <!-- Security Message -->
            <div class="security-message">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Your account is protected with enterprise-grade security.</span>
            </div>

            <!-- Footer Links -->
            <div class="auth-footer-links">
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                <a href="{{ route('contact') }}">Contact Support</a>
            </div>

            <div class="auth-footer">
                Don't have an account? <a href="{{ route('register') }}">Create Account</a>
            </div>
        </div>
    </div>

    <script>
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
        // REAL-TIME VALIDATION
        // ==========================================
        document.getElementById('login').addEventListener('input', function() {
            const val = this.value.trim();
            const wrapper = document.getElementById('loginWrapper');
            const msg = document.getElementById('loginValidation');
            if (val.length === 0) {
                wrapper.className = 'input-wrapper';
                msg.textContent = '';
            } else if (val.length < 3) {
                wrapper.className = 'input-wrapper error';
                msg.innerHTML = '<i class="fa-regular fa-circle-xmark"></i> Please enter a valid email or phone number';
            } else {
                wrapper.className = 'input-wrapper';
                msg.textContent = '';
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            const val = this.value;
            const wrapper = document.getElementById('passwordWrapper');
            const msg = document.getElementById('passwordValidation');
            if (val.length === 0) {
                wrapper.className = 'input-wrapper';
                msg.textContent = '';
            } else if (val.length < 6) {
                wrapper.className = 'input-wrapper error';
                msg.innerHTML = '<i class="fa-regular fa-circle-xmark"></i> Password must be at least 6 characters';
            } else {
                wrapper.className = 'input-wrapper';
                msg.textContent = '';
            }
        });

        // ==========================================
        // FORM SUBMIT LOADING STATE
        // ==========================================
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging in...';
            btn.disabled = true;
        });
    </script>
</body>
</html>