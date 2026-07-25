@extends('layouts.app')

@section('title', 'Marketplace - BuildWise Africa')

@section('content')
<style>
    /* ============================================
       MARKETPLACE PAGE STYLES
    ============================================ */

    .marketplace-page {
        padding-top: 0;
        background: #f8fafc;
    }

    /* ----- HERO SECTION ----- */
    .marketplace-hero {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        padding: 60px 0 50px;
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .marketplace-hero::before {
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

    .marketplace-hero::after {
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

    .marketplace-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
    }

    .marketplace-hero-content .badge {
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

    .marketplace-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.15;
    }

    .marketplace-hero-content h1 .highlight {
        color: var(--color-accent);
    }

    .marketplace-hero-content p {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.75);
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.7;
    }

    /* ----- SEARCH BAR ----- */
    .marketplace-search {
        display: flex;
        gap: 12px;
        max-width: 800px;
        margin: 0 auto 20px;
        flex-wrap: wrap;
    }

    .marketplace-search .search-wrapper {
        flex: 2;
        position: relative;
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        transition: all 0.3s ease;
    }

    .marketplace-search .search-wrapper:focus-within {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.3);
        box-shadow: 0 0 0 4px rgba(199, 182, 139, 0.1);
    }

    .marketplace-search .search-wrapper i {
        position: absolute;
        left: 16px;
        color: rgba(255, 255, 255, 0.5);
        font-size: 16px;
    }

    .marketplace-search .search-wrapper input {
        width: 100%;
        padding: 14px 16px 14px 46px;
        background: transparent;
        border: none;
        color: #fff;
        font-size: 15px;
        outline: none;
    }

    .marketplace-search .search-wrapper input::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .marketplace-search .search-btn {
        padding: 14px 32px;
        background: var(--color-accent);
        color: #0D452B;
        border: none;
        border-radius: 14px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .marketplace-search .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    /* ----- SEARCH EXAMPLES ----- */
    .search-examples {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }

    .search-examples span {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.5);
    }

    .search-examples .example-tag {
        background: rgba(255, 255, 255, 0.06);
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .search-examples .example-tag:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        transform: translateY(-2px);
    }

    /* ----- QUICK CATEGORIES ----- */
    .quick-categories {
        display: flex;
        gap: 6px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 0;
    }

    .quick-categories .cat-tag {
        background: rgba(255, 255, 255, 0.06);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.04);
        font-weight: 500;
    }

    .quick-categories .cat-tag:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        transform: translateY(-2px);
    }

    .quick-categories .cat-tag i {
        margin-right: 6px;
        font-size: 12px;
    }

    /* ----- MARKETPLACE STATS ----- */
    .marketplace-stats {
        display: flex;
        justify-content: center;
        gap: 50px;
        flex-wrap: wrap;
        padding: 30px 0;
        background: #fff;
        border-bottom: 1px solid #f0f0f5;
    }

    .marketplace-stats .stat {
        text-align: center;
    }

    .marketplace-stats .stat .number {
        font-family: 'Outfit', sans-serif;
        font-size: 36px;
        font-weight: 800;
        color: #0D452B;
        display: block;
        line-height: 1.2;
    }

    .marketplace-stats .stat .label {
        font-size: 14px;
        color: #6b7a8a;
        font-weight: 500;
    }

    .marketplace-stats .stat .number .highlight {
        color: var(--color-accent);
    }

    /* ----- FILTERS BAR ----- */
    .filters-bar {
        background: #fff;
        padding: 16px 24px;
        border-radius: 16px;
        margin: 24px auto;
        max-width: 1280px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.03);
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
    }

    .filters-bar .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filters-bar .filter-group .filter-label {
        font-size: 13px;
        font-weight: 600;
        color: #6b7a8a;
        margin-right: 4px;
    }

    .filters-bar select {
        padding: 8px 16px;
        border: 2px solid #e8eaed;
        border-radius: 10px;
        font-size: 13px;
        background: #fafbfc;
        cursor: pointer;
        outline: none;
        color: #1e1e2a;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23999' stroke-width='2' fill='none'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
        min-width: 140px;
    }

    .filters-bar select:focus {
        border-color: #0D452B;
    }

    .filters-bar .filter-chips {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .filters-bar .filter-chips .chip {
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 500;
        background: #f0f0f5;
        color: #6b7a8a;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .filters-bar .filter-chips .chip:hover {
        background: #e8f5ed;
        color: #0D452B;
    }

    .filters-bar .filter-chips .chip.active {
        background: #0D452B;
        color: #fff;
        border-color: #0D452B;
    }

    /* ----- FEATURED PRODUCTS CAROUSEL ----- */
    .featured-section {
        max-width: 1280px;
        margin: 30px auto 40px;
        padding: 0 20px;
    }

    .featured-section .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .featured-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .featured-section .section-header h2 i {
        color: #f5a623;
        margin-right: 8px;
    }

    .featured-section .section-header .view-all {
        color: #0D452B;
        font-weight: 600;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .featured-section .section-header .view-all:hover {
        color: var(--color-accent);
    }

    .featured-carousel {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
        overflow-x: auto;
        padding-bottom: 12px;
        scroll-snap-type: x mandatory;
    }

    .featured-carousel::-webkit-scrollbar {
        height: 4px;
    }
    .featured-carousel::-webkit-scrollbar-track {
        background: #f0f0f5;
        border-radius: 10px;
    }
    .featured-carousel::-webkit-scrollbar-thumb {
        background: var(--color-accent);
        border-radius: 10px;
    }

    .featured-item {
        min-width: 180px;
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        scroll-snap-align: start;
        border: 1px solid #f0f0f5;
    }

    .featured-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        border-color: var(--color-accent);
    }

    .featured-item .image-placeholder {
        width: 100%;
        height: 120px;
        background: linear-gradient(135deg, #e8f5ed, #f0f0f5);
        border-radius: 10px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: #0D452B;
    }

    .featured-item h4 {
        font-size: 14px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 2px;
    }

    .featured-item .price {
        font-size: 16px;
        font-weight: 800;
        color: #0D452B;
    }

    .featured-item .supplier-name {
        font-size: 12px;
        color: #6b7a8a;
    }

    .featured-item .trending-badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        color: #f5a623;
        background: #fef5e8;
        padding: 2px 10px;
        border-radius: 50px;
        margin-top: 4px;
    }

    /* ----- PRODUCT GRID ----- */
    .products-section {
        max-width: 1280px;
        margin: 0 auto 40px;
        padding: 0 20px;
    }

    .products-section .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .products-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .products-section .section-header .results-count {
        font-size: 14px;
        color: #6b7a8a;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    /* ----- PRODUCT CARD ----- */
    .product-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f5;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
        border-color: var(--color-accent);
    }

    .product-card .product-image {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, #e8f5ed, #f5f8f5);
        border-radius: 12px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: #0D452B;
        position: relative;
    }

    .product-card .product-image .save-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7a8a;
        font-size: 16px;
        backdrop-filter: blur(4px);
    }

    .product-card .product-image .save-btn:hover {
        background: #fff;
        color: #d14545;
        transform: scale(1.1);
    }

    .product-card .product-image .save-btn.saved {
        color: #d14545;
    }

    .product-card .product-image .badge-verified {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: #0D452B;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 12px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .product-card .product-image .badge-verified i {
        font-size: 10px;
    }

    .product-card h3 {
        font-size: 16px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 2px;
        line-height: 1.3;
    }

    .product-card .product-price {
        font-size: 22px;
        font-weight: 800;
        color: #0D452B;
        margin: 4px 0 2px;
    }

    .product-card .product-supplier {
        font-size: 13px;
        color: #6b7a8a;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .product-card .product-supplier i {
        font-size: 12px;
        color: #0D452B;
    }

    .product-card .product-location {
        font-size: 12px;
        color: #6b7a8a;
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 2px 0 10px;
    }

    .product-card .product-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
    }

    .product-card .product-rating .stars {
        color: #f5b342;
        font-size: 13px;
    }

    .product-card .product-rating .rating-number {
        font-weight: 700;
        font-size: 14px;
        color: #0d1b2a;
    }

    .product-card .product-rating .rating-count {
        font-size: 12px;
        color: #6b7a8a;
    }

    .product-card .product-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f0f0f5;
    }

    .product-card .product-actions .action-btn {
        padding: 8px 12px;
        border: none;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .product-card .product-actions .action-btn.view {
        background: #0D452B;
        color: #fff;
    }

    .product-card .product-actions .action-btn.view:hover {
        background: #072e1d;
        transform: translateY(-2px);
    }

    .product-card .product-actions .action-btn.quote {
        background: var(--color-accent);
        color: #0D452B;
    }

    .product-card .product-actions .action-btn.quote:hover {
        background: #a8946a;
        transform: translateY(-2px);
    }

    .product-card .product-actions .action-btn.whatsapp {
        background: #25D366;
        color: #fff;
    }

    .product-card .product-actions .action-btn.whatsapp:hover {
        background: #1da851;
        transform: translateY(-2px);
    }

    .product-card .product-actions .action-btn.save-action {
        background: #f0f0f5;
        color: #6b7a8a;
    }

    .product-card .product-actions .action-btn.save-action:hover {
        background: #e0e0e5;
        transform: translateY(-2px);
    }

    /* ----- LOAD MORE ----- */
    .load-more-section {
        text-align: center;
        margin: 30px 0 40px;
    }

    .load-more-section .btn-load-more {
        padding: 14px 48px;
        border: 2px solid #0D452B;
        border-radius: 12px;
        background: transparent;
        color: #0D452B;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .load-more-section .btn-load-more:hover {
        background: #0D452B;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(13, 69, 43, 0.15);
    }

    /* ----- FOUNDING SUPPLIERS ----- */
    .founding-suppliers {
        max-width: 1280px;
        margin: 0 auto 40px;
        padding: 0 20px;
    }

    .founding-suppliers .section-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .founding-suppliers .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .founding-suppliers .section-header h2 .gold {
        color: #f5a623;
    }

    .founding-suppliers-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .founding-supplier-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px 20px;
        text-align: center;
        border: 2px solid #f5a623;
        box-shadow: 0 4px 20px rgba(245, 166, 35, 0.08);
        transition: all 0.3s ease;
    }

    .founding-supplier-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 40px rgba(245, 166, 35, 0.15);
    }

    .founding-supplier-card .logo-placeholder {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f5a623, #e08e0b);
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 28px;
        font-weight: 800;
    }

    .founding-supplier-card h4 {
        font-size: 16px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .founding-supplier-card .badge-founder {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        color: #f5a623;
        background: #fef5e8;
        padding: 2px 14px;
        border-radius: 50px;
        margin-top: 4px;
    }

    .founding-supplier-card .badge-founder i {
        margin-right: 4px;
    }

    .founding-supplier-card .verified-text {
        font-size: 13px;
        color: #0d8c3c;
        margin-top: 6px;
        display: block;
    }

    .founding-supplier-card .verified-text i {
        margin-right: 4px;
    }

    /* ----- MARKET INSIGHTS ----- */
    .market-insights-section {
        max-width: 1280px;
        margin: 0 auto 40px;
        padding: 0 20px;
    }

    .market-insights-section .section-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .market-insights-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
    }

    .market-insights-section .section-header h2 i {
        color: #0D452B;
        margin-right: 8px;
    }

    .insights-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .insight-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border-left: 4px solid var(--color-accent);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
    }

    .insight-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    }

    .insight-card .trend-icon {
        font-size: 28px;
        margin-bottom: 8px;
        display: block;
    }

    .insight-card h4 {
        font-size: 16px;
        font-weight: 700;
        color: #0d1b2a;
        margin-bottom: 4px;
    }

    .insight-card p {
        font-size: 14px;
        color: #6b7a8a;
        line-height: 1.6;
    }

    .insight-card .percentage {
        display: inline-block;
        font-size: 20px;
        font-weight: 800;
        color: #0d8c3c;
        margin-top: 6px;
    }

    .insight-card .percentage.up {
        color: #0d8c3c;
    }

    .insight-card .percentage.down {
        color: #d14545;
    }

    /* ----- PROCUREMENT CTA ----- */
    .procurement-cta {
        max-width: 1280px;
        margin: 0 auto 40px;
        padding: 0 20px;
    }

    .procurement-cta .cta-box {
        background: linear-gradient(135deg, #0D452B 0%, #072e1d 100%);
        border-radius: 24px;
        padding: 50px 40px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .procurement-cta .cta-box::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -20%;
        width: 50%;
        height: 120%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.05) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .procurement-cta .cta-box .content {
        position: relative;
        z-index: 1;
    }

    .procurement-cta .cta-box h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .procurement-cta .cta-box p {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 24px;
    }

    .procurement-cta .cta-box .btn-procurement {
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

    .procurement-cta .cta-box .btn-procurement:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 40px rgba(199, 182, 139, 0.3);
    }

    /* ============================================
       RESPONSIVE
    ============================================ */

    @media (max-width: 1200px) {
        .product-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .featured-carousel {
            grid-template-columns: repeat(4, 1fr);
        }
        .founding-suppliers-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .insights-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .marketplace-hero-content h1 {
            font-size: 36px;
        }
        .marketplace-search {
            flex-direction: column;
            max-width: 500px;
            margin: 0 auto 16px;
        }
        .marketplace-search .search-wrapper {
            flex: unset;
        }
        .marketplace-search .search-btn {
            width: 100%;
            justify-content: center;
        }
        .marketplace-stats {
            gap: 24px;
        }
        .marketplace-stats .stat .number {
            font-size: 28px;
        }
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .featured-carousel {
            grid-template-columns: repeat(3, 1fr);
        }
        .filters-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .filters-bar .filter-group {
            flex-wrap: wrap;
        }
        .filters-bar .filter-chips {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 4px;
        }
    }

    @media (max-width: 768px) {
        .marketplace-hero {
            padding: 40px 0 30px;
        }
        .marketplace-hero-content h1 {
            font-size: 28px;
        }
        .marketplace-hero-content p {
            font-size: 16px;
        }
        .marketplace-stats {
            gap: 16px;
            padding: 20px 0;
        }
        .marketplace-stats .stat .number {
            font-size: 22px;
        }
        .marketplace-stats .stat .label {
            font-size: 12px;
        }
        .search-examples {
            gap: 4px;
        }
        .search-examples .example-tag {
            font-size: 11px;
            padding: 3px 10px;
        }
        .quick-categories .cat-tag {
            font-size: 11px;
            padding: 4px 12px;
        }
        .quick-categories .cat-tag i {
            display: none;
        }

        .product-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .product-card {
            padding: 14px;
        }
        .product-card .product-image {
            height: 140px;
            font-size: 36px;
        }
        .product-card h3 {
            font-size: 14px;
        }
        .product-card .product-price {
            font-size: 18px;
        }
        .product-card .product-actions {
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }
        .product-card .product-actions .action-btn {
            font-size: 11px;
            padding: 6px 8px;
        }
        .product-card .product-actions .action-btn span {
            display: none;
        }

        .featured-carousel {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .featured-item {
            min-width: 140px;
            padding: 12px;
        }
        .featured-item .image-placeholder {
            height: 80px;
            font-size: 24px;
        }

        .founding-suppliers-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .founding-supplier-card {
            padding: 16px;
        }
        .founding-supplier-card .logo-placeholder {
            width: 56px;
            height: 56px;
            font-size: 20px;
        }

        .insights-grid {
            grid-template-columns: 1fr;
        }

        .procurement-cta .cta-box {
            padding: 30px 20px;
        }
        .procurement-cta .cta-box h2 {
            font-size: 24px;
        }
        .procurement-cta .cta-box .btn-procurement {
            width: 100%;
            justify-content: center;
        }

        .products-section .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .products-section .section-header h2 {
            font-size: 22px;
        }
        .featured-section .section-header h2 {
            font-size: 22px;
        }
        .founding-suppliers .section-header h2 {
            font-size: 22px;
        }
        .market-insights-section .section-header h2 {
            font-size: 22px;
        }

        .filters-bar {
            padding: 12px 16px;
        }
        .filters-bar select {
            min-width: 100%;
            font-size: 12px;
            padding: 6px 12px;
            padding-right: 32px;
        }
        .filters-bar .filter-chips .chip {
            font-size: 11px;
            padding: 3px 10px;
        }
    }

    @media (max-width: 480px) {
        .marketplace-hero-content h1 {
            font-size: 24px;
        }
        .marketplace-hero-content .badge {
            font-size: 11px;
            padding: 4px 14px;
        }
        .marketplace-stats {
            gap: 12px;
            flex-wrap: wrap;
        }
        .marketplace-stats .stat {
            flex: 1 0 45%;
        }
        .marketplace-stats .stat .number {
            font-size: 20px;
        }

        .product-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .product-card {
            padding: 10px;
        }
        .product-card .product-image {
            height: 100px;
            font-size: 28px;
        }
        .product-card h3 {
            font-size: 12px;
        }
        .product-card .product-price {
            font-size: 15px;
        }
        .product-card .product-supplier {
            font-size: 11px;
        }
        .product-card .product-location {
            font-size: 10px;
        }
        .product-card .product-rating .stars {
            font-size: 11px;
        }
        .product-card .product-rating .rating-number {
            font-size: 12px;
        }
        .product-card .product-rating .rating-count {
            font-size: 10px;
        }
        .product-card .product-actions {
            grid-template-columns: 1fr 1fr;
            gap: 4px;
        }
        .product-card .product-actions .action-btn {
            font-size: 10px;
            padding: 4px 6px;
            border-radius: 8px;
        }
        .product-card .product-actions .action-btn i {
            font-size: 12px;
        }

        .featured-carousel {
            grid-template-columns: 1fr 1fr;
        }
        .featured-item {
            min-width: 120px;
            padding: 10px;
        }
        .featured-item .image-placeholder {
            height: 60px;
            font-size: 20px;
        }
        .featured-item h4 {
            font-size: 12px;
        }
        .featured-item .price {
            font-size: 14px;
        }

        .founding-suppliers-grid {
            grid-template-columns: 1fr 1fr;
        }
        .founding-supplier-card .logo-placeholder {
            width: 48px;
            height: 48px;
            font-size: 16px;
        }
        .founding-supplier-card h4 {
            font-size: 14px;
        }

        .search-examples .example-tag {
            font-size: 10px;
            padding: 2px 8px;
        }
        .quick-categories .cat-tag {
            font-size: 10px;
            padding: 3px 10px;
        }

        .filters-bar .filter-group .filter-label {
            font-size: 11px;
        }
        .filters-bar select {
            font-size: 11px;
            padding: 5px 10px;
            padding-right: 28px;
        }
        .filters-bar .filter-chips .chip {
            font-size: 10px;
            padding: 2px 8px;
        }

        .procurement-cta .cta-box h2 {
            font-size: 20px;
        }
        .procurement-cta .cta-box p {
            font-size: 14px;
        }
        .procurement-cta .cta-box .btn-procurement {
            font-size: 14px;
            padding: 14px 24px;
        }

        .load-more-section .btn-load-more {
            padding: 12px 32px;
            font-size: 13px;
        }
    }
</style>

<!-- ==========================================
   MARKETPLACE PAGE
========================================== -->
<section class="marketplace-page">

    <!-- HERO SECTION -->
    <div class="marketplace-hero">
        <div class="marketplace-hero-content">
            <div class="badge">
                <i class="fa-solid fa-store"></i> 50,000+ Products Available
            </div>
            <h1>Africa's <span class="highlight">Construction</span> Marketplace</h1>
            <p>Discover thousands of building materials and connect directly with trusted suppliers.</p>

            <!-- Search Bar -->
            <div class="marketplace-search">
                <div class="search-wrapper">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="mainSearch" placeholder="Search products..." />
                </div>
                <button class="search-btn" onclick="performSearch()">
                    <i class="fa-solid fa-arrow-right"></i> Search
                </button>
            </div>

            <!-- Search Examples -->
            <div class="search-examples">
                <span>Examples:</span>
                <span class="example-tag" onclick="setSearch('Turkish Doors')">🚪 Turkish Doors</span>
                <span class="example-tag" onclick="setSearch('Cement')">🧱 Cement</span>
                <span class="example-tag" onclick="setSearch('Marble')">🪨 Marble</span>
                <span class="example-tag" onclick="setSearch('Roofing Sheets')">🏠 Roofing Sheets</span>
                <span class="example-tag" onclick="setSearch('Smart Locks')">🔐 Smart Locks</span>
            </div>

            <!-- Quick Categories -->
            <div class="quick-categories">
                <span class="cat-tag" onclick="filterCategory('doors')"><i class="fa-solid fa-door-open"></i> Doors</span>
                <span class="cat-tag" onclick="filterCategory('cement')"><i class="fa-solid fa-cubes"></i> Cement</span>
                <span class="cat-tag" onclick="filterCategory('tiles')"><i class="fa-solid fa-th-large"></i> Tiles</span>
                <span class="cat-tag" onclick="filterCategory('roofing')"><i class="fa-solid fa-house-chimney"></i> Roofing</span>
                <span class="cat-tag" onclick="filterCategory('electrical')"><i class="fa-solid fa-bolt"></i> Electrical</span>
                <span class="cat-tag" onclick="filterCategory('plumbing')"><i class="fa-solid fa-faucet"></i> Plumbing</span>
                <span class="cat-tag" onclick="filterCategory('paint')"><i class="fa-solid fa-paint-roller"></i> Paint</span>
                <span class="cat-tag" onclick="filterCategory('furniture')"><i class="fa-solid fa-couch"></i> Furniture</span>
                <span class="cat-tag" onclick="filterCategory('pop')"><i class="fa-solid fa-palette"></i> POP</span>
                <span class="cat-tag" onclick="filterCategory('smart')"><i class="fa-solid fa-microchip"></i> Smart Home</span>
            </div>
        </div>
    </div>

    <!-- STATS SECTION -->
    <div class="marketplace-stats">
        <div class="stat">
            <span class="number">50,000<span class="highlight">+</span></span>
            <span class="label">Products</span>
        </div>
        <div class="stat">
            <span class="number">1,000<span class="highlight">+</span></span>
            <span class="label">Suppliers</span>
        </div>
        <div class="stat">
            <span class="number">20<span class="highlight">+</span></span>
            <span class="label">Categories</span>
        </div>
        <div class="stat">
            <span class="number">10,000<span class="highlight">+</span></span>
            <span class="label">Quotes Requested</span>
        </div>
    </div>

    <!-- FILTERS BAR -->
    <div class="filters-bar">
        <div class="filter-group">
            <span class="filter-label"><i class="fa-solid fa-sliders"></i> Category:</span>
            <select id="categoryFilter" onchange="applyFilters()">
                <option value="all">All Categories</option>
                <option value="doors">Security Doors</option>
                <option value="cement">Cement</option>
                <option value="roofing">Roofing</option>
                <option value="tiles">Tiles</option>
                <option value="marble">Marble</option>
                <option value="plumbing">Plumbing</option>
                <option value="electrical">Electrical</option>
            </select>
        </div>

        <div class="filter-group">
            <span class="filter-label"><i class="fa-solid fa-tag"></i> Price:</span>
            <select id="priceFilter" onchange="applyFilters()">
                <option value="all">All Prices</option>
                <option value="0-50000">₦0 - ₦50,000</option>
                <option value="50000-500000">₦50,000 - ₦500,000</option>
                <option value="500000+">₦500,000+</option>
            </select>
        </div>

        <div class="filter-group">
            <span class="filter-label"><i class="fa-solid fa-user-check"></i> Supplier:</span>
            <select id="supplierFilter" onchange="applyFilters()">
                <option value="all">All Suppliers</option>
                <option value="verified">Verified</option>
                <option value="premium">Premium</option>
                <option value="founding">Founding Member</option>
            </select>
        </div>

        <div class="filter-group">
            <span class="filter-label"><i class="fa-solid fa-location-dot"></i> Location:</span>
            <select id="locationFilter" onchange="applyFilters()">
                <option value="all">All Cities</option>
                <option value="abuja">Abuja</option>
                <option value="lagos">Lagos</option>
                <option value="portharcourt">Port Harcourt</option>
                <option value="kano">Kano</option>
                <option value="enugu">Enugu</option>
            </select>
        </div>

        <div class="filter-group">
            <span class="filter-label"><i class="fa-solid fa-arrow-up-wide-short"></i> Sort:</span>
            <select id="sortFilter" onchange="applyFilters()">
                <option value="popular">Most Popular</option>
                <option value="lowest">Lowest Price</option>
                <option value="highest">Highest Price</option>
                <option value="rating">Highest Rated</option>
                <option value="newest">Newest</option>
                <option value="trending">Trending</option>
            </select>
        </div>
    </div>

    <!-- FEATURED PRODUCTS CAROUSEL -->
    <div class="featured-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-fire"></i> Trending This Week</h2>
            <a href="#" class="view-all">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="featured-carousel" id="featuredCarousel">
            <div class="featured-item">
                <div class="image-placeholder">🚪</div>
                <h4>Israeli Madrid Door</h4>
                <div class="price">₦380,000</div>
                <div class="supplier-name">Prime Axis Int'l</div>
                <span class="trending-badge"><i class="fa-solid fa-fire"></i> Trending</span>
            </div>
            <div class="featured-item">
                <div class="image-placeholder">🔐</div>
                <h4>Turkish Security Door</h4>
                <div class="price">₦450,000</div>
                <div class="supplier-name">SecureGate Ltd</div>
                <span class="trending-badge"><i class="fa-solid fa-fire"></i> Trending</span>
            </div>
            <div class="featured-item">
                <div class="image-placeholder">🔒</div>
                <h4>Smart Lock</h4>
                <div class="price">₦250,000</div>
                <div class="supplier-name">SmartHome NG</div>
                <span class="trending-badge"><i class="fa-solid fa-fire"></i> Trending</span>
            </div>
            <div class="featured-item">
                <div class="image-placeholder">🧱</div>
                <h4>Premium Cement</h4>
                <div class="price">₦7,800</div>
                <div class="supplier-name">Dangote Cement</div>
                <span class="trending-badge"><i class="fa-solid fa-fire"></i> Trending</span>
            </div>
            <div class="featured-item">
                <div class="image-placeholder">🪨</div>
                <h4>Marble Tiles</h4>
                <div class="price">₦2,500</div>
                <div class="supplier-name">Tiles & More</div>
                <span class="trending-badge"><i class="fa-solid fa-fire"></i> Trending</span>
            </div>
            <div class="featured-item">
                <div class="image-placeholder">🏠</div>
                <h4>Roofing Sheets</h4>
                <div class="price">₦16,500</div>
                <div class="supplier-name">RoofMaster Ltd</div>
                <span class="trending-badge"><i class="fa-solid fa-fire"></i> Trending</span>
            </div>
        </div>
    </div>

    <!-- PRODUCT GRID -->
    <div class="products-section">
        <div class="section-header">
            <h2>All Products</h2>
            <span class="results-count" id="resultsCount">Showing 8 products</span>
        </div>
        <div class="product-grid" id="productGrid">
            <!-- Product 1 -->
            <div class="product-card" data-category="doors" data-price="380000" data-supplier="verified" data-location="abuja">
                <div class="product-image">
                    🚪
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                </div>
                <h3>Israeli Madrid Security Door</h3>
                <div class="product-price">₦380,000</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> Prime Axis International Ltd.</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Abuja</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i></span>
                    <span class="rating-number">4.9</span>
                    <span class="rating-count">(47 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card" data-category="doors" data-price="450000" data-supplier="verified" data-location="lagos">
                <div class="product-image">
                    🔐
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                </div>
                <h3>Turkish Security Door</h3>
                <div class="product-price">₦450,000</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> SecureGate Ltd.</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Lagos</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
                    <span class="rating-number">5.0</span>
                    <span class="rating-count">(32 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card" data-category="smart" data-price="250000" data-supplier="premium" data-location="abuja">
                <div class="product-image">
                    🔒
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-star"></i> Premium</span>
                </div>
                <h3>Smart Lock - Biometric</h3>
                <div class="product-price">₦250,000</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> SmartHome NG</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Abuja</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></span>
                    <span class="rating-number">4.2</span>
                    <span class="rating-count">(18 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card" data-category="roofing" data-price="16500" data-supplier="verified" data-location="lagos">
                <div class="product-image">
                    🏠
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                </div>
                <h3>Stone-Coated Roofing Sheet</h3>
                <div class="product-price">₦16,500</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> RoofMaster Ltd.</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Lagos</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></span>
                    <span class="rating-number">4.1</span>
                    <span class="rating-count">(56 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 5 -->
            <div class="product-card" data-category="tiles" data-price="2500" data-supplier="verified" data-location="abuja">
                <div class="product-image">
                    🪨
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                </div>
                <h3>Premium Marble Tiles</h3>
                <div class="product-price">₦2,500</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> Tiles & More Ltd.</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Abuja</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
                    <span class="rating-number">4.8</span>
                    <span class="rating-count">(43 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 6 -->
            <div class="product-card" data-category="cement" data-price="7800" data-supplier="founding" data-location="lagos">
                <div class="product-image">
                    🧱
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified" style="background:#f5a623;"><i class="fa-solid fa-crown"></i> Founding</span>
                </div>
                <h3>Premium Cement 50kg</h3>
                <div class="product-price">₦7,800</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> Dangote Cement</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Lagos</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
                    <span class="rating-number">4.9</span>
                    <span class="rating-count">(128 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 7 -->
            <div class="product-card" data-category="electrical" data-price="35000" data-supplier="verified" data-location="portharcourt">
                <div class="product-image">
                    ⚡
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                </div>
                <h3>Industrial Generator Set</h3>
                <div class="product-price">₦35,000</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> ElectroTech Supplies</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Port Harcourt</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></span>
                    <span class="rating-number">4.3</span>
                    <span class="rating-count">(27 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>

            <!-- Product 8 -->
            <div class="product-card" data-category="plumbing" data-price="12000" data-supplier="premium" data-location="kano">
                <div class="product-image">
                    🚿
                    <button class="save-btn" onclick="toggleSave(this)" title="Save product">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <span class="badge-verified"><i class="fa-solid fa-star"></i> Premium</span>
                </div>
                <h3>Water Pump System</h3>
                <div class="product-price">₦12,000</div>
                <div class="product-supplier"><i class="fa-solid fa-building"></i> AquaFlow Ltd.</div>
                <div class="product-location"><i class="fa-solid fa-location-dot"></i> Kano</div>
                <div class="product-rating">
                    <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></span>
                    <span class="rating-number">4.0</span>
                    <span class="rating-count">(15 reviews)</span>
                </div>
                <div class="product-actions">
                    <button class="action-btn view" onclick="viewProduct(this)"><i class="fa-solid fa-eye"></i> <span>View</span></button>
                    <button class="action-btn quote" onclick="requestQuote(this)"><i class="fa-solid fa-paper-plane"></i> <span>Quote</span></button>
                    <button class="action-btn whatsapp" onclick="contactWhatsapp(this)"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></button>
                    <button class="action-btn save-action" onclick="toggleSave(this)"><i class="fa-regular fa-heart"></i> <span>Save</span></button>
                </div>
            </div>
        </div>
    </div>

    <!-- LOAD MORE -->
    <div class="load-more-section">
        <button class="btn-load-more" onclick="loadMoreProducts()">
            <i class="fa-solid fa-rotate"></i> Load More Products
        </button>
    </div>

    <!-- FOUNDING SUPPLIERS -->
    <div class="founding-suppliers">
        <div class="section-header">
            <h2>🏆 Founding <span class="gold">Suppliers</span></h2>
            <p style="color:#6b7a8a; margin-top:4px;">Trusted partners building the future of construction</p>
        </div>
        <div class="founding-suppliers-grid">
            <div class="founding-supplier-card">
                <div class="logo-placeholder">D</div>
                <h4>Dangote Cement</h4>
                <span class="badge-founder"><i class="fa-solid fa-crown"></i> Founding Member</span>
                <span class="verified-text"><i class="fa-solid fa-check-circle"></i> Verified</span>
            </div>
            <div class="founding-supplier-card">
                <div class="logo-placeholder">B</div>
                <h4>BUA Cement</h4>
                <span class="badge-founder"><i class="fa-solid fa-crown"></i> Founding Member</span>
                <span class="verified-text"><i class="fa-solid fa-check-circle"></i> Verified</span>
            </div>
            <div class="founding-supplier-card">
                <div class="logo-placeholder">L</div>
                <h4>Lafarge Africa</h4>
                <span class="badge-founder"><i class="fa-solid fa-crown"></i> Founding Member</span>
                <span class="verified-text"><i class="fa-solid fa-check-circle"></i> Verified</span>
            </div>
            <div class="founding-supplier-card">
                <div class="logo-placeholder">J</div>
                <h4>Julius Berger</h4>
                <span class="badge-founder"><i class="fa-solid fa-crown"></i> Founding Member</span>
                <span class="verified-text"><i class="fa-solid fa-check-circle"></i> Verified</span>
            </div>
        </div>
    </div>

    <!-- MARKET INSIGHTS -->
    <div class="market-insights-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-lightbulb"></i> BuildWise Insights</h2>
            <p style="color:#6b7a8a; margin-top:4px;">What's trending in the construction market</p>
        </div>
        <div class="insights-grid">
            <div class="insight-card">
                <span class="trend-icon">📈</span>
                <h4>Security Door Searches</h4>
                <p>Interest in security doors has increased significantly</p>
                <span class="percentage up"><i class="fa-solid fa-arrow-up"></i> 22%</span>
            </div>
            <div class="insight-card">
                <span class="trend-icon">🏠</span>
                <h4>Roofing Demand</h4>
                <p>Highest demand for roofing materials in Abuja</p>
                <span class="percentage up"><i class="fa-solid fa-arrow-up"></i> 18%</span>
            </div>
            <div class="insight-card">
                <span class="trend-icon">🔐</span>
                <h4>Smart Locks Trending</h4>
                <p>Smart home technology adoption is growing rapidly</p>
                <span class="percentage up"><i class="fa-solid fa-arrow-up"></i> 35%</span>
            </div>
        </div>
    </div>

    <!-- PROCUREMENT CTA -->
    <div class="procurement-cta">
        <div class="cta-box">
            <div class="content">
                <h2>Can't Find What You're Looking For?</h2>
                <p>Let BuildWise find it for you. Submit a procurement request and we'll match you with the right supplier.</p>
                <button class="btn-procurement" onclick="openProcurement()">
                    <i class="fa-solid fa-file-pen"></i> Submit Procurement Request
                </button>
            </div>
        </div>
    </div>

</section>

<script>
    // ============================================
    // SEARCH FUNCTIONS
    // ============================================
    function performSearch() {
        const query = document.getElementById('mainSearch').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
            const supplier = card.querySelector('.product-supplier')?.textContent.toLowerCase() || '';
            const location = card.querySelector('.product-location')?.textContent.toLowerCase() || '';

            if (title.includes(query) || supplier.includes(query) || location.includes(query)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        updateResultsCount();
    }

    function setSearch(query) {
        document.getElementById('mainSearch').value = query;
        performSearch();
    }

    function filterCategory(category) {
        document.getElementById('categoryFilter').value = category;
        applyFilters();
    }

    // ============================================
    // FILTER FUNCTIONS
    // ============================================
    function applyFilters() {
        const category = document.getElementById('categoryFilter').value;
        const price = document.getElementById('priceFilter').value;
        const supplier = document.getElementById('supplierFilter').value;
        const location = document.getElementById('locationFilter').value;
        const sort = document.getElementById('sortFilter').value;

        const cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            let show = true;

            // Category filter
            if (category !== 'all' && card.dataset.category !== category) {
                show = false;
            }

            // Price filter
            if (show && price !== 'all') {
                const cardPrice = parseInt(card.dataset.price);
                if (price === '0-50000' && cardPrice > 50000) show = false;
                else if (price === '50000-500000' && (cardPrice < 50000 || cardPrice > 500000)) show = false;
                else if (price === '500000+' && cardPrice < 500000) show = false;
            }

            // Supplier filter
            if (show && supplier !== 'all' && card.dataset.supplier !== supplier) {
                show = false;
            }

            // Location filter
            if (show && location !== 'all' && card.dataset.location !== location) {
                show = false;
            }

            card.style.display = show ? 'block' : 'none';
        });

        // Sort
        const grid = document.getElementById('productGrid');
        const visibleCards = Array.from(cards).filter(c => c.style.display !== 'none');

        visibleCards.sort((a, b) => {
            const priceA = parseInt(a.dataset.price);
            const priceB = parseInt(b.dataset.price);
            const ratingA = parseFloat(a.querySelector('.rating-number')?.textContent || 0);
            const ratingB = parseFloat(b.querySelector('.rating-number')?.textContent || 0);

            switch (sort) {
                case 'lowest':
                    return priceA - priceB;
                case 'highest':
                    return priceB - priceA;
                case 'rating':
                    return ratingB - ratingA;
                case 'popular':
                case 'trending':
                case 'newest':
                default:
                    return 0;
            }
        });

        visibleCards.forEach(card => grid.appendChild(card));
        updateResultsCount();
    }

    function updateResultsCount() {
        const visible = document.querySelectorAll('.product-card[style*="display: block"]').length;
        const total = document.querySelectorAll('.product-card').length;
        document.getElementById('resultsCount').textContent = `Showing ${visible} of ${total} products`;
    }

    // ============================================
    // SAVE PRODUCT
    // ============================================
    function toggleSave(element) {
        const icon = element.querySelector('i');
        if (icon.classList.contains('fa-regular')) {
            icon.classList.remove('fa-regular');
            icon.classList.add('fa-solid');
            element.classList.add('saved');
            showToast('Product saved to wishlist ❤️');
        } else {
            icon.classList.remove('fa-solid');
            icon.classList.add('fa-regular');
            element.classList.remove('saved');
            showToast('Product removed from wishlist');
        }
    }

    // ============================================
    // PRODUCT ACTIONS
    // ============================================
    function viewProduct(btn) {
        const card = btn.closest('.product-card');
        const title = card.querySelector('h3')?.textContent || 'Product';
        showToast(`Viewing details for: ${title}`);
    }

    function requestQuote(btn) {
        const card = btn.closest('.product-card');
        const title = card.querySelector('h3')?.textContent || 'Product';
        const price = card.querySelector('.product-price')?.textContent || '';
        showToast(`Quote requested for: ${title} - ${price}`);
    }

    function contactWhatsapp(btn) {
        const card = btn.closest('.product-card');
        const title = card.querySelector('h3')?.textContent || 'Product';
        const supplier = card.querySelector('.product-supplier')?.textContent.replace('🏢', '').trim() || 'Supplier';
        window.open(`https://wa.me/?text=Hi%20${encodeURIComponent(supplier)}%2C%20I'm%20interested%20in%20${encodeURIComponent(title)}%20on%20BuildWise`, '_blank');
    }

    // ============================================
    // PROCUREMENT REQUEST
    // ============================================
    function openProcurement() {
        showToast('📋 Opening procurement request form...');
    }

    // ============================================
    // LOAD MORE
    // ============================================
    function loadMoreProducts() {
        const btn = document.querySelector('.btn-load-more');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Loading...';
        btn.disabled = true;

        setTimeout(() => {
            // Simulate loading more products
            const grid = document.getElementById('productGrid');
            const existingCards = grid.querySelectorAll('.product-card');

            // Create a clone of first card for demo
            const firstCard = existingCards[0];
            if (firstCard) {
                const clone = firstCard.cloneNode(true);
                const title = clone.querySelector('h3');
                if (title) {
                    const titles = ['Steel Reinforced Door', 'Luxury Ceramic Tiles', 'Industrial Paint Set', 'Solar Panel Kit'];
                    title.textContent = titles[Math.floor(Math.random() * titles.length)];
                }
                const price = clone.querySelector('.product-price');
                if (price) {
                    const prices = ['₦280,000', '₦3,200', '₦45,000', '₦120,000'];
                    price.textContent = prices[Math.floor(Math.random() * prices.length)];
                }
                grid.appendChild(clone);
            }

            btn.innerHTML = '<i class="fa-solid fa-rotate"></i> Load More Products';
            btn.disabled = false;
            updateResultsCount();
            showToast('✅ More products loaded!');
        }, 1000);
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
                bottom: 24px;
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
        }, 3000);
    }

    // ============================================
    // INIT
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Real-time search
        document.getElementById('mainSearch')?.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') performSearch();
        });

        // Initial count
        updateResultsCount();

        // Search examples click
        document.querySelectorAll('.search-examples .example-tag').forEach(tag => {
            tag.addEventListener('click', function() {
                setSearch(this.textContent.trim());
            });
        });

        // Quick categories click
        document.querySelectorAll('.quick-categories .cat-tag').forEach(tag => {
            tag.addEventListener('click', function() {
                const category = this.textContent.trim().toLowerCase();
                const map = {
                    'doors': 'doors',
                    'cement': 'cement',
                    'tiles': 'tiles',
                    'roofing': 'roofing',
                    'electrical': 'electrical',
                    'plumbing': 'plumbing',
                    'paint': 'tiles',
                    'furniture': 'tiles',
                    'pop': 'tiles',
                    'smart home': 'smart'
                };
                filterCategory(map[category] || category);
                // Highlight active
                document.querySelectorAll('.quick-categories .cat-tag').forEach(c => c.style.background = 'rgba(255,255,255,0.06)');
                this.style.background = 'rgba(255,255,255,0.2)';
            });
        });
    });
</script>
@endsection