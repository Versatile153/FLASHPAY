@extends('layouts.app')

@section('title', 'Quote Management Center - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    QUOTE MANAGEMENT CENTER - FULLY RESPONSIVE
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

    .quote-center {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HEADER SECTION
    ============================================ */
    .qc-header {
        background: linear-gradient(145deg, var(--bw-primary) 0%, var(--bw-primary-dark) 100%);
        border-radius: var(--bw-radius);
        padding: clamp(28px, 4vw, 48px) clamp(20px, 4vw, 48px);
        margin: 0 0 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .qc-header::before {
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

    .qc-header-content {
        position: relative;
        z-index: 1;
    }

    .qc-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 4vw, 40px);
        font-weight: 800;
        margin-bottom: 4px;
        letter-spacing: -0.02em;
    }

    .qc-header .sub {
        font-size: clamp(14px, 1.2vw, 18px);
        opacity: 0.8;
        margin-bottom: 18px;
        font-weight: 400;
    }

    /* North Star Metric */
    .qc-north-star {
        display: inline-block;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        border-radius: 60px;
        padding: 12px 28px;
        border: 1px solid rgba(255,255,255,0.06);
        margin-bottom: 18px;
    }

    .qc-north-star .label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.6;
        font-weight: 600;
    }

    .qc-north-star .value {
        font-size: clamp(28px, 4vw, 44px);
        font-weight: 800;
        font-family: 'Outfit', sans-serif;
        color: var(--bw-accent);
        letter-spacing: -0.02em;
    }

    .qc-north-star .value .currency {
        font-size: 0.6em;
        opacity: 0.7;
        font-weight: 600;
    }

    /* Quick Actions */
    .qc-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .qc-quick-actions .btn {
        padding: 8px 20px;
        border-radius: 40px;
        font-weight: 600;
        font-size: clamp(12px, 1vw, 14px);
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .qc-quick-actions .btn-white {
        background: #fff;
        color: var(--bw-primary-dark);
    }

    .qc-quick-actions .btn-white:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255,255,255,0.2);
    }

    .qc-quick-actions .btn-outline-white {
        background: transparent;
        color: #fff;
        border: 1px solid rgba(255,255,255,0.15);
    }

    .qc-quick-actions .btn-outline-white:hover {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.3);
        transform: translateY(-2px);
    }

    /* ============================================
    OVERVIEW CARDS
    ============================================ */
    .qc-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 12px;
        margin: -12px 0 24px;
        padding: 0 4px;
    }

    .qc-stats .stat-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 14px 12px;
        text-align: center;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
    }

    .qc-stats .stat-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
        box-shadow: var(--bw-shadow-hover);
    }

    .qc-stats .stat-card .stat-number {
        font-size: clamp(20px, 2.5vw, 28px);
        font-weight: 800;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .qc-stats .stat-card .stat-label {
        font-size: clamp(11px, 1vw, 13px);
        color: var(--bw-slate);
        font-weight: 600;
    }

    .qc-stats .stat-card .stat-number.pending { color: var(--bw-warning); }
    .qc-stats .stat-card .stat-number.accepted { color: var(--bw-success); }
    .qc-stats .stat-card .stat-number.rejected { color: var(--bw-danger); }
    .qc-stats .stat-card .stat-number.expired { color: var(--bw-slate); }

    /* ============================================
    TWO COLUMN LAYOUT
    ============================================ */
    .qc-two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin: 24px 0;
    }

    .qc-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 20px 22px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
    }

    .qc-card:hover {
        border-color: var(--bw-accent);
    }

    .qc-card .card-title {
        font-size: clamp(16px, 1.3vw, 18px);
        font-weight: 700;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .qc-card .card-title i {
        color: var(--bw-accent);
    }

    /* ============================================
    REQUEST QUOTE FORM
    ============================================ */
    .qc-form-group {
        margin-bottom: 14px;
    }

    .qc-form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: var(--bw-charcoal);
        margin-bottom: 4px;
    }

    .qc-form-group input,
    .qc-form-group select,
    .qc-form-group textarea {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #eaedf2;
        border-radius: var(--bw-radius-sm);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        outline: none;
        transition: var(--bw-transition);
        background: #fafbfc;
        color: var(--bw-charcoal);
    }

    .qc-form-group input:focus,
    .qc-form-group select:focus,
    .qc-form-group textarea:focus {
        border-color: var(--bw-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .qc-form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .qc-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .qc-btn-primary {
        background: var(--bw-primary);
        color: #fff;
        border: none;
        padding: 12px 28px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        justify-content: center;
    }

    .qc-btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.2);
    }

    .qc-btn-secondary {
        background: var(--bw-accent);
        color: var(--bw-primary-dark);
        border: none;
        padding: 10px 20px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .qc-btn-secondary:hover {
        background: var(--bw-accent-dark);
        transform: translateY(-2px);
    }

    .qc-btn-outline {
        background: transparent;
        color: var(--bw-charcoal);
        border: 1px solid #d0d8e0;
        padding: 8px 16px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .qc-btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
    }

    .qc-btn-success {
        background: var(--bw-success);
        color: #fff;
        border: none;
        padding: 8px 18px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .qc-btn-success:hover {
        background: #0a7a33;
        transform: translateY(-2px);
    }

    .qc-btn-danger {
        background: var(--bw-danger);
        color: #fff;
        border: none;
        padding: 8px 18px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .qc-btn-danger:hover {
        background: #b91c1c;
        transform: translateY(-2px);
    }

    /* ============================================
    QUOTE REQUESTS TABLE
    ============================================ */
    .qc-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .qc-table th {
        text-align: left;
        padding: 10px 0 8px;
        font-weight: 700;
        color: var(--bw-slate);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #eaedf2;
    }

    .qc-table td {
        padding: 12px 0;
        border-bottom: 1px solid #f0f2f5;
        color: var(--bw-charcoal);
    }

    .qc-table tr:last-child td {
        border-bottom: none;
    }

    .qc-status {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .qc-status.pending { background: #fef5e8; color: var(--bw-warning); }
    .qc-status.accepted { background: #e8f5ed; color: var(--bw-success); }
    .qc-status.rejected { background: #fde8e8; color: var(--bw-danger); }
    .qc-status.expired { background: #f0f2f5; color: var(--bw-slate); }
    .qc-status.closed { background: #e8ecf0; color: var(--bw-slate); }

    .qc-table-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .qc-table-actions .btn-sm {
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .qc-table-actions .btn-sm-primary {
        background: var(--bw-primary);
        color: #fff;
    }
    .qc-table-actions .btn-sm-primary:hover { background: var(--bw-primary-dark); }

    .qc-table-actions .btn-sm-outline {
        background: transparent;
        border: 1px solid #d0d8e0;
        color: var(--bw-charcoal);
    }
    .qc-table-actions .btn-sm-outline:hover { border-color: var(--bw-primary); }

    /* ============================================
    RECEIVED QUOTE CARD
    ============================================ */
    .qc-quote-card {
        background: #fafbfc;
        border-radius: var(--bw-radius-sm);
        padding: 16px 18px;
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
        margin-bottom: 12px;
    }

    .qc-quote-card:hover {
        border-color: var(--bw-accent);
    }

    .qc-quote-card .quote-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }

    .qc-quote-card .quote-supplier {
        font-weight: 700;
        font-size: 16px;
        color: var(--bw-charcoal);
    }

    .qc-quote-card .quote-verified {
        color: var(--bw-success);
        font-size: 11px;
        font-weight: 600;
    }

    .qc-quote-card .quote-product {
        font-size: 14px;
        color: var(--bw-slate);
    }

    .qc-quote-card .quote-price {
        font-size: 22px;
        font-weight: 800;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .qc-quote-card .quote-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 13px;
        color: var(--bw-slate);
        margin: 6px 0 10px;
    }

    .qc-quote-card .quote-meta span i {
        margin-right: 4px;
        color: var(--bw-accent);
    }

    .qc-quote-card .quote-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* ============================================
    COMPARE QUOTES TABLE
    ============================================ */
    .qc-compare-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .qc-compare-table th {
        background: #f0f4f9;
        padding: 10px 14px;
        text-align: left;
        font-weight: 700;
        color: var(--bw-charcoal);
    }

    .qc-compare-table td {
        padding: 10px 14px;
        border-bottom: 1px solid #eaedf2;
        color: var(--bw-charcoal);
    }

    .qc-compare-table tr.best-value {
        background: #e8f5ed;
    }

    .qc-compare-table .best-badge {
        background: var(--bw-success);
        color: #fff;
        padding: 2px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    /* ============================================
    NEGOTIATION CENTER
    ============================================ */
    .qc-negotiation {
        background: #fafbfc;
        border-radius: var(--bw-radius-sm);
        padding: 14px 16px;
        border: 1px solid #eaedf2;
        margin-bottom: 10px;
    }

    .qc-negotiation .msg {
        padding: 8px 14px;
        border-radius: 12px;
        margin-bottom: 6px;
        max-width: 85%;
    }

    .qc-negotiation .msg.customer {
        background: #e8edf2;
        margin-right: auto;
        color: var(--bw-charcoal);
    }

    .qc-negotiation .msg.supplier {
        background: var(--bw-primary);
        color: #fff;
        margin-left: auto;
    }

    .qc-negotiation .msg .sender {
        font-size: 11px;
        font-weight: 600;
        opacity: 0.7;
        margin-bottom: 2px;
    }

    /* ============================================
    SECTION TITLES
    ============================================ */
    .qc-section-title {
        font-size: clamp(20px, 2.5vw, 26px);
        font-weight: 800;
        margin: 36px 0 16px;
        color: var(--bw-charcoal);
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Outfit', sans-serif;
    }

    .qc-section-title i {
        color: var(--bw-accent);
        font-size: clamp(18px, 2vw, 24px);
    }

    /* ============================================
    TIMELINE
    ============================================ */
    .qc-timeline {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 8px 0;
    }

    .qc-timeline .step {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 0;
        color: var(--bw-slate);
        font-size: 14px;
    }

    .qc-timeline .step .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #d0d8e0;
        flex-shrink: 0;
    }

    .qc-timeline .step .dot.active {
        background: var(--bw-success);
        box-shadow: 0 0 0 4px rgba(13, 140, 60, 0.15);
    }

    .qc-timeline .step .dot.completed {
        background: var(--bw-accent);
    }

    .qc-timeline .step .line {
        width: 2px;
        height: 16px;
        background: #d0d8e0;
        margin-left: 5px;
        flex-shrink: 0;
    }

    /* ============================================
    AI ASSISTANT
    ============================================ */
    .qc-ai-chat {
        background: #fafbfc;
        border-radius: var(--bw-radius-sm);
        padding: 14px 16px;
        border: 1px solid #eaedf2;
    }

    .qc-ai-chat .ai-msg {
        display: flex;
        gap: 10px;
        padding: 8px 0;
    }

    .qc-ai-chat .ai-msg .avatar {
        width: 32px;
        height: 32px;
        background: var(--bw-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        flex-shrink: 0;
    }

    .qc-ai-chat .ai-msg .bubble {
        background: #fff;
        padding: 8px 14px;
        border-radius: 12px 12px 12px 4px;
        border: 1px solid #eaedf2;
        font-size: 14px;
        color: var(--bw-charcoal);
        flex: 1;
    }

    .qc-ai-chat .ai-quick {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .qc-ai-chat .ai-quick .chip {
        background: #fff;
        border: 1px solid #eaedf2;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 12px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-weight: 500;
    }

    .qc-ai-chat .ai-quick .chip:hover {
        border-color: var(--bw-accent);
        background: #f8f6f0;
    }

    /* ============================================
    NOTIFICATIONS
    ============================================ */
    .qc-notification {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f0f2f5;
        font-size: 14px;
    }

    .qc-notification:last-child {
        border-bottom: none;
    }

    .qc-notification .notif-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .qc-notification .notif-icon.new { background: #e8f5ed; color: var(--bw-success); }
    .qc-notification .notif-icon.warning { background: #fef5e8; color: var(--bw-warning); }
    .qc-notification .notif-icon.info { background: #e8edf5; color: var(--bw-info); }

    .qc-notification .notif-text .title {
        font-weight: 600;
        color: var(--bw-charcoal);
    }

    .qc-notification .notif-text .time {
        font-size: 12px;
        color: var(--bw-slate);
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .qc-two-col {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .qc-form-row {
            grid-template-columns: 1fr;
        }

        .qc-quote-card .quote-top {
            flex-direction: column;
        }

        .qc-table {
            font-size: 12px;
        }

        .qc-table th,
        .qc-table td {
            padding: 8px 4px;
        }

        .qc-table-actions .btn-sm {
            font-size: 10px;
            padding: 3px 8px;
        }

        .qc-compare-table {
            font-size: 12px;
        }

        .qc-compare-table th,
        .qc-compare-table td {
            padding: 6px 8px;
        }

        .qc-quick-actions .btn {
            font-size: 11px;
            padding: 6px 14px;
        }

        .qc-north-star .value {
            font-size: 24px;
        }

        .qc-card {
            padding: 14px 16px;
        }

        .qc-stats {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 480px) {
        .qc-stats {
            grid-template-columns: 1fr 1fr;
        }

        .qc-header {
            padding: 20px 16px;
        }

        .qc-quick-actions {
            flex-direction: column;
        }

        .qc-quick-actions .btn {
            justify-content: center;
        }

        .qc-north-star {
            padding: 10px 16px;
            width: 100%;
            text-align: center;
        }

        .qc-north-star .value {
            font-size: 20px;
        }

        .qc-table {
            font-size: 11px;
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }

        .qc-table th,
        .qc-table td {
            padding: 6px 8px;
        }

        .qc-compare-table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }

    /* Animation for counter */
    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .qc-north-star .value {
        animation: countUp 0.8s ease forwards;
    }
</style>

<!-- ==========================================
QUOTE MANAGEMENT CENTER
========================================== -->
<div class="quote-center">

    <!-- ===== HEADER ===== -->
    <div class="qc-header">
        <div class="qc-header-content">
            <h1>Quote Management Center</h1>
            <p class="sub">Manage all your quotations in one place.</p>

            <!-- North Star Metric -->
            <div class="qc-north-star">
                <div class="label">Total Procurement Value Enabled</div>
                <div class="value" id="procurementValue"><span class="currency">₦</span>125,000,000,000</div>
            </div>

            <!-- Quick Actions -->
            <div class="qc-quick-actions">
                <button class="btn btn-white" onclick="openRequestQuote()"><i class="fas fa-plus"></i> Request Quote</button>
                <button class="btn btn-outline-white" onclick="compareQuotes()"><i class="fas fa-arrows-left-right"></i> Compare Quotes</button>
                <button class="btn btn-outline-white" onclick="viewAccepted()"><i class="fas fa-check-circle"></i> View Accepted</button>
                <button class="btn btn-outline-white" onclick="exportQuotes()"><i class="fas fa-file-pdf"></i> Export PDF</button>
            </div>
        </div>
    </div>

    <!-- ===== OVERVIEW CARDS ===== -->
    <div class="qc-stats">
        <div class="stat-card">
            <div class="stat-number">45</div>
            <div class="stat-label">Total Quotes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number pending">12</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number accepted">20</div>
            <div class="stat-label">Accepted</div>
        </div>
        <div class="stat-card">
            <div class="stat-number rejected">8</div>
            <div class="stat-label">Rejected</div>
        </div>
        <div class="stat-card">
            <div class="stat-number expired">5</div>
            <div class="stat-label">Expired</div>
        </div>
    </div>

    <!-- ===== TWO COLUMN: REQUEST QUOTE + MY REQUESTS ===== -->
    <div class="qc-two-col">

        <!-- REQUEST A QUOTE -->
        <div class="qc-card">
            <div class="card-title"><i class="fas fa-file-invoice"></i> Need Materials?</div>
            <form onsubmit="submitQuoteRequest(event)">
                <div class="qc-form-group">
                    <label>Product</label>
                    <select id="quoteProduct" required>
                        <option value="">Select a product</option>
                        <option value="Turkish Door">Turkish Door</option>
                        <option value="Cement">Cement</option>
                        <option value="Marble">Marble</option>
                        <option value="Roofing Sheet">Roofing Sheet</option>
                        <option value="Custom">Custom</option>
                    </select>
                </div>

                <div class="qc-form-row">
                    <div class="qc-form-group">
                        <label>Quantity</label>
                        <input type="number" id="quoteQuantity" placeholder="e.g. 10" required>
                    </div>
                    <div class="qc-form-group">
                        <label>Units</label>
                        <select id="quoteUnits">
                            <option value="pcs">Pieces</option>
                            <option value="bags">Bags</option>
                            <option value="sqm">Sq. Meters</option>
                            <option value="tons">Tons</option>
                            <option value="units">Units</option>
                        </select>
                    </div>
                </div>

                <div class="qc-form-row">
                    <div class="qc-form-group">
                        <label>State</label>
                        <input type="text" id="quoteState" placeholder="e.g. FCT" required>
                    </div>
                    <div class="qc-form-group">
                        <label>City</label>
                        <input type="text" id="quoteCity" placeholder="e.g. Abuja" required>
                    </div>
                </div>

                <div class="qc-form-group">
                    <label>Budget (Optional)</label>
                    <input type="text" id="quoteBudget" placeholder="₦ e.g. 500,000">
                </div>

                <div class="qc-form-group">
                    <label>Additional Notes</label>
                    <textarea id="quoteNotes" placeholder="Need delivery within 7 days."></textarea>
                </div>

                <button type="submit" class="qc-btn-primary"><i class="fas fa-paper-plane"></i> Send Quote Request</button>
            </form>
        </div>

        <!-- MY QUOTE REQUESTS -->
        <div class="qc-card">
            <div class="card-title"><i class="fas fa-clipboard-list"></i> My Quote Requests</div>
            <table class="qc-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Suppliers</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Turkish Door</strong></td>
                        <td>5</td>
                        <td><span class="qc-status pending">Pending</span></td>
                        <td>
                            <div class="qc-table-actions">
                                <button class="btn-sm btn-sm-primary" onclick="viewResponses()">View</button>
                                <button class="btn-sm btn-sm-outline" onclick="cancelRequest()">Cancel</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Cement</strong></td>
                        <td>3</td>
                        <td><span class="qc-status accepted">Accepted</span></td>
                        <td>
                            <div class="qc-table-actions">
                                <button class="btn-sm btn-sm-primary" onclick="viewResponses()">View</button>
                                <button class="btn-sm btn-sm-outline" onclick="duplicateRequest()">Duplicate</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Roofing Sheet</strong></td>
                        <td>8</td>
                        <td><span class="qc-status closed">Closed</span></td>
                        <td>
                            <div class="qc-table-actions">
                                <button class="btn-sm btn-sm-primary" onclick="viewResponses()">View</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== RECEIVED QUOTES ===== -->
    <div class="qc-section-title"><i class="fas fa-envelope-open-text"></i> Received Quotes</div>
    <div class="qc-quote-card">
        <div class="quote-top">
            <div>
                <span class="quote-supplier">Prime Axis International Ltd.</span>
                <span class="quote-verified"><i class="fas fa-check-circle"></i> VERIFIED SUPPLIER</span>
            </div>
            <span class="qc-status pending">New</span>
        </div>
        <div class="quote-product"><i class="fas fa-door-open"></i> Israeli Madrid Security Door</div>
        <div class="quote-price">₦380,000</div>
        <div class="quote-meta">
            <span><i class="fas fa-truck"></i> Delivery: 3 Days</span>
            <span><i class="fas fa-shield-alt"></i> Warranty: 2 Years</span>
            <span><i class="fas fa-clock"></i> Valid Until: July 25, 2026</span>
        </div>
        <div class="quote-actions">
            <button class="qc-btn-success" onclick="acceptQuote()"><i class="fas fa-check"></i> Accept Quote</button>
            <button class="qc-btn-secondary" onclick="negotiateQuote()"><i class="fas fa-handshake"></i> Negotiate</button>
            <button class="qc-btn-outline" onclick="messageSupplier()"><i class="fas fa-envelope"></i> Message</button>
            <button class="qc-btn-outline" onclick="compareQuotes()"><i class="fas fa-arrows-left-right"></i> Compare</button>
        </div>
    </div>

    <div class="qc-quote-card">
        <div class="quote-top">
            <div>
                <span class="quote-supplier">ABC Doors Ltd.</span>
                <span class="quote-verified"><i class="fas fa-check-circle"></i> VERIFIED</span>
            </div>
            <span class="qc-status pending">New</span>
        </div>
        <div class="quote-product"><i class="fas fa-door-open"></i> Turkish Security Door</div>
        <div class="quote-price">₦390,000</div>
        <div class="quote-meta">
            <span><i class="fas fa-truck"></i> Delivery: 2 Days</span>
            <span><i class="fas fa-shield-alt"></i> Warranty: 1.5 Years</span>
            <span><i class="fas fa-clock"></i> Valid Until: July 28, 2026</span>
        </div>
        <div class="quote-actions">
            <button class="qc-btn-success" onclick="acceptQuote()"><i class="fas fa-check"></i> Accept Quote</button>
            <button class="qc-btn-secondary" onclick="negotiateQuote()"><i class="fas fa-handshake"></i> Negotiate</button>
            <button class="qc-btn-outline" onclick="messageSupplier()"><i class="fas fa-envelope"></i> Message</button>
            <button class="qc-btn-outline" onclick="compareQuotes()"><i class="fas fa-arrows-left-right"></i> Compare</button>
        </div>
    </div>

    <!-- ===== COMPARE QUOTES ===== -->
    <div class="qc-section-title"><i class="fas fa-arrows-left-right"></i> Compare Side-by-Side</div>
    <div class="qc-card" style="overflow-x:auto;">
        <table class="qc-compare-table">
            <thead>
                <tr>
                    <th>Supplier</th>
                    <th>Price</th>
                    <th>Delivery</th>
                    <th>Rating</th>
                    <th>Recommendation</th>
                </tr>
            </thead>
            <tbody>
                <tr class="best-value">
                    <td><strong>Prime Axis Int'l</strong></td>
                    <td>₦380,000</td>
                    <td>3 Days</td>
                    <td>⭐ 4.9</td>
                    <td><span class="best-badge"><i class="fas fa-crown"></i> Best Value</span></td>
                </tr>
                <tr>
                    <td>ABC Doors</td>
                    <td>₦390,000</td>
                    <td>2 Days</td>
                    <td>⭐ 4.8</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td>XYZ Doors</td>
                    <td>₦370,000</td>
                    <td>5 Days</td>
                    <td>⭐ 4.5</td>
                    <td>—</td>
                </tr>
            </tbody>
        </table>
        <div style="margin-top:12px;padding:12px 16px;background:#e8f5ed;border-radius:var(--bw-radius-sm);font-weight:600;color:var(--bw-primary);">
            <i class="fas fa-lightbulb"></i> Best Value Recommendation: Prime Axis International Ltd.
        </div>
    </div>

    <!-- ===== NEGOTIATION CENTER ===== -->
    <div class="qc-section-title"><i class="fas fa-handshake"></i> Negotiation Center</div>
    <div class="qc-card">
        <div class="qc-negotiation">
            <div class="msg customer">
                <div class="sender">You · 2:30 PM</div>
                Can you do ₦360,000 for the Turkish Door?
            </div>
            <div class="msg supplier">
                <div class="sender">Prime Axis Int'l · 2:45 PM</div>
                We can offer ₦370,000 with free delivery within Abuja.
            </div>
            <div class="msg customer">
                <div class="sender">You · 3:00 PM</div>
                That works. Let's proceed.
            </div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:8px;">
            <button class="qc-btn-success" onclick="acceptNegotiation()"><i class="fas fa-check"></i> Accept Offer</button>
            <button class="qc-btn-secondary" onclick="counterOffer()"><i class="fas fa-arrow-up"></i> Counter Offer</button>
            <button class="qc-btn-outline" onclick="closeNegotiation()"><i class="fas fa-times"></i> Close Negotiation</button>
        </div>
    </div>

    <!-- ===== TWO COLUMN: TRACKER + ACCEPTED ===== -->
    <div class="qc-two-col">

        <!-- PROCUREMENT TRACKER -->
        <div class="qc-card">
            <div class="card-title"><i class="fas fa-tasks"></i> Procurement Status</div>
            <table class="qc-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cement</td>
                        <td><span class="qc-status accepted"><i class="fas fa-check"></i> Delivered</span></td>
                    </tr>
                    <tr>
                        <td>Turkish Door</td>
                        <td><span class="qc-status pending"><i class="fas fa-truck"></i> In Transit</span></td>
                    </tr>
                    <tr>
                        <td>Roofing</td>
                        <td><span class="qc-status pending"><i class="fas fa-clock"></i> Awaiting Payment</span></td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top:14px;">
                <div class="qc-timeline">
                    <div class="step"><span class="dot completed"></span> Request Sent</div>
                    <div class="step"><span class="line"></span></div>
                    <div class="step"><span class="dot completed"></span> Quotes Received</div>
                    <div class="step"><span class="line"></span></div>
                    <div class="step"><span class="dot active"></span> Quote Accepted</div>
                    <div class="step"><span class="line"></span></div>
                    <div class="step"><span class="dot"></span> Processing</div>
                    <div class="step"><span class="line"></span></div>
                    <div class="step"><span class="dot"></span> Shipped</div>
                    <div class="step"><span class="line"></span></div>
                    <div class="step"><span class="dot"></span> Delivered</div>
                </div>
            </div>
        </div>

        <!-- ACCEPTED QUOTES -->
        <div class="qc-card">
            <div class="card-title"><i class="fas fa-check-circle"></i> My Accepted Quotes</div>
            <div style="background:#fafbfc;border-radius:var(--bw-radius-sm);padding:16px;border:1px solid #eaedf2;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <div>
                        <div style="font-weight:700;font-size:15px;color:var(--bw-charcoal);">Prime Axis International Ltd.</div>
                        <div style="font-size:13px;color:var(--bw-slate);">Israeli Madrid Security Door</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:20px;font-weight:800;color:var(--bw-primary);font-family:'Outfit',sans-serif;">₦2,500,000</div>
                        <span class="qc-status accepted">Completed</span>
                    </div>
                </div>
            </div>
            <div style="background:#fafbfc;border-radius:var(--bw-radius-sm);padding:16px;border:1px solid #eaedf2;margin-top:10px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <div>
                        <div style="font-weight:700;font-size:15px;color:var(--bw-charcoal);">ABC Roofing Solutions</div>
                        <div style="font-size:13px;color:var(--bw-slate);">Long-Span Roofing Sheets</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:20px;font-weight:800;color:var(--bw-primary);font-family:'Outfit',sans-serif;">₦1,200,000</div>
                        <span class="qc-status accepted">In Transit</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== QUOTE HISTORY ===== -->
    <div class="qc-section-title"><i class="fas fa-history"></i> Quote History</div>
    <div class="qc-card">
        <div style="display:flex;gap:30px;flex-wrap:wrap;justify-content:center;padding:8px 0;">
            <div style="text-align:center;">
                <div style="font-size:28px;font-weight:800;color:var(--bw-primary);font-family:'Outfit',sans-serif;">5</div>
                <div style="font-size:13px;color:var(--bw-slate);">January</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:28px;font-weight:800;color:var(--bw-primary);font-family:'Outfit',sans-serif;">8</div>
                <div style="font-size:13px;color:var(--bw-slate);">February</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:28px;font-weight:800;color:var(--bw-accent);font-family:'Outfit',sans-serif;">12</div>
                <div style="font-size:13px;color:var(--bw-slate);">March</div>
            </div>
        </div>
    </div>

    <!-- ===== TWO COLUMN: AI ASSISTANT + NOTIFICATIONS ===== -->
    <div class="qc-two-col">

        <!-- AI ASSISTANT -->
        <div class="qc-card">
            <div class="card-title"><i class="fas fa-robot"></i> Ask BuildWise AI</div>
            <div class="qc-ai-chat">
                <div class="ai-msg">
                    <div class="avatar"><i class="fas fa-robot"></i></div>
                    <div class="bubble">
                        Hello! I can help you with your procurement decisions. Ask me about pricing, suppliers, or market trends.
                    </div>
                </div>
                <div class="ai-quick">
                    <span class="chip" onclick="askAI('Is this quote reasonable?')"><i class="fas fa-question-circle"></i> Is this quote reasonable?</span>
                    <span class="chip" onclick="askAI('Which supplier offers the best value?')"><i class="fas fa-crown"></i> Best value supplier</span>
                    <span class="chip" onclick="askAI('Has the price changed recently?')"><i class="fas fa-chart-line"></i> Price changes</span>
                </div>
            </div>
        </div>

        <!-- NOTIFICATIONS -->
        <div class="qc-card">
            <div class="card-title"><i class="fas fa-bell"></i> Notifications</div>
            <div class="qc-notification">
                <div class="notif-icon new"><i class="fas fa-envelope"></i></div>
                <div class="notif-text">
                    <div class="title">New quote received from Prime Axis</div>
                    <div class="time">2 minutes ago</div>
                </div>
            </div>
            <div class="qc-notification">
                <div class="notif-icon warning"><i class="fas fa-clock"></i></div>
                <div class="notif-text">
                    <div class="title">Quote expires tomorrow</div>
                    <div class="time">1 hour ago</div>
                </div>
            </div>
            <div class="qc-notification">
                <div class="notif-icon info"><i class="fas fa-reply"></i></div>
                <div class="notif-text">
                    <div class="title">Supplier responded to your negotiation</div>
                    <div class="time">3 hours ago</div>
                </div>
            </div>
            <div class="qc-notification">
                <div class="notif-icon new"><i class="fas fa-truck"></i></div>
                <div class="notif-text">
                    <div class="title">Delivery completed for Cement</div>
                    <div class="time">Yesterday</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== DISPUTE CENTER ===== -->
    <div class="qc-section-title"><i class="fas fa-scale-balanced"></i> Need Assistance?</div>
    <div class="qc-card" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
        <div>
            <div style="font-weight:700;font-size:16px;color:var(--bw-charcoal);">Having issues with a quote or delivery?</div>
            <div style="font-size:14px;color:var(--bw-slate);">Product mismatch · Delivery delay · Quality issue · Supplier dispute</div>
        </div>
        <button class="qc-btn-primary" style="width:auto;padding:10px 32px;" onclick="openSupport()"><i class="fas fa-ticket"></i> Open Support Ticket</button>
    </div>

    <!-- ===== EXPORTS ===== -->
    <div class="qc-section-title"><i class="fas fa-file-export"></i> Export Quotes</div>
    <div class="qc-card" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
        <button class="qc-btn-secondary" onclick="exportFormat('PDF')"><i class="fas fa-file-pdf"></i> PDF</button>
        <button class="qc-btn-secondary" onclick="exportFormat('Excel')"><i class="fas fa-file-excel"></i> Excel</button>
        <button class="qc-btn-secondary" onclick="exportFormat('CSV')"><i class="fas fa-file-csv"></i> CSV</button>
        <span style="margin-left:auto;font-size:13px;color:var(--bw-slate);"><i class="fas fa-download"></i> BuildWise_Quote_001.pdf</span>
    </div>

</div>

<script>
    // ==========================================
    // QUOTE MANAGEMENT CENTER INTERACTIONS
    // ==========================================

    // North Star Metric - Dynamic Counter
    let currentValue = 125000000000;
    const targetValue = 125000000000;
    const displayElement = document.getElementById('procurementValue');

    function formatCurrency(value) {
        return '₦' + value.toLocaleString('en-NG');
    }

    // Animate the counter on load
    function animateCounter() {
        let start = 0;
        const duration = 2000;
        const steps = 60;
        const increment = targetValue / steps;
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= targetValue) {
                current = targetValue;
                clearInterval(timer);
            }
            displayElement.textContent = formatCurrency(Math.floor(current));
        }, duration / steps);
    }

    // Update counter periodically (simulate real-time updates)
    function updateCounter() {
        const randomIncrease = Math.floor(Math.random() * 5000000) + 1000000;
        currentValue += randomIncrease;
        displayElement.textContent = formatCurrency(currentValue);
    }

    // Start animation on load
    document.addEventListener('DOMContentLoaded', function() {
        animateCounter();

        // Update every 30 seconds to simulate real-time activity
        setInterval(updateCounter, 30000);

        console.log('📊 Quote Management Center loaded successfully!');
        console.log('💰 Total Procurement Value: ₦' + currentValue.toLocaleString());
    });

    // ==========================================
    // QUICK ACTIONS
    // ==========================================

    function openRequestQuote() {
        document.querySelector('.qc-card .card-title:contains("Need Materials?")')?.scrollIntoView({ behavior: 'smooth' });
        showToast('📋 Opening quote request form...');
    }

    function compareQuotes() {
        document.querySelector('.qc-section-title:contains("Compare Side-by-Side")')?.scrollIntoView({ behavior: 'smooth' });
        showToast('📊 Opening quote comparison...');
    }

    function viewAccepted() {
        document.querySelector('.qc-card .card-title:contains("My Accepted Quotes")')?.scrollIntoView({ behavior: 'smooth' });
        showToast('✅ Showing accepted quotes...');
    }

    function exportQuotes() {
        showToast('📄 Generating PDF export...');
    }

    function exportFormat(format) {
        showToast('📄 Exporting as ' + format + '...');
    }

    // ==========================================
    // QUOTE REQUEST FORM
    // ==========================================

    function submitQuoteRequest(e) {
        e.preventDefault();
        const product = document.getElementById('quoteProduct').value;
        const quantity = document.getElementById('quoteQuantity').value;
        const state = document.getElementById('quoteState').value;
        const city = document.getElementById('quoteCity').value;

        if (!product || !quantity || !state || !city) {
            showToast('⚠️ Please fill in all required fields.');
            return;
        }

        showToast('✅ Quote request sent for ' + product + ' (x' + quantity + ') to ' + city + ', ' + state);
        e.target.reset();
    }

    // ==========================================
    // QUOTE ACTIONS
    // ==========================================

    function viewResponses() {
        showToast('📬 Showing quote responses...');
    }

    function cancelRequest() {
        if (confirm('Cancel this quote request?')) {
            showToast('❌ Quote request cancelled.');
        }
    }

    function duplicateRequest() {
        showToast('📋 Quote request duplicated.');
    }

    function acceptQuote() {
        if (confirm('Accept this quote?')) {
            showToast('✅ Quote accepted!');
        }
    }

    function negotiateQuote() {
        document.querySelector('.qc-section-title:contains("Negotiation Center")')?.scrollIntoView({ behavior: 'smooth' });
        showToast('🤝 Opening negotiation...');
    }

    function messageSupplier() {
        showToast('💬 Opening message to supplier...');
    }

    function acceptNegotiation() {
        if (confirm('Accept this negotiation offer?')) {
            showToast('✅ Negotiation accepted!');
        }
    }

    function counterOffer() {
        showToast('📝 Counter offer form opening...');
    }

    function closeNegotiation() {
        if (confirm('Close this negotiation?')) {
            showToast('🔒 Negotiation closed.');
        }
    }

    // ==========================================
    // AI ASSISTANT
    // ==========================================

    function askAI(question) {
        showToast('🤖 AI Assistant: Analyzing "' + question + '"...');
        // Simulate AI response
        setTimeout(() => {
            const responses = [
                'Based on market data, this quote is within the average range for Abuja.',
                'Prime Axis International offers the best value for security doors.',
                'Prices have increased by 5% over the last month for this category.'
            ];
            const randomResponse = responses[Math.floor(Math.random() * responses.length)];
            showToast('🤖 ' + randomResponse);
        }, 800);
    }

    // ==========================================
    // SUPPORT
    // ==========================================

    function openSupport() {
        showToast('🎫 Support ticket form opening...');
    }

    // ==========================================
    // TOAST NOTIFICATION
    // ==========================================

    function showToast(msg) {
        // Remove existing toasts
        document.querySelectorAll('.qc-toast').forEach(el => el.remove());

        const toast = document.createElement('div');
        toast.className = 'qc-toast';
        toast.style.cssText = `
            position: fixed; bottom: 80px; left: 50%; transform: translateX(-50%);
            background: #1a2b3c; color: #fff; padding: 12px 24px; border-radius: 40px;
            font-weight: 600; font-size: 14px; z-index: 9999;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            font-family: 'Plus Jakarta Sans', sans-serif;
            max-width: 90%; text-align: center;
            animation: fadeInUp 0.3s ease;
        `;
        toast.textContent = msg;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, 2500);
    }

    // Add fadeInUp animation if not present
    const styleSheet = document.createElement('style');
    styleSheet.textContent = `
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateX(-50%) translateY(20px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
    `;
    document.head.appendChild(styleSheet);

    console.log('📊 BuildWise Quote Management Center loaded!');
</script>
@endsection