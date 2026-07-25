@extends('layouts.app')

@section('title', 'Marketplace - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    MARKETPLACE PAGE - FULLY RESPONSIVE
    ============================================ */
    :root {
        --bw-primary: #0D452B;
        --bw-primary-dark: #072e1d;
        --bw-accent: #C7B68B;
        --bw-accent-dark: #a8946a;
        --bw-white: #FDFDFD;
        --bw-cream: #F8F6F0;
        --bw-slate: #6B7A8A;
        --bw-charcoal: #1E1E2A;
        --bw-success: #0d8c3c;
        --bw-warning: #f5a623;
        --bw-danger: #dc2626;
        --bw-info: #3b82f6;
        --bw-shadow: 0 2px 16px rgba(0,0,0,0.04);
        --bw-shadow-hover: 0 12px 48px rgba(0,0,0,0.08);
        --bw-radius: 16px;
        --bw-radius-sm: 10px;
        --bw-transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .marketplace {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HERO SECTION - FULLY RESPONSIVE FIXED
    ============================================ */
    .mp-hero {
        background: linear-gradient(145deg, var(--bw-primary) 0%, var(--bw-primary-dark) 100%);
        border-radius: var(--bw-radius);
        padding: clamp(28px, 5vw, 60px) clamp(16px, 4vw, 48px);
        margin: 0 0 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .mp-hero::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 50%;
        height: 150%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.06) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .mp-hero-content {
        position: relative;
        z-index: 1;
    }

    .mp-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(22px, 4.5vw, 48px);
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: -0.02em;
        line-height: 1.1;
    }

    .mp-hero .sub {
        font-size: clamp(14px, 1.4vw, 22px);
        opacity: 0.85;
        margin-bottom: clamp(18px, 3vw, 28px);
        font-weight: 400;
        line-height: 1.5;
    }

    /* ===== SEARCH BAR - FULLY RESPONSIVE FIXED ===== */
    .mp-search {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        background: #fff;
        border-radius: 60px;
        padding: 6px;
        align-items: center;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        transition: var(--bw-transition);
    }

    .mp-search .search-icon {
        color: var(--bw-charcoal);
        padding-left: 18px;
        font-size: 18px;
        opacity: 0.4;
        flex-shrink: 0;
    }

    .mp-search input {
        flex: 1 1 160px;
        border: none;
        padding: 14px 8px;
        font-size: 16px;
        background: transparent;
        outline: none;
        min-width: 100px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--bw-charcoal);
    }

    .mp-search input::placeholder {
        color: #a0b0c0;
    }

    .mp-search .btn-search {
        background: var(--bw-accent);
        border: none;
        border-radius: 40px;
        padding: 12px 28px;
        font-weight: 700;
        color: var(--bw-primary-dark);
        font-size: 16px;
        cursor: pointer;
        transition: var(--bw-transition);
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        font-family: 'Plus Jakarta Sans', sans-serif;
        flex-shrink: 0;
    }

    .mp-search .btn-search:hover {
        background: var(--bw-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    /* Quick Categories */
    .mp-categories {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 10px;
        margin-top: 18px;
        align-items: center;
        justify-content: center;
    }

    .mp-categories span {
        background: rgba(255,255,255,0.08);
        padding: 5px 16px;
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,0.06);
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
        font-size: clamp(12px, 1.2vw, 14px);
        color: rgba(255,255,255,0.8);
        white-space: nowrap;
    }

    .mp-categories span:hover {
        background: rgba(255,255,255,0.15);
        color: #fff;
        transform: translateY(-2px);
    }

    .mp-categories i {
        margin-right: 4px;
        font-size: 11px;
    }

    /* ============================================
    STATS BAR - RESPONSIVE
    ============================================ */
    .mp-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 12px;
        margin: -12px 0 24px;
        padding: 0 4px;
    }

    .mp-stats .stat-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 14px 12px;
        text-align: center;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
    }

    .mp-stats .stat-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
        box-shadow: var(--bw-shadow-hover);
    }

    .mp-stats .stat-card .stat-number {
        font-size: clamp(18px, 2.5vw, 24px);
        font-weight: 800;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .mp-stats .stat-card .stat-label {
        font-size: clamp(11px, 1vw, 13px);
        color: var(--bw-slate);
        font-weight: 600;
    }

    /* ============================================
    FILTERS + PRODUCTS LAYOUT - RESPONSIVE
    ============================================ */
    .mp-layout {
        display: flex;
        gap: 24px;
        margin-top: 8px;
    }

    /* FILTER SIDEBAR - RESPONSIVE */
    .mp-filters {
        flex: 0 0 260px;
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 20px 16px 24px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        height: fit-content;
        position: sticky;
        top: 20px;
        transition: var(--bw-transition);
    }

    .mp-filters:hover {
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .mp-filters .filter-header {
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .mp-filters .filter-header i {
        color: var(--bw-accent);
    }

    .filter-group {
        margin-bottom: 18px;
    }

    .filter-group .label {
        font-weight: 700;
        font-size: 11px;
        color: var(--bw-slate);
        margin-bottom: 8px;
        display: block;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .filter-group .filter-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 5px 0;
        font-size: clamp(13px, 1vw, 14px);
        color: var(--bw-charcoal);
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
    }

    .filter-group .filter-item i {
        width: 18px;
        color: var(--bw-slate);
        font-size: 14px;
        flex-shrink: 0;
    }

    .filter-group .filter-item:hover {
        color: var(--bw-primary);
        transform: translateX(4px);
    }

    .filter-group .filter-item.active {
        color: var(--bw-primary);
    }

    .filter-group .filter-item.active i {
        color: var(--bw-accent);
    }

    .filter-divider {
        border: none;
        border-top: 2px solid #f0f2f5;
        margin: 14px 0;
    }

    /* ============================================
    PRODUCTS AREA - RESPONSIVE
    ============================================ */
    .mp-products {
        flex: 1;
        min-width: 0;
    }

    .mp-products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .mp-products-header h2 {
        font-size: clamp(18px, 2vw, 24px);
        font-weight: 800;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
    }

    .mp-products-header .sort {
        font-size: clamp(12px, 1vw, 14px);
        color: var(--bw-slate);
        background: #fff;
        padding: 6px 16px;
        border-radius: 30px;
        border: 1px solid #dce2ea;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
        white-space: nowrap;
    }

    .mp-products-header .sort:hover {
        border-color: var(--bw-accent);
    }

    /* ============================================
    PRODUCT CARDS - RESPONSIVE
    ============================================ */
    .mp-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .mp-product-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 16px 16px 18px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #ebeff4;
        transition: var(--bw-transition);
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .mp-product-card:hover {
        transform: translateY(-4px);
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .mp-product-card .product-image {
        background: linear-gradient(135deg, #eef2f6, #dce3ea);
        border-radius: var(--bw-radius-sm);
        height: clamp(120px, 20vw, 160px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(32px, 5vw, 48px);
        color: var(--bw-slate);
        margin-bottom: 12px;
        transition: var(--bw-transition);
    }

    .mp-product-card:hover .product-image {
        background: linear-gradient(135deg, #e8edf2, #d0d8e0);
    }

    .mp-product-card .product-name {
        font-weight: 700;
        font-size: clamp(14px, 1.2vw, 16px);
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
        line-height: 1.3;
    }

    .mp-product-card .product-price {
        font-size: clamp(17px, 1.5vw, 20px);
        font-weight: 800;
        color: var(--bw-primary);
        margin: 4px 0 4px;
        font-family: 'Outfit', sans-serif;
    }

    .mp-product-card .product-supplier {
        font-size: clamp(11px, 1vw, 13px);
        color: var(--bw-slate);
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .mp-product-card .product-supplier i {
        color: var(--bw-accent);
    }

    .mp-product-card .product-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 4px 0 8px;
        font-size: clamp(11px, 1vw, 13px);
        flex-wrap: wrap;
    }

    .mp-product-card .product-meta .verified {
        color: var(--bw-success);
        font-weight: 600;
    }

    .mp-product-card .product-meta .rating {
        color: #f5b342;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .mp-product-card .product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
        border-top: 1px solid #edf2f7;
        padding-top: 12px;
    }

    .mp-product-card .product-actions .btn {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: clamp(10px, 0.9vw, 12px);
        font-weight: 600;
        border: none;
        background: #f0f4f9;
        color: var(--bw-charcoal);
        cursor: pointer;
        transition: var(--bw-transition);
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        flex: 1 1 auto;
        justify-content: center;
        min-width: 60px;
    }

    .mp-product-card .product-actions .btn-primary {
        background: var(--bw-primary);
        color: #fff;
    }

    .mp-product-card .product-actions .btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(13, 69, 43, 0.2);
    }

    .mp-product-card .product-actions .btn-outline {
        background: transparent;
        border: 1px solid #d0d8e0;
    }

    .mp-product-card .product-actions .btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
        transform: translateY(-2px);
    }

    .mp-product-card .product-actions .btn-whatsapp {
        background: #25d366;
        color: #fff;
    }

    .mp-product-card .product-actions .btn-whatsapp:hover {
        background: #1ebe5a;
        transform: translateY(-2px);
    }

    .mp-product-card .save-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255,255,255,0.9);
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--bw-transition);
        color: var(--bw-slate);
        font-size: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .mp-product-card .save-btn:hover {
        background: #fff;
        color: var(--bw-danger);
        transform: scale(1.1);
    }

    .mp-product-card .save-btn.saved {
        color: var(--bw-danger);
    }

    /* ============================================
    SECTION STYLES - RESPONSIVE
    ============================================ */
    .mp-section-title {
        font-size: clamp(20px, 2.5vw, 26px);
        font-weight: 800;
        margin: 36px 0 16px;
        color: var(--bw-charcoal);
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Outfit', sans-serif;
        flex-wrap: wrap;
    }

    .mp-section-title i {
        color: var(--bw-accent);
        font-size: clamp(18px, 2vw, 24px);
    }

    .mp-carousel {
        display: flex;
        gap: 14px;
        overflow-x: auto;
        padding: 4px 2px 14px;
        scrollbar-width: thin;
        scrollbar-color: var(--bw-accent) #e8ecf0;
        -webkit-overflow-scrolling: touch;
    }

    .mp-carousel::-webkit-scrollbar {
        height: 5px;
    }

    .mp-carousel::-webkit-scrollbar-thumb {
        background: var(--bw-accent);
        border-radius: 10px;
    }

    .mp-carousel-item {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 14px 18px;
        min-width: 150px;
        border: 1px solid #e9edf2;
        font-weight: 600;
        font-size: clamp(12px, 1.1vw, 14px);
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: var(--bw-shadow);
        transition: var(--bw-transition);
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .mp-carousel-item:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
        box-shadow: var(--bw-shadow-hover);
    }

    .mp-carousel-item .price {
        color: var(--bw-primary);
        font-weight: 800;
        margin-left: auto;
    }

    /* ============================================
    FOUNDING SUPPLIERS - RESPONSIVE
    ============================================ */
    .mp-founding {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 14px;
    }

    .mp-founding .founding-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 16px 12px;
        text-align: center;
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
        box-shadow: var(--bw-shadow);
    }

    .mp-founding .founding-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
        box-shadow: var(--bw-shadow-hover);
    }

    .mp-founding .founding-card .logo {
        font-size: clamp(28px, 3vw, 36px);
        margin-bottom: 4px;
    }

    .mp-founding .founding-card .name {
        font-weight: 700;
        font-size: clamp(12px, 1vw, 14px);
        color: var(--bw-charcoal);
    }

    .mp-founding .founding-card .status {
        font-size: 11px;
        color: var(--bw-success);
        font-weight: 600;
    }

    /* ============================================
    CTA SECTION - RESPONSIVE
    ============================================ */
    .mp-cta {
        background: var(--bw-primary);
        border-radius: var(--bw-radius);
        padding: clamp(24px, 3vw, 40px) clamp(20px, 3vw, 40px);
        color: #fff;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 36px 0 16px;
        box-shadow: 0 8px 32px rgba(13, 69, 43, 0.15);
    }

    .mp-cta h3 {
        font-size: clamp(18px, 2vw, 22px);
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
    }

    .mp-cta .sub {
        opacity: 0.8;
        font-size: clamp(13px, 1vw, 14px);
        margin-top: 2px;
    }

    .mp-cta .btn-cta {
        background: var(--bw-accent);
        border: none;
        border-radius: 40px;
        padding: 10px 24px;
        font-weight: 700;
        color: var(--bw-primary-dark);
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(13px, 1vw, 15px);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .mp-cta .btn-cta:hover {
        background: var(--bw-accent-dark);
        transform: scale(1.02);
    }

    /* ============================================
    PRICE HISTORY - RESPONSIVE
    ============================================ */
    .mp-price-chart {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: clamp(16px, 2vw, 28px);
        border: 1px solid #eaedf2;
        box-shadow: var(--bw-shadow);
        overflow-x: auto;
    }

    .mp-price-chart .chart-bars {
        display: flex;
        align-items: flex-end;
        gap: clamp(12px, 3vw, 30px);
        justify-content: center;
        padding: 16px 0 8px;
        height: clamp(120px, 18vw, 160px);
        min-width: 280px;
    }

    .mp-price-chart .chart-bars .bar {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .mp-price-chart .chart-bars .bar .bar-inner {
        width: clamp(24px, 3.5vw, 40px);
        background: var(--bw-accent);
        border-radius: 6px 6px 0 0;
        transition: var(--bw-transition);
        min-height: 16px;
    }

    .mp-price-chart .chart-bars .bar .bar-label {
        font-size: clamp(10px, 0.9vw, 12px);
        color: var(--bw-slate);
        font-weight: 600;
    }

    .mp-price-chart .chart-bars .bar .bar-value {
        font-size: clamp(10px, 0.9vw, 13px);
        font-weight: 700;
        color: var(--bw-primary);
        white-space: nowrap;
    }

    /* ============================================
    INSIGHTS - RESPONSIVE
    ============================================ */
    .mp-insights {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
    }

    .mp-insights .insight-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 14px 16px;
        border: 1px solid #eaedf2;
        box-shadow: var(--bw-shadow);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: clamp(13px, 1vw, 14px);
        color: var(--bw-charcoal);
        transition: var(--bw-transition);
    }

    .mp-insights .insight-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
    }

    .mp-insights .insight-card i {
        color: var(--bw-accent);
        font-size: clamp(16px, 1.5vw, 20px);
        flex-shrink: 0;
    }

    /* ============================================
    PAGINATION - RESPONSIVE
    ============================================ */
    .mp-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin: 36px 0 10px;
        flex-wrap: wrap;
    }

    .mp-pagination button {
        background: #fff;
        border: 1px solid #d6dee8;
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--bw-charcoal);
        font-size: clamp(12px, 1vw, 14px);
    }

    .mp-pagination button:hover {
        border-color: var(--bw-accent);
        background: #f8f6f0;
    }

    .mp-pagination .active {
        background: var(--bw-primary);
        color: #fff;
        border-color: var(--bw-primary);
    }

    /* ============================================
    RESPONSIVE BREAKPOINTS
    ============================================ */

    /* Tablet */
    @media (max-width: 1024px) {
        .mp-filters {
            flex: 0 0 220px;
        }
        .mp-product-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        }
    }

    /* Mobile large */
    @media (max-width: 820px) {
        .mp-layout {
            flex-direction: column;
        }

        .mp-filters {
            position: relative;
            top: 0;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 20px;
            padding: 16px;
        }

        .mp-filters .filter-header {
            grid-column: 1 / -1;
            margin-bottom: 4px;
        }

        .filter-group {
            margin-bottom: 6px;
        }

        .mp-hero {
            padding: 24px 16px;
        }

        .mp-cta {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            text-align: center;
            padding: 20px;
        }

        .mp-cta .btn-cta {
            justify-content: center;
        }

        .mp-price-chart .chart-bars {
            gap: 14px;
            height: 120px;
        }

        .mp-price-chart .chart-bars .bar .bar-inner {
            width: 28px;
        }

        .mp-product-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
        }
    }

    /* Mobile small - HERO SEARCH FIXED */
    @media (max-width: 600px) {
        .marketplace {
            padding: 0 10px 40px;
        }

        .mp-filters {
            grid-template-columns: 1fr;
            padding: 14px;
        }

        .mp-product-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* ===== SEARCH BAR - FULLY RESPONSIVE ON MOBILE ===== */
        .mp-search {
            display: flex;
            flex-direction: column;
            background: transparent;
            box-shadow: none;
            padding: 0;
            gap: 10px;
            border-radius: 0;
            width: 100%;
        }

        .mp-search .search-icon {
            display: none;
        }

        .mp-search input {
            background: #fff;
            border-radius: 40px;
            padding: 14px 18px;
            width: 100%;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            font-size: 15px;
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--bw-charcoal);
            box-sizing: border-box;
        }

        .mp-search input::placeholder {
            color: #a0b0c0;
        }

        .mp-search .btn-search {
            width: 100%;
            justify-content: center;
            padding: 14px 20px;
            font-size: 15px;
            border-radius: 40px;
            box-shadow: 0 4px 16px rgba(199, 182, 139, 0.2);
            box-sizing: border-box;
        }

        .mp-categories {
            gap: 6px 8px;
            justify-content: center;
            margin-top: 14px;
        }

        .mp-categories span {
            padding: 4px 12px;
            font-size: 11px;
        }

        .mp-stats {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin: -8px 0 16px;
        }

        .mp-stats .stat-card {
            padding: 10px 8px;
        }

        .mp-stats .stat-card .stat-number {
            font-size: 16px;
        }

        .mp-stats .stat-card .stat-label {
            font-size: 10px;
        }

        .mp-products-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .mp-products-header .sort {
            padding: 4px 14px;
            font-size: 12px;
        }

        .mp-product-card {
            padding: 12px 12px 14px;
        }

        .mp-product-card .product-image {
            height: 100px;
            font-size: 28px;
        }

        .mp-product-card .product-name {
            font-size: 13px;
        }

        .mp-product-card .product-price {
            font-size: 15px;
        }

        .mp-product-card .product-actions .btn {
            font-size: 10px;
            padding: 4px 8px;
            min-width: 50px;
        }

        .mp-product-card .save-btn {
            width: 28px;
            height: 28px;
            font-size: 12px;
            top: 8px;
            right: 8px;
        }

        .mp-section-title {
            font-size: 18px;
            margin: 28px 0 12px;
        }

        .mp-carousel-item {
            padding: 10px 14px;
            min-width: 120px;
            font-size: 12px;
        }

        .mp-founding {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .mp-founding .founding-card {
            padding: 12px 8px;
        }

        .mp-founding .founding-card .logo {
            font-size: 24px;
        }

        .mp-founding .founding-card .name {
            font-size: 12px;
        }

        .mp-insights {
            grid-template-columns: 1fr;
        }

        .mp-pagination button {
            padding: 4px 12px;
            font-size: 12px;
        }

        .mp-cta {
            padding: 16px;
            text-align: center;
        }

        .mp-cta h3 {
            font-size: 16px;
        }

        .mp-cta .btn-cta {
            font-size: 13px;
            padding: 10px 20px;
            justify-content: center;
        }

        .mp-price-chart .chart-bars {
            gap: 10px;
            height: 100px;
            min-width: 200px;
        }

        .mp-price-chart .chart-bars .bar .bar-inner {
            width: 22px;
        }
    }

    /* Extra small */
    @media (max-width: 400px) {
        .mp-product-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .mp-product-card .product-image {
            height: 80px;
            font-size: 24px;
        }

        .mp-product-card .product-name {
            font-size: 12px;
        }

        .mp-product-card .product-price {
            font-size: 14px;
        }

        .mp-product-card .product-supplier {
            font-size: 10px;
        }

        .mp-product-card .product-meta {
            font-size: 10px;
            gap: 6px;
        }

        .mp-product-card .product-actions .btn {
            font-size: 9px;
            padding: 3px 6px;
            min-width: 40px;
        }

        .mp-stats {
            grid-template-columns: 1fr 1fr;
        }

        .mp-founding {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>

<!-- ==========================================
MARKETPLACE PAGE
========================================== -->
<div class="marketplace">

    <!-- ===== HERO ===== -->
    <div class="mp-hero">
        <div class="mp-hero-content">
            <h1>Africa's Construction Marketplace</h1>
            <p class="sub">Discover thousands of building materials and connect directly with trusted suppliers.</p>

            <div class="mp-search">
                <span class="search-icon"><i class="fas fa-search"></i></span>
                <input type="text" placeholder="Search products... Turkish Doors, Cement, Marble..." value="Turkish Doors">
                <button class="btn-search"><i class="fas fa-arrow-right"></i> Search</button>
            </div>

            <div class="mp-categories">
                <span><i class="fas fa-door-open"></i> Doors</span>
                <span><i class="fas fa-cube"></i> Cement</span>
                <span><i class="fas fa-th-large"></i> Tiles</span>
                <span><i class="fas fa-home"></i> Roofing</span>
                <span><i class="fas fa-bolt"></i> Electrical</span>
                <span><i class="fas fa-wrench"></i> Plumbing</span>
                <span><i class="fas fa-paint-roller"></i> Paint</span>
                <span><i class="fas fa-couch"></i> Furniture</span>
                <span><i class="fas fa-palette"></i> POP</span>
                <span><i class="fas fa-microchip"></i> Smart Home</span>
            </div>
        </div>
    </div>

    <!-- ===== STATS ===== -->
    <div class="mp-stats">
        <div class="stat-card">
            <div class="stat-number">50,000+</div>
            <div class="stat-label">Products</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">1,000+</div>
            <div class="stat-label">Suppliers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">20+</div>
            <div class="stat-label">Categories</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">10,000+</div>
            <div class="stat-label">Quotes Requested</div>
        </div>
    </div>

    <!-- ===== FILTERS + PRODUCTS ===== -->
    <div class="mp-layout">

        <!-- FILTER SIDEBAR -->
        <div class="mp-filters">
            <div class="filter-header">
                <i class="fas fa-sliders-h"></i> Filters
            </div>

            <div class="filter-group">
                <span class="label">Product Category</span>
                <div class="filter-item active"><i class="fas fa-door-open"></i> Security Doors</div>
                <div class="filter-item"><i class="fas fa-cube"></i> Cement</div>
                <div class="filter-item"><i class="fas fa-home"></i> Roofing</div>
                <div class="filter-item"><i class="fas fa-th-large"></i> Tiles</div>
                <div class="filter-item"><i class="fas fa-gem"></i> Marble</div>
                <div class="filter-item"><i class="fas fa-wrench"></i> Plumbing</div>
                <div class="filter-item"><i class="fas fa-bolt"></i> Electrical</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Price Range</span>
                <div class="filter-item"><i class="fas fa-naira-sign"></i> ₦0 – ₦50,000</div>
                <div class="filter-item active"><i class="fas fa-naira-sign"></i> ₦50,000 – ₦500,000</div>
                <div class="filter-item"><i class="fas fa-naira-sign"></i> ₦500,000+</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Supplier Type</span>
                <div class="filter-item active"><i class="fas fa-check-circle" style="color:#0b6b3c;"></i> Verified</div>
                <div class="filter-item"><i class="fas fa-crown"></i> Premium</div>
                <div class="filter-item"><i class="fas fa-award"></i> Founding Member</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Location</span>
                <div class="filter-item active"><i class="fas fa-map-marker-alt"></i> Abuja</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Lagos</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Port Harcourt</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Kano</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Enugu</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Sort By</span>
                <div class="filter-item active"><i class="fas fa-fire"></i> Most Popular</div>
                <div class="filter-item"><i class="fas fa-arrow-down"></i> Lowest Price</div>
                <div class="filter-item"><i class="fas fa-star"></i> Highest Rated</div>
                <div class="filter-item"><i class="fas fa-clock"></i> Newest</div>
                <div class="filter-item"><i class="fas fa-chart-line"></i> Trending</div>
            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="mp-products">
            <div class="mp-products-header">
                <h2>1,245 Products Found</h2>
                <div class="sort"><i class="fas fa-arrow-up-wide-short"></i> Relevance</div>
            </div>

            <!-- PRODUCT GRID -->
            <div class="mp-product-grid">

                <!-- Product 1 -->
                <div class="mp-product-card">
                    <button class="save-btn" onclick="toggleSave(this)"><i class="far fa-heart"></i></button>
                    <div class="product-image"><i class="fas fa-door-open"></i></div>
                    <div class="product-name">Israeli Madrid Security Door</div>
                    <div class="product-price">₦380,000</div>
                    <div class="product-supplier"><i class="fas fa-building"></i> Prime Axis Int'l <span style="margin-left:auto;font-size:10px;color:var(--bw-slate);">Abuja</span></div>
                    <div class="product-meta">
                        <span class="verified"><i class="fas fa-check-circle"></i> Verified</span>
                        <span class="rating"><i class="fas fa-star"></i> 4.9</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary" onclick="viewProduct('Israeli Madrid Security Door')">View</button>
                        <button class="btn btn-outline" onclick="requestQuote()"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-whatsapp" onclick="openWhatsApp()"><i class="fab fa-whatsapp"></i></button>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="mp-product-card">
                    <button class="save-btn" onclick="toggleSave(this)"><i class="far fa-heart"></i></button>
                    <div class="product-image"><i class="fas fa-door-closed"></i></div>
                    <div class="product-name">Turkish Security Door (Premium)</div>
                    <div class="product-price">₦450,000</div>
                    <div class="product-supplier"><i class="fas fa-building"></i> BETA Doors Ltd <span style="margin-left:auto;font-size:10px;color:var(--bw-slate);">Lagos</span></div>
                    <div class="product-meta">
                        <span class="verified"><i class="fas fa-check-circle"></i> Verified</span>
                        <span class="rating"><i class="fas fa-star"></i> 4.8</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary" onclick="viewProduct('Turkish Security Door')">View</button>
                        <button class="btn btn-outline" onclick="requestQuote()"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-whatsapp" onclick="openWhatsApp()"><i class="fab fa-whatsapp"></i></button>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="mp-product-card">
                    <button class="save-btn" onclick="toggleSave(this)"><i class="far fa-heart"></i></button>
                    <div class="product-image"><i class="fas fa-lock"></i></div>
                    <div class="product-name">Smart Lock Pro (Biometric)</div>
                    <div class="product-price">₦250,000</div>
                    <div class="product-supplier"><i class="fas fa-building"></i> Smart Lock Hub <span style="margin-left:auto;font-size:10px;color:var(--bw-slate);">Abuja</span></div>
                    <div class="product-meta">
                        <span class="verified"><i class="fas fa-check-circle"></i> Verified</span>
                        <span class="rating"><i class="fas fa-star"></i> 4.6</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary" onclick="viewProduct('Smart Lock Pro')">View</button>
                        <button class="btn btn-outline" onclick="requestQuote()"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-whatsapp" onclick="openWhatsApp()"><i class="fab fa-whatsapp"></i></button>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="mp-product-card">
                    <button class="save-btn" onclick="toggleSave(this)"><i class="far fa-heart"></i></button>
                    <div class="product-image"><i class="fas fa-home"></i></div>
                    <div class="product-name">Long-Span Roofing Sheet</div>
                    <div class="product-price">₦16,500</div>
                    <div class="product-supplier"><i class="fas fa-building"></i> ABC Roofing <span style="margin-left:auto;font-size:10px;color:var(--bw-slate);">Abuja</span></div>
                    <div class="product-meta">
                        <span class="verified"><i class="fas fa-check-circle"></i> Verified</span>
                        <span class="rating"><i class="fas fa-star"></i> 4.8</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary" onclick="viewProduct('Long-Span Roofing Sheet')">View</button>
                        <button class="btn btn-outline" onclick="requestQuote()"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-whatsapp" onclick="openWhatsApp()"><i class="fab fa-whatsapp"></i></button>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="mp-product-card">
                    <button class="save-btn" onclick="toggleSave(this)"><i class="far fa-heart"></i></button>
                    <div class="product-image"><i class="fas fa-gem"></i></div>
                    <div class="product-name">Italian Marble Tile (600x600)</div>
                    <div class="product-price">₦85,000</div>
                    <div class="product-supplier"><i class="fas fa-building"></i> Premium Marble <span style="margin-left:auto;font-size:10px;color:var(--bw-slate);">Abuja</span></div>
                    <div class="product-meta">
                        <span class="verified"><i class="fas fa-check-circle"></i> Verified</span>
                        <span class="rating"><i class="fas fa-star"></i> 4.7</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary" onclick="viewProduct('Italian Marble Tile')">View</button>
                        <button class="btn btn-outline" onclick="requestQuote()"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-whatsapp" onclick="openWhatsApp()"><i class="fab fa-whatsapp"></i></button>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="mp-product-card">
                    <button class="save-btn" onclick="toggleSave(this)"><i class="far fa-heart"></i></button>
                    <div class="product-image"><i class="fas fa-cube"></i></div>
                    <div class="product-name">Dangote Cement (50kg Bag)</div>
                    <div class="product-price">₦8,500</div>
                    <div class="product-supplier"><i class="fas fa-building"></i> Dangote Cement <span style="margin-left:auto;font-size:10px;color:var(--bw-slate);">Kubwa</span></div>
                    <div class="product-meta">
                        <span class="verified"><i class="fas fa-check-circle"></i> Verified</span>
                        <span class="rating"><i class="fas fa-star"></i> 4.9</span>
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary" onclick="viewProduct('Dangote Cement')">View</button>
                        <button class="btn btn-outline" onclick="requestQuote()"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-whatsapp" onclick="openWhatsApp()"><i class="fab fa-whatsapp"></i></button>
                    </div>
                </div>
            </div>

            <!-- PAGINATION -->
            <div class="mp-pagination">
                <button><i class="fas fa-chevron-left"></i> Previous</button>
                <button class="active">1</button>
                <button>2</button>
                <button>3</button>
                <button>4</button>
                <button>5</button>
                <button>Next <i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>

    <!-- ===== FEATURED / TRENDING ===== -->
    <div class="mp-section-title"><i class="fas fa-fire"></i> Trending This Week</div>
    <div class="mp-carousel">
        <div class="mp-carousel-item"><i class="fas fa-door-open"></i> Israeli Madrid Door <span class="price">₦380k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-door-closed"></i> Turkish Security Door <span class="price">₦450k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-lock"></i> Smart Lock <span class="price">₦250k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-cube"></i> Cement <span class="price">₦8.5k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-gem"></i> Marble Tiles <span class="price">₦85k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-home"></i> Roofing Sheets <span class="price">₦16.5k</span></div>
    </div>

    <!-- ===== PRICE HISTORY ===== -->
    <div class="mp-section-title"><i class="fas fa-chart-simple"></i> Price Trends</div>
    <div class="mp-price-chart">
        <div style="text-align:center;font-weight:600;color:var(--bw-slate);margin-bottom:6px;font-size:clamp(13px,1vw,15px);">Israeli Madrid Security Door</div>
        <div class="chart-bars">
            <div class="bar">
                <div class="bar-value">₦350k</div>
                <div class="bar-inner" style="height:70px;background:var(--bw-accent);"></div>
                <div class="bar-label">Jan</div>
            </div>
            <div class="bar">
                <div class="bar-value">₦360k</div>
                <div class="bar-inner" style="height:80px;background:var(--bw-accent-dark);"></div>
                <div class="bar-label">Feb</div>
            </div>
            <div class="bar">
                <div class="bar-value">₦380k</div>
                <div class="bar-inner" style="height:100px;background:var(--bw-primary);"></div>
                <div class="bar-label">Mar</div>
            </div>
            <div class="bar">
                <div class="bar-value">₦375k</div>
                <div class="bar-inner" style="height:90px;background:#8baa7a;"></div>
                <div class="bar-label">Apr</div>
            </div>
            <div class="bar">
                <div class="bar-value">₦390k</div>
                <div class="bar-inner" style="height:110px;background:var(--bw-primary-dark);"></div>
                <div class="bar-label">May</div>
            </div>
        </div>
    </div>

    <!-- ===== FOUNDING SUPPLIERS ===== -->
    <div class="mp-section-title"><i class="fas fa-award"></i> Founding Suppliers</div>
    <div class="mp-founding">
        <div class="founding-card">
            <div class="logo">🏢</div>
            <div class="name">Prime Axis Int'l</div>
            <div class="status"><i class="fas fa-check-circle"></i> Verified</div>
        </div>
        <div class="founding-card">
            <div class="logo">🏗️</div>
            <div class="name">ABC Roofing</div>
            <div class="status"><i class="fas fa-check-circle"></i> Verified</div>
        </div>
        <div class="founding-card">
            <div class="logo">🔩</div>
            <div class="name">Smart Lock Hub</div>
            <div class="status"><i class="fas fa-check-circle"></i> Verified</div>
        </div>
        <div class="founding-card">
            <div class="logo">🏛️</div>
            <div class="name">Premium Marble</div>
            <div class="status"><i class="fas fa-check-circle"></i> Verified</div>
        </div>
        <div class="founding-card">
            <div class="logo">🧱</div>
            <div class="name">Dangote Cement</div>
            <div class="status"><i class="fas fa-check-circle"></i> Verified</div>
        </div>
        <div class="founding-card">
            <div class="logo">🔧</div>
            <div class="name">BETA Doors</div>
            <div class="status"><i class="fas fa-check-circle"></i> Verified</div>
        </div>
    </div>

    <!-- ===== RECOMMENDED ===== -->
    <div class="mp-section-title"><i class="fas fa-thumbs-up"></i> Recommended For You</div>
    <div class="mp-carousel">
        <div class="mp-carousel-item"><i class="fas fa-door-open"></i> Steel Security Door <span class="price">₦320k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-cube"></i> BUA Cement <span class="price">₦7,800</span></div>
        <div class="mp-carousel-item"><i class="fas fa-th-large"></i> Porcelain Tiles <span class="price">₦45k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-home"></i> Aluminium Roofing <span class="price">₦14k</span></div>
        <div class="mp-carousel-item"><i class="fas fa-lock"></i> Digital Door Lock <span class="price">₦180k</span></div>
    </div>

    <!-- ===== INSIGHTS ===== -->
    <div class="mp-section-title"><i class="fas fa-chart-line"></i> BuildWise Insights</div>
    <div class="mp-insights">
        <div class="insight-card">
            <i class="fas fa-door-open"></i> Security Door searches <span style="color:var(--bw-success);margin-left:auto;">+22%</span>
        </div>
        <div class="insight-card">
            <i class="fas fa-home"></i> Roofing demand highest in Abuja
        </div>
        <div class="insight-card">
            <i class="fas fa-lock"></i> Smart Locks are trending
        </div>
    </div>

    <!-- ===== CTA ===== -->
    <div class="mp-cta">
        <div>
            <h3>Can't Find What You're Looking For?</h3>
            <div class="sub">Let BuildWise find it for you.</div>
        </div>
        <button class="btn-cta" onclick="openProcurement()"><i class="fas fa-file-upload"></i> Submit Procurement Request</button>
    </div>

</div>

<script>
    // ==========================================
    // MARKETPLACE INTERACTIONS
    // ==========================================

    // Toggle save product
    function toggleSave(btn) {
        const icon = btn.querySelector('i');
        const isSaved = btn.classList.contains('saved');
        btn.classList.toggle('saved');
        if (icon) {
            icon.className = isSaved ? 'far fa-heart' : 'fas fa-heart';
        }
        showToast(isSaved ? 'Product removed from wishlist' : 'Product saved to wishlist!');
    }

    // Simple toast notification
    function showToast(msg) {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed; bottom: 80px; left: 50%; transform: translateX(-50%);
            background: #1a2b3c; color: #fff; padding: 12px 24px; border-radius: 40px;
            font-weight: 600; font-size: 14px; z-index: 9999;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            animation: fadeInUp 0.3s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
            max-width: 90%; text-align: center;
        `;
        toast.textContent = msg;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, 2000);
    }

    // View product detail
    function viewProduct(name) {
        showToast('📄 Opening: ' + name);
    }

    // Request quote
    function requestQuote() {
        showToast('📋 Quote request form opening...');
    }

    // WhatsApp
    function openWhatsApp() {
        showToast('💬 Opening WhatsApp...');
    }

    // Procurement request
    function openProcurement() {
        showToast('📤 Procurement request form opening...');
    }

    // Search
    document.querySelector('.btn-search')?.addEventListener('click', function(e) {
        e.preventDefault();
        const input = document.querySelector('.mp-search input');
        if (input && input.value.trim()) {
            showToast('🔍 Searching for: "' + input.value.trim() + '"');
        } else {
            showToast('Please enter a product name.');
        }
    });

    // Enter key on search
    document.querySelector('.mp-search input')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.querySelector('.btn-search')?.click();
        }
    });

    // Filter items toggle
    document.querySelectorAll('.filter-item').forEach(item => {
        item.addEventListener('click', function() {
            const parent = this.closest('.filter-group');
            parent.querySelectorAll('.filter-item').forEach(el => {
                el.classList.remove('active');
            });
            this.classList.add('active');
            showToast('Filter updated: ' + this.textContent.trim());
        });
    });

    // Category clicks
    document.querySelectorAll('.mp-categories span, .mp-carousel-item').forEach(item => {
        item.addEventListener('click', function() {
            const text = this.textContent.trim().split('₦')[0].trim();
            const input = document.querySelector('.mp-search input');
            if (input) {
                input.value = text;
                input.focus();
                showToast('🔍 Searching for: ' + text);
            }
        });
    });

    // Sort click
    document.querySelector('.sort')?.addEventListener('click', function() {
        showToast('🔄 Sort options will appear.');
    });

    // Pagination
    document.querySelectorAll('.mp-pagination button').forEach(btn => {
        btn.addEventListener('click', function() {
            if (this.textContent.includes('Previous') || this.textContent.includes('Next')) {
                showToast('📄 Navigating ' + this.textContent.trim());
                return;
            }
            document.querySelectorAll('.mp-pagination button').forEach(el => {
                el.classList.remove('active');
                el.style.background = '#fff';
                el.style.color = 'var(--bw-charcoal)';
            });
            this.classList.add('active');
            this.style.background = 'var(--bw-primary)';
            this.style.color = '#fff';
            showToast('📄 Showing page ' + this.textContent.trim());
        });
    });

    console.log('🏗️ BuildWise Marketplace loaded successfully!');
</script>
@endsection