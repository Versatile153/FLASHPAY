{{-- resources/views/notifications/index.blade.php --}}

@extends('layouts.app1')

@section('title', 'Notifications Center - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    NOTIFICATIONS CENTER STYLES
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

    .notifications-center {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* ============================================
    HEADER
    ============================================ */
    .nc-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        margin: 20px 0 24px;
    }

    .nc-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 3vw, 36px);
        font-weight: 800;
        color: var(--bw-charcoal);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .nc-header h1 i {
        color: var(--bw-accent);
    }

    .nc-header .sub {
        color: var(--bw-slate);
        font-size: 15px;
        margin-top: 2px;
    }

    .nc-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .nc-header-actions .btn {
        padding: 8px 18px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 13px;
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .nc-header-actions .btn-primary {
        background: var(--bw-primary);
        color: #fff;
    }
    .nc-header-actions .btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.2);
    }

    .nc-header-actions .btn-outline {
        background: transparent;
        color: var(--bw-charcoal);
        border: 1px solid #d0d8e0;
    }
    .nc-header-actions .btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
        transform: translateY(-2px);
    }

    .nc-header-actions .btn-danger {
        background: transparent;
        color: var(--bw-danger);
        border: 1px solid #fde8e8;
    }
    .nc-header-actions .btn-danger:hover {
        background: #fde8e8;
        border-color: var(--bw-danger);
        transform: translateY(-2px);
    }

    /* ============================================
    SUMMARY STATS
    ============================================ */
    .nc-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }

    .nc-stats .stat-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 14px 12px;
        text-align: center;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
        cursor: pointer;
    }

    .nc-stats .stat-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
        box-shadow: var(--bw-shadow-hover);
    }

    .nc-stats .stat-card .number {
        font-size: clamp(20px, 2vw, 28px);
        font-weight: 800;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .nc-stats .stat-card .number.unread {
        color: var(--bw-danger);
    }

    .nc-stats .stat-card .label {
        font-size: clamp(11px, 0.8vw, 13px);
        color: var(--bw-slate);
        font-weight: 600;
    }

    .nc-stats .stat-card .label i {
        margin-right: 4px;
    }

    /* ============================================
    FILTER TABS
    ============================================ */
    .nc-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 24px;
        background: #fff;
        padding: 6px;
        border-radius: var(--bw-radius);
        border: 1px solid #eaedf2;
        box-shadow: var(--bw-shadow);
    }

    .nc-tabs .tab {
        padding: 8px 18px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: var(--bw-transition);
        border: none;
        background: transparent;
        color: var(--bw-slate);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .nc-tabs .tab:hover {
        color: var(--bw-charcoal);
        background: #f0f2f5;
    }

    .nc-tabs .tab.active {
        background: var(--bw-primary);
        color: #fff;
    }

    .nc-tabs .tab .count {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        padding: 0 8px;
        border-radius: 20px;
        font-size: 11px;
        margin-left: 4px;
    }

    .nc-tabs .tab.active .count {
        background: rgba(255,255,255,0.25);
    }

    /* ============================================
    NOTIFICATION LIST
    ============================================ */
    .nc-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .nc-item {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 16px 20px;
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
        display: flex;
        align-items: flex-start;
        gap: 14px;
        cursor: pointer;
        position: relative;
    }

    .nc-item:hover {
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .nc-item.unread {
        background: #f8fbff;
        border-left: 4px solid var(--bw-primary);
    }

    .nc-item .icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .nc-item .icon.quote { background: #e8edf5; color: var(--bw-info); }
    .nc-item .icon.project { background: #e8f5ed; color: var(--bw-success); }
    .nc-item .icon.message { background: #fef5e8; color: var(--bw-warning); }
    .nc-item .icon.payment { background: #e8f0f5; color: var(--bw-primary); }
    .nc-item .icon.system { background: #f5f0e8; color: var(--bw-accent); }
    .nc-item .icon.ai { background: #e8edf5; color: var(--bw-info); }
    .nc-item .icon.business { background: #f0e8f5; color: #7c3aed; }
    .nc-item .icon.procurement { background: #e8f5f0; color: #0d9488; }

    .nc-item .content {
        flex: 1;
        min-width: 0;
    }

    .nc-item .content .title {
        font-weight: 600;
        font-size: 14px;
        color: var(--bw-charcoal);
        margin-bottom: 2px;
    }

    .nc-item .content .description {
        font-size: 14px;
        color: var(--bw-slate);
        line-height: 1.5;
    }

    .nc-item .content .description strong {
        color: var(--bw-charcoal);
    }

    .nc-item .content .meta {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 6px;
        font-size: 12px;
        color: var(--bw-slate);
    }

    .nc-item .content .meta .time {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .nc-item .content .meta .badge {
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .nc-item .content .meta .badge.new {
        background: #fde8e8;
        color: var(--bw-danger);
    }

    .nc-item .content .meta .badge.quote {
        background: #e8edf5;
        color: var(--bw-info);
    }

    .nc-item .actions {
        display: flex;
        gap: 6px;
        flex-shrink: 0;
        margin-left: 8px;
    }

    .nc-item .actions .btn-sm {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .nc-item .actions .btn-sm-primary {
        background: var(--bw-primary);
        color: #fff;
    }
    .nc-item .actions .btn-sm-primary:hover {
        background: var(--bw-primary-dark);
    }

    .nc-item .actions .btn-sm-outline {
        background: transparent;
        color: var(--bw-charcoal);
        border: 1px solid #d0d8e0;
    }
    .nc-item .actions .btn-sm-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
    }

    /* ============================================
    EMPTY STATE
    ============================================ */
    .nc-empty {
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: var(--bw-radius);
        border: 2px dashed #eaedf2;
    }

    .nc-empty .icon {
        font-size: 64px;
        color: var(--bw-accent);
        display: block;
        margin-bottom: 16px;
    }

    .nc-empty h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        color: var(--bw-charcoal);
        margin-bottom: 8px;
    }

    .nc-empty p {
        color: var(--bw-slate);
        font-size: 16px;
    }

    /* ============================================
    SMART DIGEST
    ============================================ */
    .nc-digest {
        background: linear-gradient(145deg, var(--bw-primary) 0%, var(--bw-primary-dark) 100%);
        border-radius: var(--bw-radius);
        padding: 24px 28px;
        color: #fff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .nc-digest::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 40%;
        height: 150%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.06) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .nc-digest .content {
        position: relative;
        z-index: 1;
    }

    .nc-digest .greeting {
        font-size: 20px;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        margin-bottom: 4px;
    }

    .nc-digest .summary {
        display: flex;
        flex-wrap: wrap;
        gap: 16px 28px;
        margin-top: 12px;
    }

    .nc-digest .summary .item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        opacity: 0.9;
    }

    .nc-digest .summary .item .number {
        font-weight: 800;
        font-size: 18px;
        color: var(--bw-accent);
    }

    /* ============================================
    PUSH NOTIFICATIONS SETTINGS
    ============================================ */
    .nc-settings {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 20px 24px;
        border: 1px solid #eaedf2;
        margin-top: 24px;
    }

    .nc-settings .settings-title {
        font-weight: 700;
        font-size: 16px;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nc-settings .settings-title i {
        color: var(--bw-accent);
    }

    .nc-settings .setting-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f0f2f5;
    }

    .nc-settings .setting-row:last-child {
        border-bottom: none;
    }

    .nc-settings .setting-row .info .name {
        font-weight: 600;
        font-size: 14px;
        color: var(--bw-charcoal);
    }

    .nc-settings .setting-row .info .desc {
        font-size: 12px;
        color: var(--bw-slate);
    }

    /* Toggle Switch */
    .toggle {
        position: relative;
        width: 48px;
        height: 26px;
        background: #d0d8e0;
        border-radius: 30px;
        cursor: pointer;
        transition: var(--bw-transition);
        flex-shrink: 0;
    }

    .toggle.active {
        background: var(--bw-primary);
    }

    .toggle .slider {
        position: absolute;
        top: 3px;
        left: 3px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #fff;
        transition: var(--bw-transition);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .toggle.active .slider {
        left: 25px;
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .nc-header {
            flex-direction: column;
            align-items: stretch;
        }

        .nc-header-actions {
            justify-content: flex-start;
        }

        .nc-header-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
        }

        .nc-stats {
            grid-template-columns: repeat(3, 1fr);
        }

        .nc-item {
            flex-direction: column;
            padding: 14px 16px;
        }

        .nc-item .actions {
            margin-left: 0;
            width: 100%;
            justify-content: flex-end;
        }

        .nc-tabs {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding: 4px;
            gap: 4px;
        }

        .nc-tabs .tab {
            font-size: 12px;
            padding: 6px 14px;
            white-space: nowrap;
        }

        .nc-digest .summary {
            flex-direction: column;
            gap: 8px;
        }

        .nc-settings .setting-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }

    @media (max-width: 480px) {
        .notifications-center {
            padding: 0 10px 40px;
        }

        .nc-stats {
            grid-template-columns: 1fr 1fr;
        }

        .nc-item .content .meta {
            flex-wrap: wrap;
        }

        .nc-header h1 {
            font-size: 24px;
        }

        .nc-digest {
            padding: 18px 20px;
        }

        .nc-digest .greeting {
            font-size: 17px;
        }
    }
</style>

<div class="notifications-center">

    <!-- ===== HEADER ===== -->
    <div class="nc-header">
        <div>
            <h1>
                <i class="fas fa-bell"></i> Notifications
            </h1>
            <div class="sub">Stay updated on everything happening across your BuildWise account.</div>
        </div>
        <div class="nc-header-actions">
            <button class="btn btn-primary" onclick="markAllRead()">
                <i class="fas fa-check-double"></i> Mark All As Read
            </button>
            <button class="btn btn-outline" onclick="openSettings()">
                <i class="fas fa-cog"></i> Settings
            </button>
            <button class="btn btn-danger" onclick="clearAll()">
                <i class="fas fa-trash"></i> Clear All
            </button>
        </div>
    </div>

    <!-- ===== SMART DIGEST ===== -->
    <div class="nc-digest">
        <div class="content">
            <div class="greeting">🌅 Good Morning, {{ Auth::user()->name ?? 'User' }}!</div>
            <div class="summary">
                <div class="item"><span class="number">3</span> New Quotes</div>
                <div class="item"><span class="number">2</span> New Leads</div>
                <div class="item"><span class="number">1</span> Upcoming Site Inspection</div>
                <div class="item"><span class="number">₦500,000</span> Procurement Activity</div>
            </div>
        </div>
    </div>

    <!-- ===== SUMMARY STATS ===== -->
    <div class="nc-stats">
        <div class="stat-card" onclick="filterNotifications('all')">
            <div class="number">12</div>
            <div class="label"><i class="fas fa-bell"></i> Total</div>
        </div>
        <div class="stat-card" onclick="filterNotifications('unread')">
            <div class="number unread">5</div>
            <div class="label"><i class="fas fa-circle" style="color:var(--bw-danger);font-size:10px;"></i> Unread</div>
        </div>
        <div class="stat-card" onclick="filterNotifications('quote')">
            <div class="number">4</div>
            <div class="label"><i class="fas fa-file-invoice"></i> Quotes</div>
        </div>
        <div class="stat-card" onclick="filterNotifications('message')">
            <div class="number">3</div>
            <div class="label"><i class="fas fa-envelope"></i> Messages</div>
        </div>
        <div class="stat-card" onclick="filterNotifications('project')">
            <div class="number">2</div>
            <div class="label"><i class="fas fa-folder-open"></i> Projects</div>
        </div>
        <div class="stat-card" onclick="filterNotifications('payment')">
            <div class="number">1</div>
            <div class="label"><i class="fas fa-credit-card"></i> Payments</div>
        </div>
        <div class="stat-card" onclick="filterNotifications('system')">
            <div class="number">1</div>
            <div class="label"><i class="fas fa-server"></i> System</div>
        </div>
    </div>

    <!-- ===== FILTER TABS ===== -->
    <div class="nc-tabs" id="notificationTabs">
        <button class="tab active" data-filter="all" onclick="filterNotifications('all')">
            All <span class="count">12</span>
        </button>
        <button class="tab" data-filter="unread" onclick="filterNotifications('unread')">
            Unread <span class="count">5</span>
        </button>
        <button class="tab" data-filter="quote" onclick="filterNotifications('quote')">
            Quotes <span class="count">4</span>
        </button>
        <button class="tab" data-filter="project" onclick="filterNotifications('project')">
            Projects <span class="count">2</span>
        </button>
        <button class="tab" data-filter="message" onclick="filterNotifications('message')">
            Messages <span class="count">3</span>
        </button>
        <button class="tab" data-filter="payment" onclick="filterNotifications('payment')">
            Payments <span class="count">1</span>
        </button>
        <button class="tab" data-filter="system" onclick="filterNotifications('system')">
            System <span class="count">1</span>
        </button>
    </div>

    <!-- ===== NOTIFICATION LIST ===== -->
    <div class="nc-list" id="notificationList">

        <!-- Quote Notification 1 - Unread -->
        <div class="nc-item unread" data-type="quote">
            <div class="icon quote"><i class="fas fa-file-invoice"></i></div>
            <div class="content">
                <div class="title">New Quote Received</div>
                <div class="description">
                    <strong>Prime Axis International Ltd.</strong> sent you a quotation for <strong>4 Israeli Madrid Security Doors</strong>.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 5 minutes ago</span>
                    <span class="badge new">New</span>
                    <span class="badge quote">Quote</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewQuote()">View Quote</button>
                <button class="btn-sm btn-sm-outline" onclick="markRead(this)">Mark Read</button>
            </div>
        </div>

        <!-- Quote Notification 2 -->
        <div class="nc-item" data-type="quote">
            <div class="icon quote"><i class="fas fa-file-invoice"></i></div>
            <div class="content">
                <div class="title">Revised Quote Submitted</div>
                <div class="description">
                    <strong>ABC Roofing</strong> submitted a revised quote for roofing materials.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 1 hour ago</span>
                    <span class="badge quote">Quote</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewQuote()">View Quote</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- Quote Notification 3 - Expiring -->
        <div class="nc-item unread" data-type="quote">
            <div class="icon quote"><i class="fas fa-clock"></i></div>
            <div class="content">
                <div class="title">Quote Expiring Soon</div>
                <div class="description">
                    Your quote request for <strong>cement</strong> expires in <strong>24 hours</strong>.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> Yesterday</span>
                    <span class="badge new">Expiring</span>
                    <span class="badge quote">Quote</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewQuote()">View</button>
                <button class="btn-sm btn-sm-outline" onclick="markRead(this)">Mark Read</button>
            </div>
        </div>

        <!-- Project Notification 1 -->
        <div class="nc-item unread" data-type="project">
            <div class="icon project"><i class="fas fa-folder-open"></i></div>
            <div class="content">
                <div class="title">Project Progress Update</div>
                <div class="description">
                    Your project <strong>"4-Bedroom Duplex"</strong> is now <strong>65% complete</strong>.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 2 hours ago</span>
                    <span class="badge new">New</span>
                    <span class="badge quote">Project</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewProject()">View Project</button>
                <button class="btn-sm btn-sm-outline" onclick="markRead(this)">Mark Read</button>
            </div>
        </div>

        <!-- Project Notification 2 -->
        <div class="nc-item" data-type="project">
            <div class="icon project"><i class="fas fa-truck"></i></div>
            <div class="content">
                <div class="title">Materials Delivered</div>
                <div class="description">
                    <strong>Roofing materials</strong> have been marked as delivered for your project.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 4 hours ago</span>
                    <span class="badge quote">Project</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewProject()">View</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- Project Notification 3 -->
        <div class="nc-item" data-type="project">
            <div class="icon project"><i class="fas fa-camera"></i></div>
            <div class="content">
                <div class="title">New Site Photos</div>
                <div class="description">
                    <strong>New site photos</strong> have been uploaded to your project gallery.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> Yesterday</span>
                    <span class="badge quote">Project</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewProject()">View Photos</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- Professional Notification -->
        <div class="nc-item unread" data-type="message">
            <div class="icon message"><i class="fas fa-user-plus"></i></div>
            <div class="content">
                <div class="title">New Consultation Request</div>
                <div class="description">
                    You received a new consultation request from <strong>John Doe</strong>.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 3 hours ago</span>
                    <span class="badge new">New</span>
                    <span class="badge quote">Message</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewMessage()">Reply</button>
                <button class="btn-sm btn-sm-outline" onclick="markRead(this)">Mark Read</button>
            </div>
        </div>

        <!-- Business Notification -->
        <div class="nc-item" data-type="message">
            <div class="icon business"><i class="fas fa-store"></i></div>
            <div class="content">
                <div class="title">New Lead Received</div>
                <div class="description">
                    You received a new lead from <strong>Sarah Okafor</strong>.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 5 hours ago</span>
                    <span class="badge quote">Message</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewMessage()">View Lead</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- Business Notification 2 -->
        <div class="nc-item" data-type="message">
            <div class="icon business"><i class="fas fa-award"></i></div>
            <div class="content">
                <div class="title">Business Featured</div>
                <div class="description">
                    Your business profile has been <strong>featured</strong> on the BuildWise homepage this week.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> Yesterday</span>
                    <span class="badge quote">Business</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewBusiness()">View Feature</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- Payment Notification -->
        <div class="nc-item unread" data-type="payment">
            <div class="icon payment"><i class="fas fa-credit-card"></i></div>
            <div class="content">
                <div class="title">Payment Received</div>
                <div class="description">
                    <strong>Payment received</strong> successfully for invoice <strong>#BW-2045</strong>.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 1 day ago</span>
                    <span class="badge new">New</span>
                    <span class="badge quote">Payment</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewPayment()">View Invoice</button>
                <button class="btn-sm btn-sm-outline" onclick="markRead(this)">Mark Read</button>
            </div>
        </div>

        <!-- Procurement Alert -->
        <div class="nc-item" data-type="system">
            <div class="icon procurement"><i class="fas fa-chart-line"></i></div>
            <div class="content">
                <div class="title">Market Insight</div>
                <div class="description">
                    <strong>Cement prices</strong> increased by <strong>3%</strong> in Abuja. Smart Locks are trending in Lagos.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 2 days ago</span>
                    <span class="badge quote">System</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewInsight()">View Insights</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- System Notification -->
        <div class="nc-item" data-type="system">
            <div class="icon system"><i class="fas fa-server"></i></div>
            <div class="content">
                <div class="title">System Maintenance</div>
                <div class="description">
                    BuildWise will undergo <strong>scheduled maintenance</strong> this Sunday from 2:00 AM to 4:00 AM.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 3 days ago</span>
                    <span class="badge quote">System</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewSystem()">Learn More</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

        <!-- AI Insight -->
        <div class="nc-item" data-type="system">
            <div class="icon ai"><i class="fas fa-robot"></i></div>
            <div class="content">
                <div class="title">AI Cost Savings Alert</div>
                <div class="description">
                    You can save approximately <strong>₦120,000</strong> by choosing <strong>Supplier B</strong> for your security doors.
                </div>
                <div class="meta">
                    <span class="time"><i class="far fa-clock"></i> 3 days ago</span>
                    <span class="badge quote">AI Insight</span>
                </div>
            </div>
            <div class="actions">
                <button class="btn-sm btn-sm-primary" onclick="viewAIInsight()">View Recommendation</button>
                <button class="btn-sm btn-sm-outline" onclick="archiveNotification(this)">Archive</button>
            </div>
        </div>

    </div>

    <!-- ===== EMPTY STATE (Hidden by default) ===== -->
    <div class="nc-empty" id="emptyState" style="display:none;">
        <span class="icon"><i class="fas fa-check-circle"></i></span>
        <h3>You're all caught up! 🎉</h3>
        <p>We'll notify you when something important happens.</p>
    </div>

    <!-- ===== PUSH NOTIFICATIONS SETTINGS ===== -->
    <div class="nc-settings">
        <div class="settings-title">
            <i class="fas fa-sliders-h"></i> Notification Preferences
        </div>

        <div class="setting-row">
            <div class="info">
                <div class="name">Push Notifications</div>
                <div class="desc">Receive push notifications on your device</div>
            </div>
            <div class="toggle active" onclick="toggleSwitch(this)">
                <div class="slider"></div>
            </div>
        </div>

        <div class="setting-row">
            <div class="info">
                <div class="name">WhatsApp Notifications</div>
                <div class="desc">Get notifications via WhatsApp (Recommended for Nigeria)</div>
            </div>
            <div class="toggle active" onclick="toggleSwitch(this)">
                <div class="slider"></div>
            </div>
        </div>

        <div class="setting-row">
            <div class="info">
                <div class="name">Email Notifications</div>
                <div class="desc">Receive email digests and alerts</div>
            </div>
            <div class="toggle active" onclick="toggleSwitch(this)">
                <div class="slider"></div>
            </div>
        </div>

        <div class="setting-row">
            <div class="info">
                <div class="name">SMS Notifications</div>
                <div class="desc">Critical alerts via SMS</div>
            </div>
            <div class="toggle" onclick="toggleSwitch(this)">
                <div class="slider"></div>
            </div>
        </div>

        <div class="setting-row">
            <div class="info">
                <div class="name">Marketing & Updates</div>
                <div class="desc">Product updates, tips, and special offers</div>
            </div>
            <div class="toggle" onclick="toggleSwitch(this)">
                <div class="slider"></div>
            </div>
        </div>
    </div>

</div>

<script>
    // ==========================================
    // NOTIFICATIONS CENTER INTERACTIONS
    // ==========================================

    let currentFilter = 'all';

    // Filter notifications
    function filterNotifications(filter) {
        currentFilter = filter;

        // Update tabs
        document.querySelectorAll('.nc-tabs .tab').forEach(tab => {
            tab.classList.toggle('active', tab.dataset.filter === filter);
        });

        // Filter items
        const items = document.querySelectorAll('.nc-item');
        let visibleCount = 0;

        items.forEach(item => {
            const type = item.dataset.type;
            let show = false;

            if (filter === 'all') {
                show = true;
            } else if (filter === 'unread') {
                show = item.classList.contains('unread');
            } else {
                show = type === filter;
            }

            item.style.display = show ? 'flex' : 'none';
            if (show) visibleCount++;
        });

        // Show/hide empty state
        const emptyState = document.getElementById('emptyState');
        if (visibleCount === 0) {
            emptyState.style.display = 'block';
        } else {
            emptyState.style.display = 'none';
        }
    }

    // Mark as read
    function markRead(btn) {
        const item = btn.closest('.nc-item');
        item.classList.remove('unread');
        item.querySelector('.badge.new')?.remove();

        // Update unread count
        updateCounts();
        showToast('✅ Notification marked as read');
    }

    // Mark all as read
    function markAllRead() {
        document.querySelectorAll('.nc-item.unread').forEach(item => {
            item.classList.remove('unread');
            item.querySelector('.badge.new')?.remove();
        });
        updateCounts();
        showToast('✅ All notifications marked as read');
    }

    // Archive notification
    function archiveNotification(btn) {
        const item = btn.closest('.nc-item');
        item.style.display = 'none';
        updateCounts();
        showToast('📦 Notification archived');
    }

    // Clear all
    function clearAll() {
        if (confirm('Are you sure you want to clear all notifications? This cannot be undone.')) {
            document.querySelectorAll('.nc-item').forEach(item => {
                item.style.display = 'none';
            });
            updateCounts();
            document.getElementById('emptyState').style.display = 'block';
            showToast('🗑️ All notifications cleared');
        }
    }

    // Update counts
    function updateCounts() {
        const total = document.querySelectorAll('.nc-item:not([style*="display: none"])').length;
        const unread = document.querySelectorAll('.nc-item.unread:not([style*="display: none"])').length;

        document.querySelectorAll('.nc-tabs .tab').forEach(tab => {
            const filter = tab.dataset.filter;
            const count = filter === 'all' ? total : (filter === 'unread' ? unread : 0);
            const countEl = tab.querySelector('.count');
            if (countEl) {
                const match = document.querySelectorAll(`.nc-item[data-type="${filter}"]:not([style*="display: none"])`).length;
                countEl.textContent = filter === 'all' ? total : (filter === 'unread' ? unread : match);
            }
        });

        // Update stats
        document.querySelectorAll('.nc-stats .stat-card').forEach((stat, index) => {
            const label = stat.querySelector('.label');
            if (label) {
                const icon = label.querySelector('i');
                const text = label.textContent.trim();
                // Update counts based on filter
                if (text.includes('Total')) {
                    stat.querySelector('.number').textContent = total;
                } else if (text.includes('Unread')) {
                    stat.querySelector('.number').textContent = unread;
                }
            }
        });
    }

    // Toggle switch
    function toggleSwitch(el) {
        el.classList.toggle('active');
        const name = el.closest('.setting-row').querySelector('.name').textContent;
        const status = el.classList.contains('active') ? 'enabled' : 'disabled';
        showToast(`📱 ${name} ${status}`);
    }

    // Open settings
    function openSettings() {
        document.querySelector('.nc-settings').scrollIntoView({ behavior: 'smooth' });
        showToast('⚙️ Notification settings opened');
    }

    // Action buttons
    function viewQuote() {
        showToast('📄 Opening quote...');
    }

    function viewProject() {
        showToast('📂 Opening project...');
    }

    function viewMessage() {
        showToast('💬 Opening message...');
    }

    function viewPayment() {
        showToast('💰 Opening payment details...');
    }

    function viewBusiness() {
        showToast('🏢 Opening business profile...');
    }

    function viewInsight() {
        showToast('📊 Opening market insights...');
    }

    function viewSystem() {
        showToast('🖥️ Opening system details...');
    }

    function viewAIInsight() {
        showToast('🤖 AI recommendation opening...');
    }

    // ==========================================
    // TOAST NOTIFICATION
    // ==========================================

    function showToast(msg) {
        document.querySelectorAll('.nc-toast').forEach(el => el.remove());

        const toast = document.createElement('div');
        toast.className = 'nc-toast';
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

    // Add animation if not present
    if (!document.querySelector('#nc-animations')) {
        const style = document.createElement('style');
        style.id = 'nc-animations';
        style.textContent = `
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateX(-50%) translateY(20px); }
                to { opacity: 1; transform: translateX(-50%) translateY(0); }
            }
        `;
        document.head.appendChild(style);
    }

    // Filter items with unread badge on load
    document.addEventListener('DOMContentLoaded', function() {
        // Add "unread" class to items with "new" badge
        document.querySelectorAll('.nc-item .badge.new').forEach(badge => {
            badge.closest('.nc-item').classList.add('unread');
        });

        console.log('🔔 BuildWise Notifications Center loaded successfully!');
        console.log(`📬 ${document.querySelectorAll('.nc-item').length} notifications loaded`);
        console.log(`📩 ${document.querySelectorAll('.nc-item.unread').length} unread`);
    });
</script>

@endsection