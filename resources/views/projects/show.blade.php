{{-- resources/views/projects/show.blade.php --}}

@extends('layouts.app1')

@section('title', $project->name . ' - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    PROJECT DETAILS PAGE STYLES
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

    .project-details {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .pd-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--bw-slate);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        margin: 20px 0 16px;
        transition: var(--bw-transition);
        padding: 8px 0;
    }
    .pd-back:hover { color: var(--bw-primary); }

    /* ===== PROJECT HEADER ===== */
    .pd-header {
        background: linear-gradient(145deg, var(--bw-primary) 0%, var(--bw-primary-dark) 100%);
        border-radius: var(--bw-radius);
        padding: clamp(24px, 3vw, 40px) clamp(20px, 3vw, 40px);
        margin: 0 0 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .pd-header::before {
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

    .pd-header-content {
        position: relative;
        z-index: 1;
    }

    .pd-header-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pd-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .pd-header .sub {
        font-size: clamp(14px, 1vw, 16px);
        opacity: 0.75;
        margin-top: 2px;
    }

    .pd-status-badge {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        background: rgba(255,255,255,0.12);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.08);
    }

    .pd-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pd-header-actions .btn {
        padding: 8px 18px;
        border-radius: 40px;
        font-weight: 600;
        font-size: clamp(11px, 0.9vw, 13px);
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .pd-header-actions .btn-white {
        background: #fff;
        color: var(--bw-primary-dark);
    }
    .pd-header-actions .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,255,255,0.2); }

    .pd-header-actions .btn-outline-white {
        background: transparent;
        color: #fff;
        border: 1px solid rgba(255,255,255,0.15);
    }
    .pd-header-actions .btn-outline-white:hover { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.3); transform: translateY(-2px); }

    /* Quick Stats */
    .pd-quick-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .pd-quick-stats .stat {
        background: rgba(255,255,255,0.06);
        border-radius: var(--bw-radius-sm);
        padding: 12px 16px;
        text-align: center;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.04);
    }

    .pd-quick-stats .stat .number {
        font-size: clamp(18px, 2vw, 24px);
        font-weight: 800;
        font-family: 'Outfit', sans-serif;
        color: var(--bw-accent);
    }

    .pd-quick-stats .stat .label {
        font-size: clamp(11px, 0.8vw, 13px);
        opacity: 0.7;
    }

    /* ============================================
    CARDS AND GRID
    ============================================ */
    .pd-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin: 20px 0;
    }

    .pd-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 20px 22px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
    }

    .pd-card:hover {
        border-color: var(--bw-accent);
    }

    .pd-card .card-title {
        font-size: clamp(15px, 1.2vw, 17px);
        font-weight: 700;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .pd-card .card-title i {
        color: var(--bw-accent);
    }

    /* ============================================
    PROGRESS BAR
    ============================================ */
    .pd-progress {
        margin: 8px 0 4px;
    }

    .pd-progress .bar {
        height: 10px;
        background: #eaedf2;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
    }

    .pd-progress .bar .fill {
        height: 100%;
        background: linear-gradient(90deg, var(--bw-primary), var(--bw-accent));
        border-radius: 20px;
        transition: width 0.8s ease;
    }

    .pd-progress .label {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: var(--bw-slate);
        margin-top: 4px;
    }

    /* ============================================
    TIMELINE STAGES
    ============================================ */
    .pd-stages {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
        margin: 6px 0;
    }

    .pd-stages .stage {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--bw-slate);
        padding: 4px 0;
    }

    .pd-stages .stage .check {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
    }

    .pd-stages .stage .check.done {
        background: var(--bw-success);
        color: #fff;
    }

    .pd-stages .stage .check.in-progress {
        background: var(--bw-warning);
        color: #fff;
        animation: pulse 1.5s infinite;
    }

    .pd-stages .stage .check.pending {
        background: #eaedf2;
        color: var(--bw-slate);
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* ============================================
    TABLE STYLES
    ============================================ */
    .pd-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .pd-table th {
        text-align: left;
        padding: 8px 0 6px;
        font-weight: 700;
        color: var(--bw-slate);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #eaedf2;
    }

    .pd-table td {
        padding: 8px 0;
        border-bottom: 1px solid #f0f2f5;
        color: var(--bw-charcoal);
    }

    .pd-table tr:last-child td { border-bottom: none; }

    /* ============================================
    STATUS BADGE
    ============================================ */
    .status-badge {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-badge.planning { background: #e8edf5; color: var(--bw-info); }
    .status-badge.ongoing { background: #fef5e8; color: var(--bw-warning); }
    .status-badge.completed { background: #e8f5ed; color: var(--bw-success); }
    .status-badge.on_hold { background: #fde8e8; color: var(--bw-danger); }
    .status-badge.cancelled { background: #f0f2f5; color: var(--bw-slate); }

    /* ============================================
    TEAM CARDS
    ============================================ */
    .pd-team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 10px;
    }

    .pd-team-card {
        background: #fafbfc;
        border-radius: var(--bw-radius-sm);
        padding: 12px 14px;
        border: 1px solid #eaedf2;
        text-align: center;
        transition: var(--bw-transition);
    }

    .pd-team-card:hover { border-color: var(--bw-accent); }

    .pd-team-card .avatar {
        font-size: 28px;
        display: block;
        margin-bottom: 4px;
    }

    .pd-team-card .name { font-weight: 700; font-size: 14px; color: var(--bw-charcoal); }
    .pd-team-card .role { font-size: 12px; color: var(--bw-slate); }

    /* ============================================
    BUDGET ITEMS
    ============================================ */
    .pd-budget-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        border-bottom: 1px solid #f0f2f5;
        font-size: 13px;
    }

    .pd-budget-item:last-child { border-bottom: none; }
    .pd-budget-item .category { font-weight: 600; color: var(--bw-charcoal); }
    .pd-budget-item .budget { color: var(--bw-slate); }
    .pd-budget-item .actual { font-weight: 600; }
    .pd-budget-item .actual.over { color: var(--bw-danger); }
    .pd-budget-item .actual.under { color: var(--bw-success); }

    /* ============================================
    INSIGHT BADGE
    ============================================ */
    .pd-insight {
        background: #e8f5ed;
        border-radius: var(--bw-radius-sm);
        padding: 10px 16px;
        font-size: 14px;
        color: var(--bw-primary);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
    }

    .pd-insight.warning { background: #fef5e8; color: var(--bw-warning); }

    /* ============================================
    NOTIFICATIONS
    ============================================ */
    .pd-notification {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f0f2f5;
        font-size: 13px;
    }

    .pd-notification:last-child { border-bottom: none; }
    .pd-notification .notif-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .pd-notification .notif-icon.new { background: #e8f5ed; color: var(--bw-success); }
    .pd-notification .notif-icon.warning { background: #fef5e8; color: var(--bw-warning); }
    .pd-notification .notif-icon.info { background: #e8edf5; color: var(--bw-info); }
    .pd-notification .notif-text .time { font-size: 11px; color: var(--bw-slate); }

    /* ============================================
    HEALTH SCORE
    ============================================ */
    .pd-health {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
        padding: 12px 0;
    }

    .pd-health .score {
        font-size: 48px;
        font-weight: 800;
        font-family: 'Outfit', sans-serif;
        color: var(--bw-primary);
        line-height: 1;
    }

    .pd-health .score .total { font-size: 20px; color: var(--bw-slate); font-weight: 600; }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .pd-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .pd-header-top { flex-direction: column; align-items: stretch; }
        .pd-header-actions { justify-content: flex-start; flex-wrap: wrap; }
        .pd-header-actions .btn { flex: 1 1 auto; justify-content: center; }
        .pd-quick-stats { grid-template-columns: 1fr 1fr; }
        .pd-team-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); }
        .pd-health { flex-direction: column; align-items: center; text-align: center; }
    }

    @media (max-width: 480px) {
        .project-details { padding: 0 10px 40px; }
        .pd-card { padding: 14px 16px; }
        .pd-quick-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
        .pd-quick-stats .stat { padding: 8px 12px; }
        .pd-quick-stats .stat .number { font-size: 16px; }
        .pd-stages .stage { font-size: 12px; }
        .pd-table { font-size: 12px; }
        .pd-health .score { font-size: 36px; }
    }
</style>

<div class="project-details">

    <!-- Back Button -->
    <a href="{{ route('projects') }}" class="pd-back">
        <i class="fas fa-arrow-left"></i> Back to Projects
    </a>

    <!-- ===== PROJECT HEADER ===== -->
    <div class="pd-header">
        <div class="pd-header-content">
            <div class="pd-header-top">
                <div>
                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:4px;">
                        <h1>{{ $project->name }}</h1>
                        <span class="pd-status-badge">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                        @if($project->code)
                            <span style="font-size:12px;opacity:0.5;background:rgba(255,255,255,0.05);padding:2px 12px;border-radius:20px;">{{ $project->code }}</span>
                        @endif
                    </div>
                    <div class="sub">
                        <i class="fas fa-map-pin"></i> {{ $project->location ?? 'Location not set' }}
                        @if($project->start_date)
                            • Started {{ $project->start_date->format('M d, Y') }}
                        @endif
                        @if($project->deadline)
                            • Target: {{ $project->deadline->format('M d, Y') }}
                        @endif
                    </div>
                </div>
                <div class="pd-header-actions">
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-white"><i class="fas fa-edit"></i> Edit</a>
                    <button class="btn btn-outline-white" onclick="shareProject()"><i class="fas fa-share-alt"></i> Share</button>
                    <button class="btn btn-outline-white" onclick="exportProject()"><i class="fas fa-file-export"></i> Export</button>
                    <button class="btn btn-outline-white" onclick="inviteTeam()"><i class="fas fa-user-plus"></i> Invite</button>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="pd-quick-stats">
                <div class="stat">
                    <div class="number">{{ $project->progress ?? 0 }}%</div>
                    <div class="label">Completion</div>
                </div>
                <div class="stat">
                    <div class="number">₦{{ number_format($project->budget ?? 0) }}</div>
                    <div class="label">Budget</div>
                </div>
                <div class="stat">
                    <div class="number">₦{{ number_format($project->spent ?? 0) }}</div>
                    <div class="label">Spent</div>
                </div>
                <div class="stat">
                    <div class="number">₦{{ number_format(max(0, ($project->budget ?? 0) - ($project->spent ?? 0))) }}</div>
                    <div class="label">Remaining</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== GRID: OVERVIEW + TIMELINE ===== -->
    <div class="pd-grid">

        <!-- Overview -->
        <div class="pd-card">
            <div class="card-title"><i class="fas fa-info-circle"></i> Project Overview</div>
            <table class="pd-table">
                @php
                    $metadata = $project->metadata ?? [];
                    $type = $metadata['type'] ?? 'Not specified';
                    $bedrooms = $metadata['bedrooms'] ?? 'N/A';
                    $floors = $metadata['floors'] ?? 'N/A';
                    $size = $metadata['size'] ?? 'N/A';
                    $estimatedCompletion = $metadata['estimated_completion'] ?? 'Not set';
                    $currentStage = $metadata['current_stage'] ?? ucfirst(str_replace('_', ' ', $project->status));
                @endphp
                <tr><td><strong>Project Type</strong></td><td>{{ $type }}</td></tr>
                @if($bedrooms != 'N/A')
                    <tr><td><strong>Bedrooms</strong></td><td>{{ $bedrooms }}</td></tr>
                @endif
                @if($floors != 'N/A')
                    <tr><td><strong>Floors</strong></td><td>{{ $floors }}</td></tr>
                @endif
                @if($size != 'N/A')
                    <tr><td><strong>Size</strong></td><td>{{ $size }}</td></tr>
                @endif
                <tr><td><strong>Status</strong></td><td><span class="status-badge {{ $project->status }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span></td></tr>
                @if($estimatedCompletion != 'Not set')
                    <tr><td><strong>Estimated Completion</strong></td><td>{{ $estimatedCompletion }}</td></tr>
                @endif
                @if($project->description)
                    <tr><td><strong>Description</strong></td><td>{{ Str::limit($project->description, 150) }}</td></tr>
                @endif
            </table>
        </div>

        <!-- Timeline -->
        <div class="pd-card">
            <div class="card-title"><i class="fas fa-clock"></i> Construction Stages</div>
            @php
                $stages = ['Planning', 'Foundation', 'Structure', 'Roofing', 'Electrical', 'Plumbing', 'Finishing', 'Completed'];
                $statusMap = ['planning' => 0, 'ongoing' => 3, 'on_hold' => 2, 'completed' => 7, 'cancelled' => 0];
                $currentStage = $statusMap[$project->status] ?? 0;
            @endphp

            <div class="pd-stages">
                @foreach($stages as $index => $stage)
                    @php
                        $stageStatus = $index < $currentStage ? 'done' : ($index == $currentStage ? 'in-progress' : 'pending');
                        $icon = $stageStatus == 'done' ? 'fa-check' : ($stageStatus == 'in-progress' ? 'fa-spinner fa-spin' : 'fa-clock');
                    @endphp
                    <div class="stage">
                        <span class="check {{ $stageStatus }}"><i class="fas {{ $icon }}"></i></span>
                        {{ $stage }}
                    </div>
                @endforeach
            </div>

            <div class="pd-progress" style="margin-top:12px;">
                <div class="bar">
                    <div class="fill" style="width:{{ $project->progress ?? 0 }}%;"></div>
                </div>
                <div class="label">
                    <span>{{ $project->progress ?? 0 }}% Complete</span>
                    @if($project->deadline)
                        <span>Target: {{ $project->deadline->format('M d, Y') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ===== BUDGET ===== -->
    <div class="pd-card" style="margin-bottom:20px;">
        <div class="card-title"><i class="fas fa-wallet"></i> Project Budget</div>
        @php
            $budgetCategories = $metadata['budget_categories'] ?? [
                ['name' => 'Foundation', 'budget' => 10000000, 'actual' => 9500000],
                ['name' => 'Structure', 'budget' => 20000000, 'actual' => 21000000],
                ['name' => 'Roofing', 'budget' => 15000000, 'actual' => 12000000],
                ['name' => 'Finishing', 'budget' => 25000000, 'actual' => 0],
                ['name' => 'Electrical', 'budget' => 8000000, 'actual' => 4000000],
                ['name' => 'Plumbing', 'budget' => 7000000, 'actual' => 3000000],
            ];
        @endphp

        <div style="margin-bottom:10px;">
            @foreach($budgetCategories as $category)
                @php
                    $diff = ($category['actual'] ?? 0) - ($category['budget'] ?? 0);
                    $status = $diff > 0 ? 'over' : ($diff < 0 ? 'under' : '');
                @endphp
                <div class="pd-budget-item">
                    <span class="category">{{ $category['name'] }}</span>
                    <span class="budget">₦{{ number_format($category['budget'] ?? 0) }}</span>
                    <span class="actual {{ $status }}">₦{{ number_format($category['actual'] ?? 0) }}</span>
                </div>
            @endforeach
            <div class="pd-budget-item" style="font-weight:700;border-top:2px solid #eaedf2;padding-top:10px;margin-top:4px;">
                <span>Total</span>
                <span>₦{{ number_format($project->budget ?? 0) }}</span>
                <span>₦{{ number_format($project->spent ?? 0) }}</span>
            </div>
        </div>

        @php
            $budgetUsed = $project->budget > 0 ? round(($project->spent / $project->budget) * 100, 2) : 0;
            $isOver = $project->spent > $project->budget;
        @endphp
        <div class="pd-insight {{ $isOver ? 'warning' : '' }}">
            <i class="fas {{ $isOver ? 'fa-exclamation-triangle' : 'fa-lightbulb' }}"></i>
            @if($isOver)
                You're currently {{ number_format($budgetUsed - 100, 2) }}% over budget. Consider reviewing expenses.
            @else
                You're currently {{ number_format(100 - $budgetUsed, 2) }}% below budget. Great progress!
            @endif
        </div>
    </div>

    <!-- ===== TEAM MEMBERS ===== -->
    <div class="pd-card" style="margin-bottom:20px;">
        <div class="card-title"><i class="fas fa-users"></i> Team Members</div>
        @php
            $teamMembers = $metadata['team'] ?? [
                ['name' => 'Sarah Okafor', 'role' => 'Architect', 'avatar' => '👩‍🎨'],
                ['name' => 'Dominion Nwachukwu', 'role' => 'Engineer', 'avatar' => '👨‍🔧'],
                ['name' => 'David Adeyemi', 'role' => 'Contractor', 'avatar' => '👷'],
                ['name' => 'Jane Kalu', 'role' => 'Quantity Surveyor', 'avatar' => '👩‍💼'],
            ];
        @endphp

        <div class="pd-team-grid">
            @foreach($teamMembers as $member)
                <div class="pd-team-card">
                    <span class="avatar">{{ $member['avatar'] ?? '👤' }}</span>
                    <div class="name">{{ $member['name'] }}</div>
                    <div class="role">{{ $member['role'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ===== SUPPLIERS ===== -->
    <div class="pd-card" style="margin-bottom:20px;">
        <div class="card-title"><i class="fas fa-truck"></i> Active Suppliers</div>
        @php
            $suppliers = $metadata['suppliers'] ?? [
                ['name' => 'Prime Axis International Ltd.', 'category' => 'Security Doors', 'status' => 'active'],
                ['name' => 'ABC Roofing Solutions', 'category' => 'Roofing Materials', 'status' => 'active'],
                ['name' => 'XYZ Tiles & Marble', 'category' => 'Tiles & Marble', 'status' => 'pending'],
            ];
        @endphp

        <div class="pd-team-grid">
            @foreach($suppliers as $supplier)
                <div class="pd-team-card" style="text-align:left;display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div class="name">{{ $supplier['name'] }}</div>
                        <div class="role">{{ $supplier['category'] }}</div>
                    </div>
                    <span class="status-badge {{ $supplier['status'] == 'active' ? 'completed' : 'planning' }}">
                        {{ ucfirst($supplier['status']) }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ===== NOTIFICATIONS ===== -->
    <div class="pd-card">
        <div class="card-title"><i class="fas fa-bell"></i> Recent Updates</div>
        @php
            $notifications = $metadata['notifications'] ?? [
                ['text' => 'Roofing supplier submitted a new quote', 'time' => '2 hours ago', 'icon' => 'new', 'iconClass' => 'fa-file-invoice'],
                ['text' => 'New project photo uploaded', 'time' => '4 hours ago', 'icon' => 'info', 'iconClass' => 'fa-camera'],
                ['text' => 'Budget updated - ₦2.5M spent on roofing', 'time' => 'Yesterday', 'icon' => 'warning', 'iconClass' => 'fa-wallet'],
                ['text' => 'Team member joined project', 'time' => 'Yesterday', 'icon' => 'new', 'iconClass' => 'fa-user-plus'],
            ];
        @endphp

        @foreach($notifications as $notif)
            <div class="pd-notification">
                <div class="notif-icon {{ $notif['icon'] }}"><i class="fas {{ $notif['iconClass'] }}"></i></div>
                <div class="notif-text">
                    <div>{{ $notif['text'] }}</div>
                    <div class="time">{{ $notif['time'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<script>
    // ==========================================
    // PROJECT DETAILS INTERACTIONS
    // ==========================================

    function shareProject() {
        const url = window.location.href;
        if (navigator.share) {
            navigator.share({ title: '{{ $project->name }}', url: url });
        } else {
            navigator.clipboard.writeText(url).then(() => {
                showToast('🔗 Share link copied to clipboard!');
            });
        }
    }

    function exportProject() {
        showToast('📄 Generating project report...');
    }

    function inviteTeam() {
        showToast('👤 Invite team member form opening...');
    }

    // ==========================================
    // TOAST NOTIFICATION
    // ==========================================

    function showToast(msg) {
        document.querySelectorAll('.pd-toast').forEach(el => el.remove());

        const toast = document.createElement('div');
        toast.className = 'pd-toast';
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
    if (!document.querySelector('#pd-animations')) {
        const style = document.createElement('style');
        style.id = 'pd-animations';
        style.textContent = `
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateX(-50%) translateY(20px); }
                to { opacity: 1; transform: translateX(-50%) translateY(0); }
            }
        `;
        document.head.appendChild(style);
    }

    console.log('🏗️ BuildWise Project Details loaded successfully!');
</script>

@endsection