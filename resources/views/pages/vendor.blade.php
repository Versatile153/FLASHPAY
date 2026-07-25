@extends('layouts.app')

@section('title', 'Vendor Directory - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    VENDOR DIRECTORY - ENHANCED DESIGN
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

    .vendor-directory {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 20px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HERO SECTION
    ============================================ */
    .dir-hero {
        background: linear-gradient(145deg, var(--bw-primary) 0%, var(--bw-primary-dark) 100%);
        border-radius: var(--bw-radius);
        padding: clamp(40px, 5vw, 60px) clamp(24px, 4vw, 48px);
        margin: 0 0 32px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .dir-hero::before {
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

    .dir-hero-content {
        position: relative;
        z-index: 1;
    }

    .dir-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 4.5vw, 48px);
        font-weight: 800;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .dir-hero .sub {
        font-size: clamp(16px, 1.4vw, 22px);
        opacity: 0.8;
        margin-bottom: 28px;
        font-weight: 400;
    }

    /* Search Bar */
    .dir-search {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        background: #fff;
        border-radius: 60px;
        padding: 6px;
        align-items: center;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }

    .dir-search .search-icon {
        color: var(--bw-charcoal);
        padding-left: 18px;
        font-size: 18px;
        opacity: 0.4;
    }

    .dir-search input {
        flex: 2 1 200px;
        border: none;
        padding: 14px 8px;
        font-size: 16px;
        background: transparent;
        outline: none;
        min-width: 140px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dir-search .location-select {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f0f2f5;
        border-radius: 40px;
        padding: 8px 18px 8px 20px;
        color: var(--bw-charcoal);
        font-weight: 600;
        font-size: 14px;
        border: 1px solid #e0e6ed;
        cursor: pointer;
        transition: var(--bw-transition);
    }

    .dir-search .location-select:hover {
        border-color: var(--bw-accent);
    }

    .dir-search .location-select i {
        font-size: 14px;
        color: var(--bw-primary);
    }

    .dir-search .btn-search {
        background: var(--bw-accent);
        border: none;
        border-radius: 40px;
        padding: 12px 36px;
        font-weight: 700;
        color: var(--bw-primary-dark);
        font-size: 16px;
        cursor: pointer;
        transition: var(--bw-transition);
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dir-search .btn-search:hover {
        background: var(--bw-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    /* Quick Chips */
    .dir-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 16px;
        margin-top: 20px;
        color: rgba(255,255,255,0.75);
        font-size: 14px;
        align-items: center;
    }

    .dir-chips span {
        background: rgba(255,255,255,0.08);
        padding: 5px 20px;
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,0.06);
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
    }

    .dir-chips span:hover {
        background: rgba(255,255,255,0.15);
        color: #fff;
    }

    .dir-chips i {
        margin-right: 6px;
        font-size: 12px;
    }

    /* ============================================
    FILTERS + RESULTS LAYOUT
    ============================================ */
    .dir-layout {
        display: flex;
        gap: 30px;
        margin-top: 8px;
    }

    /* FILTER SIDEBAR */
    .dir-filters {
        flex: 0 0 280px;
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 24px 20px 28px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        height: fit-content;
        position: sticky;
        top: 20px;
        transition: var(--bw-transition);
    }

    .dir-filters:hover {
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .dir-filters .filter-header {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .dir-filters .filter-header i {
        color: var(--bw-accent);
    }

    .filter-group {
        margin-bottom: 22px;
    }

    .filter-group .label {
        font-weight: 700;
        font-size: 12px;
        color: var(--bw-slate);
        margin-bottom: 10px;
        display: block;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .filter-group .filter-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        font-size: 14px;
        color: var(--bw-charcoal);
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
    }

    .filter-group .filter-item i {
        width: 18px;
        color: var(--bw-slate);
        font-size: 14px;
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
        margin: 16px 0;
    }

    /* ============================================
    RESULTS AREA
    ============================================ */
    .dir-results {
        flex: 1;
        min-width: 0;
    }

    .dir-results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .dir-results-header h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
    }

    .dir-results-header .sort {
        font-size: 14px;
        color: var(--bw-slate);
        background: #fff;
        padding: 8px 20px;
        border-radius: 30px;
        border: 1px solid #dce2ea;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
    }

    .dir-results-header .sort:hover {
        border-color: var(--bw-accent);
    }

    /* ============================================
    BUSINESS CARDS
    ============================================ */
    .dir-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
    }

    .dir-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 22px 20px 20px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #ebeff4;
        transition: var(--bw-transition);
        display: flex;
        flex-direction: column;
    }

    .dir-card:hover {
        transform: translateY(-4px);
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .dir-card .card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .dir-card .card-name {
        font-weight: 700;
        font-size: 18px;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
    }

    .dir-card .badge-verified {
        background: #d9f0e5;
        color: var(--bw-success);
        font-size: 10px;
        font-weight: 700;
        padding: 4px 14px;
        border-radius: 40px;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .dir-card .badge-verified i {
        font-size: 10px;
    }

    .dir-card .rating {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #f5b342;
        font-size: 14px;
        margin: 4px 0 6px;
    }

    .dir-card .rating .stars {
        letter-spacing: 1px;
    }

    .dir-card .rating .count {
        color: var(--bw-slate);
        font-size: 13px;
    }

    .dir-card .category-tag {
        font-size: 13px;
        font-weight: 600;
        color: var(--bw-primary);
        background: #ecf3ef;
        padding: 3px 16px;
        border-radius: 30px;
        display: inline-block;
        margin: 4px 0 6px;
    }

    .dir-card .location {
        font-size: 14px;
        color: var(--bw-slate);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .dir-card .about-text {
        font-size: 14px;
        color: var(--bw-slate);
        line-height: 1.6;
        margin: 4px 0 12px;
        flex: 1;
    }

    .dir-card .stats {
        display: flex;
        gap: 18px;
        font-size: 13px;
        color: var(--bw-slate);
        border-top: 1px solid #edf2f7;
        padding-top: 12px;
        margin-top: 4px;
    }

    .dir-card .stats span i {
        margin-right: 5px;
        color: var(--bw-accent);
    }

    .dir-card .card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }

    .dir-card .card-actions .btn {
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        background: #f0f4f9;
        color: var(--bw-charcoal);
        cursor: pointer;
        transition: var(--bw-transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dir-card .card-actions .btn-primary {
        background: var(--bw-primary);
        color: #fff;
    }

    .dir-card .card-actions .btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(13, 69, 43, 0.2);
    }

    .dir-card .card-actions .btn-outline {
        background: transparent;
        border: 1px solid #d0d8e0;
    }

    .dir-card .card-actions .btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
        transform: translateY(-2px);
    }

    .dir-card .card-actions .btn-whatsapp {
        background: #25d366;
        color: #fff;
    }

    .dir-card .card-actions .btn-whatsapp:hover {
        background: #1ebe5a;
        transform: translateY(-2px);
    }

    /* ============================================
    SECTION STYLES
    ============================================ */
    .dir-section-title {
        font-size: 26px;
        font-weight: 800;
        margin: 44px 0 20px;
        color: var(--bw-charcoal);
        display: flex;
        align-items: center;
        gap: 12px;
        font-family: 'Outfit', sans-serif;
    }

    .dir-section-title i {
        color: var(--bw-accent);
        font-size: 24px;
    }

    .dir-carousel {
        display: flex;
        gap: 18px;
        overflow-x: auto;
        padding: 6px 2px 16px;
        scrollbar-width: thin;
        scrollbar-color: var(--bw-accent) #e8ecf0;
    }

    .dir-carousel::-webkit-scrollbar {
        height: 6px;
    }

    .dir-carousel::-webkit-scrollbar-thumb {
        background: var(--bw-accent);
        border-radius: 10px;
    }

    .dir-carousel-item {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 16px 24px;
        min-width: 200px;
        border: 1px solid #e9edf2;
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: var(--bw-shadow);
        transition: var(--bw-transition);
        cursor: pointer;
        white-space: nowrap;
    }

    .dir-carousel-item:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
        box-shadow: var(--bw-shadow-hover);
    }

    .dir-carousel-item i {
        color: var(--bw-accent);
        font-size: 18px;
    }

    .dir-trending {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 16px;
        background: #fff;
        padding: 18px 28px;
        border-radius: 60px;
        border: 1px solid #eaeef4;
        box-shadow: var(--bw-shadow);
    }

    .dir-trending span {
        font-size: 14px;
        font-weight: 600;
        color: var(--bw-charcoal);
        background: #f2f6fa;
        padding: 5px 20px;
        border-radius: 40px;
        transition: var(--bw-transition);
        cursor: pointer;
    }

    .dir-trending span:hover {
        background: var(--bw-accent);
        color: var(--bw-primary-dark);
    }

    .dir-map {
        background: #dce3ea;
        border-radius: var(--bw-radius);
        padding: 60px 20px;
        text-align: center;
        color: var(--bw-charcoal);
        font-weight: 500;
        border: 1px solid #cbd3dd;
        display: flex;
        flex-direction: column;
        gap: 14px;
        transition: var(--bw-transition);
        position: relative;
        overflow: hidden;
    }

    .dir-map:hover {
        border-color: var(--bw-accent);
    }

    .dir-map i {
        font-size: 44px;
        color: var(--bw-primary);
        opacity: 0.6;
    }

    .dir-map .map-badge {
        display: flex;
        gap: 24px;
        justify-content: center;
        flex-wrap: wrap;
        font-size: 14px;
        font-weight: 600;
    }

    .dir-map .map-badge span {
        background: rgba(255,255,255,0.7);
        padding: 4px 18px;
        border-radius: 30px;
        backdrop-filter: blur(4px);
    }

    .dir-map .map-badge i {
        font-size: 12px;
        margin-right: 4px;
    }

    /* Verified CTA */
    .dir-verified-cta {
        background: #eaf3ef;
        border-radius: var(--bw-radius);
        padding: 28px 32px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #d5e3db;
        transition: var(--bw-transition);
    }

    .dir-verified-cta:hover {
        border-color: var(--bw-accent);
    }

    .dir-verified-cta .left strong {
        font-size: 18px;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .dir-verified-cta .left .sub-text {
        opacity: 0.7;
        font-size: 14px;
    }

    .btn-claim {
        background: var(--bw-primary);
        color: #fff;
        border: none;
        padding: 10px 32px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-claim:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.2);
    }

    /* Spotlight */
    .dir-spotlight {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 24px 28px;
        border: 1px solid #e3e9f0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        transition: var(--bw-transition);
        box-shadow: var(--bw-shadow);
    }

    .dir-spotlight:hover {
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .dir-spotlight .spot-name {
        font-weight: 800;
        font-size: 20px;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
    }

    .dir-spotlight .spot-quote {
        color: var(--bw-slate);
        font-style: italic;
    }

    .dir-spotlight .spot-badge {
        background: var(--bw-accent);
        color: var(--bw-primary-dark);
        padding: 6px 22px;
        border-radius: 40px;
        font-weight: 700;
    }

    /* Insights Grid */
    .dir-insights {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
    }

    .dir-insights .insight-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 18px 20px;
        border: 1px solid #e7ecf2;
        font-weight: 600;
        color: var(--bw-charcoal);
        transition: var(--bw-transition);
        box-shadow: var(--bw-shadow);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dir-insights .insight-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
    }

    .dir-insights .insight-card i {
        color: var(--bw-accent);
        font-size: 20px;
    }

    /* Claim Business */
    .dir-claim {
        background: #e3efe9;
        border-radius: var(--bw-radius);
        padding: 24px 32px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #cde0d6;
        transition: var(--bw-transition);
    }

    .dir-claim:hover {
        border-color: var(--bw-accent);
    }

    .dir-claim .claim-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .dir-claim .claim-sub {
        color: var(--bw-slate);
        font-size: 14px;
    }

    /* Newsletter */
    .dir-newsletter {
        background: var(--bw-primary);
        border-radius: var(--bw-radius);
        padding: 32px 40px;
        color: #fff;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        margin: 40px 0 20px;
        box-shadow: 0 8px 32px rgba(13, 69, 43, 0.15);
    }

    .dir-newsletter h3 {
        font-size: 22px;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
    }

    .dir-newsletter .sub {
        opacity: 0.75;
        margin-top: 4px;
        font-size: 14px;
    }

    .dir-newsletter .input-group {
        display: flex;
        gap: 6px;
        background: #fff;
        border-radius: 60px;
        padding: 4px;
        max-width: 420px;
        width: 100%;
    }

    .dir-newsletter .input-group input {
        flex: 1;
        border: none;
        padding: 10px 18px;
        border-radius: 40px;
        outline: none;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dir-newsletter .input-group button {
        background: var(--bw-accent);
        border: none;
        padding: 10px 28px;
        border-radius: 40px;
        font-weight: 700;
        color: var(--bw-primary-dark);
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dir-newsletter .input-group button:hover {
        background: var(--bw-accent-dark);
        transform: scale(1.02);
    }

    /* Pagination */
    .dir-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        margin: 40px 0 10px;
    }

    .dir-pagination button {
        background: #fff;
        border: 1px solid #d6dee8;
        padding: 8px 18px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--bw-charcoal);
    }

    .dir-pagination button:hover {
        border-color: var(--bw-accent);
        background: #f8f6f0;
    }

    .dir-pagination .active {
        background: var(--bw-primary);
        color: #fff;
        border-color: var(--bw-primary);
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .dir-filters {
            flex: 0 0 240px;
        }
    }

    @media (max-width: 820px) {
        .dir-layout {
            flex-direction: column;
        }

        .dir-filters {
            position: relative;
            top: 0;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 30px;
            padding: 20px;
        }

        .dir-filters .filter-header {
            grid-column: 1 / -1;
            margin-bottom: 6px;
        }

        .filter-group {
            margin-bottom: 8px;
        }

        .dir-search {
            border-radius: 30px;
            padding: 8px;
        }

        .dir-search .location-select {
            padding: 6px 14px;
        }

        .dir-hero {
            padding: 28px 20px;
        }

        .dir-newsletter {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
            padding: 24px;
        }

        .dir-newsletter .input-group {
            max-width: 100%;
        }
    }

    @media (max-width: 560px) {
        .dir-filters {
            grid-template-columns: 1fr;
        }

        .dir-card-grid {
            grid-template-columns: 1fr;
        }

        .dir-search {
            flex-direction: column;
            background: transparent;
            box-shadow: none;
            padding: 0;
            gap: 10px;
        }

        .dir-search input {
            background: #fff;
            border-radius: 40px;
            padding: 14px 20px;
            width: 100%;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }

        .dir-search .location-select {
            background: #fff;
            justify-content: center;
            padding: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        }

        .dir-search .btn-search {
            width: 100%;
            justify-content: center;
            padding: 14px;
        }

        .dir-chips {
            justify-content: center;
        }

        .dir-trending {
            border-radius: 20px;
            padding: 16px;
            justify-content: center;
        }

        .dir-verified-cta,
        .dir-claim,
        .dir-spotlight {
            flex-direction: column;
            gap: 14px;
            text-align: center;
        }

        .dir-insights {
            grid-template-columns: 1fr;
        }

        .dir-pagination {
            flex-wrap: wrap;
        }
    }
</style>

<!-- ==========================================
VENDOR DIRECTORY PAGE
========================================== -->
<div class="vendor-directory">

    <!-- ===== HERO ===== -->
    <div class="dir-hero">
        <div class="dir-hero-content">
            <h1>Find Trusted Construction Businesses Across Africa</h1>
            <p class="sub">Search, compare, and connect with verified suppliers and professionals near you.</p>

            <div class="dir-search">
                <span class="search-icon"><i class="fas fa-search"></i></span>
                <input type="text" placeholder="Turkish Doors, Roofing Sheets, Contractors ..." value="Turkish Doors">
                <div class="location-select">
                    <i class="fas fa-map-pin"></i> Abuja <i class="fas fa-chevron-down" style="font-size:10px;margin-left:6px;"></i>
                </div>
                <button class="btn-search"><i class="fas fa-arrow-right"></i> Search</button>
            </div>

            <div class="dir-chips">
                <span><i class="fas fa-door-open"></i> Doors</span>
                <span><i class="fas fa-tools"></i> Contractors</span>
                <span><i class="fas fa-hard-hat"></i> Engineers</span>
                <span><i class="fas fa-pencil-ruler"></i> Architects</span>
                <span><i class="fas fa-ruler-combined"></i> Quantity Surveyors</span>
                <span><i class="fas fa-city"></i> Developers</span>
                <span><i class="fas fa-paint-brush"></i> Interior Designers</span>
            </div>
        </div>
    </div>

    <!-- ===== FILTERS + RESULTS ===== -->
    <div class="dir-layout">

        <!-- FILTER SIDEBAR -->
        <div class="dir-filters">
            <div class="filter-header">
                <i class="fas fa-sliders-h"></i> Filters
            </div>

            <div class="filter-group">
                <span class="label">Category</span>
                <div class="filter-item active"><i class="fas fa-warehouse"></i> Suppliers</div>
                <div class="filter-item"><i class="fas fa-hard-hat"></i> Contractors</div>
                <div class="filter-item"><i class="fas fa-user-cog"></i> Engineers</div>
                <div class="filter-item"><i class="fas fa-drafting-compass"></i> Architects</div>
                <div class="filter-item"><i class="fas fa-ruler-combined"></i> Quantity Surveyors</div>
                <div class="filter-item"><i class="fas fa-city"></i> Developers</div>
                <div class="filter-item"><i class="fas fa-paint-brush"></i> Interior Designers</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Product Categories</span>
                <div class="filter-item"><i class="fas fa-door-open"></i> Doors</div>
                <div class="filter-item"><i class="fas fa-cube"></i> Cement</div>
                <div class="filter-item"><i class="fas fa-th-large"></i> Tiles</div>
                <div class="filter-item"><i class="fas fa-home"></i> Roofing</div>
                <div class="filter-item"><i class="fas fa-paint-roller"></i> Paint</div>
                <div class="filter-item"><i class="fas fa-wrench"></i> Plumbing</div>
                <div class="filter-item"><i class="fas fa-bolt"></i> Electrical</div>
                <div class="filter-item"><i class="fas fa-couch"></i> Furniture</div>
                <div class="filter-item"><i class="fas fa-palette"></i> POP</div>
                <div class="filter-item"><i class="fas fa-tools"></i> Tools</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Verification</span>
                <div class="filter-item active"><i class="fas fa-check-circle" style="color:#0b6b3c;"></i> Verified Only</div>
                <div class="filter-item"><i class="fas fa-award"></i> Founding Members</div>
                <div class="filter-item"><i class="fas fa-crown"></i> Premium Businesses</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Rating</span>
                <div class="filter-item"><i class="fas fa-star" style="color:#f5b342;"></i> 5 Stars</div>
                <div class="filter-item"><i class="fas fa-star" style="color:#f5b342;"></i><i class="fas fa-star" style="color:#f5b342;"></i> 4 Stars &amp; Above</div>
                <div class="filter-item"><i class="fas fa-star" style="color:#f5b342;"></i><i class="fas fa-star" style="color:#f5b342;"></i><i class="fas fa-star" style="color:#f5b342;"></i> 3 Stars &amp; Above</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Location</span>
                <div class="filter-item active"><i class="fas fa-map-marker-alt"></i> Abuja</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Lagos</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Port Harcourt</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Enugu</div>
                <div class="filter-item"><i class="fas fa-map-marker-alt"></i> Kano</div>
            </div>

            <hr class="filter-divider">

            <div class="filter-group">
                <span class="label">Business Type</span>
                <div class="filter-item"><i class="fas fa-industry"></i> Manufacturer</div>
                <div class="filter-item"><i class="fas fa-truck"></i> Distributor</div>
                <div class="filter-item"><i class="fas fa-store"></i> Retailer</div>
                <div class="filter-item"><i class="fas fa-handshake"></i> Service Provider</div>
            </div>
        </div>

        <!-- RESULTS -->
        <div class="dir-results">
            <div class="dir-results-header">
                <h2>1,245 Businesses Found</h2>
                <div class="sort"><i class="fas fa-arrow-up-wide-short"></i> Relevance</div>
            </div>

            <!-- BUSINESS CARDS -->
            <div class="dir-card-grid">

                <!-- Card 1 -->
                <div class="dir-card">
                    <div class="card-top">
                        <span class="card-name">Prime Axis International Ltd.</span>
                        <span class="badge-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
                    </div>
                    <div class="rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span> <span class="count">(4.9 · 87 reviews)</span>
                    </div>
                    <span class="category-tag"><i class="fas fa-door-open"></i> Security Doors</span>
                    <div class="location"><i class="fas fa-map-pin"></i> Dei-Dei, Abuja</div>
                    <div class="about-text">Leading supplier of Turkish, Israeli, and Smart Security Doors.</div>
                    <div class="stats">
                        <span><i class="fas fa-box"></i> 125 products</span>
                        <span><i class="fas fa-star"></i> 87 reviews</span>
                        <span><i class="fas fa-calendar-alt"></i> 12 yrs</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-primary">View Profile</button>
                        <button class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call</button>
                        <button class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn btn-outline"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-outline"><i class="far fa-bookmark"></i> Save</button>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="dir-card">
                    <div class="card-top">
                        <span class="card-name">ABC Roofing Solutions</span>
                        <span class="badge-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
                    </div>
                    <div class="rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span> <span class="count">(4.8 · 62 reviews)</span>
                    </div>
                    <span class="category-tag"><i class="fas fa-home"></i> Roofing Specialist</span>
                    <div class="location"><i class="fas fa-map-pin"></i> Gwarinpa, Abuja</div>
                    <div class="about-text">Premium roofing sheets, long-span aluminium, and installation.</div>
                    <div class="stats">
                        <span><i class="fas fa-box"></i> 48 products</span>
                        <span><i class="fas fa-star"></i> 62 reviews</span>
                        <span><i class="fas fa-calendar-alt"></i> 8 yrs</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-primary">View Profile</button>
                        <button class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call</button>
                        <button class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn btn-outline"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-outline"><i class="far fa-bookmark"></i> Save</button>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="dir-card">
                    <div class="card-top">
                        <span class="card-name">XYZ Marble &amp; Tiles</span>
                        <span class="badge-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
                    </div>
                    <div class="rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span> <span class="count">(4.7 · 43 reviews)</span>
                    </div>
                    <span class="category-tag"><i class="fas fa-th"></i> Tiles &amp; Marble</span>
                    <div class="location"><i class="fas fa-map-pin"></i> Wuse, Abuja</div>
                    <div class="about-text">Premium Italian marble, porcelain tiles, and terrazzo.</div>
                    <div class="stats">
                        <span><i class="fas fa-box"></i> 200+ products</span>
                        <span><i class="fas fa-star"></i> 43 reviews</span>
                        <span><i class="fas fa-calendar-alt"></i> 15 yrs</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-primary">View Profile</button>
                        <button class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call</button>
                        <button class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn btn-outline"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-outline"><i class="far fa-bookmark"></i> Save</button>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="dir-card">
                    <div class="card-top">
                        <span class="card-name">Dangote Cement Distributor</span>
                        <span class="badge-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
                    </div>
                    <div class="rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span> <span class="count">(4.9 · 120 reviews)</span>
                    </div>
                    <span class="category-tag"><i class="fas fa-cube"></i> Cement Supply</span>
                    <div class="location"><i class="fas fa-map-pin"></i> Kubwa, Abuja</div>
                    <div class="about-text">Authorized distributor of Dangote Cement, bulk &amp; retail.</div>
                    <div class="stats">
                        <span><i class="fas fa-box"></i> 12 products</span>
                        <span><i class="fas fa-star"></i> 120 reviews</span>
                        <span><i class="fas fa-calendar-alt"></i> 6 yrs</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-primary">View Profile</button>
                        <button class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call</button>
                        <button class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn btn-outline"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-outline"><i class="far fa-bookmark"></i> Save</button>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="dir-card">
                    <div class="card-top">
                        <span class="card-name">Smart Lock Hub</span>
                        <span class="badge-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
                    </div>
                    <div class="rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span> <span class="count">(4.6 · 34 reviews)</span>
                    </div>
                    <span class="category-tag"><i class="fas fa-lock"></i> Smart Locks</span>
                    <div class="location"><i class="fas fa-map-pin"></i> Wuse 2, Abuja</div>
                    <div class="about-text">Biometric, digital, and smart access solutions.</div>
                    <div class="stats">
                        <span><i class="fas fa-box"></i> 35 products</span>
                        <span><i class="fas fa-star"></i> 34 reviews</span>
                        <span><i class="fas fa-calendar-alt"></i> 4 yrs</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-primary">View Profile</button>
                        <button class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call</button>
                        <button class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn btn-outline"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-outline"><i class="far fa-bookmark"></i> Save</button>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="dir-card">
                    <div class="card-top">
                        <span class="card-name">Premium Marble Nigeria</span>
                        <span class="badge-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
                    </div>
                    <div class="rating">
                        <span class="stars">⭐⭐⭐⭐⭐</span> <span class="count">(4.8 · 55 reviews)</span>
                    </div>
                    <span class="category-tag"><i class="fas fa-gem"></i> Marble &amp; Granite</span>
                    <div class="location"><i class="fas fa-map-pin"></i> Lugbe, Abuja</div>
                    <div class="about-text">Premium natural stone, granite, and quartz surfaces.</div>
                    <div class="stats">
                        <span><i class="fas fa-box"></i> 80 products</span>
                        <span><i class="fas fa-star"></i> 55 reviews</span>
                        <span><i class="fas fa-calendar-alt"></i> 10 yrs</span>
                    </div>
                    <div class="card-actions">
                        <button class="btn btn-primary">View Profile</button>
                        <button class="btn btn-outline"><i class="fas fa-phone-alt"></i> Call</button>
                        <button class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn btn-outline"><i class="fas fa-file-invoice"></i> Quote</button>
                        <button class="btn btn-outline"><i class="far fa-bookmark"></i> Save</button>
                    </div>
                </div>
            </div>

            <!-- PAGINATION -->
            <div class="dir-pagination">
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

    <!-- ===== FEATURED BUSINESSES ===== -->
    <div class="dir-section-title"><i class="fas fa-star"></i> Featured This Week</div>
    <div class="dir-carousel">
        <div class="dir-carousel-item"><i class="fas fa-door-open"></i> Prime Axis International</div>
        <div class="dir-carousel-item"><i class="fas fa-cube"></i> Dangote Cement Distributor</div>
        <div class="dir-carousel-item"><i class="fas fa-home"></i> ABC Roofing</div>
        <div class="dir-carousel-item"><i class="fas fa-lock"></i> Smart Lock Hub</div>
        <div class="dir-carousel-item"><i class="fas fa-gem"></i> Premium Marble Nigeria</div>
    </div>

    <!-- ===== TRENDING SEARCHES ===== -->
    <div class="dir-section-title"><i class="fas fa-fire"></i> Trending Searches</div>
    <div class="dir-trending">
        <span>Turkish Doors</span>
        <span>Cement</span>
        <span>Roofing Sheets</span>
        <span>Marble</span>
        <span>Smart Locks</span>
        <span>Architects in Abuja</span>
        <span>Contractors in Lagos</span>
    </div>

    <!-- ===== MAP VIEW ===== -->
    <div class="dir-section-title"><i class="fas fa-map"></i> Explore On The Map</div>
    <div class="dir-map">
        <i class="fas fa-map-marked-alt"></i>
        <div><strong>Google Maps Integration</strong> — Supplier &amp; Professional Pins</div>
        <div class="map-badge">
            <span><i class="fas fa-circle" style="color:#0b6b3c;"></i> Nearby</span>
            <span><i class="fas fa-check-circle" style="color:#c7a663;"></i> Verified</span>
            <span><i class="fas fa-clock" style="color:#25d366;"></i> Open Now</span>
        </div>
    </div>

    <!-- ===== VERIFIED CTA ===== -->
    <div class="dir-section-title"><i class="fas fa-shield-alt"></i> Why Choose Verified Businesses?</div>
    <div class="dir-verified-cta">
        <div class="left">
            <strong>Identity · Business · Address · Documents · Quality</strong>
            <div class="sub-text">Verified businesses have undergone full assessment.</div>
        </div>
        <button class="btn-claim"><i class="fas fa-check-circle"></i> Become Verified</button>
    </div>

    <!-- ===== RECOMMENDED ===== -->
    <div class="dir-section-title"><i class="fas fa-thumbs-up"></i> Recommended For You</div>
    <div class="dir-carousel">
        <div class="dir-carousel-item"><i class="fas fa-hard-hat"></i> K&amp;K Contractors</div>
        <div class="dir-carousel-item"><i class="fas fa-ruler-combined"></i> QS Consult Abuja</div>
        <div class="dir-carousel-item"><i class="fas fa-tools"></i> Master Builders</div>
        <div class="dir-carousel-item"><i class="fas fa-paint-brush"></i> D'Interior</div>
    </div>

    <!-- ===== BUSINESS SPOTLIGHT ===== -->
    <div class="dir-section-title"><i class="fas fa-crown"></i> Supplier Of The Month</div>
    <div class="dir-spotlight">
        <div>
            <div class="spot-name">Prime Axis International Ltd.</div>
            <div class="spot-quote">“Serving Nigeria's construction industry for over a decade.”</div>
        </div>
        <span class="spot-badge"><i class="fas fa-star"></i> Featured</span>
    </div>

    <!-- ===== MARKET INSIGHTS ===== -->
    <div class="dir-section-title"><i class="fas fa-chart-line"></i> BuildWise Market Insights</div>
    <div class="dir-insights">
        <div class="insight-card"><i class="fas fa-user-plus"></i> 25 new suppliers this month</div>
        <div class="insight-card"><i class="fas fa-map-pin"></i> Abuja highest supplier activity</div>
        <div class="insight-card"><i class="fas fa-door-open"></i> Doors most searched category</div>
        <div class="insight-card"><i class="fas fa-chart-bar"></i> Roofing enquiries +15%</div>
    </div>

    <!-- ===== CLAIM BUSINESS ===== -->
    <div class="dir-section-title"><i class="fas fa-handshake"></i> Claim Your Business</div>
    <div class="dir-claim">
        <div>
            <div class="claim-title">Is This Your Business?</div>
            <div class="claim-sub">Found your business on BuildWise? Claim your profile today and start receiving leads.</div>
        </div>
        <button class="btn-claim"><i class="fas fa-pen"></i> Claim My Business</button>
    </div>

    <!-- ===== NEWSLETTER ===== -->
    <div class="dir-newsletter">
        <div>
            <h3>Stay Updated</h3>
            <div class="sub">Weekly price updates · Supplier recommendations · Market insights · Industry news</div>
        </div>
        <div class="input-group">
            <input type="email" placeholder="Your email address">
            <button>Subscribe</button>
        </div>
    </div>

</div>

<script>
    // Simple interaction for demo purposes
    document.addEventListener('DOMContentLoaded', function() {
        // Filter items toggle active state
        document.querySelectorAll('.filter-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove active from siblings in same group
                const parent = this.closest('.filter-group');
                parent.querySelectorAll('.filter-item').forEach(el => {
                    el.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // Carousel item click
        document.querySelectorAll('.dir-carousel-item, .dir-trending span, .dir-chips span').forEach(item => {
            item.addEventListener('click', function() {
                const text = this.textContent.trim();
                const searchInput = document.querySelector('.dir-search input');
                if (searchInput) {
                    searchInput.value = text;
                    searchInput.focus();
                }
            });
        });

        // Search button
        document.querySelector('.btn-search')?.addEventListener('click', function(e) {
            e.preventDefault();
            const input = document.querySelector('.dir-search input');
            if (input && input.value.trim()) {
                alert('🔍 Searching for: "' + input.value.trim() + '"\n\nResults will be filtered.');
            } else {
                alert('Please enter a search term.');
            }
        });

        // Enter key on search
        document.querySelector('.dir-search input')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('.btn-search')?.click();
            }
        });

        // View Profile buttons
        document.querySelectorAll('.btn-primary').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.dir-card');
                const name = card?.querySelector('.card-name')?.textContent || 'Business';
                alert('📄 Opening profile: ' + name + '\n\nFull business profile page will load here.');
            });
        });

        // Call buttons
        document.querySelectorAll('.btn-outline .fa-phone-alt').forEach(icon => {
            icon.closest('.btn')?.addEventListener('click', function(e) {
                e.stopPropagation();
                alert('📞 Calling business...');
            });
        });

        // WhatsApp buttons
        document.querySelectorAll('.btn-whatsapp').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('💬 Opening WhatsApp chat...');
            });
        });

        // Quote buttons
        document.querySelectorAll('.btn-outline .fa-file-invoice').forEach(icon => {
            icon.closest('.btn')?.addEventListener('click', function(e) {
                e.stopPropagation();
                alert('📋 Request a quote form will open.');
            });
        });

        // Save buttons
        document.querySelectorAll('.btn-outline .fa-bookmark, .btn-outline .far.fa-bookmark').forEach(icon => {
            icon.closest('.btn')?.addEventListener('click', function(e) {
                e.stopPropagation();
                const isSaved = this.classList.contains('saved');
                this.classList.toggle('saved');
                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = isSaved ? 'far fa-bookmark' : 'fas fa-bookmark';
                }
                alert(isSaved ? '🔖 Business removed from saved.' : '🔖 Business saved!');
            });
        });

        // Claim buttons
        document.querySelectorAll('.btn-claim').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('✅ Claim your business form will open.');
            });
        });

        // Become Verified
        document.querySelector('.dir-verified-cta .btn-claim')?.addEventListener('click', function() {
            alert('🔒 Verification application form will open.');
        });

        // Newsletter subscribe
        document.querySelector('.dir-newsletter .input-group button')?.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input');
            if (input && input.value.trim()) {
                alert('✅ Subscribed with: ' + input.value.trim());
                input.value = '';
            } else {
                alert('Please enter your email address.');
            }
        });

        // Pagination
        document.querySelectorAll('.dir-pagination button').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.textContent.includes('Previous') || this.textContent.includes('Next')) {
                    alert('📄 Navigating to ' + this.textContent.trim() + ' page...');
                    return;
                }
                document.querySelectorAll('.dir-pagination .active').forEach(el => el.classList.remove('active'));
                this.classList.add('active');
                alert('📄 Showing page ' + this.textContent.trim());
            });
        });

        // Sort
        document.querySelector('.sort')?.addEventListener('click', function() {
            alert('🔽 Sorting options will appear.');
        });

        // Location select
        document.querySelector('.location-select')?.addEventListener('click', function() {
            alert('📍 Location dropdown will open.');
        });

        console.log('🏗️ BuildWise Vendor Directory loaded successfully!');
    });
</script>
@endsection