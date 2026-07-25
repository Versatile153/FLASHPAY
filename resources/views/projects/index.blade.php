@extends('layouts.app1')

@section('title', 'My Projects - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    PROJECTS INDEX PAGE STYLES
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

    .projects-index {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* Header */
    .pi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin: 20px 0 24px;
    }

    .pi-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--bw-charcoal);
    }

    .pi-header .btn-new {
        background: var(--bw-primary);
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .pi-header .btn-new:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.2);
    }

    /* Stats */
    .pi-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }

    .pi-stats .stat-card {
        background: #fff;
        border-radius: var(--bw-radius-sm);
        padding: 14px 16px;
        text-align: center;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
    }

    .pi-stats .stat-card:hover {
        border-color: var(--bw-accent);
        transform: translateY(-2px);
    }

    .pi-stats .stat-card .number {
        font-size: clamp(20px, 2.5vw, 28px);
        font-weight: 800;
        color: var(--bw-primary);
        font-family: 'Outfit', sans-serif;
    }

    .pi-stats .stat-card .label {
        font-size: clamp(11px, 1vw, 13px);
        color: var(--bw-slate);
        font-weight: 600;
    }

    /* Search & Filter */
    .pi-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
        align-items: center;
    }

    .pi-toolbar .search-box {
        flex: 1;
        min-width: 200px;
        display: flex;
        background: #fff;
        border-radius: 40px;
        border: 1px solid #eaedf2;
        overflow: hidden;
        transition: var(--bw-transition);
    }

    .pi-toolbar .search-box:focus-within {
        border-color: var(--bw-primary);
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .pi-toolbar .search-box input {
        flex: 1;
        border: none;
        padding: 10px 18px;
        font-size: 14px;
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: transparent;
    }

    .pi-toolbar .search-box button {
        background: transparent;
        border: none;
        padding: 10px 18px;
        color: var(--bw-slate);
        cursor: pointer;
        font-size: 16px;
    }

    .pi-toolbar .filter-select {
        padding: 10px 18px;
        border: 1px solid #eaedf2;
        border-radius: 40px;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #fff;
        color: var(--bw-charcoal);
        outline: none;
        cursor: pointer;
        transition: var(--bw-transition);
    }

    .pi-toolbar .filter-select:focus {
        border-color: var(--bw-primary);
    }

    /* Project Cards */
    .pi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .pi-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 20px 22px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
        transition: var(--bw-transition);
        text-decoration: none;
        color: inherit;
        display: block;
        cursor: pointer;
    }

    .pi-card:hover {
        transform: translateY(-4px);
        border-color: var(--bw-accent);
        box-shadow: var(--bw-shadow-hover);
    }

    .pi-card .card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 8px;
    }

    .pi-card .card-top h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--bw-charcoal);
        margin: 0;
    }

    .pi-card .card-top .status {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .pi-card .card-top .status.planning { background: #e8edf5; color: var(--bw-info); }
    .pi-card .card-top .status.ongoing { background: #fef5e8; color: var(--bw-warning); }
    .pi-card .card-top .status.completed { background: #e8f5ed; color: var(--bw-success); }
    .pi-card .card-top .status.on_hold { background: #fde8e8; color: var(--bw-danger); }
    .pi-card .card-top .status.cancelled { background: #f0f2f5; color: var(--bw-slate); }

    .pi-card .card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 20px;
        font-size: 13px;
        color: var(--bw-slate);
        margin: 6px 0 10px;
    }

    .pi-card .card-meta i {
        margin-right: 4px;
        color: var(--bw-accent);
    }

    .pi-card .card-progress {
        margin-top: 10px;
    }

    .pi-card .card-progress .bar {
        height: 6px;
        background: #eaedf2;
        border-radius: 10px;
        overflow: hidden;
    }

    .pi-card .card-progress .bar .fill {
        height: 100%;
        background: linear-gradient(90deg, var(--bw-primary), var(--bw-accent));
        border-radius: 10px;
        transition: width 0.6s ease;
    }

    .pi-card .card-progress .label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--bw-slate);
        margin-top: 4px;
    }

    .pi-card .card-actions {
        display: flex;
        gap: 8px;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid #f0f2f5;
    }

    .pi-card .card-actions .btn {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pi-card .card-actions .btn-primary {
        background: var(--bw-primary);
        color: #fff;
    }

    .pi-card .card-actions .btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
    }

    .pi-card .card-actions .btn-outline {
        background: transparent;
        color: var(--bw-charcoal);
        border: 1px solid #d0d8e0;
    }

    .pi-card .card-actions .btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
    }

    .pi-card .card-actions .btn-danger {
        background: transparent;
        color: var(--bw-danger);
        border: 1px solid #fde8e8;
    }

    .pi-card .card-actions .btn-danger:hover {
        background: #fde8e8;
        border-color: var(--bw-danger);
    }

    /* Empty State */
    .pi-empty {
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: var(--bw-radius);
        border: 2px dashed #eaedf2;
    }

    .pi-empty .icon {
        font-size: 64px;
        color: var(--bw-accent);
        display: block;
        margin-bottom: 16px;
    }

    .pi-empty h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        color: var(--bw-charcoal);
        margin-bottom: 8px;
    }

    .pi-empty p {
        color: var(--bw-slate);
        font-size: 16px;
        margin-bottom: 20px;
    }

    /* Pagination */
    .pi-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .pi-pagination a,
    .pi-pagination span {
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        color: var(--bw-charcoal);
        background: #fff;
        border: 1px solid #d6dee8;
        transition: var(--bw-transition);
        display: inline-block;
    }

    .pi-pagination a:hover {
        border-color: var(--bw-accent);
        background: #f8f6f0;
    }

    .pi-pagination .active {
        background: var(--bw-primary);
        color: #fff;
        border-color: var(--bw-primary);
    }

    .pi-pagination .disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .pi-header {
            flex-direction: column;
            align-items: stretch;
        }
        .pi-header .btn-new {
            justify-content: center;
        }
        .pi-toolbar {
            flex-direction: column;
        }
        .pi-toolbar .search-box {
            width: 100%;
        }
        .pi-toolbar .filter-select {
            width: 100%;
        }
        .pi-grid {
            grid-template-columns: 1fr;
        }
        .pi-card .card-top {
            flex-direction: column;
        }
        .pi-stats {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>

<div class="projects-index">
    <!-- Header -->
    <div class="pi-header">
        <h1><i class="fas fa-folder-open" style="color:var(--bw-accent);margin-right:10px;"></i> My Projects</h1>
        <a href="{{ route('projects.create') }}" class="btn-new">
            <i class="fas fa-plus"></i> New Project
        </a>
    </div>

    <!-- Stats -->
    <div class="pi-stats">
        <div class="stat-card">
            <div class="number">{{ $stats['total'] ?? 0 }}</div>
            <div class="label">Total Projects</div>
        </div>
        <div class="stat-card">
            <div class="number">{{ $stats['active'] ?? 0 }}</div>
            <div class="label">Active</div>
        </div>
        <div class="stat-card">
            <div class="number">{{ $stats['completed'] ?? 0 }}</div>
            <div class="label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="number">₦{{ number_format($stats['total_budget'] ?? 0) }}</div>
            <div class="label">Total Budget</div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="pi-toolbar">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search projects by name or code..." value="{{ request('search') }}">
            <button onclick="applyFilters()"><i class="fas fa-search"></i></button>
        </div>
        <select class="filter-select" id="statusFilter" onchange="applyFilters()">
            <option value="">All Statuses</option>
            <option value="planning" {{ request('status') == 'planning' ? 'selected' : '' }}>Planning</option>
            <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button class="btn-new" style="background:var(--bw-accent);color:var(--bw-primary-dark);padding:10px 20px;" onclick="resetFilters()">
            <i class="fas fa-undo"></i> Reset
        </button>
    </div>

    <!-- Projects Grid -->
    @if($projects->count() > 0)
        <div class="pi-grid">
            @foreach($projects as $project)
                <a href="{{ route('projects.show', $project) }}" class="pi-card">
                    <div class="card-top">
                        <h3>{{ $project->name }}</h3>
                        <span class="status {{ $project->status }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                    @if($project->code)
                        <div style="font-size:12px;color:var(--bw-slate);margin-bottom:4px;">{{ $project->code }}</div>
                    @endif
                    <div class="card-meta">
                        @if($project->location)
                            <span><i class="fas fa-map-pin"></i> {{ $project->location }}</span>
                        @endif
                        @if($project->budget)
                            <span><i class="fas fa-wallet"></i> ₦{{ number_format($project->budget) }}</span>
                        @endif
                        @if($project->start_date)
                            <span><i class="fas fa-calendar-alt"></i> {{ $project->start_date->format('M d, Y') }}</span>
                        @endif
                        @if($project->deadline)
                            <span><i class="fas fa-flag"></i> {{ $project->deadline->format('M d, Y') }}</span>
                        @endif
                    </div>
                    @if($project->description)
                        <div style="font-size:13px;color:var(--bw-slate);margin:4px 0 8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            {{ $project->description }}
                        </div>
                    @endif
                    <div class="card-progress">
                        <div class="bar">
                            <div class="fill" style="width:{{ $project->progress ?? 0 }}%;"></div>
                        </div>
                        <div class="label">
                            <span>{{ $project->progress ?? 0 }}% Complete</span>
                            <span>₦{{ number_format($project->spent ?? 0) }} spent</span>
                        </div>
                    </div>
                    <div class="card-actions" onclick="event.stopPropagation();">
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-primary"><i class="fas fa-eye"></i> View</a>
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this project?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pi-pagination">
            @if($projects->onFirstPage())
                <span class="disabled"><i class="fas fa-chevron-left"></i> Previous</span>
            @else
                <a href="{{ $projects->previousPageUrl() }}"><i class="fas fa-chevron-left"></i> Previous</a>
            @endif

            @foreach($projects->getUrlRange(1, $projects->lastPage()) as $page => $url)
                @if($page == $projects->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($projects->hasMorePages())
                <a href="{{ $projects->nextPageUrl() }}">Next <i class="fas fa-chevron-right"></i></a>
            @else
                <span class="disabled">Next <i class="fas fa-chevron-right"></i></span>
            @endif
        </div>
    @else
        <!-- Empty State -->
        <div class="pi-empty">
            <span class="icon"><i class="fas fa-folder-open"></i></span>
            <h3>No Projects Yet</h3>
            <p>Start your construction journey by creating your first project.</p>
            <a href="{{ route('projects.create') }}" class="btn-new" style="display:inline-flex;padding:12px 32px;text-decoration:none;">
                <i class="fas fa-plus"></i> Create Your First Project
            </a>
        </div>
    @endif
</div>

<script>
    function applyFilters() {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusFilter').value;
        let url = '{{ route("projects") }}?';
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (status) url += 'status=' + encodeURIComponent(status) + '&';
        window.location.href = url.slice(0, -1);
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        window.location.href = '{{ route("projects") }}';
    }

    // Enter key on search
    document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });
</script>
@endsection