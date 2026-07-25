@extends('layouts.app')

@section('title', 'Pricing - BuildWise Africa')

@section('content')
<style>
    /* ============================================
       PRICING PAGE STYLES
    ============================================ */

    /* ----- FOUNDING MEMBERS BANNER ----- */
    .founding-banner {
        background: linear-gradient(135deg, #f5a623 0%, #e08e0b 100%);
        padding: 14px 20px;
        text-align: center;
        color: #fff;
        font-weight: 700;
        font-size: 15px;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 4px 20px rgba(245, 166, 35, 0.3);
        animation: pulse-banner 2s infinite;
    }

    @keyframes pulse-banner {
        0%,
        100% {
            opacity: 1;
        }
        50% {
            opacity: 0.9;
        }
    }

    .founding-banner i {
        margin: 0 10px;
        animation: ring 1.5s infinite;
    }

    @keyframes ring {
        0%,
        100% {
            transform: rotate(0deg);
        }
        25% {
            transform: rotate(10deg);
        }
        75% {
            transform: rotate(-10deg);
        }
    }

    .founding-banner span {
        background: rgba(255, 255, 255, 0.2);
        padding: 2px 14px;
        border-radius: 20px;
        margin: 0 8px;
        font-size: 13px;
    }

    /* ----- PRICING PAGE WRAPPER ----- */
    .pricing-page {
        padding-top: 0;
        background: #f8fafc;
    }

    /* ----- HERO SECTION ----- */
    .pricing-hero {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        padding: 70px 0 60px;
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .pricing-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 60%;
        height: 120%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.06) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .pricing-hero::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -20%;
        width: 50%;
        height: 100%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.04) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .pricing-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }

    .pricing-hero-content .badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 6px 20px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        color: var(--color-accent);
        border: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 20px;
        letter-spacing: 0.5px;
    }

    .pricing-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 16px;
        line-height: 1.15;
    }

    .pricing-hero-content h1 .highlight {
        color: var(--color-accent);
    }

    .pricing-hero-content p {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.75);
        max-width: 600px;
        margin: 0 auto 35px;
        line-height: 1.7;
    }

    /* ----- TOGGLE SWITCH ----- */
    .pricing-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-bottom: 10px;
    }

    .pricing-toggle .toggle-label {
        font-size: 15px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.6);
        transition: color 0.3s ease;
    }

    .pricing-toggle .toggle-label.active {
        color: #fff;
    }

    .toggle-switch {
        position: relative;
        width: 60px;
        height: 32px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }

    .toggle-switch.active {
        background: var(--color-accent);
        border-color: var(--color-accent);
    }

    .toggle-switch .toggle-slider {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 24px;
        height: 24px;
        background: #fff;
        border-radius: 50%;
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .toggle-switch.active .toggle-slider {
        left: 30px;
    }

    .save-badge {
        background: rgba(52, 199, 89, 0.2);
        color: #34c759;
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        margin-left: 6px;
        border: 1px solid rgba(52, 199, 89, 0.15);
    }

    /* ----- PRICING CARDS GRID ----- */
    .pricing-cards {
        padding: 50px 0 30px;
    }

    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ----- INDIVIDUAL PRICE CARD ----- */
    .price-card {
        background: #fff;
        border-radius: 20px;
        padding: 28px 20px 24px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        border: 2px solid transparent;
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .price-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 60px rgba(13, 69, 43, 0.10);
    }

    /* ----- MOST POPULAR BADGE ----- */
    .price-card.popular {
        border-color: #C7B68B;
        background: linear-gradient(180deg, #fff 0%, #fdfcf8 100%);
        transform: scale(1.02);
        box-shadow: 0 8px 40px rgba(199, 182, 139, 0.15);
    }

    .price-card.popular:hover {
        transform: scale(1.02) translateY(-8px);
        box-shadow: 0 24px 72px rgba(199, 182, 139, 0.20);
    }

    .popular-badge {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, #C7B68B, #a8946a);
        color: #fff;
        padding: 4px 20px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        box-shadow: 0 4px 16px rgba(199, 182, 139, 0.3);
    }

    /* ----- CARD HEADER ----- */
    .price-card .plan-name {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #0d1b2a;
        margin-bottom: 2px;
    }

    .price-card .plan-tagline {
        font-size: 13px;
        color: #6b7a8a;
        margin-bottom: 16px;
        line-height: 1.4;
        min-height: 36px;
    }

    /* ----- CARD PRICE ----- */
    .price-card .plan-price {
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f0f0f5;
    }

    .price-card .plan-price .amount {
        font-family: 'Outfit', sans-serif;
        font-size: 36px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .price-card .plan-price .currency {
        font-size: 20px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .price-card .plan-price .period {
        font-size: 14px;
        color: #6b7a8a;
        font-weight: 500;
    }

    .price-card .plan-price .annual-price {
        font-size: 14px;
        color: #0d8c3c;
        font-weight: 600;
        display: block;
        margin-top: 4px;
    }

    .price-card .plan-price .annual-price i {
        margin-right: 4px;
    }

    /* ----- FEATURES LIST ----- */
    .price-card .features-list {
        list-style: none;
        padding: 0;
        margin: 0 0 20px;
        flex: 1;
    }

    .price-card .features-list li {
        padding: 6px 0;
        font-size: 14px;
        color: #2d3a4a;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.4;
    }

    .price-card .features-list li i {
        color: #0d8c3c;
        font-size: 14px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .price-card .features-list li.limited {
        opacity: 0.5;
    }

    .price-card .features-list li.limited i {
        color: #6b7a8a;
    }

    .price-card .features-list li .highlight-feature {
        color: #0d8c3c;
        font-weight: 600;
    }

    /* ----- CARD BUTTON ----- */
    .price-card .plan-btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        display: inline-block;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .price-card .plan-btn.primary {
        background: #0D452B;
        color: #fff;
    }

    .price-card .plan-btn.primary:hover {
        background: #072e1d;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(13, 69, 43, 0.25);
    }

    .price-card .plan-btn.outline {
        background: transparent;
        color: #0D452B;
        border: 2px solid #0D452B;
    }

    .price-card .plan-btn.outline:hover {
        background: #0D452B;
        color: #fff;
        transform: translateY(-2px);
    }

    .price-card .plan-btn.gold {
        background: linear-gradient(135deg, #C7B68B, #a8946a);
        color: #fff;
    }

    .price-card .plan-btn.gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(199, 182, 139, 0.35);
    }

    .price-card .plan-btn.enterprise {
        background: #1a1a2e;
        color: #fff;
    }

    .price-card .plan-btn.enterprise:hover {
        background: #0d0d1a;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26, 26, 46, 0.25);
    }

    /* ----- CONTACT SALES TEXT ----- */
    .price-card .contact-sales {
        text-align: center;
        margin: 8px 0 0;
        font-size: 13px;
        color: #6b7a8a;
    }

    .price-card .contact-sales a {
        color: #0D452B;
        font-weight: 600;
        text-decoration: underline;
    }

    /* ----- ENTERPRISE CARD (Special) ----- */
    .price-card.enterprise-card {
        background: linear-gradient(145deg, #1a1a2e, #0d0d1a);
        border-color: #2d2d4a;
        color: #fff;
    }

    .price-card.enterprise-card .plan-name {
        color: #fff;
    }
    .price-card.enterprise-card .plan-tagline {
        color: rgba(255, 255, 255, 0.6);
    }
    .price-card.enterprise-card .plan-price .amount {
        color: #fff;
    }
    .price-card.enterprise-card .plan-price .currency {
        color: #fff;
    }
    .price-card.enterprise-card .plan-price .period {
        color: rgba(255, 255, 255, 0.6);
    }
    .price-card.enterprise-card .features-list li {
        color: rgba(255, 255, 255, 0.85);
    }
    .price-card.enterprise-card .features-list li i {
        color: #C7B68B;
    }
    .price-card.enterprise-card .plan-price {
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }
    .price-card.enterprise-card .contact-sales a {
        color: #C7B68B;
    }

    .price-card.enterprise-card .enterprise-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin: 12px 0 16px;
    }

    .price-card.enterprise-card .enterprise-tags span {
        background: rgba(255, 255, 255, 0.06);
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 11px;
        color: rgba(255, 255, 255, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    /* ============================================
       FOUNDING MEMBERS SECTION
    ============================================ */
    .founding-section {
        background: linear-gradient(135deg, #0D452B 0%, #072e1d 100%);
        border-radius: 24px;
        padding: 50px 40px;
        margin: 30px auto 40px;
        max-width: 1200px;
        position: relative;
        overflow: hidden;
    }

    .founding-section::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -20%;
        width: 50%;
        height: 120%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.06) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .founding-section::after {
        content: '★';
        position: absolute;
        font-size: 300px;
        right: -20px;
        bottom: -80px;
        color: rgba(199, 182, 139, 0.03);
        pointer-events: none;
    }

    .founding-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 50px;
        flex-wrap: wrap;
    }

    .founding-text {
        flex: 1.2;
        color: #fff;
    }

    .founding-text .founding-badge {
        display: inline-block;
        background: rgba(245, 166, 35, 0.2);
        color: #f5a623;
        padding: 4px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
        border: 1px solid rgba(245, 166, 35, 0.15);
    }

    .founding-text h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 8px;
        line-height: 1.15;
    }

    .founding-text h2 .highlight {
        color: #f5a623;
    }

    .founding-text p {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 20px;
        max-width: 500px;
    }

    .founding-benefits {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 24px;
        max-width: 500px;
        margin-bottom: 24px;
    }

    .founding-benefits li {
        list-style: none;
        color: rgba(255, 255, 255, 0.85);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 0;
    }

    .founding-benefits li i {
        color: #f5a623;
        font-size: 16px;
    }

    .founding-benefits li .badge-new {
        background: rgba(245, 166, 35, 0.15);
        color: #f5a623;
        font-size: 10px;
        padding: 1px 10px;
        border-radius: 50px;
        font-weight: 700;
        margin-left: 6px;
    }

    .founding-text .btn-gold {
        display: inline-block;
        padding: 16px 40px;
        background: linear-gradient(135deg, #f5a623, #e08e0b);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 8px 30px rgba(245, 166, 35, 0.3);
    }

    .founding-text .btn-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(245, 166, 35, 0.4);
    }

    .founding-counter {
        flex: 0.8;
        text-align: center;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        padding: 30px 20px;
        border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .founding-counter .number {
        font-family: 'Outfit', sans-serif;
        font-size: 56px;
        font-weight: 900;
        color: #f5a623;
        display: block;
        line-height: 1;
    }

    .founding-counter .label {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 8px;
        display: block;
    }

    .founding-counter .progress-bar {
        width: 100%;
        height: 6px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 10px;
        margin-top: 16px;
        overflow: hidden;
    }

    .founding-counter .progress-bar .fill {
        height: 100%;
        background: linear-gradient(90deg, #f5a623, #e08e0b);
        border-radius: 10px;
        width: 42%;
        transition: width 0.5s ease;
    }

    /* ============================================
       FEATURE COMPARISON TABLE
    ============================================ */
    .comparison-section {
        padding: 40px 0 30px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .comparison-section .section-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .comparison-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #0d1b2a;
        margin-bottom: 6px;
    }

    .comparison-section .section-header p {
        color: #6b7a8a;
        font-size: 16px;
    }

    .comparison-table-wrapper {
        overflow-x: auto;
        border-radius: 16px;
        border: 1px solid #e8eaed;
        background: #fff;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.03);
    }

    .comparison-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
        font-size: 14px;
    }

    .comparison-table thead th {
        background: #0D452B;
        color: #fff;
        padding: 16px 20px;
        text-align: left;
        font-weight: 700;
        font-size: 15px;
        white-space: nowrap;
    }

    .comparison-table thead th:first-child {
        border-radius: 16px 0 0 0;
    }
    .comparison-table thead th:last-child {
        border-radius: 0 16px 0 0;
    }

    .comparison-table thead th .sub-text {
        font-weight: 400;
        font-size: 12px;
        opacity: 0.7;
        display: block;
        margin-top: 2px;
    }

    .comparison-table tbody tr {
        border-bottom: 1px solid #f0f0f5;
        transition: background 0.2s ease;
    }

    .comparison-table tbody tr:hover {
        background: #f8fafc;
    }

    .comparison-table tbody tr:last-child {
        border-bottom: none;
    }

    .comparison-table tbody td {
        padding: 14px 20px;
        color: #2d3a4a;
        vertical-align: middle;
    }

    .comparison-table tbody td:first-child {
        font-weight: 600;
        color: #0d1b2a;
    }

    .comparison-table tbody td .check {
        color: #0d8c3c;
        font-size: 18px;
    }

    .comparison-table tbody td .cross {
        color: #d14545;
        font-size: 18px;
    }

    .comparison-table tbody td .limited-text {
        color: #6b7a8a;
        font-size: 13px;
    }

    .comparison-table .highlight-row td {
        background: #fdfcf8;
    }

    /* ============================================
       ADDITIONAL SERVICES
    ============================================ */
    .services-section {
        padding: 30px 0 20px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .services-section .section-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .services-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #0d1b2a;
        margin-bottom: 6px;
    }

    .services-section .section-header p {
        color: #6b7a8a;
        font-size: 16px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .service-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px 20px;
        border: 1px solid #e8eaed;
        transition: all 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        border-color: #C7B68B;
    }

    .service-card .icon {
        font-size: 28px;
        margin-bottom: 12px;
        display: block;
        color: #0D452B;
    }

    .service-card h4 {
        font-size: 16px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 4px;
    }

    .service-card .service-price {
        font-size: 20px;
        font-weight: 800;
        color: #0D452B;
        margin: 8px 0 4px;
    }

    .service-card .service-price small {
        font-size: 13px;
        font-weight: 400;
        color: #6b7a8a;
    }

    .service-card p {
        font-size: 13px;
        color: #6b7a8a;
        line-height: 1.5;
        margin-bottom: 12px;
    }

    .service-card .btn-sm {
        padding: 8px 20px;
        border: 2px solid #0D452B;
        border-radius: 8px;
        background: transparent;
        color: #0D452B;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .service-card .btn-sm:hover {
        background: #0D452B;
        color: #fff;
    }

    /* ============================================
       ROI CALCULATOR
    ============================================ */
    .roi-section {
        background: linear-gradient(135deg, #f8fafc 0%, #e8eaed 100%);
        border-radius: 20px;
        padding: 40px;
        margin: 30px auto 40px;
        max-width: 1200px;
        border: 1px solid #e8eaed;
    }

    .roi-content {
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
    }

    .roi-content h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #0d1b2a;
        margin-bottom: 8px;
    }

    .roi-content p {
        color: #6b7a8a;
        font-size: 16px;
        margin-bottom: 24px;
    }

    .roi-calc {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
        background: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
    }

    .roi-item {
        text-align: center;
        padding: 0 20px;
        border-right: 1px solid #f0f0f5;
    }

    .roi-item:last-child {
        border-right: none;
    }

    .roi-item .label {
        font-size: 13px;
        color: #6b7a8a;
        font-weight: 500;
        display: block;
    }

    .roi-item .value {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #0d1b2a;
        display: block;
        margin: 4px 0;
    }

    .roi-item .value.gold {
        color: #C7B68B;
    }

    .roi-item .value.green {
        color: #0d8c3c;
    }

    .roi-item .sub {
        font-size: 13px;
        color: #6b7a8a;
    }

    .roi-result {
        margin-top: 24px;
        padding: 20px 30px;
        background: linear-gradient(135deg, #0D452B, #072e1d);
        border-radius: 12px;
        color: #fff;
    }

    .roi-result .big-number {
        font-family: 'Outfit', sans-serif;
        font-size: 48px;
        font-weight: 900;
        color: #f5a623;
        display: block;
    }

    .roi-result .desc {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.8);
        margin-top: 4px;
    }

    /* ============================================
       TESTIMONIALS
    ============================================ */
    .testimonials-section {
        padding: 40px 0 20px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .testimonials-section .section-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .testimonials-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #0d1b2a;
        margin-bottom: 6px;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .testimonial-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px 24px;
        border: 1px solid #e8eaed;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    }

    .testimonial-card .stars {
        color: #f5a623;
        font-size: 14px;
        margin-bottom: 12px;
        letter-spacing: 2px;
    }

    .testimonial-card blockquote {
        font-size: 15px;
        color: #2d3a4a;
        line-height: 1.7;
        font-style: italic;
        margin-bottom: 16px;
    }

    .testimonial-card .author {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .testimonial-card .author .avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #C7B68B, #a8946a);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 16px;
        flex-shrink: 0;
    }

    .testimonial-card .author .name {
        font-weight: 700;
        font-size: 14px;
        color: #0d1b2a;
    }

    .testimonial-card .author .role {
        font-size: 13px;
        color: #6b7a8a;
        display: block;
    }

    /* ============================================
       FAQ SECTION
    ============================================ */
    .faq-section {
        padding: 40px 0 30px;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .faq-section .section-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .faq-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #0d1b2a;
        margin-bottom: 6px;
    }

    .faq-item {
        border-bottom: 1px solid #f0f0f5;
        padding: 16px 0;
    }

    .faq-item:last-child {
        border-bottom: none;
    }

    .faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        padding: 4px 0;
        user-select: none;
    }

    .faq-question h4 {
        font-size: 16px;
        font-weight: 600;
        color: #0d1b2a;
    }

    .faq-question i {
        color: #6b7a8a;
        transition: transform 0.3s ease;
        font-size: 18px;
    }

    .faq-question.active i {
        transform: rotate(180deg);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        padding: 0 0 0 0;
    }

    .faq-answer.open {
        max-height: 300px;
        padding: 8px 0 4px;
    }

    .faq-answer p {
        color: #6b7a8a;
        font-size: 15px;
        line-height: 1.7;
    }

    /* ============================================
       FINAL CTA
    ============================================ */
    .final-cta {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        border-radius: 24px;
        padding: 60px 40px;
        margin: 30px auto 50px;
        max-width: 1200px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .final-cta::before {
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

    .final-cta .cta-content {
        position: relative;
        z-index: 1;
    }

    .final-cta h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .final-cta p {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 30px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .final-cta .cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .final-cta .cta-buttons .btn {
        padding: 16px 36px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .final-cta .cta-buttons .btn-white {
        background: #fff;
        color: #0D452B;
        border: none;
    }

    .final-cta .cta-buttons .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(255, 255, 255, 0.2);
    }

    .final-cta .cta-buttons .btn-outline-white {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .final-cta .cta-buttons .btn-outline-white:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: #fff;
        transform: translateY(-3px);
    }

    .final-cta .cta-buttons .btn-gold {
        background: linear-gradient(135deg, #C7B68B, #a8946a);
        color: #fff;
        border: none;
    }

    .final-cta .cta-buttons .btn-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    /* ============================================
       RESPONSIVE
    ============================================ */

    @media (max-width: 1200px) {
        .pricing-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .services-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .testimonials-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 992px) {
        .pricing-grid {
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .price-card.popular {
            transform: scale(1);
        }
        .price-card.popular:hover {
            transform: translateY(-8px);
        }
        .founding-content {
            flex-direction: column;
            text-align: center;
        }
        .founding-text p {
            max-width: 100%;
        }
        .founding-benefits {
            max-width: 100%;
        }
        .founding-text .btn-gold {
            width: 100%;
            text-align: center;
        }
        .founding-counter {
            width: 100%;
        }
        .roi-calc {
            flex-direction: column;
            align-items: center;
        }
        .roi-item {
            border-right: none;
            border-bottom: 1px solid #f0f0f5;
            padding: 12px 0;
            width: 100%;
        }
        .roi-item:last-child {
            border-bottom: none;
        }
        .services-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 768px) {
        .pricing-hero-content h1 {
            font-size: 32px;
        }
        .pricing-hero-content p {
            font-size: 16px;
        }

        .pricing-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 0 12px;
        }

        .price-card {
            padding: 20px 14px 18px;
        }
        .price-card .plan-name {
            font-size: 17px;
        }
        .price-card .plan-price .amount {
            font-size: 28px;
        }
        .price-card .features-list li {
            font-size: 13px;
        }

        .comparison-table thead th,
        .comparison-table tbody td {
            padding: 10px 14px;
            font-size: 13px;
        }
        .comparison-table {
            min-width: 500px;
        }

        .founding-section {
            padding: 30px 20px;
            margin: 20px 12px;
        }
        .founding-text h2 {
            font-size: 26px;
        }
        .founding-benefits {
            grid-template-columns: 1fr;
        }
        .founding-counter .number {
            font-size: 40px;
        }

        .final-cta {
            padding: 40px 20px;
            margin: 20px 12px 30px;
        }
        .final-cta h2 {
            font-size: 26px;
        }
        .final-cta .cta-buttons .btn {
            width: 100%;
            text-align: center;
        }

        .services-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .service-card {
            padding: 18px 14px;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }

        .roi-section {
            padding: 24px 16px;
            margin: 20px 12px;
        }
        .roi-content h2 {
            font-size: 24px;
        }
        .roi-result .big-number {
            font-size: 32px;
        }

        .faq-section {
            padding: 0 12px;
        }
        .faq-question h4 {
            font-size: 14px;
        }

        .comparison-section {
            padding: 0 12px;
        }
        .comparison-section .section-header h2 {
            font-size: 24px;
        }
    }

    @media (max-width: 480px) {
        .pricing-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }
        .pricing-hero-content h1 {
            font-size: 26px;
        }
        .pricing-hero {
            padding: 40px 0 30px;
        }
        .pricing-toggle {
            flex-wrap: wrap;
            gap: 10px;
        }
        .price-card .plan-price .amount {
            font-size: 28px;
        }

        .services-grid {
            grid-template-columns: 1fr;
        }

        .founding-text h2 {
            font-size: 22px;
        }
        .founding-section {
            padding: 24px 16px;
        }

        .final-cta h2 {
            font-size: 22px;
        }

        .comparison-table-wrapper {
            border-radius: 12px;
        }
        .comparison-table thead th,
        .comparison-table tbody td {
            padding: 8px 10px;
            font-size: 12px;
        }
        .comparison-table {
            min-width: 400px;
        }
    }
</style>

<!-- ==========================================
   FOUNDING MEMBERS BANNER
========================================== -->
<div class="founding-banner">
    <i class="fa-solid fa-bolt"></i>
    LIMITED OFFER: Join as a Founding Member and receive a
    <span>40% lifetime discount</span>
    Only 100 spots available.
    <i class="fa-solid fa-fire"></i>
</div>

<!-- ==========================================
   PRICING PAGE
========================================== -->
<section class="pricing-page">

    <!-- HERO SECTION -->
    <div class="pricing-hero">
        <div class="pricing-hero-content">
            <div class="badge">
                <i class="fa-solid fa-crown"></i> Trusted by 10,000+ professionals
            </div>
            <h1>Simple Pricing. <span class="highlight">Built For Every Stage</span> Of Construction.</h1>
            <p>Whether you're building a home, growing your business, or managing large construction projects, BuildWise has a plan designed for you.</p>

            <!-- Pricing Toggle -->
            <div class="pricing-toggle">
                <span class="toggle-label active" id="monthlyLabel">Monthly</span>
                <div class="toggle-switch" id="toggleSwitch" onclick="togglePricing()">
                    <div class="toggle-slider"></div>
                </div>
                <span class="toggle-label" id="annualLabel">Annual <span class="save-badge">Save 20%</span></span>
            </div>
        </div>
    </div>

    <!-- PRICING CARDS -->
    <div class="pricing-cards">
        <div class="pricing-grid" id="pricingGrid">

            <!-- FREE PLAN -->
            <div class="price-card">
                <div class="plan-name">BuildWise Free</div>
                <div class="plan-tagline">Perfect for homeowners and first-time users.</div>
                <div class="plan-price">
                    <span class="currency">₦</span>
                    <span class="amount" data-monthly="0" data-annual="0">0</span>
                    <span class="period">/month</span>
                </div>
                <ul class="features-list">
                    <li><i class="fa-solid fa-check"></i> Access to supplier directory</li>
                    <li><i class="fa-solid fa-check"></i> Limited material price updates</li>
                    <li><i class="fa-solid fa-check"></i> 3 quote requests/month</li>
                    <li><i class="fa-solid fa-check"></i> Basic cost calculator</li>
                    <li><i class="fa-solid fa-check"></i> Save up to 5 businesses</li>
                    <li><i class="fa-solid fa-check"></i> 20 AI questions/month</li>
                    <li class="limited"><i class="fa-solid fa-xmark"></i> No business profile</li>
                    <li class="limited"><i class="fa-solid fa-xmark"></i> No verification</li>
                    <li class="limited"><i class="fa-solid fa-xmark"></i> No advanced analytics</li>
                </ul>
                <a href="#" class="plan-btn outline">Get Started Free</a>
            </div>

            <!-- STARTER PLAN -->
            <div class="price-card">
                <div class="plan-name">BuildWise Starter</div>
                <div class="plan-tagline">Best for small suppliers and contractors.</div>
                <div class="plan-price">
                    <span class="currency">₦</span>
                    <span class="amount" data-monthly="15000" data-annual="150000">15,000</span>
                    <span class="period">/month</span>
                    <span class="annual-price" style="display:none;">
                        <i class="fa-solid fa-check-circle"></i> ₦150,000/year
                    </span>
                </div>
                <ul class="features-list">
                    <li><i class="fa-solid fa-check"></i> Business Profile</li>
                    <li><i class="fa-solid fa-check"></i> Up to 30 Products</li>
                    <li><i class="fa-solid fa-check"></i> Business Gallery</li>
                    <li><i class="fa-solid fa-check"></i> WhatsApp Integration</li>
                    <li><i class="fa-solid fa-check"></i> Google Maps Integration</li>
                    <li><i class="fa-solid fa-check"></i> 5 Quote Requests/Month</li>
                    <li><i class="fa-solid fa-check"></i> Basic Analytics</li>
                    <li><i class="fa-solid fa-check"></i> Customer Reviews</li>
                </ul>
                <a href="#" class="plan-btn primary">Start Growing</a>
            </div>

            <!-- GROWTH PRO (MOST POPULAR) -->
            <div class="price-card popular">
                <div class="popular-badge">⭐ Most Popular</div>
                <div class="plan-name">BuildWise Growth Pro</div>
                <div class="plan-tagline">Built for businesses serious about growth.</div>
                <div class="plan-price">
                    <span class="currency">₦</span>
                    <span class="amount" data-monthly="50000" data-annual="500000">50,000</span>
                    <span class="period">/month</span>
                    <span class="annual-price" style="display:none;">
                        <i class="fa-solid fa-check-circle"></i> ₦500,000/year
                    </span>
                </div>
                <ul class="features-list">
                    <li><i class="fa-solid fa-check"></i> Everything in Starter</li>
                    <li><i class="fa-solid fa-check"></i> <span class="highlight-feature">Verified Badge</span></li>
                    <li><i class="fa-solid fa-check"></i> <span class="highlight-feature">Unlimited Products</span></li>
                    <li><i class="fa-solid fa-check"></i> <span class="highlight-feature">Unlimited Quotes</span></li>
                    <li><i class="fa-solid fa-check"></i> Advanced Analytics</li>
                    <li><i class="fa-solid fa-check"></i> AI Business Assistant</li>
                    <li><i class="fa-solid fa-check"></i> Digital Catalogue</li>
                    <li><i class="fa-solid fa-check"></i> Priority Support</li>
                    <li><i class="fa-solid fa-check"></i> Featured Placement</li>
                    <li><i class="fa-solid fa-check"></i> QR Code Profile</li>
                </ul>
                <a href="#" class="plan-btn gold">Upgrade To Growth Pro</a>
            </div>

            <!-- MARKET LEADER -->
            <div class="price-card">
                <div class="plan-name">BuildWise Market Leader</div>
                <div class="plan-tagline">Designed for established businesses.</div>
                <div class="plan-price">
                    <span class="currency">₦</span>
                    <span class="amount" data-monthly="150000" data-annual="1500000">150,000</span>
                    <span class="period">/month</span>
                    <span class="annual-price" style="display:none;">
                        <i class="fa-solid fa-check-circle"></i> ₦1,500,000/year
                    </span>
                </div>
                <ul class="features-list">
                    <li><i class="fa-solid fa-check"></i> Everything in Growth Pro</li>
                    <li><i class="fa-solid fa-check"></i> <span class="highlight-feature">Multi-Branch Management</span></li>
                    <li><i class="fa-solid fa-check"></i> <span class="highlight-feature">Unlimited Team Members</span></li>
                    <li><i class="fa-solid fa-check"></i> CRM Tools</li>
                    <li><i class="fa-solid fa-check"></i> Dedicated Account Manager</li>
                    <li><i class="fa-solid fa-check"></i> Premium Placement</li>
                    <li><i class="fa-solid fa-check"></i> API Access</li>
                    <li><i class="fa-solid fa-check"></i> Advanced Reporting</li>
                    <li><i class="fa-solid fa-check"></i> Enterprise Support</li>
                </ul>
                <a href="#" class="plan-btn primary">Become A Market Leader</a>
            </div>

            <!-- ENTERPRISE -->
            <div class="price-card enterprise-card">
                <div class="plan-name">BuildWise Enterprise</div>
                <div class="plan-tagline">Custom solutions for large organizations.</div>
                <div class="enterprise-tags">
                    <span>Dangote Cement</span>
                    <span>BUA Cement</span>
                    <span>Lafarge</span>
                    <span>Julius Berger</span>
                    <span>CCECC</span>
                    <span>Government Agencies</span>
                </div>
                <div class="plan-price">
                    <span style="font-size:24px; font-weight:800; color:#fff;">Contact Sales</span>
                    <span class="period" style="display:block; color:rgba(255,255,255,0.5); font-size:14px;">Custom pricing available</span>
                </div>
                <ul class="features-list">
                    <li><i class="fa-solid fa-check"></i> Dedicated Infrastructure</li>
                    <li><i class="fa-solid fa-check"></i> Enterprise APIs</li>
                    <li><i class="fa-solid fa-check"></i> Procurement Solutions</li>
                    <li><i class="fa-solid fa-check"></i> Market Intelligence</li>
                    <li><i class="fa-solid fa-check"></i> Custom AI Models</li>
                    <li><i class="fa-solid fa-check"></i> White Label Options</li>
                    <li><i class="fa-solid fa-check"></i> Dedicated Support Team</li>
                </ul>
                <a href="#" class="plan-btn enterprise">Speak With Sales</a>
                <div class="contact-sales">
                    or call <a href="tel:+234800BUILDWISE">+234 800 BUILDWISE</a>
                </div>
            </div>

        </div>
    </div>

    <!-- FOUNDING MEMBERS SECTION -->
    <div class="founding-section">
        <div class="founding-content">
            <div class="founding-text">
                <div class="founding-badge">
                    <i class="fa-solid fa-crown"></i> Limited Spots Available
                </div>
                <h2>Become One Of The First <span class="highlight">100 Founding Members</span></h2>
                <p>Join an exclusive group of industry leaders shaping the future of construction in Africa.</p>
                <ul class="founding-benefits">
                    <li><i class="fa-solid fa-bolt"></i> 40% Lifetime Discount <span class="badge-new">Exclusive</span></li>
                    <li><i class="fa-solid fa-medal"></i> Founding Member Badge</li>
                    <li><i class="fa-solid fa-shield-check"></i> Priority Verification</li>
                    <li><i class="fa-solid fa-rocket"></i> Early Feature Access</li>
                    <li><i class="fa-solid fa-users"></i> Invitation to BuildWise Events</li>
                </ul>
                <a href="#" class="btn-gold">
                    <i class="fa-solid fa-crown"></i> Claim My Founding Member Spot
                </a>
            </div>
            <div class="founding-counter">
                <span class="number">42</span>
                <span class="label">of 100 spots claimed</span>
                <div class="progress-bar">
                    <div class="fill" style="width: 42%;"></div>
                </div>
                <span style="font-size:12px; color:rgba(255,255,255,0.3); margin-top:12px; display:block;">
                    Hurry — only 58 spots remaining
                </span>
            </div>
        </div>
    </div>

    <!-- FEATURE COMPARISON TABLE -->
    <div class="comparison-section">
        <div class="section-header">
            <h2>Compare Plans</h2>
            <p>Find the perfect plan for your business needs</p>
        </div>
        <div class="comparison-table-wrapper">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th>Features</th>
                        <th>Free <span class="sub-text">Homeowner</span></th>
                        <th>Starter <span class="sub-text">Small Business</span></th>
                        <th>Growth Pro <span class="sub-text">Growing Business</span></th>
                        <th>Market Leader <span class="sub-text">Established</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Supplier Directory</td>
                        <td><span class="check">✓</span></td>
                        <td><span class="check">✓</span></td>
                        <td><span class="check">✓</span></td>
                        <td><span class="check">✓</span></td>
                    </tr>
                    <tr>
                        <td>AI Access</td>
                        <td><span class="limited-text">Limited (20/mo)</span></td>
                        <td><span class="check">✓</span></td>
                        <td><span class="check">✓</span></td>
                        <td><span class="check">✓</span></td>
                    </tr>
                    <tr>
                        <td>Products</td>
                        <td><span class="cross">✗</span></td>
                        <td>30</td>
                        <td><span class="check">✓</span> Unlimited</td>
                        <td><span class="check">✓</span> Unlimited</td>
                    </tr>
                    <tr>
                        <td>Verification</td>
                        <td><span class="cross">✗</span></td>
                        <td><span class="cross">✗</span></td>
                        <td><span class="check">✓</span></td>
                        <td><span class="check">✓</span></td>
                    </tr>
                    <tr>
                        <td>Analytics</td>
                        <td><span class="cross">✗</span></td>
                        <td>Basic</td>
                        <td>Advanced</td>
                        <td>Enterprise</td>
                    </tr>
                    <tr>
                        <td>Quotes</td>
                        <td>3/month</td>
                        <td>5/month</td>
                        <td><span class="check">✓</span> Unlimited</td>
                        <td><span class="check">✓</span> Unlimited</td>
                    </tr>
                    <tr>
                        <td>Team Members</td>
                        <td><span class="cross">✗</span></td>
                        <td><span class="cross">✗</span></td>
                        <td><span class="cross">✗</span></td>
                        <td><span class="check">✓</span> Unlimited</td>
                    </tr>
                    <tr class="highlight-row">
                        <td><strong>Best For</strong></td>
                        <td>Homeowners</td>
                        <td>Startups</td>
                        <td><strong>Growing Businesses</strong></td>
                        <td>Enterprises</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ADDITIONAL SERVICES -->
    <div class="services-section">
        <div class="section-header">
            <h2>Additional Services</h2>
            <p>Enhance your presence with our premium services</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <span class="icon">🔒</span>
                <h4>Business Verification</h4>
                <div class="service-price">₦50,000</div>
                <p>Get verified and build trust with customers</p>
                <button class="btn-sm">Get Verified</button>
            </div>
            <div class="service-card">
                <span class="icon">📱</span>
                <h4>Social Media Management</h4>
                <div class="service-price">₦150,000 <small>/month</small></div>
                <p>Professional social media management for your business</p>
                <button class="btn-sm">Learn More</button>
            </div>
            <div class="service-card">
                <span class="icon">📈</span>
                <h4>SEO Services</h4>
                <div class="service-price">₦200,000 <small>/month</small></div>
                <p>Rank higher and get found by more customers</p>
                <button class="btn-sm">Learn More</button>
            </div>
            <div class="service-card">
                <span class="icon">💻</span>
                <h4>Website Development</h4>
                <div class="service-price">From ₦250,000</div>
                <p>Professional website design for your construction business</p>
                <button class="btn-sm">Get Started</button>
            </div>
            <div class="service-card">
                <span class="icon">📱</span>
                <h4>Mobile App Development</h4>
                <div class="service-price">From ₦3,000,000</div>
                <p>Custom mobile app for your business</p>
                <button class="btn-sm">Learn More</button>
            </div>
            <div class="service-card">
                <span class="icon">⭐</span>
                <h4>Featured Listing</h4>
                <div class="service-price">₦75,000 <small>/month</small></div>
                <p>Get featured at the top of search results</p>
                <button class="btn-sm">Feature My Business</button>
            </div>
            <div class="service-card">
                <span class="icon">📢</span>
                <h4>Meta Ads Management</h4>
                <div class="service-price">₦100,000 <small>/month</small></div>
                <p>Professional Facebook & Instagram ad management</p>
                <button class="btn-sm">Learn More</button>
            </div>
            <div class="service-card">
                <span class="icon">🖼️</span>
                <h4>Homepage Banner</h4>
                <div class="service-price">₦250,000 <small>/month</small></div>
                <p>Premium banner placement on our homepage</p>
                <button class="btn-sm">Book Now</button>
            </div>
        </div>
    </div>

    <!-- ROI CALCULATOR -->
    <div class="roi-section">
        <div class="roi-content">
            <h2>One Customer Can Pay For Your Subscription</h2>
            <p>See the real return on investment with BuildWise</p>
            <div class="roi-calc">
                <div class="roi-item">
                    <span class="label">Growth Pro</span>
                    <span class="value gold">₦50,000</span>
                    <span class="sub">per month</span>
                </div>
                <div class="roi-item">
                    <span class="label">Average Profit Per Sale</span>
                    <span class="value green">₦100,000</span>
                    <span class="sub">per customer</span>
                </div>
                <div class="roi-item" style="border-right: none;">
                    <span class="label">Return On Investment</span>
                    <span class="value" style="color:#f5a623;">2×</span>
                    <span class="sub">1 customer = 2× ROI</span>
                </div>
            </div>
            <div class="roi-result">
                <span class="big-number">1 <span style="font-size:24px; font-weight:400; color:rgba(255,255,255,0.6);">customer =</span> 2× <span style="font-size:24px; font-weight:400; color:rgba(255,255,255,0.6);">return on investment</span></span>
                <span class="desc">That means just ONE new customer covers your entire subscription!</span>
            </div>
        </div>
    </div>

    <!-- TESTIMONIALS -->
    <div class="testimonials-section">
        <div class="section-header">
            <h2>What Our Members Say</h2>
            <p>Real stories from real businesses</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote>"BuildWise helped us reach customers we never would have found through traditional channels."</blockquote>
                <div class="author">
                    <div class="avatar">KO</div>
                    <div>
                        <span class="name">Kola Ogunlade</span>
                        <span class="role">Ogunlade & Sons Construction</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote>"The Verified Badge significantly increased customer trust and our conversion rate doubled."</blockquote>
                <div class="author">
                    <div class="avatar">CA</div>
                    <div>
                        <span class="name">Chidi Amaechi</span>
                        <span class="role">Amaechi Building Supplies</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote>"We recovered our subscription cost within the first week of joining BuildWise."</blockquote>
                <div class="author">
                    <div class="avatar">FE</div>
                    <div>
                        <span class="name">Folake Ezeh</span>
                        <span class="role">Ezeh Properties Ltd</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ SECTION -->
    <div class="faq-section">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Everything you need to know about BuildWise</p>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h4>Why should I pay for BuildWise?</h4>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>BuildWise helps businesses gain visibility, generate qualified leads, and build trust with customers. Our verified businesses report up to 3× more inquiries and 2× higher conversion rates compared to free listings.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h4>Can I upgrade anytime?</h4>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>Yes. You can upgrade or downgrade at any time. Changes take effect immediately, and we'll prorate your billing accordingly.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h4>Do you offer refunds?</h4>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>Yes, in accordance with our refund policy. We offer a 14-day money-back guarantee for all paid plans. If you're not satisfied, we'll refund your subscription in full.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h4>How does verification work?</h4>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>Our team verifies businesses through documentation (CAC, business registration, tax ID) and, where applicable, physical visits to ensure authenticity. The process typically takes 2-3 business days.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h4>Is there a free trial?</h4>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>Yes! All new business accounts receive a 14-day trial of premium features. No credit card required. Start your trial today and experience the full power of BuildWise.</p>
            </div>
        </div>
    </div>

    <!-- FINAL CTA -->
    <div class="final-cta">
        <div class="cta-content">
            <h2>Ready To Grow Your Construction Business?</h2>
            <p>Join the businesses building their future with BuildWise Africa.</p>
            <div class="cta-buttons">
                <a href="#" class="btn btn-white">Start Free</a>
                <a href="#" class="btn btn-gold">Compare Plans</a>
                <a href="#" class="btn btn-outline-white">Contact Sales</a>
            </div>
        </div>
    </div>

</section>

<script>
    // ============================================
    // PRICING TOGGLE (Monthly/Annual)
    // ============================================
    let isAnnual = false;

    function togglePricing() {
        isAnnual = !isAnnual;
        const toggle = document.getElementById('toggleSwitch');
        const monthlyLabel = document.getElementById('monthlyLabel');
        const annualLabel = document.getElementById('annualLabel');

        // Toggle switch
        toggle.classList.toggle('active');

        // Update labels
        monthlyLabel.classList.toggle('active', !isAnnual);
        annualLabel.classList.toggle('active', isAnnual);

        // Update all prices
        document.querySelectorAll('.price-card .plan-price .amount').forEach(el => {
            const monthly = parseInt(el.dataset.monthly);
            const annual = parseInt(el.dataset.annual);

            if (isAnnual) {
                el.textContent = annual.toLocaleString();
                const period = el.closest('.plan-price').querySelector('.period');
                if (period) period.textContent = '/year';
                // Show annual price line
                const annualPrice = el.closest('.plan-price').querySelector('.annual-price');
                if (annualPrice) annualPrice.style.display = 'block';
            } else {
                el.textContent = monthly.toLocaleString();
                const period = el.closest('.plan-price').querySelector('.period');
                if (period) period.textContent = '/month';
                const annualPrice = el.closest('.plan-price').querySelector('.annual-price');
                if (annualPrice) annualPrice.style.display = 'none';
            }
        });

        // Handle free plan (always 0)
        document.querySelectorAll('.price-card .plan-price .amount').forEach(el => {
            if (parseInt(el.dataset.monthly) === 0 && parseInt(el.dataset.annual) === 0) {
                el.textContent = '0';
                const period = el.closest('.plan-price').querySelector('.period');
                if (period) period.textContent = isAnnual ? '/year' : '/month';
            }
        });
    }

    // ============================================
    // FAQ TOGGLE
    // ============================================
    function toggleFaq(element) {
        const answer = element.nextElementSibling;
        const icon = element.querySelector('i');

        // Close all other FAQs
        document.querySelectorAll('.faq-answer').forEach(el => {
            if (el !== answer) {
                el.classList.remove('open');
                el.previousElementSibling.querySelector('i').classList.remove('fa-chevron-up');
                el.previousElementSibling.querySelector('i').classList.add('fa-chevron-down');
            }
        });

        // Toggle current
        answer.classList.toggle('open');
        if (answer.classList.contains('open')) {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }

    // Open first FAQ by default
    document.addEventListener('DOMContentLoaded', function() {
        const firstFaq = document.querySelector('.faq-item .faq-answer');
        if (firstFaq) {
            firstFaq.classList.add('open');
            const icon = firstFaq.previousElementSibling.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        }
    });
</script>

@endsection