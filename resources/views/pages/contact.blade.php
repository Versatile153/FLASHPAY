@extends('layouts.app')

@section('title', 'Contact Us - BuildWise Africa')

@section('content')
<style>
    /* ============================================
       CONTACT PAGE STYLES
    ============================================ */

    .contact-page {
        padding-top: 0;
        background: #f8fafc;
    }

    /* ----- HERO SECTION ----- */
    .contact-hero {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        padding: 60px 0 50px;
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -20%;
        width: 60%;
        height: 120%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.05) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .contact-hero::after {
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

    .contact-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }

    .contact-hero-content .badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-accent);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
        letter-spacing: 0.5px;
    }

    .contact-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.15;
    }

    .contact-hero-content h1 .highlight {
        color: var(--color-accent);
    }

    .contact-hero-content p {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.75);
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.7;
    }

    /* ----- HERO CTA BUTTONS ----- */
    .hero-cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .hero-cta-buttons .btn-hero {
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .hero-cta-buttons .btn-hero.primary {
        background: var(--color-accent);
        color: #0D452B;
        border: none;
    }

    .hero-cta-buttons .btn-hero.primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    .hero-cta-buttons .btn-hero.outline {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .hero-cta-buttons .btn-hero.outline:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-3px);
    }

    .hero-cta-buttons .btn-hero.whatsapp {
        background: #25D366;
        color: #fff;
        border: none;
    }

    .hero-cta-buttons .btn-hero.whatsapp:hover {
        background: #1da851;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(37, 211, 102, 0.3);
    }

    /* ----- CONTACT BODY ----- */
    .contact-body {
        max-width: 1280px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    /* ----- CONTACT OPTIONS CARDS ----- */
    .contact-options {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 50px;
    }

    .contact-option-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f5;
    }

    .contact-option-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
        border-color: var(--color-accent);
    }

    .contact-option-card .icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #e8f5ed;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 24px;
        color: #0D452B;
    }

    .contact-option-card h4 {
        font-size: 16px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 4px;
    }

    .contact-option-card p {
        font-size: 13px;
        color: #6b7a8a;
        margin-bottom: 8px;
        line-height: 1.5;
    }

    .contact-option-card .email-link {
        font-size: 14px;
        font-weight: 600;
        color: #0D452B;
        text-decoration: none;
        transition: color 0.3s ease;
        word-break: break-all;
    }

    .contact-option-card .email-link:hover {
        color: var(--color-accent);
    }

    .contact-option-card .whatsapp-link {
        display: inline-block;
        margin-top: 8px;
        padding: 6px 16px;
        background: #25D366;
        color: #fff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .contact-option-card .whatsapp-link:hover {
        background: #1da851;
        transform: scale(1.05);
    }

    /* ----- CONTACT FORM & INFO LAYOUT ----- */
    .contact-layout {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 32px;
        margin-bottom: 50px;
    }

    /* ----- CONTACT FORM ----- */
    .contact-form-wrapper {
        background: #fff;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .contact-form-wrapper .form-header {
        margin-bottom: 24px;
    }

    .contact-form-wrapper .form-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .contact-form-wrapper .form-header p {
        font-size: 15px;
        color: #6b7a8a;
        margin-top: 2px;
    }

    .contact-form .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .contact-form .form-group {
        margin-bottom: 16px;
    }

    .contact-form .form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #1e1e2a;
        margin-bottom: 4px;
    }

    .contact-form .form-group label .required {
        color: #d14545;
    }

    .contact-form .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        background: #f5f7fa;
        border-radius: 10px;
        border: 2px solid #e8eaed;
        transition: all 0.3s ease;
    }

    .contact-form .input-wrapper:focus-within {
        border-color: #0D452B;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .contact-form .input-wrapper i {
        position: absolute;
        left: 14px;
        color: #9aa8b8;
        font-size: 15px;
        transition: color 0.3s ease;
    }

    .contact-form .input-wrapper:focus-within i {
        color: #0D452B;
    }

    .contact-form .input-wrapper input,
    .contact-form .input-wrapper select,
    .contact-form .input-wrapper textarea {
        width: 100%;
        padding: 12px 16px 12px 44px;
        border: none;
        background: transparent;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        color: #1e1e2a;
    }

    .contact-form .input-wrapper textarea {
        resize: vertical;
        min-height: 120px;
        padding-top: 14px;
    }

    .contact-form .input-wrapper select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23999' stroke-width='2' fill='none'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 40px;
        cursor: pointer;
    }

    .contact-form .textarea-wrapper {
        align-items: flex-start;
    }

    .contact-form .textarea-wrapper i {
        top: 16px;
    }

    .contact-form .btn-submit {
        width: 100%;
        padding: 16px;
        background: #0D452B;
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .contact-form .btn-submit:hover {
        background: #072e1d;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
    }

    .contact-form .form-disclaimer {
        text-align: center;
        font-size: 13px;
        color: #6b7a8a;
        margin-top: 12px;
    }

    .contact-form .form-disclaimer i {
        margin-right: 6px;
    }

    /* ----- CONTACT INFO SIDEBAR ----- */
    .contact-info-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .contact-info-card {
        background: #fff;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .contact-info-card h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .contact-info-card h3 i {
        color: #0D452B;
    }

    .contact-info-item {
        display: flex;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f5;
    }

    .contact-info-item:last-child {
        border-bottom: none;
    }

    .contact-info-item .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #e8f5ed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #0D452B;
        flex-shrink: 0;
    }

    .contact-info-item .info-content h4 {
        font-size: 14px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 1px;
    }

    .contact-info-item .info-content p {
        font-size: 13px;
        color: #6b7a8a;
        line-height: 1.5;
    }

    .contact-info-item .info-content a {
        color: #0D452B;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .contact-info-item .info-content a:hover {
        color: var(--color-accent);
    }

    /* ----- BUSINESS HOURS TABLE ----- */
    .hours-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .hours-table td {
        padding: 6px 0;
        border-bottom: 1px solid #f0f0f5;
    }

    .hours-table td:last-child {
        text-align: right;
        font-weight: 500;
        color: #0d1b2a;
    }

    .hours-table tr:last-child td {
        border-bottom: none;
    }

    .hours-table .day {
        color: #6b7a8a;
    }

    .hours-table .closed {
        color: #d14545;
        font-weight: 600;
    }

    .hours-table .weekend {
        color: #f5a623;
        font-weight: 600;
    }

    /* ----- BOOK A DEMO SECTION ----- */
    .demo-section {
        background: #fff;
        border-radius: 20px;
        padding: 32px;
        margin-bottom: 50px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid #f0f0f5;
    }

    .demo-section .demo-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .demo-section .demo-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .demo-section .demo-header h2 i {
        color: var(--color-accent);
        margin-right: 8px;
    }

    .demo-section .demo-header p {
        font-size: 16px;
        color: #6b7a8a;
        margin-top: 4px;
    }

    .demo-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .demo-grid .form-group {
        margin-bottom: 0;
    }

    .demo-grid .full-width {
        grid-column: span 2;
    }

    .demo-grid .btn-demo {
        grid-column: span 2;
        padding: 16px;
        background: linear-gradient(135deg, var(--color-accent), #a8946a);
        color: #0D452B;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .demo-grid .btn-demo:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    /* ----- CONNECT WITH US ----- */
    .connect-section {
        margin-bottom: 50px;
    }

    .connect-section .section-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .connect-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .connect-section .section-header p {
        font-size: 16px;
        color: #6b7a8a;
        margin-top: 4px;
    }

    .social-grid {
        display: flex;
        justify-content: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .social-grid .social-link {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #fff;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-grid .social-link:hover {
        transform: translateY(-6px) scale(1.05);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .social-grid .social-link.linkedin {
        background: #0a66c2;
    }
    .social-grid .social-link.instagram {
        background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    }
    .social-grid .social-link.facebook {
        background: #1877f2;
    }
    .social-grid .social-link.twitter {
        background: #000;
    }
    .social-grid .social-link.tiktok {
        background: #010101;
    }
    .social-grid .social-link.youtube {
        background: #ff0000;
    }

    /* ----- FAQ SECTION ----- */
    .faq-section {
        margin-bottom: 50px;
    }

    .faq-section .section-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .faq-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .faq-section .section-header p {
        font-size: 16px;
        color: #6b7a8a;
        margin-top: 4px;
    }

    .faq-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .faq-item {
        background: #fff;
        border-radius: 14px;
        padding: 20px 24px;
        border: 1px solid #f0f0f5;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .faq-item:hover {
        border-color: var(--color-accent);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }

    .faq-item .faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .faq-item .faq-question h4 {
        font-size: 15px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .faq-item .faq-question .toggle-icon {
        color: #6b7a8a;
        transition: transform 0.3s ease;
        font-size: 14px;
        flex-shrink: 0;
    }

    .faq-item.active .faq-question .toggle-icon {
        transform: rotate(180deg);
    }

    .faq-item .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .faq-item.active .faq-answer {
        max-height: 200px;
        padding-top: 12px;
    }

    .faq-item .faq-answer p {
        font-size: 14px;
        color: #6b7a8a;
        line-height: 1.7;
    }

    /* ----- ENTERPRISE SECTION ----- */
    .enterprise-section {
        background: linear-gradient(135deg, #0D452B 0%, #072e1d 100%);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .enterprise-section::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -20%;
        width: 50%;
        height: 120%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.04) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .enterprise-section .content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .enterprise-section .content h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .enterprise-section .content h2 i {
        color: var(--color-accent);
        margin-right: 10px;
    }

    .enterprise-section .content p {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 20px;
    }

    .enterprise-section .content .enterprise-tags {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .enterprise-section .content .enterprise-tags span {
        background: rgba(255, 255, 255, 0.06);
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .enterprise-section .content .btn-enterprise {
        padding: 16px 40px;
        background: var(--color-accent);
        color: #0D452B;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .enterprise-section .content .btn-enterprise:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 40px rgba(199, 182, 139, 0.3);
    }

    /* ----- SUPPORT CENTER ----- */
    .support-section {
        margin-bottom: 50px;
    }

    .support-section .section-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .support-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .support-section .section-header p {
        font-size: 16px;
        color: #6b7a8a;
        margin-top: 4px;
    }

    .support-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .support-item {
        background: #fff;
        border-radius: 16px;
        padding: 24px 20px;
        text-align: center;
        border: 1px solid #f0f0f5;
        transition: all 0.3s ease;
    }

    .support-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        border-color: var(--color-accent);
    }

    .support-item .support-icon {
        font-size: 32px;
        display: block;
        margin-bottom: 8px;
    }

    .support-item h4 {
        font-size: 15px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .support-item p {
        font-size: 13px;
        color: #6b7a8a;
        margin-bottom: 10px;
    }

    .support-item .support-btn {
        padding: 8px 20px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .support-item .support-btn.primary {
        background: #0D452B;
        color: #fff;
    }

    .support-item .support-btn.primary:hover {
        background: #072e1d;
        transform: translateY(-2px);
    }

    .support-item .support-btn.whatsapp {
        background: #25D366;
        color: #fff;
    }

    .support-item .support-btn.whatsapp:hover {
        background: #1da851;
        transform: translateY(-2px);
    }

    .support-item .support-btn.outline {
        background: transparent;
        color: #0D452B;
        border: 2px solid #0D452B;
    }

    .support-item .support-btn.outline:hover {
        background: #0D452B;
        color: #fff;
        transform: translateY(-2px);
    }

    /* ----- WHATSAPP FLOATING BUTTON ----- */
    .whatsapp-float {
        position: fixed;
        bottom: 24px;
        left: 24px;
        background: #25D366;
        color: #fff;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        box-shadow: 0 8px 30px rgba(37, 211, 102, 0.35);
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 999;
        text-decoration: none;
        border: none;
        animation: pulse-whatsapp 2s infinite;
    }

    .whatsapp-float:hover {
        transform: scale(1.1) translateY(-4px);
        box-shadow: 0 12px 40px rgba(37, 211, 102, 0.45);
    }

    .whatsapp-float .tooltip {
        position: absolute;
        right: 70px;
        top: 50%;
        transform: translateY(-50%);
        background: #0d1b2a;
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .whatsapp-float:hover .tooltip {
        opacity: 1;
        right: 80px;
    }

    @keyframes pulse-whatsapp {
        0%,
        100% {
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.35);
        }
        50% {
            box-shadow: 0 8px 50px rgba(37, 211, 102, 0.55);
        }
    }

    /* ----- PARTNER SECTION ----- */
    .partner-section {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        text-align: center;
        border: 1px solid #f0f0f5;
    }

    .partner-section h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .partner-section h2 i {
        color: var(--color-accent);
        margin-right: 8px;
    }

    .partner-section p {
        font-size: 16px;
        color: #6b7a8a;
        max-width: 600px;
        margin: 4px auto 20px;
    }

    .partner-section .partner-tags {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .partner-section .partner-tags span {
        background: #f8fafc;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        color: #2d3a4a;
        border: 1px solid #e8eaed;
    }

    .partner-section .btn-partner {
        padding: 14px 36px;
        background: #0D452B;
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .partner-section .btn-partner:hover {
        background: #072e1d;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(13, 69, 43, 0.25);
    }

    /* ----- MAP SECTION ----- */
    .map-section {
        margin-bottom: 50px;
    }

    .map-section .section-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .map-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .map-placeholder {
        width: 100%;
        height: 300px;
        background: linear-gradient(135deg, #e8f5ed, #c8e6d9);
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #0D452B;
        border: 1px solid #d0e8d9;
    }

    .map-placeholder i {
        font-size: 48px;
        margin-bottom: 8px;
        opacity: 0.5;
    }

    .map-placeholder span {
        font-size: 18px;
        font-weight: 700;
    }

    .map-placeholder small {
        font-size: 14px;
        color: #6b7a8a;
        margin-top: 4px;
    }

    /* ----- NEWSLETTER SECTION ----- */
    .newsletter-section {
        background: linear-gradient(135deg, #f8fafc, #e8eaed);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        text-align: center;
        border: 1px solid #e8eaed;
    }

    .newsletter-section h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .newsletter-section h2 i {
        color: #0D452B;
        margin-right: 8px;
    }

    .newsletter-section p {
        font-size: 16px;
        color: #6b7a8a;
        margin: 4px auto 20px;
        max-width: 500px;
    }

    .newsletter-section .newsletter-form {
        display: flex;
        gap: 12px;
        max-width: 500px;
        margin: 0 auto;
    }

    .newsletter-section .newsletter-form input {
        flex: 1;
        padding: 12px 18px;
        border: 2px solid #e8eaed;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .newsletter-section .newsletter-form input:focus {
        border-color: #0D452B;
    }

    .newsletter-section .newsletter-form button {
        padding: 12px 28px;
        background: #0D452B;
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        white-space: nowrap;
    }

    .newsletter-section .newsletter-form button:hover {
        background: #072e1d;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
    }

    /* ----- FINAL CTA ----- */
    .final-cta-section {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        border-radius: 24px;
        padding: 50px 40px;
        text-align: center;
        color: #fff;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .final-cta-section::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -20%;
        width: 50%;
        height: 120%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.04) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .final-cta-section .content {
        position: relative;
        z-index: 1;
    }

    .final-cta-section h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .final-cta-section p {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 24px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .final-cta-section .cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .final-cta-section .cta-buttons .btn {
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .final-cta-section .cta-buttons .btn-white {
        background: #fff;
        color: #0D452B;
        border: none;
    }

    .final-cta-section .cta-buttons .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(255, 255, 255, 0.2);
    }

    .final-cta-section .cta-buttons .btn-outline-white {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .final-cta-section .cta-buttons .btn-outline-white:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-3px);
    }

    .final-cta-section .cta-buttons .btn-gold {
        background: linear-gradient(135deg, var(--color-accent), #a8946a);
        color: #0D452B;
        border: none;
    }

    .final-cta-section .cta-buttons .btn-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    /* ============================================
       MOBILE FIXED ACTIONS
    ============================================ */
    .mobile-fixed-actions {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #fff;
        padding: 10px 16px;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
        z-index: 1000;
        border-top: 1px solid #f0f0f5;
        justify-content: center;
        gap: 12px;
    }

    .mobile-fixed-actions .mob-btn {
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        justify-content: center;
    }

    .mobile-fixed-actions .mob-btn.call {
        background: #0D452B;
        color: #fff;
        border: none;
    }

    .mobile-fixed-actions .mob-btn.whatsapp {
        background: #25D366;
        color: #fff;
        border: none;
    }

    .mobile-fixed-actions .mob-btn.email {
        background: #f0f0f5;
        color: #0d1b2a;
        border: none;
    }

    /* ============================================
       RESPONSIVE
    ============================================ */

    @media (max-width: 1200px) {
        .contact-options {
            grid-template-columns: repeat(2, 1fr);
        }
        .support-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .contact-layout {
            grid-template-columns: 1fr;
        }
        .contact-form .form-row {
            grid-template-columns: 1fr;
        }
        .demo-grid {
            grid-template-columns: 1fr;
        }
        .demo-grid .full-width {
            grid-column: span 1;
        }
        .demo-grid .btn-demo {
            grid-column: span 1;
        }
        .faq-grid {
            grid-template-columns: 1fr;
        }
        .contact-hero-content h1 {
            font-size: 36px;
        }
    }

    @media (max-width: 768px) {
        .contact-hero {
            padding: 40px 0 30px;
        }
        .contact-hero-content h1 {
            font-size: 28px;
        }
        .contact-hero-content p {
            font-size: 16px;
        }
        .hero-cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        .hero-cta-buttons .btn-hero {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }

        .contact-options {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .contact-option-card {
            padding: 20px 14px;
        }

        .contact-body {
            padding: 24px 12px;
        }
        .contact-form-wrapper {
            padding: 20px;
        }

        .support-grid {
            grid-template-columns: 1fr 1fr;
        }

        .enterprise-section {
            padding: 28px 20px;
        }
        .enterprise-section .content h2 {
            font-size: 24px;
        }

        .partner-section {
            padding: 24px 20px;
        }
        .partner-section h2 {
            font-size: 22px;
        }

        .newsletter-section {
            padding: 24px 20px;
        }
        .newsletter-section .newsletter-form {
            flex-direction: column;
        }
        .newsletter-section .newsletter-form button {
            width: 100%;
            justify-content: center;
        }

        .final-cta-section {
            padding: 30px 20px;
        }
        .final-cta-section h2 {
            font-size: 24px;
        }
        .final-cta-section .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        .final-cta-section .cta-buttons .btn {
            width: 100%;
            max-width: 280px;
            justify-content: center;
        }

        .mobile-fixed-actions {
            display: flex;
            padding-bottom: 12px;
        }

        .whatsapp-float {
            bottom: 80px;
            right: 16px;
            width: 52px;
            height: 52px;
            font-size: 24px;
        }
        .whatsapp-float .tooltip {
            display: none;
        }

        .map-placeholder {
            height: 200px;
        }
        .map-placeholder i {
            font-size: 32px;
        }
    }

    @media (max-width: 480px) {
        .contact-options {
            grid-template-columns: 1fr;
        }
        .support-grid {
            grid-template-columns: 1fr;
        }
        .contact-hero-content h1 {
            font-size: 24px;
        }
        .contact-form-wrapper {
            padding: 16px;
        }
        .contact-form .input-wrapper input,
        .contact-form .input-wrapper select,
        .contact-form .input-wrapper textarea {
            font-size: 13px;
            padding: 10px 14px 10px 38px;
        }
        .contact-form .input-wrapper i {
            left: 12px;
            font-size: 14px;
        }
        .contact-form .btn-submit {
            font-size: 14px;
            padding: 14px;
        }

        .demo-section {
            padding: 20px 16px;
        }
        .demo-section .demo-header h2 {
            font-size: 22px;
        }
        .demo-grid .btn-demo {
            font-size: 14px;
            padding: 14px;
        }

        .enterprise-section .content h2 {
            font-size: 20px;
        }
        .enterprise-section .content .enterprise-tags span {
            font-size: 11px;
            padding: 4px 12px;
        }
        .enterprise-section .content .btn-enterprise {
            width: 100%;
            justify-content: center;
            font-size: 14px;
            padding: 14px 20px;
        }

        .partner-section h2 {
            font-size: 20px;
        }
        .partner-section .btn-partner {
            width: 100%;
            justify-content: center;
        }

        .final-cta-section h2 {
            font-size: 20px;
        }

        .mobile-fixed-actions .mob-btn {
            font-size: 12px;
            padding: 8px 12px;
        }
        .mobile-fixed-actions .mob-btn span {
            display: none;
        }
        .mobile-fixed-actions .mob-btn i {
            font-size: 18px;
        }

        .hours-table {
            font-size: 13px;
        }
        .contact-info-card {
            padding: 20px 16px;
        }
    }
</style>

<!-- ==========================================
   CONTACT PAGE
========================================== -->
<section class="contact-page">

    <!-- HERO SECTION -->
    <div class="contact-hero">
        <div class="contact-hero-content">
            <div class="badge">
                <i class="fa-regular fa-message"></i> We're Here To Help
            </div>
            <h1>We'd Love To <span class="highlight">Hear From You</span></h1>
            <p>Whether you're a homeowner, supplier, contractor, or enterprise customer, our team is here to help you build with confidence.</p>
            <div class="hero-cta-buttons">
                <a href="#contact-form" class="btn-hero primary" style="color:white;">
                    <i class="fa-regular fa-envelope"></i> Contact Support
                </a>
                <a href="#demo-section" class="btn-hero outline">
                    <i class="fa-regular fa-calendar"></i> Book a Demo
                </a>
                <a href="tel:+2348001234567" class="btn-hero whatsapp">
                    <i class="fa-solid fa-phone"></i> Speak With Sales
                </a>
            </div>
        </div>
    </div>

    <!-- CONTACT BODY -->
    <div class="contact-body">

        <!-- CONTACT OPTIONS CARDS -->
        <div class="contact-options">
            <div class="contact-option-card">
                <div class="icon"><i class="fa-regular fa-comment"></i></div>
                <h4>General Enquiries</h4>
                <p>Questions, suggestions, feedback</p>
                <a href="mailto:hello@buildwise.africa" class="email-link">hello@buildwise.africa</a>
            </div>
            <div class="contact-option-card">
                <div class="icon"><i class="fa-regular fa-circle-question"></i></div>
                <h4>Customer Support</h4>
                <p>Account issues, platform support</p>
                <a href="mailto:support@buildwise.africa" class="email-link">support@buildwise.africa</a>
            </div>
            <div class="contact-option-card">
                <div class="icon"><i class="fa-solid fa-handshake"></i></div>
                <h4>Sales</h4>
                <p>Subscriptions, enterprise plans, demos</p>
                <a href="mailto:sales@buildwise.africa" class="email-link">sales@buildwise.africa</a>
                <a href="https://wa.me/2348001234567" class="whatsapp-link" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>
            <div class="contact-option-card">
                <div class="icon"><i class="fa-regular fa-handshake"></i></div>
                <h4>Partnerships</h4>
                <p>Strategic partnerships, media, collaborations</p>
                <a href="mailto:partnerships@buildwise.africa" class="email-link">partnerships@buildwise.africa</a>
            </div>
        </div>

        <!-- CONTACT LAYOUT -->
        <div class="contact-layout" id="contact-form">

            <!-- CONTACT FORM -->
            <div class="contact-form-wrapper">
                <div class="form-header">
                    <h2>Send Us A Message</h2>
                    <p>Fill in the form and we'll get back to you within 24 hours</p>
                </div>
                <form class="contact-form" method="POST" action="">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-regular fa-user"></i>
                                <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa-regular fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="Enter your email" required />
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-phone"></i>
                                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-building"></i>
                                <input type="text" id="company" name="company" placeholder="Enter your company name (optional)" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-tag"></i>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Enquiry</option>
                                <option value="support">Customer Support</option>
                                <option value="sales">Sales</option>
                                <option value="partnership">Partnership</option>
                                <option value="enterprise">Enterprise</option>
                                <option value="press">Press / Media</option>
                                <option value="feedback">Feedback</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <div class="input-wrapper textarea-wrapper">
                            <i class="fa-regular fa-comment"></i>
                            <textarea id="message" name="message" placeholder="Tell us how we can help..." rows="4" required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fa-regular fa-paper-plane"></i> Send Message
                    </button>
                    <p class="form-disclaimer">
                        <i class="fa-solid fa-lock"></i> Your information is safe and secure
                    </p>
                </form>
            </div>

            <!-- CONTACT INFO SIDEBAR -->
            <div class="contact-info-sidebar">
                <div class="contact-info-card">
                    <h3><i class="fa-solid fa-location-dot"></i> Visit Us</h3>
                    <div class="contact-info-item">
                        <div class="info-icon"><i class="fa-solid fa-building"></i></div>
                        <div class="info-content">
                            <h4>Headquarters</h4>
                            <p>BuildWise Africa,<br />International Building Materials Market,<br />Dei Dei, Abuja, Nigeria</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="info-icon"><i class="fa-regular fa-clock"></i></div>
                        <div class="info-content">
                            <h4>Business Hours</h4>
                            <table class="hours-table">
                                <tr><td class="day">Monday</td><td>9 AM - 5 PM</td></tr>
                                <tr><td class="day">Tuesday</td><td>9 AM - 5 PM</td></tr>
                                <tr><td class="day">Wednesday</td><td>9 AM - 5 PM</td></tr>
                                <tr><td class="day">Thursday</td><td>9 AM - 5 PM</td></tr>
                                <tr><td class="day">Friday</td><td>9 AM - 5 PM</td></tr>
                                <tr><td class="day">Saturday</td><td class="weekend">10 AM - 2 PM</td></tr>
                                <tr><td class="day">Sunday</td><td class="closed">Closed</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="contact-info-card">
                    <h3><i class="fa-solid fa-phone"></i> Quick Contacts</h3>
                    <div class="contact-info-item">
                        <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                        <div class="info-content">
                            <h4>Phone</h4>
                            <p><a href="tel:+2348001234567">+234 800 123 4567</a></p>
                            <p><a href="tel:+2348007654321">+234 800 765 4321</a></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="info-icon"><i class="fa-brands fa-whatsapp"></i></div>
                        <div class="info-content">
                            <h4>WhatsApp</h4>
                            <p><a href="https://wa.me/2348001234567" target="_blank">Chat with us on WhatsApp</a></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="info-icon"><i class="fa-regular fa-envelope"></i></div>
                        <div class="info-content">
                            <h4>Email</h4>
                            <p><a href="mailto:support@buildwise.africa">support@buildwise.africa</a></p>
                            <p><a href="mailto:hello@buildwise.africa">hello@buildwise.africa</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BOOK A DEMO SECTION -->
        <div class="demo-section" id="demo-section">
            <div class="demo-header">
                <h2><i class="fa-regular fa-calendar"></i> Schedule A Demo</h2>
                <p>Interested in BuildWise for your business? Book a 30-minute demo with our team.</p>
            </div>
            <form class="contact-form">
                <div class="demo-grid">
                    <div class="form-group">
                        <label for="demo_name">Full Name <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" id="demo_name" placeholder="Enter your full name" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="demo_company">Company <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-building"></i>
                            <input type="text" id="demo_company" placeholder="Enter your company name" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="demo_email">Email Address <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" id="demo_email" placeholder="Enter your email" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="demo_date">Preferred Date <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-calendar"></i>
                            <input type="date" id="demo_date" required />
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="demo_time">Preferred Time <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-clock"></i>
                            <select id="demo_time" required>
                                <option value="">Select a time</option>
                                <option value="09:00">9:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="16:00">4:00 PM</option>
                                <option value="17:00">5:00 PM</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-demo">
                        <i class="fa-regular fa-calendar-check"></i> Schedule Demo
                    </button>
                </div>
            </form>
        </div>

        <!-- CONNECT WITH US -->
        <div class="connect-section">
            <div class="section-header">
                <h2>Connect With Us</h2>
                <p>Follow BuildWise on social media</p>
            </div>
            <div class="social-grid">
                <a href="#" class="social-link linkedin" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" class="social-link instagram" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="social-link facebook" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="social-link twitter" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" class="social-link tiktok" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#" class="social-link youtube" target="_blank"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <!-- FAQ SECTION -->
        <div class="faq-section">
            <div class="section-header">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item active">
                    <div class="faq-question">
                        <h4>How do I become a verified supplier?</h4>
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Submit your business documents through your dashboard, and our team will review your application within 48 hours.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Is BuildWise available outside Nigeria?</h4>
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>BuildWise currently launches in Nigeria, with expansion plans across Africa.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can BuildWise help me find suppliers?</h4>
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. Our directory and marketplace help you discover trusted suppliers and professionals.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do I advertise my business?</h4>
                        <span class="toggle-icon"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Visit the Pricing page or contact our sales team for advertising opportunities.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ENTERPRISE SECTION -->
        <div class="enterprise-section">
            <div class="content">
                <h2><i class="fa-solid fa-building"></i> Enterprise Solutions</h2>
                <p>BuildWise offers custom solutions for:</p>
                <div class="enterprise-tags">
                    <span>Manufacturers</span>
                    <span>Developers</span>
                    <span>Government Agencies</span>
                    <span>Construction Companies</span>
                    <span>Real Estate Firms</span>
                </div>
                <button class="btn-enterprise" onclick="speakWithEnterprise()">
                    <i class="fa-regular fa-handshake"></i> Speak With Enterprise Sales
                </button>
            </div>
        </div>

        <!-- SUPPORT CENTER -->
        <div class="support-section">
            <div class="section-header">
                <h2>Need Immediate Help?</h2>
                <p>Choose your preferred way to reach us</p>
            </div>
            <div class="support-grid">
                <div class="support-item">
                    <span class="support-icon">💬</span>
                    <h4>Live Chat</h4>
                    <p>Chat with our support team</p>
                    <button class="support-btn primary" onclick="openLiveChat()">
                        <i class="fa-regular fa-comment"></i> Start Chat
                    </button>
                </div>
                <div class="support-item">
                    <span class="support-icon">📱</span>
                    <h4>WhatsApp Support</h4>
                    <p>Chat with us on WhatsApp</p>
                    <button class="support-btn whatsapp" onclick="openWhatsApp()">
                        <i class="fa-brands fa-whatsapp"></i> Chat Now
                    </button>
                </div>
                <div class="support-item">
                    <span class="support-icon">✉️</span>
                    <h4>Email Support</h4>
                    <p>Send us an email</p>
                    <a href="mailto:support@buildwise.africa" class="support-btn outline" style="text-decoration:none; display:inline-block;">
                        <i class="fa-regular fa-envelope"></i> support@buildwise.africa
                    </a>
                </div>
                <div class="support-item">
                    <span class="support-icon">📚</span>
                    <h4>Help Center</h4>
                    <p>Browse our knowledge base</p>
                    <button class="support-btn primary" onclick="openHelpCenter()">
                        <i class="fa-regular fa-circle-question"></i> Visit Help Center
                    </button>
                </div>
            </div>
        </div>

        <!-- PARTNER SECTION -->
        <div class="partner-section">
            <h2><i class="fa-regular fa-handshake"></i> Let's Build Africa Together</h2>
            <p>We're always looking to partner with forward-thinking organizations</p>
            <div class="partner-tags">
                <span>Suppliers</span>
                <span>Manufacturers</span>
                <span>Construction Firms</span>
                <span>Technology Companies</span>
                <span>Investors</span>
                <span>Media Partners</span>
            </div>
            <button class="btn-partner" onclick="becomePartner()">
                <i class="fa-regular fa-handshake"></i> Become A Partner
            </button>
        </div>

        <!-- MAP SECTION -->
        <div class="map-section">
            <div class="section-header">
                <h2><i class="fa-solid fa-location-dot"></i> Find Us</h2>
            </div>
            <div class="map-placeholder">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Google Maps</span>
                <small>Dei Dei, Abuja, Nigeria — Coming Soon</small>
            </div>
        </div>

        <!-- NEWSLETTER SECTION -->
        <div class="newsletter-section">
            <h2><i class="fa-regular fa-envelope"></i> Stay Updated</h2>
            <p>Subscribe for market price updates, product announcements, construction insights, and industry news.</p>
            <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                <input type="email" placeholder="Enter your email address" required />
                <button type="submit"><i class="fa-regular fa-paper-plane"></i> Subscribe</button>
            </form>
        </div>

        <!-- FINAL CTA -->
        <div class="final-cta-section">
            <div class="content">
                <h2>Ready To Build With Confidence?</h2>
                <p>Join thousands of people shaping the future of construction in Africa.</p>
                <div class="cta-buttons">
                    <a href="{{ route('register') }}" class="btn btn-white">
                        <i class="fa-regular fa-user"></i> Join BuildWise
                    </a>
                    <a href="#contact-form" class="btn btn-gold">
                        <i class="fa-regular fa-headset"></i> Contact Support
                    </a>
                    <a href="{{ route('materials') }}" class="btn btn-outline-white">
                        <i class="fa-solid fa-store"></i> Explore Marketplace
                    </a>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- WHATSAPP FLOATING BUTTON -->
<a href="https://wa.me/2348001234567" class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="tooltip">Chat with us on WhatsApp</span>
</a>

<!-- MOBILE FIXED ACTIONS -->
<div class="mobile-fixed-actions">
    <a href="tel:+2348001234567" class="mob-btn call">
        <i class="fa-solid fa-phone"></i> <span>Call</span>
    </a>
    <a href="https://wa.me/2348001234567" class="mob-btn whatsapp" target="_blank">
        <i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span>
    </a>
    <a href="mailto:support@buildwise.africa" class="mob-btn email">
        <i class="fa-regular fa-envelope"></i> <span>Email</span>
    </a>
</div>

<script>
    // ============================================
    // FAQ ACCORDION
    // ============================================
    document.querySelectorAll('.faq-item').forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', function() {
            // Close other items
            document.querySelectorAll('.faq-item').forEach(i => {
                if (i !== item) i.classList.remove('active');
            });
            item.classList.toggle('active');
        });
    });

    // ============================================
    // FORM SUBMISSIONS
    // ============================================

    // Contact Form
    document.querySelector('.contact-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('full_name');
        const email = document.getElementById('email');
        const subject = document.getElementById('subject');
        const message = document.getElementById('message');

        if (name.value.trim() && email.value.trim() && subject.value && message.value.trim()) {
            showToast('✅ Message sent successfully! We\'ll get back to you within 24 hours.');
            this.reset();
        } else {
            showToast('⚠️ Please fill in all required fields.');
        }
    });

    // Demo Form
    document.querySelector('.demo-section .contact-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('demo_name');
        const company = document.getElementById('demo_company');
        const email = document.getElementById('demo_email');
        const date = document.getElementById('demo_date');
        const time = document.getElementById('demo_time');

        if (name.value.trim() && company.value.trim() && email.value.trim() && date.value && time.value) {
            showToast('✅ Demo scheduled successfully! We\'ll send you a confirmation email.');
            this.reset();
        } else {
            showToast('⚠️ Please fill in all required fields.');
        }
    });

    // Newsletter
    function subscribeNewsletter(e) {
        e.preventDefault();
        const input = e.target.querySelector('input');
        if (input.value.trim() && isValidEmail(input.value.trim())) {
            showToast('✅ Subscribed successfully! Check your email for updates.');
            input.value = '';
        } else {
            showToast('⚠️ Please enter a valid email address.');
        }
    }

    // ============================================
    // TOAST NOTIFICATION
    // ============================================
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
        }, 3500);
    }

    // ============================================
    // VALIDATION HELPER
    // ============================================
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // ============================================
    // ACTION FUNCTIONS
    // ============================================
    function openLiveChat() {
        showToast('💬 Live chat opening...');
    }

    function openWhatsApp() {
        window.open('https://wa.me/2348001234567', '_blank');
    }

    function openHelpCenter() {
        showToast('📚 Opening Help Center...');
    }

    function speakWithEnterprise() {
        showToast('🏢 Connecting you with Enterprise Sales...');
    }

    function becomePartner() {
        showToast('🤝 Let\'s build Africa together! A partner representative will contact you.');
    }

    // ============================================
    // INIT - Mobile actions visibility
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Set default date for demo form
        const demoDate = document.getElementById('demo_date');
        if (demoDate) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            demoDate.min = tomorrow.toISOString().split('T')[0];
        }
    });
</script>
@endsection