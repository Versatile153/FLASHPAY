@extends('layouts.app')

@section('title', 'Help Center - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    HELP CENTER PAGE STYLES - FULL CENTERED
    ============================================ */

    :root {
        --help-primary: #0D452B;
        --help-primary-dark: #072e1d;
        --help-accent: #C7B68B;
        --help-accent-dark: #a8946a;
        --help-white: #FDFDFD;
        --help-cream: #F8F6F0;
        --help-slate: #6B7A8A;
        --help-charcoal: #1E1E2A;
        --help-success: #0d8c3c;
        --help-warning: #f5a623;
        --help-danger: #dc2626;
        --help-info: #3b82f6;
        --help-shadow: 0 2px 16px rgba(0,0,0,0.04);
        --help-shadow-hover: 0 12px 48px rgba(0,0,0,0.08);
        --help-radius: 16px;
        --help-radius-sm: 10px;
        --help-transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .help-page {
        padding-top: 0;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HERO SECTION
    ============================================ */
    .help-hero {
        background: linear-gradient(145deg, var(--help-primary) 0%, var(--help-primary-dark) 100%);
        padding: clamp(50px, 8vw, 80px) 20px clamp(40px, 5vw, 60px);
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .help-hero::before {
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

    .help-hero::after {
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

    .help-hero-content {
        position: relative;
        z-index: 1;
        max-width: 850px;
        margin: 0 auto;
    }

    .help-hero-content .help-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 6px 22px;
        border-radius: 50px;
        font-size: clamp(12px, 1.2vw, 14px);
        font-weight: 600;
        color: var(--help-accent);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
        letter-spacing: 0.5px;
    }

    .help-hero-content .help-badge i {
        margin-right: 6px;
    }

    .help-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 5vw, 48px);
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.1;
    }

    .help-hero-content h1 .highlight {
        color: var(--help-accent);
    }

    .help-hero-content p {
        font-size: clamp(16px, 1.5vw, 20px);
        color: rgba(255, 255, 255, 0.75);
        max-width: 600px;
        margin: 0 auto clamp(24px, 3vw, 36px);
        line-height: 1.7;
    }

    /* ============================================
    SEARCH BAR
    ============================================ */
    .help-search-box {
        max-width: 700px;
        margin: 0 auto 16px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: var(--help-radius);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 4px;
        display: flex;
        align-items: center;
        transition: var(--help-transition);
        backdrop-filter: blur(10px);
    }

    .help-search-box:focus-within {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 4px rgba(199, 182, 139, 0.1);
    }

    .help-search-box input {
        flex: 1;
        padding: clamp(14px, 1.2vw, 18px) clamp(16px, 1.5vw, 22px);
        background: transparent;
        border: none;
        color: #fff;
        font-size: clamp(15px, 1vw, 17px);
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .help-search-box input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .help-search-box .btn-search {
        padding: clamp(12px, 1vw, 16px) clamp(24px, 2.5vw, 36px);
        background: var(--help-accent);
        color: var(--help-primary);
        border: none;
        border-radius: var(--help-radius-sm);
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        cursor: pointer;
        transition: var(--help-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .help-search-box .btn-search:hover {
        background: var(--help-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    .help-search-examples {
        display: flex;
        gap: clamp(8px, 1vw, 14px);
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .help-search-examples .example-tag {
        padding: clamp(4px, 0.5vw, 8px) clamp(12px, 1vw, 18px);
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.06);
        font-size: clamp(11px, 0.8vw, 13px);
        color: rgba(255, 255, 255, 0.6);
        cursor: pointer;
        transition: var(--help-transition);
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .help-search-examples .example-tag:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        transform: translateY(-2px);
    }

    .help-search-examples .example-tag i {
        margin-right: 4px;
    }

    /* ============================================
    SECTION WRAPPER - FULL CENTERED
    ============================================ */
    .help-section-wrapper {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 20px;
        text-align: center;
    }

    .help-section-wrapper .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .help-section-wrapper .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--help-charcoal);
    }

    .help-section-wrapper .section-header p {
        font-size: clamp(14px, 1.2vw, 17px);
        color: var(--help-slate);
        margin-top: 4px;
    }

    /* ============================================
    POPULAR TOPICS - CENTERED
    ============================================ */
    .help-topics {
        max-width: 1280px;
        margin: 0 auto;
        padding: clamp(30px, 5vw, 50px) 20px;
        text-align: center;
    }

    .help-topics .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .help-topics .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--help-charcoal);
    }

    .help-topics .section-header p {
        font-size: clamp(14px, 1.2vw, 17px);
        color: var(--help-slate);
        margin-top: 4px;
    }

    .topics-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: clamp(14px, 1.5vw, 20px);
        text-align: left;
    }

    .topic-card {
        background: #fff;
        border-radius: var(--help-radius);
        padding: clamp(20px, 2vw, 28px) clamp(16px, 1.5vw, 24px);
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--help-transition);
        cursor: pointer;
        text-align: center;
    }

    .topic-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--help-shadow-hover);
        border-color: var(--help-accent);
    }

    .topic-card .topic-icon {
        font-size: clamp(32px, 3vw, 44px);
        display: block;
        margin-bottom: 10px;
    }

    .topic-card .topic-title {
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        color: var(--help-charcoal);
    }

    .topic-card .topic-count {
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--help-slate);
        margin-top: 4px;
        display: block;
    }

    .topic-card .topic-desc {
        font-size: clamp(12px, 0.8vw, 13px);
        color: var(--help-slate);
        margin-top: 4px;
        line-height: 1.5;
    }

    /* ============================================
    GETTING STARTED GUIDES - CENTERED
    ============================================ */
    .guides-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .guides-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
        gap: clamp(16px, 2vw, 24px);
        text-align: left;
        max-width: 1100px;
        margin: 0 auto;
    }

    .guide-card {
        background: #fff;
        border-radius: var(--help-radius);
        padding: clamp(20px, 2.5vw, 28px);
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--help-transition);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        text-align: left;
    }

    .guide-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--help-primary), var(--help-accent));
        opacity: 0;
        transition: var(--help-transition);
    }

    .guide-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--help-shadow-hover);
        border-color: var(--help-accent);
    }

    .guide-card:hover::before {
        opacity: 1;
    }

    .guide-card .guide-number {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(32px, 3vw, 40px);
        font-weight: 900;
        color: var(--help-primary);
        opacity: 0.08;
        position: absolute;
        top: 8px;
        right: 16px;
    }

    .guide-card .guide-icon {
        font-size: clamp(28px, 2.5vw, 36px);
        display: block;
        margin-bottom: 8px;
    }

    .guide-card .guide-title {
        font-weight: 700;
        font-size: clamp(15px, 1.1vw, 17px);
        color: var(--help-charcoal);
    }

    .guide-card .guide-desc {
        font-size: clamp(13px, 0.8vw, 14px);
        color: var(--help-slate);
        margin-top: 4px;
        line-height: 1.6;
    }

    .guide-card .guide-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 10px;
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--help-slate);
    }

    .guide-card .guide-meta .time {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .guide-card .guide-meta .badge {
        padding: 2px 12px;
        border-radius: 50px;
        font-weight: 600;
        font-size: clamp(10px, 0.6vw, 11px);
    }

    .guide-card .guide-meta .badge.new {
        background: #e8f5ed;
        color: var(--help-success);
    }

    .guide-card .guide-meta .badge.popular {
        background: #fef5e8;
        color: var(--help-warning);
    }

    /* ============================================
    VIDEO TUTORIALS - CENTERED
    ============================================ */
    .videos-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .videos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
        gap: clamp(16px, 2vw, 24px);
        text-align: left;
        max-width: 1100px;
        margin: 0 auto;
    }

    .video-card {
        background: #fff;
        border-radius: var(--help-radius);
        overflow: hidden;
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--help-transition);
        cursor: pointer;
    }

    .video-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--help-shadow-hover);
        border-color: var(--help-accent);
    }

    .video-card .video-thumbnail {
        background: linear-gradient(135deg, var(--help-primary), var(--help-primary-dark));
        padding: clamp(40px, 5vw, 60px) 20px;
        text-align: center;
        position: relative;
        min-height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .video-card .video-thumbnail .play-icon {
        width: clamp(56px, 6vw, 72px);
        height: clamp(56px, 6vw, 72px);
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(24px, 2vw, 30px);
        color: #fff;
        transition: var(--help-transition);
        backdrop-filter: blur(4px);
    }

    .video-card:hover .video-thumbnail .play-icon {
        background: var(--help-accent);
        transform: scale(1.1);
    }

    .video-card .video-thumbnail .video-duration {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(0, 0, 0, 0.6);
        padding: 2px 10px;
        border-radius: 4px;
        font-size: clamp(11px, 0.7vw, 12px);
        color: #fff;
        font-weight: 600;
    }

    .video-card .video-info {
        padding: clamp(16px, 1.5vw, 20px);
    }

    .video-card .video-info .video-title {
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        color: var(--help-charcoal);
    }

    .video-card .video-info .video-desc {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--help-slate);
        margin-top: 4px;
        line-height: 1.6;
    }

    /* ============================================
    FAQ SECTION - CENTERED
    ============================================ */
    .faq-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .faq-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(16px, 1.5vw, 20px);
        text-align: left;
        max-width: 1100px;
        margin: 0 auto;
    }

    .faq-category {
        background: #fff;
        border-radius: var(--help-radius);
        padding: clamp(20px, 2vw, 28px);
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
    }

    .faq-category .faq-category-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        color: var(--help-charcoal);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .faq-category .faq-category-title i {
        color: var(--help-primary);
    }

    .faq-item {
        padding: clamp(10px, 1vw, 14px) 0;
        border-bottom: 1px solid #f0f0f5;
        cursor: pointer;
        transition: var(--help-transition);
    }

    .faq-item:last-child {
        border-bottom: none;
    }

    .faq-item:hover .faq-question {
        color: var(--help-primary);
    }

    .faq-item .faq-question {
        font-weight: 600;
        font-size: clamp(13px, 0.8vw, 15px);
        color: var(--help-charcoal);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        transition: var(--help-transition);
    }

    .faq-item .faq-question .toggle-icon {
        color: var(--help-slate);
        font-size: clamp(12px, 0.7vw, 14px);
        transition: transform 0.3s ease;
        flex-shrink: 0;
    }

    .faq-item.active .faq-question .toggle-icon {
        transform: rotate(180deg);
    }

    .faq-item .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, padding 0.3s ease;
    }

    .faq-item.active .faq-answer {
        max-height: 300px;
        padding-top: 8px;
    }

    .faq-item .faq-answer p {
        font-size: clamp(13px, 0.8vw, 14px);
        color: var(--help-slate);
        line-height: 1.7;
    }

    .faq-item .faq-answer ul {
        list-style: none;
        padding: 0;
        margin: 6px 0;
    }

    .faq-item .faq-answer ul li {
        padding: 3px 0 3px 20px;
        position: relative;
        font-size: clamp(13px, 0.8vw, 14px);
        color: var(--help-slate);
    }

    .faq-item .faq-answer ul li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--help-primary);
        font-weight: bold;
    }

    /* ============================================
    TROUBLESHOOTING - CENTERED
    ============================================ */
    .troubleshoot-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .troubleshoot-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(16px, 2vw, 24px);
        text-align: left;
        max-width: 1100px;
        margin: 0 auto;
    }

    .troubleshoot-card {
        background: #fff;
        border-radius: var(--help-radius);
        padding: clamp(20px, 2vw, 28px);
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--help-transition);
    }

    .troubleshoot-card:hover {
        border-color: var(--help-accent);
        box-shadow: var(--help-shadow-hover);
    }

    .troubleshoot-card .trouble-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        color: var(--help-charcoal);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .troubleshoot-card .trouble-title i {
        color: var(--help-warning);
    }

    .troubleshoot-card .trouble-list {
        list-style: none;
        padding: 0;
    }

    .troubleshoot-card .trouble-list li {
        padding: clamp(6px, 0.6vw, 10px) 0;
        border-bottom: 1px solid #f0f0f5;
        font-size: clamp(13px, 0.8vw, 14px);
        color: var(--help-charcoal);
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: var(--help-transition);
    }

    .troubleshoot-card .trouble-list li:last-child {
        border-bottom: none;
    }

    .troubleshoot-card .trouble-list li:hover {
        color: var(--help-primary);
    }

    .troubleshoot-card .trouble-list li i {
        color: var(--help-slate);
        font-size: clamp(12px, 0.7vw, 14px);
        width: 20px;
    }

    /* ============================================
    CONTACT SUPPORT - CENTERED (2 cols on mobile)
    ============================================ */
    .contact-support-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .contact-support-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: clamp(14px, 1.5vw, 20px);
        text-align: center;
        max-width: 1100px;
        margin: 0 auto;
    }

    .contact-card {
        background: #fff;
        border-radius: var(--help-radius);
        padding: clamp(20px, 2vw, 28px);
        text-align: center;
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--help-transition);
        cursor: pointer;
    }

    .contact-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--help-shadow-hover);
        border-color: var(--help-accent);
    }

    .contact-card .contact-icon {
        font-size: clamp(32px, 3vw, 42px);
        display: block;
        margin-bottom: 8px;
    }

    .contact-card .contact-name {
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        color: var(--help-charcoal);
    }

    .contact-card .contact-desc {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--help-slate);
        margin-top: 2px;
    }

    .contact-card .contact-action {
        margin-top: 10px;
        padding: clamp(6px, 0.6vw, 10px) clamp(16px, 1.2vw, 24px);
        border-radius: var(--help-radius-sm);
        border: 2px solid var(--help-primary);
        background: transparent;
        color: var(--help-primary);
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        cursor: pointer;
        transition: var(--help-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .contact-card .contact-action:hover {
        background: var(--help-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    .contact-hours {
        text-align: center;
        margin-top: 24px;
        padding: clamp(16px, 2vw, 24px);
        background: var(--help-cream);
        border-radius: var(--help-radius);
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .contact-hours h4 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        color: var(--help-charcoal);
        margin-bottom: 4px;
    }

    .contact-hours p {
        font-size: clamp(14px, 1vw, 16px);
        color: var(--help-slate);
    }

    .contact-hours .hours-grid {
        display: flex;
        justify-content: center;
        gap: clamp(30px, 5vw, 60px);
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .contact-hours .hours-grid .day {
        text-align: center;
    }

    .contact-hours .hours-grid .day .day-name {
        font-weight: 600;
        color: var(--help-charcoal);
        font-size: clamp(13px, 0.8vw, 14px);
    }

    .contact-hours .hours-grid .day .day-time {
        color: var(--help-slate);
        font-size: clamp(12px, 0.7vw, 13px);
    }

    .contact-hours .hours-grid .day .day-time.closed {
        color: var(--help-danger);
        font-weight: 600;
    }

    /* ============================================
    SUPPORT TICKETS - CENTERED
    ============================================ */
    .tickets-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .tickets-wrapper {
        background: #fff;
        border-radius: var(--help-radius);
        padding: clamp(24px, 3vw, 36px);
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        max-width: 800px;
        margin: 0 auto;
        text-align: left;
    }

    .tickets-wrapper .ticket-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .tickets-wrapper .ticket-header h3 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(20px, 2vw, 26px);
        font-weight: 800;
        color: var(--help-charcoal);
    }

    .tickets-wrapper .ticket-header p {
        font-size: clamp(14px, 1vw, 16px);
        color: var(--help-slate);
    }

    .ticket-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .ticket-form .full-width {
        grid-column: 1 / -1;
    }

    .ticket-form .form-group label {
        display: block;
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--help-charcoal);
        margin-bottom: 4px;
    }

    .ticket-form .form-group label .required {
        color: var(--help-danger);
    }

    .ticket-form .form-group input,
    .ticket-form .form-group select,
    .ticket-form .form-group textarea {
        width: 100%;
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1vw, 16px);
        border: 2px solid #f0f0f5;
        border-radius: var(--help-radius-sm);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(13px, 0.8vw, 15px);
        outline: none;
        transition: var(--help-transition);
        background: #fafbfc;
        color: var(--help-charcoal);
    }

    .ticket-form .form-group input:focus,
    .ticket-form .form-group select:focus,
    .ticket-form .form-group textarea:focus {
        border-color: var(--help-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .ticket-form .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .ticket-form .btn-submit {
        grid-column: 1 / -1;
        padding: clamp(12px, 1.2vw, 16px);
        background: var(--help-primary);
        color: #fff;
        border: none;
        border-radius: var(--help-radius-sm);
        font-weight: 700;
        font-size: clamp(15px, 1.1vw, 17px);
        cursor: pointer;
        transition: var(--help-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .ticket-form .btn-submit:hover {
        background: var(--help-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
    }

    /* ============================================
    KNOWLEDGE BASE - CENTERED
    ============================================ */
    .knowledge-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .knowledge-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr));
        gap: clamp(12px, 1.2vw, 16px);
        text-align: center;
        max-width: 1100px;
        margin: 0 auto;
    }

    .knowledge-item {
        background: #fff;
        border-radius: var(--help-radius-sm);
        padding: clamp(14px, 1.5vw, 20px);
        text-align: center;
        box-shadow: var(--help-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--help-transition);
        cursor: pointer;
    }

    .knowledge-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--help-shadow-hover);
        border-color: var(--help-accent);
    }

    .knowledge-item .knowledge-icon {
        font-size: clamp(28px, 2.5vw, 36px);
        display: block;
        margin-bottom: 6px;
    }

    .knowledge-item .knowledge-name {
        font-weight: 600;
        font-size: clamp(13px, 0.8vw, 14px);
        color: var(--help-charcoal);
    }

    .knowledge-item .knowledge-count {
        font-size: clamp(11px, 0.6vw, 12px);
        color: var(--help-slate);
        display: block;
        margin-top: 2px;
    }

    /* ============================================
    CTA SECTION - CENTERED
    ============================================ */
    .help-cta-section {
        max-width: 1280px;
        margin: clamp(30px, 5vw, 50px) auto;
        padding: 0 20px;
    }

    .help-cta-box {
        background: linear-gradient(145deg, var(--help-primary) 0%, var(--help-primary-dark) 100%);
        border-radius: var(--help-radius);
        padding: clamp(40px, 5vw, 60px);
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
        max-width: 1100px;
        margin: 0 auto;
    }

    .help-cta-box::before {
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

    .help-cta-box .content {
        position: relative;
        z-index: 1;
    }

    .help-cta-box h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 36px);
        font-weight: 800;
        margin-bottom: 8px;
    }

    .help-cta-box h2 i {
        color: var(--help-accent);
    }

    .help-cta-box p {
        font-size: clamp(14px, 1.2vw, 18px);
        color: rgba(255, 255, 255, 0.7);
        max-width: 600px;
        margin: 0 auto 24px;
    }

    .help-cta-box .cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .help-cta-box .cta-buttons .btn {
        padding: clamp(12px, 1.2vw, 16px) clamp(28px, 3vw, 40px);
        border-radius: var(--help-radius-sm);
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        cursor: pointer;
        transition: var(--help-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .help-cta-box .cta-buttons .btn-white {
        background: #fff;
        color: var(--help-primary);
    }

    .help-cta-box .cta-buttons .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(255, 255, 255, 0.2);
    }

    .help-cta-box .cta-buttons .btn-outline-white {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .help-cta-box .cta-buttons .btn-outline-white:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-3px);
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .faq-grid {
            grid-template-columns: 1fr;
        }
        .troubleshoot-grid {
            grid-template-columns: 1fr;
        }
        .contact-support-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .topics-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .help-hero {
            padding: 36px 16px 28px;
        }
        .help-hero-content h1 {
            font-size: clamp(24px, 5vw, 30px);
        }

        .help-search-box {
            flex-direction: column;
            background: rgba(255,255,255,0.04);
            padding: 8px;
        }
        .help-search-box input {
            padding: 12px 16px;
            width: 100%;
        }
        .help-search-box .btn-search {
            width: 100%;
            justify-content: center;
            padding: 12px;
        }

        .help-search-examples .example-tag {
            font-size: 10px;
            padding: 3px 10px;
        }

        .ticket-form {
            grid-template-columns: 1fr;
        }
        .ticket-form .full-width {
            grid-column: 1;
        }
        .ticket-form .btn-submit {
            grid-column: 1;
        }

        .contact-hours .hours-grid {
            gap: 16px;
        }

        .guides-grid {
            grid-template-columns: 1fr 1fr;
        }
        .videos-grid {
            grid-template-columns: 1fr 1fr;
        }

        .help-cta-box .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        .help-cta-box .cta-buttons .btn {
            width: 100%;
            max-width: 300px;
            justify-content: center;
        }

        .topics-grid {
            grid-template-columns: 1fr 1fr;
        }
        .knowledge-grid {
            grid-template-columns: 1fr 1fr;
        }
        .contact-support-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .topics-grid {
            grid-template-columns: 1fr 1fr;
        }
        .guides-grid {
            grid-template-columns: 1fr;
        }
        .videos-grid {
            grid-template-columns: 1fr;
        }
        .knowledge-grid {
            grid-template-columns: 1fr 1fr;
        }
        .contact-support-grid {
            grid-template-columns: 1fr 1fr;
        }

        .faq-category {
            padding: 14px;
        }
        .faq-item .faq-question {
            font-size: 13px;
        }
        .faq-item .faq-answer p {
            font-size: 12px;
        }

        .tickets-wrapper {
            padding: 16px;
        }
        .ticket-form .form-group input,
        .ticket-form .form-group select,
        .ticket-form .form-group textarea {
            font-size: 13px;
            padding: 8px 12px;
        }

        .contact-hours .hours-grid {
            flex-direction: column;
            gap: 6px;
        }

        .video-card .video-thumbnail {
            min-height: 100px;
            padding: 20px;
        }
        .video-card .video-thumbnail .play-icon {
            width: 44px;
            height: 44px;
            font-size: 18px;
        }
    }

    @media (max-width: 360px) {
        .knowledge-grid {
            grid-template-columns: 1fr;
        }
        .topics-grid {
            grid-template-columns: 1fr 1fr;
        }
        .contact-support-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- ==========================================
HELP CENTER PAGE - ALL SECTIONS CENTERED
========================================== -->
<div class="help-page">

    <!-- ===== HERO SECTION ===== -->
    <div class="help-hero">
        <div class="help-hero-content">
            <div class="help-badge">
                <i class="fa-regular fa-circle-question"></i> Help Center
            </div>
            <h1>How Can We <span class="highlight">Help You</span> Today?</h1>
            <p>Find answers, guides, tutorials, and support for everything BuildWise.</p>

            <!-- Search Bar -->
            <div class="help-search-box">
                <input type="text" id="helpSearch" placeholder="Search for anything..." />
                <button class="btn-search" onclick="performHelpSearch()">
                    <i class="fa-solid fa-search"></i> Search
                </button>
            </div>

            <div class="help-search-examples">
                <span class="example-tag" onclick="setHelpSearch('How do I request quotations?')">
                    <i class="fa-solid fa-file-invoice"></i> Request quotations
                </span>
                <span class="example-tag" onclick="setHelpSearch('How does BuildWise AI work?')">
                    <i class="fa-solid fa-robot"></i> BuildWise AI
                </span>
                <span class="example-tag" onclick="setHelpSearch('How do I subscribe?')">
                    <i class="fa-solid fa-crown"></i> Subscribe
                </span>
                <span class="example-tag" onclick="setHelpSearch('How do I become a verified supplier?')">
                    <i class="fa-solid fa-check-circle"></i> Verify supplier
                </span>
            </div>
        </div>
    </div>

    <!-- ===== POPULAR TOPICS ===== -->
    <div class="help-topics">
        <div class="section-header">
            <h2>📚 Popular Help Topics</h2>
            <p>Quick answers to the most common questions</p>
        </div>
        <div class="topics-grid">
            <div class="topic-card" onclick="scrollToSection('faqSection')">
                <span class="topic-icon">🚀</span>
                <div class="topic-title">Getting Started</div>
                <div class="topic-desc">Creating an account, completing your profile, choosing your plan</div>
                <span class="topic-count">12 articles</span>
            </div>
            <div class="topic-card" onclick="scrollToSection('faqSection')">
                <span class="topic-icon">🏪</span>
                <div class="topic-title">Suppliers</div>
                <div class="topic-desc">How to list products, receive leads, become verified</div>
                <span class="topic-count">15 articles</span>
            </div>
            <div class="topic-card" onclick="scrollToSection('faqSection')">
                <span class="topic-icon">🏠</span>
                <div class="topic-title">Homeowners</div>
                <div class="topic-desc">Managing projects, requesting quotations, finding professionals</div>
                <span class="topic-count">18 articles</span>
            </div>
            <div class="topic-card" onclick="scrollToSection('faqSection')">
                <span class="topic-icon">👷</span>
                <div class="topic-title">Professionals</div>
                <div class="topic-desc">Creating your profile, getting consultation requests, verification</div>
                <span class="topic-count">10 articles</span>
            </div>
            <div class="topic-card" onclick="scrollToSection('faqSection')">
                <span class="topic-icon">🤖</span>
                <div class="topic-title">BuildWise AI</div>
                <div class="topic-desc">Cost estimation, supplier recommendations, price intelligence</div>
                <span class="topic-count">8 articles</span>
            </div>
            <div class="topic-card" onclick="scrollToSection('faqSection')">
                <span class="topic-icon">💳</span>
                <div class="topic-title">Payments & Billing</div>
                <div class="topic-desc">Subscription payments, invoices, refund requests</div>
                <span class="topic-count">7 articles</span>
            </div>
        </div>
    </div>

    <!-- ===== GETTING STARTED GUIDES (FULLY CENTERED) ===== -->
    <div class="help-section-wrapper guides-section">
        <div class="section-header">
            <h2>📖 Getting Started Guides</h2>
            <p>Step-by-step guides to help you get the most out of BuildWise</p>
        </div>
        <div class="guides-grid">
            <div class="guide-card" onclick="showGuide('Creating your BuildWise account')">
                <span class="guide-number">01</span>
                <span class="guide-icon">📝</span>
                <div class="guide-title">Creating Your BuildWise Account</div>
                <div class="guide-desc">Learn how to sign up and set up your profile in minutes.</div>
                <div class="guide-meta">
                    <span class="time"><i class="fa-regular fa-clock"></i> 2 min read</span>
                    <span class="badge new">New</span>
                </div>
            </div>
            <div class="guide-card" onclick="showGuide('Completing your onboarding')">
                <span class="guide-number">02</span>
                <span class="guide-icon">✅</span>
                <div class="guide-title">Completing Your Onboarding</div>
                <div class="guide-desc">Complete your profile and unlock all features.</div>
                <div class="guide-meta">
                    <span class="time"><i class="fa-regular fa-clock"></i> 5 min read</span>
                    <span class="badge popular">Popular</span>
                </div>
            </div>
            <div class="guide-card" onclick="showGuide('Exploring the Marketplace')">
                <span class="guide-number">03</span>
                <span class="guide-icon">🛒</span>
                <div class="guide-title">Exploring the Marketplace</div>
                <div class="guide-desc">Discover products, suppliers, and services.</div>
                <div class="guide-meta">
                    <span class="time"><i class="fa-regular fa-clock"></i> 3 min read</span>
                </div>
            </div>
            <div class="guide-card" onclick="showGuide('Using the AI Assistant')">
                <span class="guide-number">04</span>
                <span class="guide-icon">🤖</span>
                <div class="guide-title">Using the AI Assistant</div>
                <div class="guide-desc">Get intelligent answers for all your construction questions.</div>
                <div class="guide-meta">
                    <span class="time"><i class="fa-regular fa-clock"></i> 4 min read</span>
                    <span class="badge new">New</span>
                </div>
            </div>
            <div class="guide-card" onclick="showGuide('Creating your first project')">
                <span class="guide-number">05</span>
                <span class="guide-icon">🏗️</span>
                <div class="guide-title">Creating Your First Project</div>
                <div class="guide-desc">Start managing your construction project on BuildWise.</div>
                <div class="guide-meta">
                    <span class="time"><i class="fa-regular fa-clock"></i> 6 min read</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== VIDEO TUTORIALS ===== -->
    <div class="help-section-wrapper videos-section">
        <div class="section-header">
            <h2>🎥 Video Tutorials</h2>
            <p>Watch and learn with our step-by-step video guides</p>
        </div>
        <div class="videos-grid">
            <div class="video-card" onclick="playVideo('Introduction to BuildWise')">
                <div class="video-thumbnail">
                    <div class="play-icon"><i class="fa-solid fa-play"></i></div>
                    <span class="video-duration">2:45</span>
                </div>
                <div class="video-info">
                    <div class="video-title">Introduction to BuildWise</div>
                    <div class="video-desc">Learn how BuildWise works in under 3 minutes.</div>
                </div>
            </div>
            <div class="video-card" onclick="playVideo('How to Request Quotations')">
                <div class="video-thumbnail">
                    <div class="play-icon"><i class="fa-solid fa-play"></i></div>
                    <span class="video-duration">3:20</span>
                </div>
                <div class="video-info">
                    <div class="video-title">How to Request Quotations</div>
                    <div class="video-desc">Receive competitive quotations from verified suppliers.</div>
                </div>
            </div>
            <div class="video-card" onclick="playVideo('How to Use BuildWise AI')">
                <div class="video-thumbnail">
                    <div class="play-icon"><i class="fa-solid fa-play"></i></div>
                    <span class="video-duration">4:10</span>
                </div>
                <div class="video-info">
                    <div class="video-title">How to Use BuildWise AI</div>
                    <div class="video-desc">Generate cost estimates and procurement recommendations.</div>
                </div>
            </div>
            <div class="video-card" onclick="playVideo('How to Manage Construction Projects')">
                <div class="video-thumbnail">
                    <div class="play-icon"><i class="fa-solid fa-play"></i></div>
                    <span class="video-duration">5:30</span>
                </div>
                <div class="video-info">
                    <div class="video-title">How to Manage Construction Projects</div>
                    <div class="video-desc">Track budgets, deliveries, and project progress.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FAQ SECTION ===== -->
    <div class="help-section-wrapper faq-section" id="faqSection">
        <div class="section-header">
            <h2>❓ Frequently Asked Questions</h2>
            <p>Find answers to the most common questions</p>
        </div>
        <div class="faq-grid">
            <!-- General Questions -->
            <div class="faq-category">
                <div class="faq-category-title">
                    <i class="fa-regular fa-circle-question"></i> General Questions
                </div>
                <div class="faq-item active">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        What is BuildWise Africa?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>BuildWise is Africa's AI-powered construction procurement and project management platform. We connect homeowners, suppliers, contractors, and professionals to build better, faster, and smarter.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Is BuildWise free?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. BuildWise offers a free plan with access to selected features. Upgrade to premium plans for advanced features like unlimited products, AI assistant, and analytics.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Is BuildWise available across Africa?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>We are starting in Nigeria and expanding across Africa. Our goal is to become the continent's leading construction platform.</p>
                    </div>
                </div>
            </div>

            <!-- Supplier FAQs -->
            <div class="faq-category">
                <div class="faq-category-title">
                    <i class="fa-solid fa-warehouse"></i> Supplier FAQs
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        How do I become a verified supplier?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p><strong>Required documents:</strong></p>
                        <ul>
                            <li>Business registration details</li>
                            <li>Phone verification</li>
                            <li>Product information</li>
                        </ul>
                        <p>Submit your application through your supplier dashboard, and our team will review it within 48 hours.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        How do I receive customer leads?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Customers can discover your business profile, request quotations, and contact you directly through the platform. You'll receive notifications when new leads come in.</p>
                    </div>
                </div>
            </div>

            <!-- Homeowner FAQs -->
            <div class="faq-category">
                <div class="faq-category-title">
                    <i class="fa-solid fa-house"></i> Homeowner FAQs
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Can BuildWise help me save money?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! BuildWise allows you to compare quotations from multiple suppliers, find trusted suppliers, and access market intelligence to make informed decisions.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Can I manage my entire project on BuildWise?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. You can track budgets, suppliers, deliveries, and project milestones all in one place.</p>
                    </div>
                </div>
            </div>

            <!-- BuildWise AI FAQs -->
            <div class="faq-category">
                <div class="faq-category-title">
                    <i class="fa-solid fa-robot"></i> BuildWise AI FAQs
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        What can BuildWise AI do?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>BuildWise AI can:</p>
                        <ul>
                            <li>Estimate project costs</li>
                            <li>Generate BOQs</li>
                            <li>Recommend suppliers</li>
                            <li>Compare quotations</li>
                            <li>Answer construction questions</li>
                        </ul>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Is BuildWise AI accurate?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>BuildWise AI provides estimates based on market data and should be used as a decision-support tool. Users should always validate quotations and professional advice before making procurement decisions.</p>
                    </div>
                </div>
            </div>

            <!-- Subscriptions & Payments -->
            <div class="faq-category">
                <div class="faq-category-title">
                    <i class="fa-solid fa-credit-card"></i> Subscriptions & Payments
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Which payment methods are accepted?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <ul>
                            <li>Debit Cards</li>
                            <li>Bank Transfers</li>
                            <li>Paystack</li>
                            <li>Flutterwave</li>
                            <li>USSD</li>
                        </ul>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Can I cancel my subscription?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. Users may cancel their subscriptions at any time from their account settings.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Do you offer refunds?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Please refer to our Refund Policy for eligibility requirements and timelines.</p>
                    </div>
                </div>
            </div>

            <!-- Procurement Guides -->
            <div class="faq-category">
                <div class="faq-category-title">
                    <i class="fa-solid fa-clipboard-list"></i> Procurement Guides
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        How to buy building materials safely?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Always verify suppliers, compare multiple quotations, check reviews, and ensure clear contracts before making payments.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        How to avoid procurement fraud?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Use verified suppliers, avoid upfront payments without proper verification, and always get everything in writing.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        How to compare supplier quotations?
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Compare not just price, but also delivery time, quality assurance, payment terms, and supplier reviews.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TROUBLESHOOTING ===== -->
    <div class="help-section-wrapper troubleshoot-section">
        <div class="section-header">
            <h2>🔧 Troubleshooting</h2>
            <p>Common issues and how to resolve them</p>
        </div>
        <div class="troubleshoot-grid">
            <div class="troubleshoot-card">
                <div class="trouble-title">
                    <i class="fa-solid fa-user-lock"></i> Account Issues
                </div>
                <ul class="trouble-list">
                    <li onclick="showTroubleshoot('I can\'t log in')"><i class="fa-regular fa-circle-xmark"></i> I can't log in</li>
                    <li onclick="showTroubleshoot('I didn\'t receive my verification email')"><i class="fa-regular fa-envelope"></i> I didn't receive my verification email</li>
                    <li onclick="showTroubleshoot('My payment failed')"><i class="fa-regular fa-credit-card"></i> My payment failed</li>
                    <li onclick="showTroubleshoot('I forgot my password')"><i class="fa-regular fa-key"></i> I forgot my password</li>
                </ul>
            </div>
            <div class="troubleshoot-card">
                <div class="trouble-title">
                    <i class="fa-solid fa-store"></i> Marketplace Issues
                </div>
                <ul class="trouble-list">
                    <li onclick="showTroubleshoot('My product isn\'t showing')"><i class="fa-regular fa-cube"></i> My product isn't showing</li>
                    <li onclick="showTroubleshoot('My quotation wasn\'t submitted')"><i class="fa-regular fa-file-invoice"></i> My quotation wasn't submitted</li>
                    <li onclick="showTroubleshoot('I can\'t find suppliers in my city')"><i class="fa-regular fa-location-dot"></i> I can't find suppliers in my city</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===== CONTACT SUPPORT (2 cols on mobile) ===== -->
    <div class="help-section-wrapper contact-support-section">
        <div class="section-header">
            <h2>📞 Contact Support</h2>
            <p>We're here to help you every step of the way</p>
        </div>
        <div class="contact-support-grid">
            <div class="contact-card" onclick="openLiveChat()">
                <span class="contact-icon">💬</span>
                <div class="contact-name">Live Chat</div>
                <div class="contact-desc">Chat with our support team in real-time</div>
                <button class="contact-action">Start Chat</button>
            </div>
            <div class="contact-card" onclick="openWhatsApp()">
                <span class="contact-icon">📱</span>
                <div class="contact-name">WhatsApp Support</div>
                <div class="contact-desc">Get support via WhatsApp</div>
                <button class="contact-action">Chat Now</button>
            </div>
            <div class="contact-card" onclick="window.location.href='mailto:support@buildwise.africa'">
                <span class="contact-icon">✉️</span>
                <div class="contact-name">Email Support</div>
                <div class="contact-desc">Send us an email and we'll respond within 24 hours</div>
                <button class="contact-action">Email Us</button>
            </div>
            <div class="contact-card" onclick="window.location.href='tel:+2348001234567'">
                <span class="contact-icon">📞</span>
                <div class="contact-name">Phone Support</div>
                <div class="contact-desc">Speak directly with our support team</div>
                <button class="contact-action">Call Now</button>
            </div>
        </div>

        <div class="contact-hours">
            <h4>Business Hours</h4>
            <div class="hours-grid">
                <div class="day">
                    <div class="day-name">Monday - Friday</div>
                    <div class="day-time">9:00 AM - 6:00 PM</div>
                </div>
                <div class="day">
                    <div class="day-name">Saturday</div>
                    <div class="day-time">10:00 AM - 4:00 PM</div>
                </div>
                <div class="day">
                    <div class="day-name">Sunday</div>
                    <div class="day-time closed">Closed</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SUPPORT TICKETS ===== -->
    <div class="help-section-wrapper tickets-section">
        <div class="section-header">
            <h2>🎫 Submit a Support Ticket</h2>
            <p>Get help with specific issues by submitting a ticket</p>
        </div>
        <div class="tickets-wrapper">
            <div class="ticket-header">
                <h3>Create Support Ticket</h3>
                <p>Fill in the details below and our team will get back to you</p>
            </div>
            <form class="ticket-form" onsubmit="submitTicket(event)">
                <div class="form-group">
                    <label>Subject <span class="required">*</span></label>
                    <input type="text" id="ticketSubject" placeholder="Brief description of your issue" required />
                </div>
                <div class="form-group">
                    <label>Category <span class="required">*</span></label>
                    <select id="ticketCategory" required>
                        <option value="">Select a category</option>
                        <option value="payments">Payments & Billing</option>
                        <option value="procurement">Procurement</option>
                        <option value="projects">Projects</option>
                        <option value="ai">AI Assistant</option>
                        <option value="subscription">Subscriptions</option>
                        <option value="marketplace">Marketplace Issues</option>
                    </select>
                </div>
                <div class="form-group full-width">
                    <label>Description <span class="required">*</span></label>
                    <textarea id="ticketDescription" placeholder="Describe your issue in detail..." required></textarea>
                </div>
                <div class="form-group full-width">
                    <label>Priority Level</label>
                    <select id="ticketPriority">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fa-regular fa-paper-plane"></i> Submit Ticket
                </button>
            </form>
        </div>
    </div>

    <!-- ===== KNOWLEDGE BASE ===== -->
    <div class="help-section-wrapper knowledge-section">
        <div class="section-header">
            <h2>📚 Knowledge Base</h2>
            <p>Browse our comprehensive collection of articles and guides</p>
        </div>
        <div class="knowledge-grid">
            <div class="knowledge-item" onclick="showKnowledge('Construction Procurement')">
                <span class="knowledge-icon">📊</span>
                <div class="knowledge-name">Construction Procurement</div>
                <span class="knowledge-count">24 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('Cost Estimation')">
                <span class="knowledge-icon">💰</span>
                <div class="knowledge-name">Cost Estimation</div>
                <span class="knowledge-count">18 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('Project Management')">
                <span class="knowledge-icon">🏗️</span>
                <div class="knowledge-name">Project Management</div>
                <span class="knowledge-count">15 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('Marketplace')">
                <span class="knowledge-icon">🛒</span>
                <div class="knowledge-name">Marketplace</div>
                <span class="knowledge-count">22 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('AI Assistant')">
                <span class="knowledge-icon">🤖</span>
                <div class="knowledge-name">AI Assistant</div>
                <span class="knowledge-count">12 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('Supplier Verification')">
                <span class="knowledge-icon">✅</span>
                <div class="knowledge-name">Supplier Verification</div>
                <span class="knowledge-count">10 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('Payments')">
                <span class="knowledge-icon">💳</span>
                <div class="knowledge-name">Payments</div>
                <span class="knowledge-count">14 articles</span>
            </div>
            <div class="knowledge-item" onclick="showKnowledge('Security')">
                <span class="knowledge-icon">🛡️</span>
                <div class="knowledge-name">Security</div>
                <span class="knowledge-count">8 articles</span>
            </div>
        </div>
    </div>

    <!-- ===== CTA SECTION ===== -->
    <div class="help-cta-section">
        <div class="help-cta-box">
            <div class="content">
                <h2><i class="fa-regular fa-circle-question"></i> Still Need Help?</h2>
                <p>We're here to support you. Reach out to our team and we'll get back to you as soon as possible.</p>
                <div class="cta-buttons">
                    <a href="#contact-support" class="btn btn-white">
                        <i class="fa-regular fa-headset"></i> Contact Support
                    </a>
                    <a href="#tickets" class="btn btn-outline-white">
                        <i class="fa-regular fa-paper-plane"></i> Submit a Ticket
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    // ==========================================
    // SEARCH FUNCTIONALITY
    // ==========================================
    function performHelpSearch() {
        const query = document.getElementById('helpSearch').value.trim();
        if (!query) {
            alert('Please enter a search term.');
            return;
        }
        alert('🔍 Searching for: "' + query + '"\n\nResults will appear here.');
    }

    function setHelpSearch(query) {
        document.getElementById('helpSearch').value = query;
        performHelpSearch();
    }

    // ==========================================
    // FAQ TOGGLE
    // ==========================================
    function toggleFaq(element) {
        const item = element.closest('.faq-item');
        const isActive = item.classList.contains('active');
        
        const category = item.closest('.faq-category');
        category.querySelectorAll('.faq-item').forEach(el => {
            el.classList.remove('active');
        });
        
        if (!isActive) {
            item.classList.add('active');
        }
    }

    // ==========================================
    // GUIDE FUNCTIONS
    // ==========================================
    function showGuide(title) {
        alert('📖 Opening guide: "' + title + '"\n\nFull guide content will appear here.');
    }

    // ==========================================
    // VIDEO FUNCTIONS
    // ==========================================
    function playVideo(title) {
        alert('🎥 Playing: "' + title + '"\n\nVideo player will open here.');
    }

    // ==========================================
    // TROUBLESHOOT FUNCTIONS
    // ==========================================
    function showTroubleshoot(issue) {
        alert('🔧 Troubleshooting: "' + issue + '"\n\nStep-by-step solution will appear here.');
    }

    // ==========================================
    // SUPPORT FUNCTIONS
    // ==========================================
    function openLiveChat() {
        alert('💬 Live chat will open here. Our team is ready to help!');
    }

    function openWhatsApp() {
        window.open('https://wa.me/2348001234567?text=Hi%20BuildWise%20Support!%20I%20need%20help.', '_blank');
    }

    // ==========================================
    // TICKET SUBMISSION
    // ==========================================
    function submitTicket(e) {
        e.preventDefault();
        const subject = document.getElementById('ticketSubject').value.trim();
        const category = document.getElementById('ticketCategory').value;
        const description = document.getElementById('ticketDescription').value.trim();
        const priority = document.getElementById('ticketPriority').value;

        if (!subject || !category || !description) {
            alert('Please fill in all required fields.');
            return;
        }

        alert('✅ Support ticket submitted successfully!\n\n' +
              'Subject: ' + subject + '\n' +
              'Category: ' + category + '\n' +
              'Priority: ' + priority + '\n\n' +
              'Our team will respond within 24 hours.');

        e.target.reset();
    }

    // ==========================================
    // KNOWLEDGE BASE
    // ==========================================
    function showKnowledge(category) {
        alert('📚 Opening Knowledge Base: "' + category + '"\n\nArticles in this category will appear here.');
    }

    // ==========================================
    // SCROLL TO SECTION
    // ==========================================
    function scrollToSection(id) {
        document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
    }

    // ==========================================
    // ENTER KEY FOR SEARCH
    // ==========================================
    document.getElementById('helpSearch')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performHelpSearch();
        }
    });

    // ==========================================
    // INIT
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        console.log('📚 BuildWise Help Center loaded successfully!');
        console.log('💡 Search for articles, guides, and FAQs.');
    });
</script>
@endsection