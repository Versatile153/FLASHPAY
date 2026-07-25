@extends('layouts.app1')

@section('title', 'Supplier Dashboard - BuildWise')

@section('content')
<style>
    /* ============================================
    SUPPLIER DASHBOARD STYLES - FULLY RESPONSIVE
    ============================================ */
    
    :root {
        --dashboard-primary: #0D452B;
        --dashboard-primary-dark: #072e1d;
        --dashboard-accent: #C7B68B;
        --dashboard-accent-dark: #a8946a;
        --dashboard-success: #0d8c3c;
        --dashboard-warning: #f5a623;
        --dashboard-danger: #dc2626;
        --dashboard-slate: #6B7A8A;
        --dashboard-charcoal: #1E1E2A;
        --dashboard-shadow: 0 2px 8px rgba(0,0,0,0.04);
        --dashboard-shadow-hover: 0 8px 30px rgba(0,0,0,0.08);
        --dashboard-radius: clamp(12px, 1.5vw, 20px);
        --dashboard-radius-sm: clamp(8px, 1vw, 12px);
        --dashboard-transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dashboard-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: clamp(12px, 2vw, 24px);
        background: #f8fafc;
        min-height: 100vh;
        width: 100%;
    }

    /* ===== HEADER ===== */
    .dashboard-header {
        background: linear-gradient(145deg, var(--dashboard-primary) 0%, var(--dashboard-primary-dark) 100%);
        padding: clamp(20px, 3vw, 36px) clamp(16px, 2.5vw, 36px);
        border-radius: var(--dashboard-radius);
        color: #fff;
        margin-bottom: clamp(16px, 2vw, 28px);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 40%;
        height: 80%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.08), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .dashboard-header .header-content {
        position: relative;
        z-index: 1;
    }

    .dashboard-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(20px, 3.5vw, 32px);
        font-weight: 800;
        line-height: 1.2;
    }

    .dashboard-header h1 .greeting-icon {
        display: inline-block;
        animation: wave 2s infinite;
    }

    @keyframes wave {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(15deg); }
        75% { transform: rotate(-10deg); }
    }

    .dashboard-header p {
        color: rgba(255,255,255,0.7);
        font-size: clamp(14px, 1.2vw, 17px);
        margin-bottom: clamp(12px, 1.5vw, 18px);
    }

    .header-actions {
        display: flex;
        gap: clamp(8px, 1vw, 14px);
        flex-wrap: wrap;
    }

    .header-actions .action-btn {
        padding: clamp(8px, 0.8vw, 12px) clamp(14px, 1.5vw, 22px);
        border-radius: var(--dashboard-radius-sm);
        border: 1px solid rgba(255,255,255,0.15);
        background: rgba(255,255,255,0.06);
        color: #fff;
        font-weight: 600;
        font-size: clamp(12px, 1vw, 14px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        flex: 1 1 auto;
        min-width: 120px;
        justify-content: center;
    }

    .header-actions .action-btn:hover {
        background: rgba(255,255,255,0.12);
        transform: translateY(-2px);
    }

    .header-actions .action-btn.primary {
        background: var(--dashboard-accent);
        color: var(--dashboard-primary);
        border-color: var(--dashboard-accent);
    }

    .header-actions .action-btn.primary:hover {
        background: var(--dashboard-accent-dark);
        border-color: var(--dashboard-accent-dark);
    }

    .header-actions .action-btn i {
        font-size: clamp(13px, 1.1vw, 15px);
    }

    /* ===== STATS GRID ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 160px), 1fr));
        gap: clamp(10px, 1.2vw, 18px);
        margin-bottom: clamp(16px, 2vw, 28px);
    }

    .stat-card {
        background: #fff;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(14px, 1.5vw, 22px) clamp(16px, 1.8vw, 24px);
        display: flex;
        align-items: center;
        gap: clamp(12px, 1.2vw, 18px);
        box-shadow: var(--dashboard-shadow);
        transition: var(--dashboard-transition);
        border: 1px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--dashboard-shadow-hover);
        border-color: #e8f5ed;
    }

    .stat-icon {
        width: clamp(42px, 5vw, 56px);
        height: clamp(42px, 5vw, 56px);
        border-radius: var(--dashboard-radius-sm);
        background: #e8f5ed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(18px, 2vw, 24px);
        color: var(--dashboard-primary);
        flex-shrink: 0;
    }

    .stat-info .stat-number {
        display: block;
        font-family: 'Outfit', sans-serif;
        font-size: clamp(20px, 2.8vw, 28px);
        font-weight: 800;
        color: var(--dashboard-charcoal);
        line-height: 1.2;
    }

    .stat-info .stat-label {
        font-size: clamp(11px, 0.9vw, 14px);
        color: var(--dashboard-slate);
    }

    /* ===== SECTION CARDS ===== */
    .dashboard-section {
        background: #fff;
        border-radius: var(--dashboard-radius);
        padding: clamp(16px, 2vw, 28px);
        margin-bottom: clamp(16px, 2vw, 24px);
        box-shadow: var(--dashboard-shadow);
        transition: var(--dashboard-transition);
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-section:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: clamp(12px, 1.5vw, 18px);
        flex-wrap: wrap;
        gap: 8px;
    }

    .section-header h2 {
        font-size: clamp(16px, 1.5vw, 20px);
        font-weight: 700;
        color: var(--dashboard-charcoal);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-header h2 i {
        color: var(--dashboard-primary);
        font-size: clamp(14px, 1.2vw, 18px);
    }

    .section-header .btn-link {
        color: var(--dashboard-primary);
        font-weight: 600;
        font-size: clamp(12px, 0.9vw, 14px);
        text-decoration: none;
        transition: color 0.3s ease;
        white-space: nowrap;
    }

    .section-header .btn-link:hover {
        color: var(--dashboard-accent);
    }

    /* ===== LEADS CENTER ===== */
    .leads-list {
        display: flex;
        flex-direction: column;
        gap: clamp(8px, 1vw, 12px);
    }

    .lead-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: clamp(10px, 1vw, 14px) clamp(12px, 1.2vw, 18px);
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        border: 1px solid #f0f0f5;
        transition: var(--dashboard-transition);
        flex-wrap: wrap;
        gap: 8px;
    }

    .lead-item:hover {
        border-color: var(--dashboard-accent);
    }

    .lead-item .lead-info .customer {
        font-weight: 600;
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
    }

    .lead-item .lead-info .product {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-slate);
        display: block;
    }

    .lead-item .lead-location {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-slate);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .lead-item .lead-status {
        font-size: clamp(10px, 0.7vw, 12px);
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .lead-status.new {
        color: var(--dashboard-primary);
        background: #e8f5ed;
    }

    .lead-status.contacted {
        color: var(--dashboard-warning);
        background: #fef5e8;
    }

    .lead-status.closed {
        color: var(--dashboard-slate);
        background: #f0f0f5;
    }

    .lead-status.quoted {
        color: var(--dashboard-success);
        background: #e8f5ed;
    }

    .lead-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .lead-actions .btn-sm {
        padding: clamp(4px, 0.5vw, 8px) clamp(8px, 0.8vw, 12px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(10px, 0.7vw, 12px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-sm.call {
        background: var(--dashboard-primary);
        color: #fff;
    }

    .btn-sm.call:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
    }

    .btn-sm.whatsapp {
        background: #25D366;
        color: #fff;
    }

    .btn-sm.whatsapp:hover {
        background: #1da851;
        transform: translateY(-2px);
    }

    .btn-sm.quote {
        background: var(--dashboard-accent);
        color: var(--dashboard-primary);
    }

    .btn-sm.quote:hover {
        background: var(--dashboard-accent-dark);
        transform: translateY(-2px);
    }

    .btn-sm.close {
        background: #f0f0f5;
        color: var(--dashboard-slate);
    }

    .btn-sm.close:hover {
        background: #e0e0e5;
        transform: translateY(-2px);
    }

    /* ===== BUSINESS SCORE ===== */
    .score-container {
        display: flex;
        gap: clamp(20px, 3vw, 40px);
        flex-wrap: wrap;
        align-items: center;
    }

    .score-circle {
        width: clamp(120px, 15vw, 160px);
        height: clamp(120px, 15vw, 160px);
        border-radius: 50%;
        background: conic-gradient(var(--dashboard-primary) 0% 85%, #f0f0f5 85% 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
    }

    .score-circle .score-inner {
        width: clamp(90px, 11vw, 120px);
        height: clamp(90px, 11vw, 120px);
        border-radius: 50%;
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .score-circle .score-inner .score-number {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(32px, 4vw, 44px);
        font-weight: 800;
        color: var(--dashboard-primary);
        line-height: 1;
    }

    .score-circle .score-inner .score-label {
        font-size: clamp(11px, 0.8vw, 14px);
        color: var(--dashboard-slate);
        font-weight: 500;
    }

    .score-improvements {
        flex: 1;
        min-width: 200px;
    }

    .score-improvements .improvement-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: clamp(4px, 0.5vw, 8px) 0;
        border-bottom: 1px solid #f0f0f5;
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-charcoal);
    }

    .score-improvements .improvement-item:last-child {
        border-bottom: none;
    }

    .score-improvements .improvement-item .points {
        font-weight: 600;
        color: var(--dashboard-success);
        font-size: clamp(11px, 0.7vw, 13px);
    }

    .score-improvements .improvement-item .check {
        color: var(--dashboard-success);
        font-size: clamp(14px, 1vw, 16px);
    }

    .score-progress {
        margin-top: 12px;
        width: 100%;
    }

    .score-progress .progress-bar {
        height: 8px;
        background: #f0f0f5;
        border-radius: 10px;
        overflow: hidden;
    }

    .score-progress .progress-bar .fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, var(--dashboard-primary), var(--dashboard-accent));
        transition: width 0.8s ease;
    }

    .score-progress .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
        margin-top: 4px;
    }

    /* ===== PRODUCTS TABLE ===== */
    .products-table {
        width: 100%;
        border-collapse: collapse;
        font-size: clamp(12px, 0.8vw, 14px);
        min-width: 350px;
    }

    .products-table th {
        text-align: left;
        padding: clamp(8px, 0.8vw, 12px) clamp(10px, 1vw, 14px);
        font-weight: 700;
        color: var(--dashboard-charcoal);
        border-bottom: 2px solid #f0f0f5;
        white-space: nowrap;
    }

    .products-table td {
        padding: clamp(8px, 0.8vw, 12px) clamp(10px, 1vw, 14px);
        border-bottom: 1px solid #f0f0f5;
        color: var(--dashboard-charcoal);
    }

    .products-table tr:last-child td {
        border-bottom: none;
    }

    .products-table .product-status {
        font-size: clamp(10px, 0.7vw, 12px);
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 20px;
    }

    .product-status.active {
        color: var(--dashboard-success);
        background: #e8f5ed;
    }

    .product-status.inactive {
        color: var(--dashboard-slate);
        background: #f0f0f5;
    }

    .product-status.out-of-stock {
        color: var(--dashboard-danger);
        background: #fde8e8;
    }

    .product-actions-cell {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
    }

    .product-actions-cell .btn-sm {
        padding: clamp(3px, 0.4vw, 6px) clamp(8px, 0.6vw, 12px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(10px, 0.6vw, 12px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }

    .product-actions-cell .btn-sm.edit {
        background: var(--dashboard-primary);
        color: #fff;
    }

    .product-actions-cell .btn-sm.edit:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
    }

    .product-actions-cell .btn-sm.delete {
        background: #fde8e8;
        color: var(--dashboard-danger);
    }

    .product-actions-cell .btn-sm.delete:hover {
        background: #f5d0d0;
        transform: translateY(-2px);
    }

    /* ===== PROMOTIONS ===== */
    .promotion-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr));
        gap: clamp(12px, 1.2vw, 18px);
    }

    .promotion-card {
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(14px, 1.5vw, 20px);
        border: 1px solid #f0f0f5;
        text-align: center;
        transition: var(--dashboard-transition);
    }

    .promotion-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--dashboard-shadow-hover);
        border-color: var(--dashboard-accent);
    }

    .promotion-card .promotion-name {
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        color: var(--dashboard-charcoal);
    }

    .promotion-card .promotion-price {
        font-size: clamp(18px, 1.8vw, 24px);
        font-weight: 800;
        color: var(--dashboard-primary);
        margin: 4px 0;
    }

    .promotion-card .promotion-price small {
        font-size: clamp(11px, 0.7vw, 13px);
        font-weight: 400;
        color: var(--dashboard-slate);
    }

    .promotion-card .btn-sm {
        margin-top: 8px;
        padding: clamp(6px, 0.6vw, 10px) clamp(16px, 1.2vw, 24px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        background: var(--dashboard-primary);
        color: #fff;
        width: 100%;
    }

    .promotion-card .btn-sm:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
    }

    /* ===== SUBSCRIPTION ===== */
    .subscription-card {
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(16px, 2vw, 24px);
        border: 2px solid var(--dashboard-accent);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .subscription-card .plan-info .plan-name {
        font-size: clamp(18px, 1.8vw, 24px);
        font-weight: 800;
        color: var(--dashboard-charcoal);
    }

    .subscription-card .plan-info .plan-details {
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-slate);
    }

    .subscription-card .plan-usage {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .subscription-card .plan-usage .usage-item {
        text-align: center;
    }

    .subscription-card .plan-usage .usage-item .usage-number {
        font-size: clamp(20px, 2vw, 26px);
        font-weight: 800;
        color: var(--dashboard-charcoal);
        display: block;
    }

    .subscription-card .plan-usage .usage-item .usage-label {
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
    }

    .subscription-card .btn-upgrade {
        padding: clamp(10px, 1vw, 14px) clamp(20px, 2vw, 32px);
        background: var(--dashboard-accent);
        color: var(--dashboard-primary);
        border: none;
        border-radius: var(--dashboard-radius-sm);
        font-weight: 700;
        font-size: clamp(13px, 0.8vw, 15px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        white-space: nowrap;
    }

    .subscription-card .btn-upgrade:hover {
        background: var(--dashboard-accent-dark);
        transform: translateY(-2px);
    }

    /* ===== REVIEWS ===== */
    .review-list {
        display: flex;
        flex-direction: column;
        gap: clamp(8px, 1vw, 12px);
    }

    .review-item {
        padding: clamp(10px, 1vw, 14px) clamp(12px, 1.2vw, 18px);
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        border-left: 4px solid #f5b342;
    }

    .review-item .review-stars {
        color: #f5b342;
        font-size: clamp(12px, 0.8vw, 14px);
        margin-bottom: 2px;
    }

    .review-item .review-text {
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
        font-style: italic;
    }

    .review-item .review-author {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-slate);
        font-weight: 500;
        margin-top: 2px;
    }

    /* ===== CATALOGUE ===== */
    .catalogue-actions {
        display: flex;
        gap: clamp(10px, 1.2vw, 16px);
        flex-wrap: wrap;
    }

    .catalogue-actions .catalogue-btn {
        padding: clamp(10px, 1vw, 14px) clamp(18px, 2vw, 28px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(13px, 0.8vw, 15px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        justify-content: center;
        min-width: 140px;
    }

    .catalogue-actions .catalogue-btn.primary {
        background: var(--dashboard-primary);
        color: #fff;
    }

    .catalogue-actions .catalogue-btn.primary:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
    }

    .catalogue-actions .catalogue-btn.outline {
        background: transparent;
        color: var(--dashboard-primary);
        border: 2px solid var(--dashboard-primary);
    }

    .catalogue-actions .catalogue-btn.outline:hover {
        background: var(--dashboard-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    .catalogue-actions .catalogue-btn.accent {
        background: var(--dashboard-accent);
        color: var(--dashboard-primary);
    }

    .catalogue-actions .catalogue-btn.accent:hover {
        background: var(--dashboard-accent-dark);
        transform: translateY(-2px);
    }

    /* ===== INSIGHTS ===== */
    .insights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr));
        gap: clamp(10px, 1vw, 14px);
    }

    .insight-item {
        padding: clamp(12px, 1.2vw, 18px);
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        border-left: 3px solid var(--dashboard-accent);
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
        transition: var(--dashboard-transition);
    }

    .insight-item:hover {
        transform: translateX(4px);
        box-shadow: var(--dashboard-shadow);
    }

    .insight-item .insight-icon {
        font-size: clamp(18px, 1.5vw, 22px);
        display: block;
        margin-bottom: 4px;
    }

    .insight-item .insight-trend {
        font-weight: 600;
        color: var(--dashboard-success);
    }

    .insight-item .insight-trend.down {
        color: var(--dashboard-danger);
    }

    /* ===== STAFF MANAGEMENT ===== */
    .staff-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 160px), 1fr));
        gap: clamp(10px, 1vw, 14px);
    }

    .staff-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: clamp(10px, 1vw, 14px);
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        border: 1px solid #f0f0f5;
        transition: var(--dashboard-transition);
    }

    .staff-card:hover {
        border-color: var(--dashboard-accent);
        transform: translateY(-2px);
    }

    .staff-card .staff-avatar {
        width: clamp(40px, 4vw, 50px);
        height: clamp(40px, 4vw, 50px);
        border-radius: 50%;
        background: linear-gradient(135deg, var(--dashboard-primary), var(--dashboard-accent));
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: clamp(16px, 1.2vw, 20px);
        flex-shrink: 0;
    }

    .staff-card .staff-info .staff-name {
        font-weight: 600;
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
    }

    .staff-card .staff-info .staff-role {
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
        display: block;
    }

    /* ===== ACTIVITY ===== */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: clamp(6px, 0.8vw, 10px);
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: clamp(10px, 1vw, 14px);
        padding: clamp(6px, 0.6vw, 10px) clamp(10px, 1vw, 14px);
        border-radius: var(--dashboard-radius-sm);
        transition: var(--dashboard-transition);
        font-size: clamp(13px, 0.8vw, 15px);
        color: var(--dashboard-charcoal);
        flex-wrap: wrap;
    }

    .activity-item:hover {
        background: #f8fafc;
    }

    .activity-item .activity-icon {
        width: clamp(28px, 3vw, 36px);
        height: clamp(28px, 3vw, 36px);
        border-radius: var(--dashboard-radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(12px, 1vw, 15px);
        flex-shrink: 0;
    }

    .activity-item .activity-icon.blue {
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6;
    }

    .activity-item .activity-icon.green {
        background: rgba(22, 163, 74, 0.08);
        color: #16a34a;
    }

    .activity-item .activity-icon.gold {
        background: rgba(245, 158, 11, 0.08);
        color: #f59e0b;
    }

    .activity-item .activity-icon.purple {
        background: rgba(139, 92, 246, 0.08);
        color: #8b5cf6;
    }

    .activity-item .activity-time {
        margin-left: auto;
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
        flex-shrink: 0;
    }

    /* ===== SUPPORT ===== */
    .support-actions {
        display: flex;
        gap: clamp(8px, 1vw, 14px);
        flex-wrap: wrap;
    }

    .support-actions .btn-support {
        padding: clamp(10px, 1vw, 14px) clamp(16px, 1.8vw, 24px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(13px, 0.8vw, 15px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        flex: 1 1 auto;
        justify-content: center;
        min-width: 140px;
    }

    .support-actions .btn-support.primary {
        background: var(--dashboard-primary);
        color: #fff;
    }

    .support-actions .btn-support.primary:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
    }

    .support-actions .btn-support.outline {
        background: transparent;
        color: var(--dashboard-primary);
        border: 2px solid var(--dashboard-primary);
    }

    .support-actions .btn-support.outline:hover {
        background: var(--dashboard-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    .support-actions .btn-support.whatsapp {
        background: #25D366;
        color: #fff;
    }

    .support-actions .btn-support.whatsapp:hover {
        background: #1da851;
        transform: translateY(-2px);
    }

    /* ============================================
    RESPONSIVE BREAKPOINTS
    ============================================ */

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .promotion-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .insights-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 12px;
        }

        .dashboard-header {
            padding: 18px 16px;
        }
        .dashboard-header h1 {
            font-size: clamp(20px, 4vw, 24px);
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .stat-card {
            padding: 12px 14px;
        }
        .stat-card .stat-number {
            font-size: clamp(18px, 3vw, 22px);
        }

        .dashboard-section {
            padding: 14px;
            border-radius: 12px;
        }
        .section-header h2 {
            font-size: clamp(15px, 2.5vw, 17px);
        }

        .lead-item {
            flex-direction: column;
            align-items: flex-start;
        }
        .lead-actions {
            width: 100%;
        }
        .lead-actions .btn-sm {
            flex: 1;
            justify-content: center;
        }

        .score-container {
            flex-direction: column;
            align-items: center;
        }
        .score-improvements {
            width: 100%;
        }

        .subscription-card {
            flex-direction: column;
            text-align: center;
        }
        .subscription-card .plan-usage {
            justify-content: center;
        }

        .header-actions {
            gap: 6px;
        }
        .header-actions .action-btn {
            padding: 6px 12px;
            font-size: clamp(11px, 1.5vw, 13px);
            min-width: 80px;
        }

        .promotion-grid {
            grid-template-columns: 1fr 1fr;
        }

        .catalogue-actions {
            flex-direction: column;
        }
        .catalogue-actions .catalogue-btn {
            width: 100%;
            min-width: unset;
        }

        .support-actions {
            flex-direction: column;
        }
        .support-actions .btn-support {
            width: 100%;
            justify-content: center;
            min-width: unset;
        }

        .products-table {
            font-size: clamp(11px, 1.2vw, 13px);
            min-width: 280px;
        }
        .products-table th,
        .products-table td {
            padding: 5px 8px;
        }

        .staff-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .dashboard-container {
            padding: 8px;
        }

        .dashboard-header {
            padding: 14px 12px;
        }
        .dashboard-header h1 {
            font-size: clamp(18px, 4vw, 20px);
        }
        .dashboard-header p {
            font-size: clamp(12px, 2vw, 14px);
            margin-bottom: 10px;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .stat-card {
            padding: 10px 12px;
            gap: 10px;
        }
        .stat-icon {
            width: clamp(36px, 8vw, 44px);
            height: clamp(36px, 8vw, 44px);
            font-size: clamp(16px, 3vw, 20px);
        }
        .stat-card .stat-number {
            font-size: clamp(16px, 4vw, 20px);
        }
        .stat-card .stat-label {
            font-size: clamp(10px, 1.5vw, 12px);
        }

        .dashboard-section {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 12px;
        }
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .section-header h2 {
            font-size: clamp(14px, 3vw, 16px);
        }

        .header-actions {
            flex-direction: column;
        }
        .header-actions .action-btn {
            width: 100%;
            justify-content: center;
            padding: 8px 12px;
            font-size: clamp(12px, 2vw, 13px);
            min-width: unset;
        }

        .promotion-grid {
            grid-template-columns: 1fr;
        }

        .insights-grid {
            grid-template-columns: 1fr;
        }

        .staff-grid {
            grid-template-columns: 1fr;
        }

        .lead-actions .btn-sm {
            font-size: clamp(10px, 1.2vw, 11px);
            padding: 4px 8px;
        }

        .score-circle {
            width: clamp(100px, 25vw, 120px);
            height: clamp(100px, 25vw, 120px);
        }
        .score-circle .score-inner {
            width: clamp(75px, 18vw, 90px);
            height: clamp(75px, 18vw, 90px);
        }
        .score-circle .score-inner .score-number {
            font-size: clamp(28px, 6vw, 34px);
        }

        .products-table {
            font-size: clamp(10px, 1.2vw, 12px);
            min-width: 220px;
        }
        .products-table th,
        .products-table td {
            padding: 4px 4px;
        }
        .product-actions-cell .btn-sm {
            font-size: clamp(9px, 1vw, 10px);
            padding: 2px 6px;
        }

        .activity-item {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 4px 8px;
            gap: 8px;
        }
        .activity-item .activity-icon {
            width: 24px;
            height: 24px;
            font-size: 11px;
        }
        .activity-item .activity-time {
            font-size: clamp(10px, 1vw, 12px);
            margin-left: auto;
        }

        .subscription-card .btn-upgrade {
            width: 100%;
            justify-content: center;
        }

        .support-actions .btn-support {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 8px 12px;
        }
    }

    @media (max-width: 360px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .score-circle {
            width: 90px;
            height: 90px;
        }
        .score-circle .score-inner {
            width: 70px;
            height: 70px;
        }
        .score-circle .score-inner .score-number {
            font-size: 24px;
        }
        .products-table {
            min-width: 180px;
        }
    }

    /* ============================================
    TOAST NOTIFICATION
    ============================================ */
    .toast-notification {
        position: fixed;
        bottom: clamp(80px, 10vh, 120px);
        left: 50%;
        transform: translateX(-50%);
        background: var(--dashboard-primary);
        color: #fff;
        padding: clamp(12px, 1.5vw, 18px) clamp(16px, 2vw, 32px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(13px, 0.9vw, 15px);
        box-shadow: 0 8px 40px rgba(13, 69, 43, 0.25);
        z-index: 9999;
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        max-width: 90%;
        text-align: center;
    }

    @media (max-width: 480px) {
        .toast-notification {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 10px 16px;
            bottom: clamp(70px, 8vh, 90px);
        }
    }
</style>

<!-- ==========================================
SUPPLIER DASHBOARD
========================================== -->
<div class="dashboard-container">

    <!-- ===== HEADER ===== -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1>
                <span class="greeting-icon">👋</span>
                Welcome back, {{ $user->company_name ?? $user->full_name }}!
            </h1>
            <p>Here's how your business is performing today.</p>
            <div class="header-actions">
                <button class="action-btn primary" onclick="addProduct()">
                    <i class="fa-solid fa-plus-circle"></i> <span>Add Product</span>
                </button>
                <button class="action-btn" onclick="viewLeads()">
                    <i class="fa-solid fa-users"></i> <span>View Leads</span>
                </button>
                <button class="action-btn" onclick="upgradePlan()">
                    <i class="fa-solid fa-crown"></i> <span>Upgrade Plan</span>
                </button>
                <button class="action-btn" onclick="createPromotion()">
                    <i class="fa-solid fa-bullhorn"></i> <span>Create Promotion</span>
                </button>
                <button class="action-btn" onclick="shareProfile()">
                    <i class="fa-solid fa-share-nodes"></i> <span>Share Profile</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ===== BUSINESS OVERVIEW ===== -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-eye"></i></div>
            <div class="stat-info">
                <span class="stat-number">235</span>
                <span class="stat-label">Profile Views</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-user-plus"></i></div>
            <div class="stat-info">
                <span class="stat-number">18</span>
                <span class="stat-label">Leads Received</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-cube"></i></div>
            <div class="stat-info">
                <span class="stat-number">42</span>
                <span class="stat-label">Products Listed</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <div class="stat-info">
                <span class="stat-number">7</span>
                <span class="stat-label">Quotes Requested</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
            <div class="stat-info">
                <span class="stat-number">14</span>
                <span class="stat-label">Reviews</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-naira-sign"></i></div>
            <div class="stat-info">
                <span class="stat-number">₦1,250,000</span>
                <span class="stat-label">Revenue Generated</span>
            </div>
        </div>
    </div>

    <!-- ===== LEADS CENTER ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-users"></i> New Customer Enquiries</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="leads-list">
            <div class="lead-item">
                <div class="lead-info">
                    <span class="customer">John D.</span>
                    <span class="product">Turkish Door</span>
                </div>
                <div class="lead-location"><i class="fa-solid fa-location-dot"></i> Abuja</div>
                <span class="lead-status new">New</span>
                <div class="lead-actions">
                    <button class="btn-sm call" onclick="makeCall('John D.')"><i class="fa-solid fa-phone"></i> Call</button>
                    <button class="btn-sm whatsapp" onclick="sendWhatsApp('John D.')"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
                    <button class="btn-sm quote" onclick="sendQuote('John D.')"><i class="fa-solid fa-file-invoice"></i> Quote</button>
                    <button class="btn-sm close" onclick="closeLead('John D.')"><i class="fa-solid fa-check"></i> Close</button>
                </div>
            </div>
            <div class="lead-item">
                <div class="lead-info">
                    <span class="customer">Sarah O.</span>
                    <span class="product">Marble</span>
                </div>
                <div class="lead-location"><i class="fa-solid fa-location-dot"></i> Lagos</div>
                <span class="lead-status contacted">Contacted</span>
                <div class="lead-actions">
                    <button class="btn-sm call" onclick="makeCall('Sarah O.')"><i class="fa-solid fa-phone"></i> Call</button>
                    <button class="btn-sm whatsapp" onclick="sendWhatsApp('Sarah O.')"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
                    <button class="btn-sm quote" onclick="sendQuote('Sarah O.')"><i class="fa-solid fa-file-invoice"></i> Quote</button>
                    <button class="btn-sm close" onclick="closeLead('Sarah O.')"><i class="fa-solid fa-check"></i> Close</button>
                </div>
            </div>
            <div class="lead-item">
                <div class="lead-info">
                    <span class="customer">David A.</span>
                    <span class="product">Roofing</span>
                </div>
                <div class="lead-location"><i class="fa-solid fa-location-dot"></i> Abuja</div>
                <span class="lead-status closed">Closed</span>
                <div class="lead-actions">
                    <button class="btn-sm call" onclick="makeCall('David A.')"><i class="fa-solid fa-phone"></i> Call</button>
                    <button class="btn-sm whatsapp" onclick="sendWhatsApp('David A.')"><i class="fa-brands fa-whatsapp"></i> WhatsApp</button>
                    <button class="btn-sm quote" onclick="sendQuote('David A.')"><i class="fa-solid fa-file-invoice"></i> Quote</button>
                    <button class="btn-sm close" onclick="closeLead('David A.')"><i class="fa-solid fa-check"></i> Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== BUSINESS SCORE ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-chart-simple"></i> BuildWise Business Score</h2>
        </div>
        <div class="score-container">
            <div class="score-circle">
                <div class="score-inner">
                    <span class="score-number">85</span>
                    <span class="score-label">/ 100</span>
                </div>
            </div>
            <div class="score-improvements">
                <div class="improvement-item">
                    <span>Upload Logo</span>
                    <span><span class="points">+5</span> <span class="check"><i class="fa-regular fa-circle-check"></i></span></span>
                </div>
                <div class="improvement-item">
                    <span>Verify Business</span>
                    <span><span class="points">+10</span> <span class="check"><i class="fa-regular fa-circle-check"></i></span></span>
                </div>
                <div class="improvement-item">
                    <span>Add 10 Products</span>
                    <span><span class="points">+5</span> <span class="check"><i class="fa-regular fa-circle-check"></i></span></span>
                </div>
                <div class="improvement-item">
                    <span>Add Business Hours</span>
                    <span><span class="points">+2</span> <span class="check"><i class="fa-regular fa-circle-xmark"></i></span></span>
                </div>
                <div class="improvement-item">
                    <span>Upload Videos</span>
                    <span><span class="points">+5</span> <span class="check"><i class="fa-regular fa-circle-xmark"></i></span></span>
                </div>
                <div class="score-progress">
                    <div class="progress-bar">
                        <div class="fill" style="width: 85%;"></div>
                    </div>
                    <div class="progress-label">
                        <span>85% Complete</span>
                        <span>Goal: 100%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PRODUCTS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-cube"></i> My Products</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div style="overflow-x: auto;">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Israeli Door</strong></td>
                        <td>₦380,000</td>
                        <td>500</td>
                        <td><span class="product-status active">Active</span></td>
                        <td>
                            <div class="product-actions-cell">
                                <button class="btn-sm edit" onclick="editProduct('Israeli Door')"><i class="fa-solid fa-pen"></i></button>
                                <button class="btn-sm delete" onclick="deleteProduct('Israeli Door')"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Turkish Door</strong></td>
                        <td>₦450,000</td>
                        <td>320</td>
                        <td><span class="product-status active">Active</span></td>
                        <td>
                            <div class="product-actions-cell">
                                <button class="btn-sm edit" onclick="editProduct('Turkish Door')"><i class="fa-solid fa-pen"></i></button>
                                <button class="btn-sm delete" onclick="deleteProduct('Turkish Door')"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Marble</strong></td>
                        <td>₦18,000</td>
                        <td>210</td>
                        <td><span class="product-status active">Active</span></td>
                        <td>
                            <div class="product-actions-cell">
                                <button class="btn-sm edit" onclick="editProduct('Marble')"><i class="fa-solid fa-pen"></i></button>
                                <button class="btn-sm delete" onclick="deleteProduct('Marble')"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button class="btn-sm primary" style="width:100%; justify-content:center; padding:12px; font-size:clamp(13px, 0.9vw, 15px); margin-top:12px;" onclick="addProduct()">
            <i class="fa-solid fa-plus-circle"></i> Add Product
        </button>
    </div>

    <!-- ===== QUOTATION CENTER ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-file-invoice"></i> Quote Requests</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="leads-list">
            <div class="lead-item">
                <div class="lead-info">
                    <span class="customer">Michael</span>
                    <span class="product">Smart Lock</span>
                </div>
                <span style="font-size:clamp(11px,0.7vw,13px); color:var(--dashboard-danger);"><i class="fa-regular fa-clock"></i> Today</span>
                <span class="lead-status new">Pending</span>
                <div class="lead-actions">
                    <button class="btn-sm quote" onclick="sendQuote('Michael')"><i class="fa-solid fa-paper-plane"></i> Send Quote</button>
                </div>
            </div>
            <div class="lead-item">
                <div class="lead-info">
                    <span class="customer">Jane</span>
                    <span class="product">Security Door</span>
                </div>
                <span style="font-size:clamp(11px,0.7vw,13px); color:var(--dashboard-warning);"><i class="fa-regular fa-clock"></i> Tomorrow</span>
                <span class="lead-status contacted">Sent</span>
                <div class="lead-actions">
                    <button class="btn-sm quote" onclick="sendQuote('Jane')"><i class="fa-solid fa-paper-plane"></i> Send Quote</button>
                </div>
            </div>
            <div class="lead-item">
                <div class="lead-info">
                    <span class="customer">Samuel</span>
                    <span class="product">Marble</span>
                </div>
                <span style="font-size:clamp(11px,0.7vw,13px); color:var(--dashboard-success);"><i class="fa-regular fa-clock"></i> Accepted</span>
                <span class="lead-status closed">Closed</span>
                <div class="lead-actions">
                    <button class="btn-sm quote" onclick="sendQuote('Samuel')"><i class="fa-solid fa-paper-plane"></i> Send Quote</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PROMOTIONS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-bullhorn"></i> Promote Your Business</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="promotion-grid">
            <div class="promotion-card">
                <div class="promotion-name">Featured Listing</div>
                <div class="promotion-price">₦75,000 <small>/month</small></div>
                <button class="btn-sm" onclick="promoteBusiness('Featured Listing')">Promote Now</button>
            </div>
            <div class="promotion-card">
                <div class="promotion-name">Homepage Feature</div>
                <div class="promotion-price">₦100,000 <small>/month</small></div>
                <button class="btn-sm" onclick="promoteBusiness('Homepage Feature')">Promote Now</button>
            </div>
            <div class="promotion-card">
                <div class="promotion-name">Hero Banner</div>
                <div class="promotion-price">₦250,000 <small>/month</small></div>
                <button class="btn-sm" onclick="promoteBusiness('Hero Banner')">Promote Now</button>
            </div>
            <div class="promotion-card">
                <div class="promotion-name">Category Sponsor</div>
                <div class="promotion-price">₦150,000 <small>/month</small></div>
                <button class="btn-sm" onclick="promoteBusiness('Category Sponsor')">Promote Now</button>
            </div>
        </div>
    </div>

    <!-- ===== SUBSCRIPTION ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-crown"></i> Current Plan</h2>
        </div>
        <div class="subscription-card">
            <div class="plan-info">
                <div class="plan-name">Growth Starter</div>
                <div class="plan-details">Renewal Date: <strong>August 15, 2026</strong></div>
            </div>
            <div class="plan-usage">
                <div class="usage-item">
                    <span class="usage-number">28/30</span>
                    <span class="usage-label">Products</span>
                </div>
                <div class="usage-item">
                    <span class="usage-number">4/5</span>
                    <span class="usage-label">Quotes</span>
                </div>
            </div>
            <button class="btn-upgrade" onclick="upgradePlan()">Upgrade To Growth Pro</button>
        </div>
    </div>

    <!-- ===== REVIEWS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-star"></i> Customer Reviews</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="review-list">
            <div class="review-item">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">"Very reliable supplier. Delivered ahead of schedule."</p>
                <div class="review-author">— Mr. Adebayo, Lagos</div>
            </div>
            <div class="review-item">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p class="review-text">"Excellent service and quality products."</p>
                <div class="review-author">— Mrs. Okafor, Abuja</div>
            </div>
            <div class="review-item">
                <div class="review-stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                </div>
                <p class="review-text">"Fast delivery and competitive pricing."</p>
                <div class="review-author">— Chief Eze, Enugu</div>
            </div>
        </div>
        <button class="btn-sm primary" style="width:100%; justify-content:center; padding:12px; font-size:clamp(13px, 0.9vw, 15px); margin-top:12px;" onclick="respondToReviews()">
            <i class="fa-regular fa-comment"></i> Respond To Reviews
        </button>
    </div>

    <!-- ===== MARKET INTELLIGENCE ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-lightbulb"></i> BuildWise Insights</h2>
        </div>
        <div class="insights-grid">
            <div class="insight-item">
                <span class="insight-icon">📈</span>
                Cement prices increased by <span class="insight-trend">2%</span> this week.
            </div>
            <div class="insight-item">
                <span class="insight-icon">🚪</span>
                Demand for Turkish Doors is <span class="insight-trend">rising</span>.
            </div>
            <div class="insight-item">
                <span class="insight-icon">🏠</span>
                Abuja recorded a <span class="insight-trend">15%</span> increase in roofing enquiries.
            </div>
            <div class="insight-item">
                <span class="insight-icon">🔐</span>
                Smart Locks are <span class="insight-trend">trending</span> this month.
            </div>
        </div>
    </div>

    <!-- ===== DIGITAL CATALOGUE ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-book"></i> My Catalogue</h2>
        </div>
        <div class="catalogue-actions">
            <button class="catalogue-btn primary" onclick="downloadCatalogue()">
                <i class="fa-solid fa-download"></i> Download PDF
            </button>
            <button class="catalogue-btn outline" onclick="shareCatalogue()">
                <i class="fa-solid fa-share-nodes"></i> Share Link
            </button>
            <button class="catalogue-btn accent" onclick="generateQR()">
                <i class="fa-solid fa-qrcode"></i> Generate QR Code
            </button>
        </div>
    </div>

    <!-- ===== BUILDWISE AI FOR BUSINESS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-robot"></i> Ask BuildWise AI</h2>
        </div>
        <div class="ai-search-box">
            <div class="search-input">
                <i class="fa-solid fa-robot"></i>
                <input type="text" id="aiInput" placeholder="Ask BuildWise AI anything..." />
            </div>
            <button class="btn-ai" onclick="askAI()">
                <i class="fa-solid fa-paper-plane"></i> Ask AI
            </button>
        </div>
        <div class="ai-examples">
            <span class="ai-tag" onclick="setAIQuery('Which products are trending?')">📊 Trending products</span>
            <span class="ai-tag" onclick="setAIQuery('How can I get more customers?')">📈 Get more customers</span>
            <span class="ai-tag" onclick="setAIQuery('What should I stock this month?')">📦 Stock suggestions</span>
            <span class="ai-tag" onclick="setAIQuery('How do I improve my profile?')">⭐ Improve profile</span>
        </div>
    </div>

    <!-- ===== STAFF MANAGEMENT ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-users-gear"></i> Team Members</h2>
            <a href="#" class="btn-link">Manage</a>
        </div>
        <div class="staff-grid">
            <div class="staff-card">
                <div class="staff-avatar">A</div>
                <div class="staff-info">
                    <span class="staff-name">Ahmed</span>
                    <span class="staff-role">Sales</span>
                </div>
            </div>
            <div class="staff-card">
                <div class="staff-avatar">G</div>
                <div class="staff-info">
                    <span class="staff-name">Grace</span>
                    <span class="staff-role">Admin</span>
                </div>
            </div>
            <div class="staff-card">
                <div class="staff-avatar">P</div>
                <div class="staff-info">
                    <span class="staff-name">Peter</span>
                    <span class="staff-role">Manager</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== RECENT ACTIVITY ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Recent Activity</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="activity-list">
            <div class="activity-item">
                <span class="activity-icon blue"><i class="fa-regular fa-user"></i></span>
                New customer enquiry received
                <span class="activity-time">2 min ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon green"><i class="fa-regular fa-circle-check"></i></span>
                Quote accepted by customer
                <span class="activity-time">1 hour ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon gold"><i class="fa-regular fa-eye"></i></span>
                Profile viewed by 12 people
                <span class="activity-time">3 hours ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon purple"><i class="fa-regular fa-star"></i></span>
                New review received
                <span class="activity-time">5 hours ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon blue"><i class="fa-regular fa-clock"></i></span>
                Subscription renewed
                <span class="activity-time">1 day ago</span>
            </div>
        </div>
    </div>

    <!-- ===== SUPPORT ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-headset"></i> Need Help?</h2>
        </div>
        <div class="support-actions">
            <button class="btn-support primary" onclick="chatSupport()">
                <i class="fa-regular fa-comment"></i> Chat Support
            </button>
            <button class="btn-support whatsapp" onclick="whatsappSupport()">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp Support
            </button>
            <button class="btn-support outline" onclick="callSupport()">
                <i class="fa-solid fa-phone"></i> Call BuildWise
            </button>
            <button class="btn-support outline" onclick="reportIssue()">
                <i class="fa-regular fa-flag"></i> Report Issue
            </button>
        </div>
    </div>

</div>

<script>
    // ==========================================
    // PRODUCT FUNCTIONS
    // ==========================================
    function addProduct() {
        showToast('📦 Opening add product form...');
    }

    function editProduct(name) {
        showToast('✏️ Editing product: ' + name);
    }

    function deleteProduct(name) {
        if (confirm('Are you sure you want to delete "' + name + '"?')) {
            showToast('🗑️ Product deleted: ' + name);
        }
    }

    // ==========================================
    // LEAD FUNCTIONS
    // ==========================================
    function viewLeads() {
        showToast('👥 Opening leads center...');
    }

    function makeCall(client) {
        showToast('📞 Calling ' + client + '...');
    }

    function sendWhatsApp(client) {
        showToast('💬 Opening WhatsApp for ' + client + '...');
    }

    function sendQuote(client) {
        showToast('📄 Sending quote to ' + client + '...');
    }

    function closeLead(client) {
        if (confirm('Mark "' + client + '" as closed?')) {
            showToast('✅ Lead closed for ' + client);
        }
    }

    // ==========================================
    // PROMOTION FUNCTIONS
    // ==========================================
    function createPromotion() {
        showToast('📢 Creating new promotion...');
    }

    function promoteBusiness(packageName) {
        showToast('📢 Promoting business with: ' + packageName);
    }

    // ==========================================
    // SUBSCRIPTION FUNCTIONS
    // ==========================================
    function upgradePlan() {
        showToast('👑 Opening upgrade options...');
    }

    // ==========================================
    // REVIEW FUNCTIONS
    // ==========================================
    function respondToReviews() {
        showToast('💬 Opening review responses...');
    }

    // ==========================================
    // CATALOGUE FUNCTIONS
    // ==========================================
    function downloadCatalogue() {
        showToast('📄 Downloading catalogue PDF...');
    }

    function shareCatalogue() {
        showToast('🔗 Sharing catalogue link...');
    }

    function generateQR() {
        showToast('📱 Generating QR code for catalogue...');
    }

    // ==========================================
    // SUPPORT FUNCTIONS
    // ==========================================
    function chatSupport() {
        showToast('💬 Opening support chat...');
    }

    function whatsappSupport() {
        window.open('https://wa.me/2348001234567?text=I%20need%20support%20with%20my%20supplier%20dashboard', '_blank');
    }

    function callSupport() {
        showToast('📞 Calling BuildWise support...');
    }

    function reportIssue() {
        showToast('📋 Reporting issue...');
    }

    // ==========================================
    // PROFILE FUNCTIONS
    // ==========================================
    function shareProfile() {
        const url = '{{ route('profile') }}';
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(() => {
                showToast('✅ Profile link copied to clipboard!');
            });
        } else {
            showToast('🔗 Share your profile: ' + url);
        }
    }

    // ==========================================
    // AI FUNCTIONS
    // ==========================================
    function askAI() {
        const query = document.getElementById('aiInput').value.trim();
        if (!query) {
            showToast('Please enter a question for BuildWise AI.');
            return;
        }
        showToast('🤖 AI is thinking... (Demo: ' + query + ')');
    }

    function setAIQuery(query) {
        document.getElementById('aiInput').value = query;
        askAI();
    }

    // ==========================================
    // TOAST NOTIFICATION
    // ==========================================
    function showToast(message) {
        let toast = document.querySelector('.toast-notification');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'toast-notification';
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

    // ==========================================
    // INIT
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        const aiInput = document.getElementById('aiInput');
        if (aiInput) {
            const placeholders = [
                'Ask BuildWise AI anything...',
                'e.g., Which products are trending?',
                'e.g., How can I get more customers?',
                'e.g., What should I stock this month?',
                'e.g., How do I improve my profile?'
            ];
            let idx = 0;
            setInterval(function() {
                idx = (idx + 1) % placeholders.length;
                aiInput.setAttribute('placeholder', placeholders[idx]);
            }, 4000);
        }
    });

    console.log('🏗️ Supplier Dashboard Loaded Successfully');
    console.log('👤 Business: {{ $user->company_name ?? $user->full_name }}');
    console.log('📧 Email: {{ $user->email }}');
    console.log('🎯 Goal: "BuildWise is helping me grow my business."');
</script>
@endsection