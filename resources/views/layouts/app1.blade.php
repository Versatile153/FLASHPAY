<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ============================================
    META TAGS
    ============================================ -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'BuildWise Africa')</title>
    <meta name="description" content="@yield('description', 'BuildWise Africa - The leading construction intelligence, procurement, and professional network for the African construction industry.')" />
    <meta name="robots" content="index, follow" />
    <meta name="theme-color" content="#0D452B" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="@yield('title', 'BuildWise Africa')" />
    <meta property="og:description" content="@yield('description', 'BuildWise Africa - The leading construction intelligence platform.')" />
    <meta property="og:site_name" content="BuildWise Africa" />
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('title', 'BuildWise Africa')" />

    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />

    <!-- ============================================
    FONTS
    ============================================ -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <!-- ============================================
    FONT AWESOME
    ============================================ -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <!-- ============================================
    STYLES
    ============================================ -->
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
            --color-success: #16a34a;
            --color-danger: #dc2626;
            --color-warning: #f5a623;
            --color-info: #3b82f6;
            --font-heading: 'Outfit', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --shadow-soft: 0 4px 24px rgba(13, 69, 43, 0.06);
            --shadow-medium: 0 12px 48px rgba(13, 69, 43, 0.10);
            --shadow-strong: 0 24px 72px rgba(13, 69, 43, 0.15);
            --transition: 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            --sidebar-width: 280px;
            --header-height: 72px;
            --radius: 16px;
            --radius-sm: 10px;
            --radius-full: 50px;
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
            color: var(--color-secondary);
            min-height: 100vh;
            display: flex;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* ============================================
        CUSTOM SCROLLBAR
        ============================================ */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--color-cream);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--color-accent);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--color-accent-dark);
        }

        /* ============================================
        ENHANCED PRELOADER
        ============================================ */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--color-white);
            z-index: 999999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        .preloader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .preloader-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }

        .preloader-logo {
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: -0.03em;
            color: var(--color-primary);
            position: relative;
            animation: preloaderPulse 2s ease-in-out infinite;
        }

        .preloader-logo span {
            color: var(--color-accent);
        }

        .preloader-logo .logo-icon {
            display: inline-block;
            margin-right: 4px;
            animation: preloaderSpin 3s linear infinite;
        }

        @keyframes preloaderSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .preloader-logo .logo-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: var(--color-accent);
            border-radius: 50%;
            margin-left: 2px;
            animation: preloaderDot 1.5s ease-in-out infinite;
        }

        @keyframes preloaderDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.5; }
        }

        .preloader-cube {
            position: relative;
            width: 60px;
            height: 60px;
            margin-bottom: 0.5rem;
        }

        .preloader-cube .cube-face {
            position: absolute;
            width: 30px;
            height: 30px;
            background: var(--color-primary);
            border-radius: 4px;
            animation: preloaderCube 2s ease-in-out infinite;
        }

        .preloader-cube .cube-face:nth-child(1) {
            top: 0;
            left: 0;
            background: var(--color-primary);
            animation-delay: 0s;
        }

        .preloader-cube .cube-face:nth-child(2) {
            top: 0;
            right: 0;
            background: var(--color-accent);
            animation-delay: 0.5s;
        }

        .preloader-cube .cube-face:nth-child(3) {
            bottom: 0;
            left: 0;
            background: var(--color-accent-dark);
            animation-delay: 1s;
        }

        .preloader-cube .cube-face:nth-child(4) {
            bottom: 0;
            right: 0;
            background: var(--color-primary-light);
            animation-delay: 1.5s;
        }

        @keyframes preloaderCube {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(0.6); opacity: 0.3; }
        }

        .preloader-bar-wrapper {
            width: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .preloader-bar {
            width: 100%;
            height: 4px;
            background: rgba(13, 69, 43, 0.08);
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }

        .preloader-bar-inner {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, var(--color-primary), var(--color-accent), var(--color-primary));
            background-size: 200% 100%;
            border-radius: 4px;
            animation: preloaderProgress 2.5s ease-in-out forwards, preloaderShimmer 1.5s linear infinite;
        }

        @keyframes preloaderProgress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        @keyframes preloaderShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .preloader-text {
            font-family: var(--font-body);
            font-size: 0.8rem;
            color: var(--color-slate);
            letter-spacing: 0.05em;
            font-weight: 500;
            animation: preloaderText 2s ease-in-out infinite;
        }

        .preloader-text .dots::after {
            content: '';
            animation: preloaderDots 1.5s steps(4) infinite;
        }

        @keyframes preloaderDots {
            0% { content: ''; }
            25% { content: '.'; }
            50% { content: '..'; }
            75% { content: '...'; }
            100% { content: ''; }
        }

        @keyframes preloaderText {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }

        @keyframes preloaderPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(0.98); }
        }

        /* ============================================
        WATERMARK
        ============================================ */
        .watermark {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 9999;
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: -0.04em;
            color: var(--color-primary);
            opacity: 0.025;
            pointer-events: none;
            user-select: none;
            line-height: 1;
            transform: rotate(-8deg) scale(1.2);
            text-transform: uppercase;
        }

        .watermark span {
            color: var(--color-accent);
        }

        @media (max-width: 768px) {
            .watermark {
                font-size: 1.6rem;
                bottom: 1rem;
                right: 1rem;
                transform: rotate(-6deg) scale(1);
            }
        }

        /* ============================================
        SIDEBAR
        ============================================ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--color-white);
            border-right: 1px solid rgba(13, 69, 43, 0.04);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--color-accent);
            border-radius: 4px;
        }

        .sidebar-close {
            display: none;
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: rgba(13, 69, 43, 0.04);
            cursor: pointer;
            font-size: 1.1rem;
            color: var(--color-secondary);
            transition: var(--transition);
            align-items: center;
            justify-content: center;
        }

        .sidebar-close:hover {
            background: rgba(13, 69, 43, 0.08);
            transform: rotate(90deg);
        }

        /* Sidebar Logo */
        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid rgba(13, 69, 43, 0.04);
            margin-bottom: 1.2rem;
            flex-shrink: 0;
        }

        .sidebar-logo .logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-family: var(--font-heading);
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--color-secondary);
        }

        .sidebar-logo .logo .logo-box {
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

        .sidebar-logo .logo .logo-box::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--color-accent), transparent 60%);
            opacity: 0.2;
            border-radius: inherit;
        }

        .sidebar-logo .logo .logo-box i {
            position: relative;
            z-index: 2;
        }

        .sidebar-logo .logo .highlight {
            color: var(--color-accent);
        }

        /* Sidebar User */
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem;
            background: var(--color-cream);
            border-radius: 12px;
            margin-bottom: 1.5rem;
            transition: var(--transition);
            flex-shrink: 0;
            cursor: pointer;
            position: relative;
        }

        .sidebar-user:hover {
            box-shadow: var(--shadow-soft);
        }

        .sidebar-user .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            color: var(--color-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .sidebar-user .user-info .name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--color-secondary);
        }

        .sidebar-user .user-info .role {
            font-size: 0.7rem;
            color: var(--color-slate);
        }

        .sidebar-user .online-status {
            position: absolute;
            bottom: 8px;
            left: 40px;
            width: 12px;
            height: 12px;
            background: var(--color-success);
            border-radius: 50%;
            border: 2px solid var(--color-white);
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            overflow-y: auto;
            padding-bottom: 0.5rem;
        }

        .sidebar-nav .nav-label {
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--color-slate);
            font-weight: 600;
            padding: 0.5rem 0.8rem 0.3rem;
            opacity: 0.5;
            flex-shrink: 0;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 0.8rem;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--color-slate);
            transition: var(--transition);
            position: relative;
            flex-shrink: 0;
        }

        .sidebar-nav a:hover {
            background: rgba(13, 69, 43, 0.04);
            color: var(--color-primary);
        }

        .sidebar-nav a.active {
            background: rgba(13, 69, 43, 0.06);
            color: var(--color-primary);
            font-weight: 600;
        }

        .sidebar-nav a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 24px;
            background: var(--color-primary);
            border-radius: 0 4px 4px 0;
        }

        .sidebar-nav a .icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(13, 69, 43, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .sidebar-nav a:hover .icon {
            background: rgba(13, 69, 43, 0.08);
        }

        .sidebar-nav a.active .icon {
            background: rgba(13, 69, 43, 0.08);
            color: var(--color-primary);
        }

        .sidebar-nav a .badge {
            margin-left: auto;
            background: var(--color-accent);
            color: var(--color-white);
            font-size: 0.6rem;
            font-weight: 700;
            padding: 0.1rem 0.5rem;
            border-radius: 50px;
        }

        .sidebar-nav a .badge.danger {
            background: var(--color-danger);
        }
        .sidebar-nav a .badge.success {
            background: var(--color-success);
        }
        .sidebar-nav a .badge.warning {
            background: var(--color-warning);
        }

        /* Sidebar Footer - Logout */
        .sidebar-footer {
            padding-top: 1rem;
            border-top: 1px solid rgba(13, 69, 43, 0.04);
            flex-shrink: 0;
            background: var(--color-white);
            position: sticky;
            bottom: 0;
            padding-bottom: 0.5rem;
        }

        .sidebar-footer .logout-btn {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 0.8rem;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--color-danger);
            transition: var(--transition);
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            font-family: var(--font-body);
        }

        .sidebar-footer .logout-btn:hover {
            background: rgba(220, 38, 38, 0.06);
        }

        .sidebar-footer .logout-btn .icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(220, 38, 38, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        /* Sidebar Overlay (Mobile) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 999;
            animation: fadeIn 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* ============================================
        MAIN CONTENT
        ============================================ */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ============================================
        HEADER
        ============================================ */
        .header {
            position: sticky;
            top: 0;
            z-index: 999;
            background: rgba(253, 253, 253, 0.85);
            backdrop-filter: blur(20px) saturate(1.2);
            -webkit-backdrop-filter: blur(20px) saturate(1.2);
            border-bottom: 1px solid rgba(13, 69, 43, 0.04);
            padding: 0 2rem;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-left .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--color-secondary);
            cursor: pointer;
            padding: 0.3rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .header-left .menu-toggle:hover {
            background: rgba(13, 69, 43, 0.04);
        }

        .header-left .page-title h1 {
            font-family: var(--font-heading);
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-secondary);
        }

        .header-left .page-title span {
            font-size: 0.8rem;
            color: var(--color-slate);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .header-right .search-box {
            display: flex;
            align-items: center;
            background: var(--color-cream);
            border-radius: 50px;
            padding: 0.2rem 1rem;
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .header-right .search-box:focus-within {
            border-color: var(--color-primary);
            background: var(--color-white);
            box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.04);
        }

        .header-right .search-box input {
            border: none;
            background: transparent;
            padding: 0.4rem 0.5rem;
            font-family: var(--font-body);
            font-size: 0.85rem;
            outline: none;
            color: var(--color-secondary);
            width: 160px;
        }

        .header-right .search-box input::placeholder {
            color: var(--color-slate);
        }

        .header-right .search-box .search-icon {
            color: var(--color-slate);
            font-size: 0.85rem;
        }

        .header-right .notification-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: var(--color-cream);
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            color: var(--color-slate);
        }

        .header-right .notification-btn:hover {
            background: rgba(13, 69, 43, 0.06);
            transform: scale(1.05);
        }

        .header-right .notification-btn .dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            background: var(--color-danger);
            border-radius: 50%;
            border: 2px solid var(--color-white);
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%,
            100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.3);
            }
        }

        .header-right .user-profile {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            cursor: pointer;
            padding: 0.2rem 0.8rem 0.2rem 0.3rem;
            border-radius: 50px;
            transition: var(--transition);
        }

        .header-right .user-profile:hover {
            background: rgba(13, 69, 43, 0.04);
        }

        .header-right .user-profile .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            color: var(--color-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .header-right .user-profile .name {
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--color-secondary);
        }

        /* ============================================
        DASHBOARD CONTENT
        ============================================ */
        .dashboard-content {
            padding: 2rem;
            flex: 1;
        }

        /* ============================================
        TOAST NOTIFICATIONS
        ============================================ */
        .toast-container {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            max-width: 380px;
            width: 100%;
        }

        .toast {
            background: var(--color-white);
            border-radius: 12px;
            padding: 1rem 1.2rem;
            box-shadow: var(--shadow-strong);
            border-left: 4px solid var(--color-primary);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            animation: slideIn 0.4s ease forwards;
            transform: translateX(120%);
        }

        .toast.success {
            border-left-color: var(--color-success);
        }
        .toast.error {
            border-left-color: var(--color-danger);
        }
        .toast.warning {
            border-left-color: var(--color-warning);
        }
        .toast.info {
            border-left-color: var(--color-info);
        }

        .toast .toast-icon {
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .toast.success .toast-icon {
            color: var(--color-success);
        }
        .toast.error .toast-icon {
            color: var(--color-danger);
        }
        .toast.warning .toast-icon {
            color: var(--color-warning);
        }
        .toast.info .toast-icon {
            color: var(--color-info);
        }

        .toast .toast-content {
            flex: 1;
        }
        .toast .toast-content .toast-title {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--color-secondary);
        }
        .toast .toast-content .toast-message {
            font-size: 0.8rem;
            color: var(--color-slate);
        }
        .toast .toast-close {
            background: none;
            border: none;
            color: var(--color-slate);
            cursor: pointer;
            font-size: 0.9rem;
            padding: 0.2rem;
            transition: var(--transition);
        }
        .toast .toast-close:hover {
            color: var(--color-secondary);
        }

        @keyframes slideIn {
            from {
                transform: translateX(120%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .toast.hiding {
            animation: slideOut 0.3s ease forwards;
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(120%);
                opacity: 0;
            }
        }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                padding: 1.5rem 1.2rem;
                width: 300px;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-close {
                display: flex;
            }

            .main-content {
                margin-left: 0;
            }

            .header-left .menu-toggle {
                display: flex;
            }

            .header-right .search-box input {
                width: 120px;
            }

            .header-right .user-profile .name {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 0 1rem;
            }

            .header-right .search-box input {
                width: 100px;
            }

            .dashboard-content {
                padding: 1rem;
            }

            .header-left .page-title span {
                display: none;
            }

            .toast-container {
                top: 1rem;
                right: 1rem;
                max-width: calc(100% - 2rem);
            }
        }

        @media (max-width: 480px) {
            .header-right .search-box {
                display: none;
            }

            .header-left .page-title h1 {
                font-size: 1rem;
            }

            .sidebar {
                width: 100%;
                max-width: 320px;
                padding: 1rem;
            }

            .preloader-logo {
                font-size: 2rem;
            }

            .preloader-cube {
                width: 40px;
                height: 40px;
            }

            .preloader-cube .cube-face {
                width: 20px;
                height: 20px;
            }
        }
    </style>

    <!-- ============================================
    EXTRA STYLES PER PAGE
    ============================================ -->
    @stack('styles')
</head>
<body>

    <!-- ==========================================
    ENHANCED PRELOADER
    ========================================== -->
    <div class="preloader" id="preloader">
        <div class="preloader-container">
            <!-- Logo -->
            <div class="preloader-logo">
                <span class="logo-icon"><i class="fa-solid fa-cube"></i></span>
                BUILD<span>WISE</span>
                <span class="logo-dot"></span>
            </div>

            <!-- Animated Cube -->
            <div class="preloader-cube">
                <div class="cube-face"></div>
                <div class="cube-face"></div>
                <div class="cube-face"></div>
                <div class="cube-face"></div>
            </div>

            <!-- Progress Bar -->
            <div class="preloader-bar-wrapper">
                <div class="preloader-bar">
                    <div class="preloader-bar-inner"></div>
                </div>
                <div class="preloader-text">
                    Loading<span class="dots"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
    WATERMARK
    ========================================== -->
    <div class="watermark">
        BUILD<span>WISE</span> AFRICA
    </div>

    <!-- ==========================================
    SIDEBAR OVERLAY (Mobile)
    ========================================== -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ==========================================
    SIDEBAR
    ========================================== -->
    <aside class="sidebar" id="sidebar">
        <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo">
                <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
                <span>Build<span class="highlight">Wise</span></span>
            </div>
        </div>

        <!-- User -->
        <div class="sidebar-user" onclick="window.location.href='{{ route('profile') }}'">
            <div class="avatar">{{ Auth::user() ? Auth::user()->initials : 'U' }}</div>
            <div class="user-info">
                <div class="name">{{ Auth::user() ? Auth::user()->full_name : 'Guest' }}</div>
                <div class="role">{{ Auth::user() ? Auth::user()->role_label : 'Visitor' }}</div>
            </div>
            <div class="online-status"></div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <span class="nav-label">Main</span>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-gauge-high"></i></span>
                Dashboard
            </a>
            <a href="{{ route('community') }}" class="{{ request()->routeIs('community*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-comments"></i></span>
                Community
                @if($unreadCount ?? 0 > 0)
                    <span class="badge danger">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('materials') }}" class="{{ request()->routeIs('materials*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-chart-line"></i></span>
                Materials
            </a>
            <a href="/notifications" class="{{ request()->routeIs('professionals*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-user-tie"></i></span>
                Notifications
            </a>

            <span class="nav-label" style="margin-top: 0.5rem;">Projects</span>
            <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-folder-open"></i></span>
                My Projects
                @if($projectCount ?? 0 > 0)
                    <span class="badge">{{ $projectCount }}</span>
                @endif
            </a>
            <a href="{{ route('projects.create') }}" class="{{ request()->routeIs('projects.create*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-plus-circle"></i></span>
                New Project
            </a>

            <span class="nav-label" style="margin-top: 0.5rem;">Account</span>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-user"></i></span>
                Profile
            </a>
            <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings*') ? 'active' : '' }}">
                <span class="icon"><i class="fa-solid fa-gear"></i></span>
                Settings
            </a>
        </nav>

        <!-- Footer - Logout -->
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ==========================================
    MAIN CONTENT
    ========================================== -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="page-title">
                    <h1>@yield('page_title', 'Dashboard')</h1>
                    <span>@yield('page_subtitle', 'Welcome back, ' . (Auth::user() ? Auth::user()->first_name : 'Guest'))</span>
                </div>
            </div>

            <div class="header-right">
                <div class="search-box">
                    <span class="search-icon"><i class="fa-solid fa-search"></i></span>
                    <input type="text" placeholder="Search..." id="globalSearch" />
                </div>
                <button class="notification-btn" id="notificationBtn" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    @if($unreadNotifications ?? 0 > 0)
                        <span class="dot"></span>
                    @endif
                </button>
                <div class="user-profile" onclick="window.location.href='{{ route('profile') }}'">
                    <div class="avatar">{{ Auth::user() ? Auth::user()->initials : 'U' }}</div>
                    <span class="name">{{ Auth::user() ? Auth::user()->first_name : 'Guest' }}</span>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="dashboard-content">
            @if(session('success'))
                <div class="alert alert-success" style="background: #e8f5ed; border: 1px solid #16a34a; border-radius: 12px; padding: 1rem 1.2rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.8rem; color: #0d6b30;">
                    <i class="fa-regular fa-circle-check" style="font-size: 1.2rem; color: #16a34a;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error" style="background: #fef5f5; border: 1px solid #dc2626; border-radius: 12px; padding: 1rem 1.2rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.8rem; color: #991b1b;">
                    <i class="fa-regular fa-circle-xmark" style="font-size: 1.2rem; color: #dc2626;"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- ==========================================
    TOAST CONTAINER
    ========================================== -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- ==========================================
    JAVASCRIPT
    ========================================== -->
    <script>
        // ==========================================
        // PRELOADER
        // ==========================================
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('preloader').classList.add('hidden');
            }, 1500);
        });

        // ==========================================
        // SIDEBAR TOGGLE
        // ==========================================
        const menuToggle = document.getElementById('menuToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('open');
            sidebarOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', openSidebar);
        }

        if (sidebarClose) {
            sidebarClose.addEventListener('click', closeSidebar);
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 992 && sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });

        // ==========================================
        // SEARCH
        // ==========================================
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            const placeholders = [
                'Search materials...',
                'Find professionals...',
                'Search projects...',
                'Search discussions...'
            ];
            let idx = 0;
            setInterval(function() {
                idx = (idx + 1) % placeholders.length;
                searchInput.setAttribute('placeholder', placeholders[idx]);
            }, 4000);

            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && this.value.trim().length > 0) {
                    window.location.href = '{{ route('search') }}?q=' + encodeURIComponent(this.value.trim());
                }
            });
        }

        // ==========================================
        // NOTIFICATIONS
        // ==========================================
        const notificationBtn = document.getElementById('notificationBtn');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', function() {
                window.location.href = '{{ route('notifications') }}';
            });
        }

        // ==========================================
        // TOAST SYSTEM
        // ==========================================
        function showToast(message, type = 'success', title = '') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const icons = {
                success: 'fa-regular fa-circle-check',
                error: 'fa-regular fa-circle-xmark',
                warning: 'fa-regular fa-triangle-exclamation',
                info: 'fa-regular fa-circle-info'
            };

            const titles = {
                success: 'Success',
                error: 'Error',
                warning: 'Warning',
                info: 'Info'
            };

            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <span class="toast-icon"><i class="${icons[type] || icons.info}"></i></span>
                <div class="toast-content">
                    <div class="toast-title">${title || titles[type] || 'Notification'}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close" onclick="this.closest('.toast').remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;

            container.appendChild(toast);

            // Auto remove after 5 seconds
            setTimeout(() => {
                toast.classList.add('hiding');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        }

        // ==========================================
        // SIDEBAR NAVIGATION ACTIVE STATE
        // ==========================================
        document.querySelectorAll('.sidebar-nav a').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 992) {
                    closeSidebar();
                }
            });
        });

        // ==========================================
        // KEYBOARD SHORTCUTS
        // ==========================================
        document.addEventListener('keydown', function(e) {
            // Ctrl+K or Cmd+K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.getElementById('globalSearch');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
            }
        });

        // ==========================================
        // INIT
        // ==========================================
        console.log('🏗️ BuildWise Africa - Dashboard Loaded');
        console.log('👤 User: {{ Auth::user() ? Auth::user()->full_name : 'Guest' }}');
        console.log('📱 Role: {{ Auth::user() ? Auth::user()->role_label : 'Visitor' }}');
        console.log('⌨️ Tip: Press Ctrl+K to search');
    </script>

    <!-- ============================================
    EXTRA SCRIPTS PER PAGE
    ============================================ -->
    @stack('scripts')
</body>
</html>