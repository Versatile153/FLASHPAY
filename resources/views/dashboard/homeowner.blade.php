@extends('layouts.app1')

@section('title', 'Homeowner Dashboard - BuildWise')

@section('content')
<style>
    /* ============================================
    HOMEOwNER DASHBOARD STYLES - FULLY RESPONSIVE
    ============================================ */
    
    /* CSS Variables for easy customization */
    :root {
        --dashboard-primary: #0D452B;
        --dashboard-primary-dark: #072e1d;
        --dashboard-accent: #C7B68B;
        --dashboard-accent-dark: #a8946a;
        --dashboard-white: #FDFDFD;
        --dashboard-cream: #F8F6F0;
        --dashboard-slate: #6B7A8A;
        --dashboard-charcoal: #1E1E2A;
        --dashboard-success: #0d8c3c;
        --dashboard-warning: #f5a623;
        --dashboard-danger: #dc2626;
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

    /* ===== PROJECTS ===== */
    .project-list {
        display: flex;
        flex-direction: column;
        gap: clamp(10px, 1.2vw, 14px);
    }

    .project-item {
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(12px, 1.5vw, 18px) clamp(14px, 1.8vw, 22px);
        border: 1px solid #f0f0f5;
        transition: var(--dashboard-transition);
    }

    .project-item:hover {
        border-color: var(--dashboard-accent);
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
    }

    .project-item .project-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }

    .project-item .project-name {
        font-size: clamp(14px, 1.2vw, 17px);
        font-weight: 700;
        color: var(--dashboard-charcoal);
    }

    .project-item .project-status {
        font-size: clamp(10px, 0.8vw, 12px);
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
        display: inline-block;
        white-space: nowrap;
    }

    .project-status.planning { background: #fef5e8; color: #f5a623; }
    .project-status.foundation { background: #e8eef5; color: #2d6b8a; }
    .project-status.structure { background: #e8f5ed; color: #0d8c3c; }
    .project-status.roofing { background: #fef5e8; color: #f5a623; }
    .project-status.finishing { background: #f0e8f5; color: #7c3aed; }
    .project-status.completed { background: #e8f5ed; color: #0d8c3c; }

    .project-item .project-meta {
        display: flex;
        gap: clamp(12px, 1.5vw, 20px);
        flex-wrap: wrap;
        font-size: clamp(12px, 0.9vw, 14px);
        color: var(--dashboard-slate);
        margin-bottom: 8px;
    }

    .project-item .project-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .project-item .project-meta i {
        font-size: clamp(11px, 0.8vw, 13px);
        color: var(--dashboard-primary);
    }

    .project-item .project-progress {
        margin-bottom: 10px;
    }

    .project-item .project-progress .progress-bar {
        height: 6px;
        background: #f0f0f5;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 4px;
    }

    .project-item .project-progress .progress-bar .fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, var(--dashboard-primary), var(--dashboard-accent));
        transition: width 0.8s ease;
    }

    .project-item .project-progress .progress-stages {
        display: flex;
        justify-content: space-between;
        font-size: clamp(9px, 0.7vw, 11px);
        color: var(--dashboard-slate);
        flex-wrap: wrap;
        gap: 2px;
    }

    .project-item .project-progress .progress-stages .stage {
        position: relative;
        padding-top: 4px;
        text-align: center;
        flex: 1;
        min-width: 30px;
    }

    .project-item .project-progress .progress-stages .stage::before {
        content: '';
        position: absolute;
        top: -3px;
        left: 50%;
        transform: translateX(-50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #f0f0f5;
        border: 2px solid #d0d5dd;
    }

    .project-item .project-progress .progress-stages .stage.completed::before {
        background: #0d8c3c;
        border-color: #0d8c3c;
    }

    .project-item .project-progress .progress-stages .stage.active::before {
        background: var(--dashboard-accent);
        border-color: var(--dashboard-accent);
        box-shadow: 0 0 0 3px rgba(199, 182, 139, 0.2);
    }

    .project-item .project-actions {
        display: flex;
        gap: clamp(6px, 0.8vw, 10px);
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .project-item .project-actions .btn-sm {
        padding: clamp(5px, 0.6vw, 8px) clamp(10px, 1vw, 16px);
        border-radius: var(--dashboard-radius-sm);
        font-weight: 600;
        font-size: clamp(11px, 0.8vw, 13px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex: 1 1 auto;
        justify-content: center;
        min-width: 80px;
    }

    .btn-sm.primary {
        background: var(--dashboard-primary);
        color: #fff;
    }

    .btn-sm.primary:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
    }

    .btn-sm.outline {
        background: transparent;
        color: var(--dashboard-primary);
        border: 2px solid var(--dashboard-primary);
    }

    .btn-sm.outline:hover {
        background: var(--dashboard-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    .btn-sm.accent {
        background: var(--dashboard-accent);
        color: var(--dashboard-primary);
    }

    .btn-sm.accent:hover {
        background: var(--dashboard-accent-dark);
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

    .btn-sm i {
        font-size: clamp(11px, 0.8vw, 13px);
    }

    /* ===== AI SECTION ===== */
    .ai-search-box {
        display: flex;
        gap: clamp(8px, 1vw, 14px);
        flex-wrap: wrap;
    }

    .ai-search-box .search-input {
        flex: 1;
        position: relative;
        min-width: 180px;
    }

    .ai-search-box .search-input input {
        width: 100%;
        padding: clamp(10px, 1vw, 14px) clamp(14px, 1.2vw, 18px) clamp(10px, 1vw, 14px) clamp(38px, 3.5vw, 48px);
        border: 2px solid #f0f0f5;
        border-radius: var(--dashboard-radius-sm);
        font-size: clamp(13px, 0.9vw, 15px);
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: var(--dashboard-transition);
        background: #f8fafc;
        color: var(--dashboard-charcoal);
        width: 100%;
    }

    .ai-search-box .search-input input:focus {
        border-color: var(--dashboard-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .ai-search-box .search-input i {
        position: absolute;
        left: clamp(12px, 1vw, 16px);
        top: 50%;
        transform: translateY(-50%);
        color: var(--dashboard-slate);
        font-size: clamp(14px, 1vw, 17px);
    }

    .ai-search-box .btn-ai {
        padding: clamp(10px, 1vw, 14px) clamp(18px, 2vw, 28px);
        background: var(--dashboard-primary);
        color: #fff;
        border: none;
        border-radius: var(--dashboard-radius-sm);
        font-weight: 700;
        font-size: clamp(13px, 0.9vw, 15px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        flex: 0 1 auto;
    }

    .ai-search-box .btn-ai:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
    }

    .ai-examples {
        display: flex;
        gap: clamp(6px, 0.8vw, 10px);
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .ai-examples .ai-tag {
        padding: clamp(4px, 0.5vw, 8px) clamp(10px, 1vw, 16px);
        border-radius: 50px;
        background: #f8fafc;
        font-size: clamp(11px, 0.8vw, 13px);
        color: var(--dashboard-slate);
        cursor: pointer;
        transition: var(--dashboard-transition);
        border: 1px solid #f0f0f5;
        white-space: nowrap;
    }

    .ai-examples .ai-tag:hover {
        background: var(--dashboard-primary);
        color: #fff;
        border-color: var(--dashboard-primary);
        transform: translateY(-2px);
    }

    /* ===== PRICE TABLE ===== */
    .price-table {
        width: 100%;
        border-collapse: collapse;
        font-size: clamp(13px, 0.9vw, 15px);
        min-width: 300px;
    }

    .price-table th {
        text-align: left;
        padding: clamp(8px, 0.8vw, 12px) clamp(10px, 1vw, 14px);
        font-weight: 700;
        color: var(--dashboard-charcoal);
        border-bottom: 2px solid #f0f0f5;
        white-space: nowrap;
    }

    .price-table td {
        padding: clamp(8px, 0.8vw, 12px) clamp(10px, 1vw, 14px);
        border-bottom: 1px solid #f0f0f5;
        color: var(--dashboard-charcoal);
    }

    .price-table tr:last-child td {
        border-bottom: none;
    }

    .price-table .price-change {
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: clamp(11px, 0.7vw, 13px);
        white-space: nowrap;
    }

    .price-table .price-change.up {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .price-table .price-change.down {
        color: #dc2626;
        background: #fde8e8;
    }

    .price-table .price-change.stable {
        color: #f5a623;
        background: #fef5e8;
    }

    .price-actions {
        display: flex;
        gap: clamp(8px, 1vw, 14px);
        margin-top: 12px;
        flex-wrap: wrap;
    }

    .price-actions .btn-sm {
        font-size: clamp(12px, 0.8vw, 14px);
        padding: clamp(6px, 0.7vw, 10px) clamp(14px, 1.2vw, 20px);
        flex: 1 1 auto;
        min-width: 120px;
        justify-content: center;
    }

    /* ===== QUOTES ===== */
    .quote-list {
        display: flex;
        flex-direction: column;
        gap: clamp(8px, 1vw, 12px);
    }

    .quote-item {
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

    .quote-item:hover {
        border-color: var(--dashboard-accent);
    }

    .quote-item .quote-info .supplier {
        font-weight: 600;
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
    }

    .quote-item .quote-info .product {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-slate);
        display: block;
    }

    .quote-item .quote-amount {
        font-weight: 800;
        font-size: clamp(14px, 1vw, 17px);
        color: var(--dashboard-primary);
    }

    .quote-item .quote-status {
        font-size: clamp(10px, 0.7vw, 12px);
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .quote-status.pending {
        color: #f5a623;
        background: #fef5e8;
    }

    .quote-status.received {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .quote-status.accepted {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .quote-status.rejected {
        color: #dc2626;
        background: #fde8e8;
    }

    /* ===== SUPPLIER GRID ===== */
    .supplier-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr));
        gap: clamp(12px, 1.2vw, 18px);
    }

    .supplier-card {
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(12px, 1.2vw, 18px);
        border: 1px solid #f0f0f5;
        transition: var(--dashboard-transition);
        cursor: pointer;
    }

    .supplier-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--dashboard-shadow-hover);
        border-color: var(--dashboard-accent);
    }

    .supplier-card .supplier-name {
        font-weight: 700;
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
    }

    .supplier-card .supplier-rating {
        color: #f5b342;
        font-size: clamp(12px, 0.8vw, 14px);
        margin: 2px 0;
    }

    .supplier-card .supplier-rating span {
        color: var(--dashboard-slate);
        font-size: clamp(11px, 0.7vw, 13px);
        margin-left: 4px;
    }

    .supplier-card .supplier-badge {
        font-size: clamp(10px, 0.7vw, 12px);
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 20px;
        display: inline-block;
        margin: 4px 0;
    }

    .supplier-badge.verified {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .supplier-badge.premium {
        color: #f5a623;
        background: #fef5e8;
    }

    .supplier-card .supplier-location {
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
    }

    .supplier-card .supplier-category {
        font-size: clamp(11px, 0.7vw, 13px);
        font-weight: 600;
        color: var(--dashboard-primary);
        margin-top: 4px;
        display: inline-block;
        padding: 2px 10px;
        background: #e8f5ed;
        border-radius: 20px;
    }

    /* ===== SAVED BUSINESSES ===== */
    .saved-businesses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr));
        gap: clamp(10px, 1vw, 14px);
    }

    .saved-business-item {
        display: flex;
        align-items: center;
        gap: clamp(10px, 1vw, 14px);
        padding: clamp(10px, 1vw, 14px) clamp(12px, 1.2vw, 16px);
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        border: 1px solid #f0f0f5;
        transition: var(--dashboard-transition);
        cursor: pointer;
    }

    .saved-business-item:hover {
        border-color: var(--dashboard-accent);
        transform: translateY(-2px);
    }

    .saved-business-item .business-icon {
        width: clamp(36px, 4vw, 44px);
        height: clamp(36px, 4vw, 44px);
        border-radius: var(--dashboard-radius-sm);
        background: #e8f5ed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(16px, 1.5vw, 20px);
        color: var(--dashboard-primary);
        flex-shrink: 0;
    }

    .saved-business-item .business-info .name {
        font-weight: 600;
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-charcoal);
    }

    .saved-business-item .business-info .category {
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
        display: block;
    }

    /* ===== CALCULATOR - IMPROVED ===== */
    .calculator-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(16px, 2vw, 24px);
    }

    .calculator-inputs {
        display: flex;
        flex-direction: column;
        gap: clamp(10px, 1vw, 14px);
    }

    .calculator-inputs .input-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .calculator-inputs .input-group label {
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-charcoal);
    }

    .calculator-inputs .input-group select,
    .calculator-inputs .input-group input {
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1vw, 16px);
        border: 2px solid #f0f0f5;
        border-radius: var(--dashboard-radius-sm);
        font-size: clamp(13px, 0.8vw, 15px);
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: var(--dashboard-transition);
        background: #f8fafc;
        color: var(--dashboard-charcoal);
        width: 100%;
    }

    .calculator-inputs .input-group select:focus,
    .calculator-inputs .input-group input:focus {
        border-color: var(--dashboard-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .calculator-result {
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(16px, 2vw, 28px);
        text-align: center;
        border: 2px solid #e8f5ed;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 200px;
    }

    .calculator-result .result-label {
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--dashboard-slate);
        font-weight: 500;
    }

    .calculator-result .result-amount {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        color: var(--dashboard-primary);
        margin: 4px 0;
        transition: all 0.3s ease;
    }

    .calculator-result .result-range {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--dashboard-slate);
    }

    .calculator-result .result-details {
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--dashboard-slate);
        margin-top: 4px;
    }

    .calculator-result .result-details span {
        font-weight: 600;
        color: var(--dashboard-charcoal);
    }

    .calculator-result .btn-calculate {
        margin-top: clamp(10px, 1vw, 14px);
        padding: clamp(8px, 0.8vw, 12px) clamp(24px, 2.5vw, 36px);
        background: var(--dashboard-primary);
        color: #fff;
        border: none;
        border-radius: var(--dashboard-radius-sm);
        font-weight: 700;
        font-size: clamp(13px, 0.8vw, 15px);
        cursor: pointer;
        transition: var(--dashboard-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        width: 100%;
    }

    .calculator-result .btn-calculate:hover {
        background: var(--dashboard-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.25);
    }

    .calculator-result .btn-calculate:active {
        transform: translateY(0);
    }

    /* ===== PROCUREMENT TABLE ===== */
    .procurement-table {
        width: 100%;
        border-collapse: collapse;
        font-size: clamp(12px, 0.8vw, 14px);
        min-width: 280px;
    }

    .procurement-table th {
        text-align: left;
        padding: clamp(6px, 0.6vw, 10px) clamp(8px, 0.8vw, 12px);
        font-weight: 700;
        color: var(--dashboard-charcoal);
        border-bottom: 2px solid #f0f0f5;
        white-space: nowrap;
    }

    .procurement-table td {
        padding: clamp(6px, 0.6vw, 10px) clamp(8px, 0.8vw, 12px);
        border-bottom: 1px solid #f0f0f5;
        color: var(--dashboard-charcoal);
    }

    .procurement-table tr:last-child td {
        border-bottom: none;
    }

    .procurement-table .progress-bar {
        width: clamp(60px, 8vw, 100px);
        height: 6px;
        background: #f0f0f5;
        border-radius: 10px;
        overflow: hidden;
    }

    .procurement-table .progress-bar .fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, var(--dashboard-primary), var(--dashboard-accent));
    }

    /* ===== ALERTS ===== */
    .alert-list {
        display: flex;
        flex-direction: column;
        gap: clamp(6px, 0.8vw, 10px);
    }

    .alert-item {
        display: flex;
        align-items: center;
        gap: clamp(10px, 1vw, 14px);
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1.2vw, 18px);
        background: #fef5e8;
        border-radius: var(--dashboard-radius-sm);
        border-left: 4px solid #f5a623;
        font-size: clamp(13px, 0.8vw, 15px);
        color: var(--dashboard-charcoal);
        flex-wrap: wrap;
    }

    .alert-item .alert-icon {
        color: #f5a623;
        font-size: clamp(16px, 1.2vw, 20px);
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

    /* ===== LEARNING CENTER ===== */
    .learning-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 150px), 1fr));
        gap: clamp(10px, 1vw, 14px);
    }

    .learning-item {
        background: #f8fafc;
        border-radius: var(--dashboard-radius-sm);
        padding: clamp(12px, 1.2vw, 18px);
        border: 1px solid #f0f0f5;
        transition: var(--dashboard-transition);
        cursor: pointer;
        text-align: center;
    }

    .learning-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--dashboard-shadow-hover);
        border-color: var(--dashboard-accent);
    }

    .learning-item .learning-icon {
        font-size: clamp(24px, 2.5vw, 32px);
        display: block;
        margin-bottom: 4px;
    }

    .learning-item .learning-title {
        font-size: clamp(12px, 0.8vw, 14px);
        font-weight: 600;
        color: var(--dashboard-charcoal);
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

    /* Large Tablets */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .supplier-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .learning-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .saved-businesses-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .calculator-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    /* Tablets */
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

        .project-item .project-top {
            flex-direction: column;
        }
        .project-item .project-meta {
            gap: 10px;
            font-size: clamp(11px, 1.5vw, 13px);
        }
        .project-item .project-actions {
            width: 100%;
        }
        .project-item .project-actions .btn-sm {
            flex: 1;
            justify-content: center;
            min-width: 70px;
        }

        .supplier-grid {
            grid-template-columns: 1fr 1fr;
        }
        .saved-businesses-grid {
            grid-template-columns: 1fr 1fr;
        }
        .learning-grid {
            grid-template-columns: 1fr 1fr;
        }

        .price-table {
            font-size: clamp(12px, 1.5vw, 13px);
            min-width: 250px;
        }
        .price-table th,
        .price-table td {
            padding: 6px 8px;
        }

        .quote-item {
            flex-direction: column;
            align-items: flex-start;
        }
        .quote-item .quote-amount {
            font-size: clamp(14px, 2vw, 16px);
        }

        .header-actions {
            gap: 6px;
        }
        .header-actions .action-btn {
            padding: 6px 12px;
            font-size: clamp(11px, 1.5vw, 13px);
            min-width: 80px;
        }
        .header-actions .action-btn span {
            display: inline;
        }

        .ai-search-box {
            flex-direction: column;
        }
        .ai-search-box .btn-ai {
            width: 100%;
            justify-content: center;
        }

        .support-actions {
            flex-direction: column;
        }
        .support-actions .btn-support {
            width: 100%;
            justify-content: center;
            min-width: unset;
        }

        .calculator-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .calculator-result .result-amount {
            font-size: clamp(24px, 4vw, 30px);
        }

        .procurement-table {
            font-size: clamp(11px, 1.2vw, 13px);
            min-width: 220px;
        }
        .procurement-table th,
        .procurement-table td {
            padding: 5px 6px;
        }
        .procurement-table .progress-bar {
            width: 50px;
        }

        .price-actions {
            flex-direction: column;
        }
        .price-actions .btn-sm {
            width: 100%;
            justify-content: center;
            min-width: unset;
        }

        .project-item .project-progress .progress-stages {
            font-size: clamp(8px, 1vw, 10px);
            gap: 1px;
        }
        .project-item .project-progress .progress-stages .stage {
            min-width: 20px;
        }
        .project-item .project-progress .progress-stages .stage::before {
            width: 6px;
            height: 6px;
        }

        .ai-examples .ai-tag {
            font-size: clamp(10px, 1.2vw, 12px);
            padding: 3px 8px;
        }
    }

    /* Mobile Phones */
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

        .project-item {
            padding: 10px 12px;
        }
        .project-item .project-name {
            font-size: clamp(13px, 2.5vw, 15px);
        }
        .project-item .project-meta {
            gap: 8px;
            font-size: clamp(10px, 1.5vw, 12px);
        }
        .project-item .project-actions .btn-sm {
            font-size: clamp(10px, 1.2vw, 12px);
            padding: 4px 8px;
            min-width: 60px;
        }
        .project-item .project-progress .progress-stages {
            font-size: clamp(7px, 1vw, 9px);
        }
        .project-item .project-progress .progress-stages .stage {
            min-width: 15px;
        }
        .project-item .project-progress .progress-stages .stage::before {
            width: 5px;
            height: 5px;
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
        .header-actions .action-btn span {
            display: inline;
        }

        .supplier-grid {
            grid-template-columns: 1fr;
        }
        .saved-businesses-grid {
            grid-template-columns: 1fr;
        }
        .learning-grid {
            grid-template-columns: 1fr 1fr;
        }

        .price-table {
            font-size: clamp(11px, 1.5vw, 12px);
            min-width: 200px;
        }
        .price-table th,
        .price-table td {
            padding: 4px 6px;
        }
        .price-table .price-change {
            font-size: clamp(9px, 1vw, 11px);
            padding: 1px 6px;
        }

        .quote-item {
            padding: 8px 12px;
        }
        .quote-item .quote-info .supplier {
            font-size: clamp(12px, 2vw, 14px);
        }
        .quote-item .quote-info .product {
            font-size: clamp(11px, 1.5vw, 13px);
        }
        .quote-item .quote-amount {
            font-size: clamp(13px, 2vw, 15px);
        }
        .quote-item .quote-status {
            font-size: clamp(9px, 1vw, 11px);
        }

        .calculator-result .result-amount {
            font-size: clamp(22px, 4vw, 26px);
        }
        .calculator-result .result-range {
            font-size: clamp(11px, 1.5vw, 13px);
        }
        .calculator-result .btn-calculate {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 8px 16px;
        }

        .procurement-table {
            font-size: clamp(10px, 1.2vw, 12px);
            min-width: 180px;
        }
        .procurement-table th,
        .procurement-table td {
            padding: 4px 4px;
        }
        .procurement-table .progress-bar {
            width: 40px;
            height: 4px;
        }

        .ai-search-box .search-input input {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 8px 12px 8px 34px;
        }
        .ai-search-box .search-input i {
            font-size: clamp(13px, 1.5vw, 15px);
            left: 10px;
        }
        .ai-search-box .btn-ai {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 8px 16px;
        }

        .ai-examples {
            gap: 4px;
        }
        .ai-examples .ai-tag {
            font-size: clamp(9px, 1.2vw, 11px);
            padding: 2px 8px;
        }

        .support-actions .btn-support {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 8px 12px;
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

        .alert-item {
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 6px 10px;
            gap: 8px;
        }
        .alert-item .alert-icon {
            font-size: 14px;
        }

        .saved-business-item {
            padding: 8px 10px;
        }
        .saved-business-item .business-icon {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }
        .saved-business-item .business-info .name {
            font-size: clamp(12px, 1.5vw, 14px);
        }
        .saved-business-item .business-info .category {
            font-size: clamp(10px, 1vw, 12px);
        }

        .learning-item {
            padding: 10px 8px;
        }
        .learning-item .learning-icon {
            font-size: 20px;
        }
        .learning-item .learning-title {
            font-size: clamp(11px, 1.2vw, 13px);
        }

        .supplier-card {
            padding: 10px 12px;
        }
        .supplier-card .supplier-name {
            font-size: clamp(12px, 1.5vw, 14px);
        }
        .supplier-card .supplier-rating {
            font-size: clamp(11px, 1.2vw, 13px);
        }
        .supplier-card .supplier-rating span {
            font-size: clamp(10px, 1vw, 12px);
        }
        .supplier-card .supplier-location {
            font-size: clamp(10px, 1vw, 12px);
        }
        .supplier-card .supplier-category {
            font-size: clamp(10px, 1vw, 12px);
        }
    }

    /* Very Small Phones */
    @media (max-width: 360px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .learning-grid {
            grid-template-columns: 1fr;
        }
        .project-item .project-actions .btn-sm {
            width: 100%;
            flex: unset;
        }
        .project-item .project-progress .progress-stages .stage {
            font-size: clamp(6px, 0.8vw, 8px);
            min-width: 12px;
        }
        .price-table {
            min-width: 160px;
            font-size: clamp(10px, 1.2vw, 11px);
        }
        .procurement-table {
            min-width: 150px;
            font-size: clamp(9px, 1vw, 11px);
        }
    }

    /* ============================================
    TOAST NOTIFICATION OVERRIDE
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
        white-space: nowrap;
    }

    @media (max-width: 480px) {
        .toast-notification {
            white-space: normal;
            font-size: clamp(12px, 1.5vw, 14px);
            padding: 10px 16px;
            bottom: clamp(70px, 8vh, 90px);
        }
    }

    @media (max-width: 360px) {
        .toast-notification {
            font-size: 11px;
            padding: 8px 12px;
            bottom: 60px;
        }
    }
</style>

<!-- ==========================================
HOMEOwNER DASHBOARD
========================================== -->
<div class="dashboard-container">

    <!-- ===== HEADER ===== -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1>
                <span class="greeting-icon">👋</span>
                Good {{ \Carbon\Carbon::now()->format('A') == 'AM' ? 'Morning' : 'Evening' }}, {{ $user->first_name }}!
            </h1>
            <p>Here's what's happening with your construction projects today.</p>
            <div class="header-actions">
                <button class="action-btn primary" onclick="openAI()">
                    <i class="fa-solid fa-robot"></i> <span>Ask BuildWise AI</span>
                </button>
                <button class="action-btn" onclick="requestQuote()">
                    <i class="fa-solid fa-file-invoice"></i> <span>Request a Quote</span>
                </button>
                <button class="action-btn" onclick="findSuppliers()">
                    <i class="fa-solid fa-magnifying-glass"></i> <span>Find Suppliers</span>
                </button>
                <button class="action-btn" onclick="comparePrices()">
                    <i class="fa-solid fa-chart-simple"></i> <span>Compare Prices</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ===== QUICK STATS ===== -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-house"></i></div>
            <div class="stat-info">
                <span class="stat-number">2</span>
                <span class="stat-label">Active Projects</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-building"></i></div>
            <div class="stat-info">
                <span class="stat-number">15</span>
                <span class="stat-label">Saved Suppliers</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <div class="stat-info">
                <span class="stat-number">4</span>
                <span class="stat-label">Pending Quotes</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-bell"></i></div>
            <div class="stat-info">
                <span class="stat-number">7</span>
                <span class="stat-label">Price Alerts</span>
            </div>
        </div>
    </div>

    <!-- ===== MY PROJECTS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-folder-open"></i> My Projects</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="project-list">
            <div class="project-item">
                <div class="project-top">
                    <span class="project-name">4-Bedroom Duplex</span>
                    <span class="project-status roofing">Roofing Stage</span>
                </div>
                <div class="project-meta">
                    <span><i class="fa-solid fa-location-dot"></i> Guzape, Abuja</span>
                    <span><i class="fa-solid fa-naira-sign"></i> ₦85,000,000</span>
                    <span><i class="fa-solid fa-circle-check"></i> 65% Complete</span>
                </div>
                <div class="project-progress">
                    <div class="progress-bar">
                        <div class="fill" style="width: 65%;"></div>
                    </div>
                    <div class="progress-stages">
                        <span class="stage completed">Planning</span>
                        <span class="stage completed">Foundation</span>
                        <span class="stage completed">Structure</span>
                        <span class="stage active">Roofing</span>
                        <span class="stage">Finishing</span>
                        <span class="stage">Completed</span>
                    </div>
                </div>
                <div class="project-actions">
                    <button class="btn-sm primary" onclick="viewProject()"><i class="fa-solid fa-eye"></i> View</button>
                    <button class="btn-sm outline" onclick="updateProgress()"><i class="fa-solid fa-rotate"></i> Update</button>
                    <button class="btn-sm accent" onclick="requestMaterials()"><i class="fa-solid fa-truck"></i> Materials</button>
                </div>
            </div>

            <div class="project-item">
                <div class="project-top">
                    <span class="project-name">Office Renovation</span>
                    <span class="project-status finishing">Finishing Stage</span>
                </div>
                <div class="project-meta">
                    <span><i class="fa-solid fa-location-dot"></i> Wuse, Abuja</span>
                    <span><i class="fa-solid fa-naira-sign"></i> ₦45,000,000</span>
                    <span><i class="fa-solid fa-circle-check"></i> 85% Complete</span>
                </div>
                <div class="project-progress">
                    <div class="progress-bar">
                        <div class="fill" style="width: 85%;"></div>
                    </div>
                    <div class="progress-stages">
                        <span class="stage completed">Planning</span>
                        <span class="stage completed">Foundation</span>
                        <span class="stage completed">Structure</span>
                        <span class="stage completed">Roofing</span>
                        <span class="stage active">Finishing</span>
                        <span class="stage">Completed</span>
                    </div>
                </div>
                <div class="project-actions">
                    <button class="btn-sm primary" onclick="viewProject()"><i class="fa-solid fa-eye"></i> View</button>
                    <button class="btn-sm outline" onclick="updateProgress()"><i class="fa-solid fa-rotate"></i> Update</button>
                    <button class="btn-sm accent" onclick="requestMaterials()"><i class="fa-solid fa-truck"></i> Materials</button>
                </div>
            </div>
        </div>
        <button class="btn-sm primary" style="width:100%; justify-content:center; padding:12px; font-size:clamp(13px, 0.9vw, 15px); margin-top:12px;" onclick="createProject()">
            <i class="fa-solid fa-plus-circle"></i> Create New Project
        </button>
    </div>

    <!-- ===== BUILDWISE AI ===== -->
    <div class="dashboard-section" id="aiSection">
        <div class="section-header">
            <h2><i class="fa-solid fa-robot"></i> Ask BuildWise AI</h2>
        </div>
        <div class="ai-search-box">
            <div class="search-input">
                <i class="fa-solid fa-robot"></i>
                <input type="text" id="aiInput" placeholder="Ask anything..." />
            </div>
            <button class="btn-ai" onclick="askAI()">
                <i class="fa-solid fa-paper-plane"></i> Ask AI
            </button>
        </div>
        <div class="ai-examples">
            <span class="ai-tag" onclick="setAIQuery('How much will it cost to build a bungalow in Abuja?')">💰 Cost of bungalow</span>
            <span class="ai-tag" onclick="setAIQuery('Who sells Turkish doors in Abuja?')">🚪 Turkish doors</span>
            <span class="ai-tag" onclick="setAIQuery('How much is cement today?')">🧱 Cement price</span>
            <span class="ai-tag" onclick="setAIQuery('Which supplier has the best reviews?')">⭐ Best reviews</span>
            <span class="ai-tag" onclick="setAIQuery('Estimate my roofing costs.')">🏠 Roofing estimate</span>
        </div>
    </div>

    <!-- ===== TODAY'S MARKET PRICES ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-chart-line"></i> BuildWise Price Index</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div style="overflow-x: auto;">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Today's Price</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Cement (50kg)</strong></td>
                        <td>₦10,500</td>
                        <td><span class="price-change up">+2%</span></td>
                    </tr>
                    <tr>
                        <td><strong>Turkish Door</strong></td>
                        <td>₦450,000</td>
                        <td><span class="price-change down">-1%</span></td>
                    </tr>
                    <tr>
                        <td><strong>Marble Tiles (sqm)</strong></td>
                        <td>₦18,000</td>
                        <td><span class="price-change up">+3%</span></td>
                    </tr>
                    <tr>
                        <td><strong>Roofing Sheet</strong></td>
                        <td>₦16,500</td>
                        <td><span class="price-change up">+1%</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="price-actions">
            <button class="btn-sm outline" onclick="viewHistory()"><i class="fa-solid fa-clock-rotate-left"></i> Historical Prices</button>
            <button class="btn-sm accent" onclick="setAlert()"><i class="fa-solid fa-bell"></i> Set Price Alerts</button>
        </div>
    </div>

    <!-- ===== QUOTES CENTER ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-file-invoice"></i> My Quotations</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="quote-list">
            <div class="quote-item">
                <div class="quote-info">
                    <span class="supplier">ABC Doors</span>
                    <span class="product">Security Door</span>
                </div>
                <span class="quote-amount">₦380,000</span>
                <span class="quote-status pending">Pending</span>
            </div>
            <div class="quote-item">
                <div class="quote-info">
                    <span class="supplier">XYZ Tiles</span>
                    <span class="product">Floor Tiles</span>
                </div>
                <span class="quote-amount">₦850,000</span>
                <span class="quote-status received">Received</span>
            </div>
            <div class="quote-item">
                <div class="quote-info">
                    <span class="supplier">Roofing Hub</span>
                    <span class="product">Roofing Sheet</span>
                </div>
                <span class="quote-amount">₦2,500,000</span>
                <span class="quote-status accepted">Accepted</span>
            </div>
        </div>
        <button class="btn-sm primary" style="width:100%; justify-content:center; padding:12px; font-size:clamp(13px, 0.9vw, 15px); margin-top:12px;" onclick="requestQuote()">
            <i class="fa-solid fa-plus-circle"></i> Request New Quote
        </button>
    </div>

    <!-- ===== RECOMMENDED SUPPLIERS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-star"></i> Recommended For You</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="supplier-grid">
            <div class="supplier-card" onclick="viewSupplier()">
                <div class="supplier-name">Prime Axis International Ltd.</div>
                <div class="supplier-rating">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <span>(4.9)</span>
                </div>
                <span class="supplier-badge verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                <div class="supplier-location"><i class="fa-solid fa-location-dot"></i> Dei-Dei, Abuja</div>
                <span class="supplier-category">Security Doors</span>
            </div>
            <div class="supplier-card" onclick="viewSupplier()">
                <div class="supplier-name">Tiles & More Ltd.</div>
                <div class="supplier-rating">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(4.7)</span>
                </div>
                <span class="supplier-badge premium"><i class="fa-solid fa-crown"></i> Premium</span>
                <div class="supplier-location"><i class="fa-solid fa-location-dot"></i> Wuse, Abuja</div>
                <span class="supplier-category">Tiles & Marble</span>
            </div>
            <div class="supplier-card" onclick="viewSupplier()">
                <div class="supplier-name">SteelWorks Nigeria</div>
                <div class="supplier-rating">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(4.6)</span>
                </div>
                <span class="supplier-badge verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                <div class="supplier-location"><i class="fa-solid fa-location-dot"></i> Kubwa, Abuja</div>
                <span class="supplier-category">Steel & Iron</span>
            </div>
            <div class="supplier-card" onclick="viewSupplier()">
                <div class="supplier-name">RoofMaster Ltd.</div>
                <div class="supplier-rating">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(4.5)</span>
                </div>
                <span class="supplier-badge verified"><i class="fa-solid fa-check-circle"></i> Verified</span>
                <div class="supplier-location"><i class="fa-solid fa-location-dot"></i> Gwarinpa, Abuja</div>
                <span class="supplier-category">Roofing Materials</span>
            </div>
        </div>
    </div>

    <!-- ===== SAVED BUSINESSES ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-heart"></i> Saved Businesses</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="saved-businesses-grid">
            <div class="saved-business-item" onclick="viewSupplier()">
                <div class="business-icon"><i class="fa-solid fa-building"></i></div>
                <div class="business-info">
                    <span class="name">Dangote Cement</span>
                    <span class="category">Cement & Concrete</span>
                </div>
            </div>
            <div class="saved-business-item" onclick="viewSupplier()">
                <div class="business-icon"><i class="fa-solid fa-building"></i></div>
                <div class="business-info">
                    <span class="name">Prime Axis International</span>
                    <span class="category">Security Doors</span>
                </div>
            </div>
            <div class="saved-business-item" onclick="viewSupplier()">
                <div class="business-icon"><i class="fa-solid fa-building"></i></div>
                <div class="business-info">
                    <span class="name">Tiles & More</span>
                    <span class="category">Tiles & Marble</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== COST CALCULATOR - FULLY WORKING ===== -->
    <div class="dashboard-section" id="calculatorSection">
        <div class="section-header">
            <h2><i class="fa-solid fa-calculator"></i> Construction Cost Calculator</h2>
        </div>
        <div class="calculator-grid">
            <div class="calculator-inputs">
                <div class="input-group">
                    <label for="buildingType">Building Type</label>
                    <select id="buildingType" onchange="calculateEstimate()">
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="renovation">Renovation</option>
                        <option value="infrastructure">Infrastructure</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="sqm">Total Square Meters <span style="color: #dc2626;">*</span></label>
                    <input type="number" id="sqm" value="200" min="10" max="10000" oninput="calculateEstimate()" />
                </div>
                <div class="input-group">
                    <label for="bedrooms">Number of Bedrooms</label>
                    <input type="number" id="bedrooms" value="4" min="0" max="20" oninput="calculateEstimate()" />
                </div>
                <div class="input-group">
                    <label for="location">Location</label>
                    <select id="location" onchange="calculateEstimate()">
                        <option value="abuja">Abuja</option>
                        <option value="lagos" selected>Lagos</option>
                        <option value="portharcourt">Port Harcourt</option>
                        <option value="kano">Kano</option>
                        <option value="enugu">Enugu</option>
                        <option value="ibadan">Ibadan</option>
                        <option value="benin">Benin City</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="qualityLevel">Quality Level</label>
                    <select id="qualityLevel" onchange="calculateEstimate()">
                        <option value="standard" selected>Standard</option>
                        <option value="medium">Medium</option>
                        <option value="premium">Premium</option>
                        <option value="luxury">Luxury</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="floors">Number of Floors</label>
                    <input type="number" id="floors" value="1" min="1" max="20" oninput="calculateEstimate()" />
                </div>
            </div>
            <div class="calculator-result" id="calculatorResult">
                <span class="result-label">Estimated Total Cost</span>
                <span class="result-amount" id="totalAmount">₦0</span>
                <span class="result-range" id="priceRange">Range: ₦0 – ₦0</span>
                <div class="result-details">
                    <span id="sqmDisplay">200</span> sqm • <span id="bedroomsDisplay">4</span> bedrooms • <span id="floorsDisplay">1</span> floor(s)
                </div>
                <button class="btn-calculate" onclick="calculateEstimate()">
                    <i class="fa-solid fa-calculator"></i> Calculate Estimate
                </button>
            </div>
        </div>
    </div>

    <!-- ===== PROCUREMENT TRACKER ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-clipboard-list"></i> Procurement Tracker</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div style="overflow-x: auto;">
            <table class="procurement-table">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Required</th>
                        <th>Purchased</th>
                        <th>Remaining</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Cement</strong></td>
                        <td>500</td>
                        <td>350</td>
                        <td>150</td>
                        <td>
                            <div class="progress-bar">
                                <div class="fill" style="width: 70%;"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Doors</strong></td>
                        <td>12</td>
                        <td>8</td>
                        <td>4</td>
                        <td>
                            <div class="progress-bar">
                                <div class="fill" style="width: 67%;"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Tiles (sqm)</strong></td>
                        <td>1,000</td>
                        <td>600</td>
                        <td>400</td>
                        <td>
                            <div class="progress-bar">
                                <div class="fill" style="width: 60%;"></div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== PRICE ALERTS ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-bell"></i> Active Alerts</h2>
            <a href="#" class="btn-link">Manage Alerts</a>
        </div>
        <div class="alert-list">
            <div class="alert-item">
                <span class="alert-icon"><i class="fa-solid fa-bell"></i></span>
                Cement drops below ₦10,000
            </div>
            <div class="alert-item">
                <span class="alert-icon"><i class="fa-solid fa-bell"></i></span>
                Turkish Door below ₦400,000
            </div>
            <div class="alert-item">
                <span class="alert-icon"><i class="fa-solid fa-bell"></i></span>
                Tiles below ₦15,000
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
                <span class="activity-icon blue"><i class="fa-regular fa-file-invoice"></i></span>
                You requested a quote from ABC Doors
                <span class="activity-time">2 min ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon gold"><i class="fa-regular fa-eye"></i></span>
                Prime Axis viewed your request
                <span class="activity-time">1 hour ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon green"><i class="fa-regular fa-circle-check"></i></span>
                Your project is now 65% complete
                <span class="activity-time">3 hours ago</span>
            </div>
            <div class="activity-item">
                <span class="activity-icon purple"><i class="fa-regular fa-user"></i></span>
                New suppliers added in Abuja
                <span class="activity-time">5 hours ago</span>
            </div>
        </div>
    </div>

    <!-- ===== LEARNING CENTER ===== -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-graduation-cap"></i> Construction Insights</h2>
            <a href="#" class="btn-link">View All</a>
        </div>
        <div class="learning-grid">
            <div class="learning-item" onclick="viewArticle()">
                <span class="learning-icon">📋</span>
                <span class="learning-title">10 Mistakes Homeowners Make</span>
            </div>
            <div class="learning-item" onclick="viewArticle()">
                <span class="learning-icon">🛡️</span>
                <span class="learning-title">How to Avoid Procurement Fraud</span>
            </div>
            <div class="learning-item" onclick="viewArticle()">
                <span class="learning-icon">🏗️</span>
                <span class="learning-title">Building in Nigeria: Complete Guide</span>
            </div>
            <div class="learning-item" onclick="viewArticle()">
                <span class="learning-icon">🏠</span>
                <span class="learning-title">Choosing the Right Roofing Sheet</span>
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
                <i class="fa-regular fa-comment"></i> Chat With Support
            </button>
            <button class="btn-support outline" onclick="contactUs()">
                <i class="fa-regular fa-envelope"></i> Contact BuildWise
            </button>
            <button class="btn-support whatsapp" onclick="reportIssue()">
                <i class="fa-brands fa-whatsapp"></i> Report an Issue
            </button>
        </div>
    </div>

</div>

<script>
    // ==========================================
    // CALCULATOR FUNCTION - FULLY WORKING
    // ==========================================
    function calculateEstimate() {
        try {
            // Get input values
            const sqm = parseFloat(document.getElementById('sqm').value) || 0;
            const bedrooms = parseInt(document.getElementById('bedrooms').value) || 0;
            const floors = parseInt(document.getElementById('floors').value) || 1;
            const location = document.getElementById('location').value;
            const quality = document.getElementById('qualityLevel').value;
            const buildingType = document.getElementById('buildingType').value;

            // ===== BASE RATES PER SQM (₦) =====
            const baseRates = {
                'abuja': 90000,
                'lagos': 95000,
                'portharcourt': 85000,
                'kano': 75000,
                'enugu': 78000,
                'ibadan': 72000,
                'benin': 70000
            };
            let baseRate = baseRates[location] || 80000;

            // ===== QUALITY MULTIPLIERS =====
            const qualityMultipliers = {
                'standard': 1.0,
                'medium': 1.2,
                'premium': 1.5,
                'luxury': 2.0
            };
            let qualityMultiplier = qualityMultipliers[quality] || 1.0;

            // ===== PROJECT TYPE MULTIPLIERS =====
            const projectMultipliers = {
                'residential': 1.0,
                'commercial': 1.3,
                'renovation': 0.7,
                'infrastructure': 1.5
            };
            let projectMultiplier = projectMultipliers[buildingType] || 1.0;

            // ===== FLOOR MULTIPLIER =====
            let floorMultiplier = 1 + (floors - 1) * 0.08;

            // ===== BEDROOM ADJUSTMENT =====
            let bedroomAdjustment = 1 + (Math.max(0, bedrooms - 2) * 0.05);

            // ===== CALCULATE BASE COST =====
            let baseCost = sqm * baseRate * qualityMultiplier * projectMultiplier * floorMultiplier * bedroomAdjustment;

            // ===== ADD FEATURE COSTS =====
            let featureCost = 0;

            // Swimming Pool (if sqm > 150)
            if (sqm > 150) {
                featureCost += 2000000;
            }

            // Solar Panels (if quality is premium or luxury)
            if (quality === 'premium' || quality === 'luxury') {
                featureCost += 1500000;
            }

            // Smart Home (if quality is luxury)
            if (quality === 'luxury') {
                featureCost += 800000;
            }

            // Landscaping (if sqm > 100)
            if (sqm > 100) {
                featureCost += 500000;
            }

            // Security System (standard for all)
            featureCost += 400000;

            // Backup Generator (if commercial or infrastructure)
            if (buildingType === 'commercial' || buildingType === 'infrastructure') {
                featureCost += 1200000;
            }

            // ===== TOTAL COST =====
            let totalCost = baseCost + featureCost;

            // ===== BREAKDOWN =====
            const materialsPercent = 0.42;
            const laborPercent = 0.28;
            const professionalPercent = 0.10;
            const contingencyPercent = 0.07;
            const permitsPercent = 0.05;
            const featuresPercent = 0.08;

            let materialsCost = totalCost * materialsPercent;
            let laborCost = totalCost * laborPercent;
            let professionalCost = totalCost * professionalPercent;
            let contingencyCost = totalCost * contingencyPercent;
            let permitsCost = totalCost * permitsPercent;
            let featuresCost = totalCost * featuresPercent;

            // ===== FORMAT CURRENCY =====
            function formatCurrency(amount) {
                return '₦' + Math.round(amount).toLocaleString();
            }

            // ===== UPDATE DOM =====
            document.getElementById('totalAmount').textContent = formatCurrency(totalCost);
            document.getElementById('priceRange').textContent = 
                'Range: ' + formatCurrency(totalCost * 0.85) + ' – ' + formatCurrency(totalCost * 1.15);
            
            document.getElementById('sqmDisplay').textContent = sqm;
            document.getElementById('bedroomsDisplay').textContent = bedrooms;
            document.getElementById('floorsDisplay').textContent = floors;

            // Update breakdown if elements exist
            const materialsEl = document.getElementById('materialsCost');
            const laborEl = document.getElementById('laborCost');
            const professionalEl = document.getElementById('professionalCost');
            const contingencyEl = document.getElementById('contingencyCost');
            const permitsEl = document.getElementById('permitsCost');

            if (materialsEl) materialsEl.textContent = formatCurrency(materialsCost);
            if (laborEl) laborEl.textContent = formatCurrency(laborCost);
            if (professionalEl) professionalEl.textContent = formatCurrency(professionalCost);
            if (contingencyEl) contingencyEl.textContent = formatCurrency(contingencyCost);
            if (permitsEl) permitsEl.textContent = formatCurrency(permitsCost);

            // Update breakdown totals if exists
            const breakdownTotal = document.getElementById('breakdownTotal');
            if (breakdownTotal) breakdownTotal.textContent = formatCurrency(totalCost);

            // Show success animation
            const result = document.getElementById('calculatorResult');
            result.style.animation = 'none';
            setTimeout(() => {
                result.style.animation = 'fadeInUp 0.5s ease';
            }, 10);

        } catch (error) {
            console.error('Calculation error:', error);
            showToast('⚠️ Please check your input values and try again.');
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

    function openAI() {
        document.getElementById('aiSection').scrollIntoView({ behavior: 'smooth' });
        document.getElementById('aiInput').focus();
    }

    // ==========================================
    // PROJECT FUNCTIONS
    // ==========================================
    function viewProject() {
        showToast('📁 Opening project details...');
    }

    function updateProgress() {
        showToast('📊 Update progress form opening...');
    }

    function requestMaterials() {
        showToast('🚚 Requesting materials for this project...');
    }

    function createProject() {
        showToast('📝 Creating new project...');
    }

    // ==========================================
    // QUOTE FUNCTIONS
    // ==========================================
    function requestQuote() {
        showToast('📄 Requesting a new quote...');
    }

    // ==========================================
    // SUPPLIER FUNCTIONS
    // ==========================================
    function findSuppliers() {
        showToast('🔍 Searching for suppliers...');
    }

    function viewSupplier() {
        showToast('🏢 Viewing supplier details...');
    }

    function comparePrices() {
        showToast('📊 Opening price comparison...');
    }

    // ==========================================
    // PRICE FUNCTIONS
    // ==========================================
    function viewHistory() {
        showToast('📈 Loading historical price data...');
    }

    function setAlert() {
        showToast('🔔 Setting price alert...');
    }

    // ==========================================
    // SUPPORT FUNCTIONS
    // ==========================================
    function chatSupport() {
        showToast('💬 Opening support chat...');
    }

    function contactUs() {
        window.location.href = '{{ route('contact') }}';
    }

    function reportIssue() {
        window.open('https://wa.me/2348001234567?text=I%20want%20to%20report%20an%20issue%20with%20my%20dashboard', '_blank');
    }

    // ==========================================
    // LEARNING FUNCTIONS
    // ==========================================
    function viewArticle() {
        showToast('📖 Opening article...');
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
        // Auto-calculate on load
        setTimeout(calculateEstimate, 300);

        // AI Input placeholders
        const aiInput = document.getElementById('aiInput');
        if (aiInput) {
            const placeholders = [
                'Ask BuildWise AI anything...',
                'e.g., How much is cement today?',
                'e.g., Who sells Turkish doors?',
                'e.g., Estimate my roofing costs',
                'e.g., Best suppliers in Abuja'
            ];
            let idx = 0;
            setInterval(function() {
                idx = (idx + 1) % placeholders.length;
                aiInput.setAttribute('placeholder', placeholders[idx]);
            }, 4000);
        }
    });

    console.log('🏗️ Homeowner Dashboard Loaded Successfully');
    console.log('👤 User: {{ $user->full_name }}');
    console.log('📧 Email: {{ $user->email }}');
    console.log('🎯 Goal: "I finally have a place where I can manage my entire construction project."');
</script>
@endsection