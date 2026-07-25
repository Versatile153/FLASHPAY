{{-- resources/views/projects/create.blade.php --}}

@extends('layouts.app1')

@section('title', 'Create New Project - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    CREATE PROJECT PAGE STYLES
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

    .create-project {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .cp-back {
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
    .cp-back:hover { color: var(--bw-primary); }

    .cp-header {
        margin-bottom: 28px;
    }

    .cp-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 3vw, 36px);
        font-weight: 800;
        color: var(--bw-charcoal);
    }

    .cp-header p {
        color: var(--bw-slate);
        font-size: 16px;
        margin-top: 4px;
    }

    .cp-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 32px 36px;
        box-shadow: var(--bw-shadow);
        border: 1px solid #eaedf2;
    }

    .cp-card:hover {
        border-color: var(--bw-accent);
    }

    .cp-card .form-section {
        margin-bottom: 28px;
    }

    .cp-card .form-section:last-child {
        margin-bottom: 0;
    }

    .cp-card .form-section .section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--bw-charcoal);
        font-family: 'Outfit', sans-serif;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f0f2f5;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cp-card .form-section .section-title i {
        color: var(--bw-accent);
    }

    .cp-form-group {
        margin-bottom: 16px;
    }

    .cp-form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: var(--bw-charcoal);
        margin-bottom: 5px;
    }

    .cp-form-group label .required {
        color: var(--bw-danger);
    }

    .cp-form-group .help-text {
        font-size: 12px;
        color: var(--bw-slate);
        margin-top: 4px;
    }

    .cp-form-group input,
    .cp-form-group select,
    .cp-form-group textarea {
        width: 100%;
        padding: 10px 16px;
        border: 2px solid #eaedf2;
        border-radius: var(--bw-radius-sm);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        outline: none;
        transition: var(--bw-transition);
        background: #fafbfc;
        color: var(--bw-charcoal);
    }

    .cp-form-group input:focus,
    .cp-form-group select:focus,
    .cp-form-group textarea:focus {
        border-color: var(--bw-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .cp-form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .cp-form-group .error-text {
        color: var(--bw-danger);
        font-size: 13px;
        margin-top: 4px;
        display: block;
    }

    .cp-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .cp-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 2px solid #f0f2f5;
        flex-wrap: wrap;
    }

    .cp-actions .btn {
        padding: 12px 32px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 15px;
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .cp-actions .btn-primary {
        background: var(--bw-primary);
        color: #fff;
    }

    .cp-actions .btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.2);
    }

    .cp-actions .btn-secondary {
        background: var(--bw-accent);
        color: var(--bw-primary-dark);
    }

    .cp-actions .btn-secondary:hover {
        background: var(--bw-accent-dark);
        transform: translateY(-2px);
    }

    .cp-actions .btn-outline {
        background: transparent;
        color: var(--bw-charcoal);
        border: 2px solid #d0d8e0;
    }

    .cp-actions .btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
        transform: translateY(-2px);
    }

    .cp-error-summary {
        background: #fde8e8;
        border: 1px solid #f5c6c6;
        border-radius: var(--bw-radius-sm);
        padding: 14px 18px;
        margin-bottom: 20px;
        color: var(--bw-danger);
    }

    .cp-error-summary ul {
        margin: 6px 0 0 20px;
        font-size: 14px;
    }

    .cp-error-summary ul li {
        padding: 2px 0;
    }

    .cp-success {
        background: #e8f5ed;
        border: 1px solid #b8d9c8;
        border-radius: var(--bw-radius-sm);
        padding: 14px 18px;
        margin-bottom: 20px;
        color: var(--bw-success);
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* User select styling with badges */
    .user-option {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-option .user-email {
        font-size: 12px;
        color: var(--bw-slate);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cp-card {
            padding: 20px 16px;
        }

        .cp-form-row {
            grid-template-columns: 1fr;
        }

        .cp-actions {
            flex-direction: column;
        }

        .cp-actions .btn {
            justify-content: center;
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .create-project {
            padding: 0 10px 40px;
        }

        .cp-header h1 {
            font-size: 24px;
        }
    }
</style>

<div class="create-project">
    <!-- Back Button -->
    <a href="{{ route('projects') }}" class="cp-back">
        <i class="fas fa-arrow-left"></i> Back to Projects
    </a>

    <!-- Header -->
    <div class="cp-header">
        <h1><i class="fas fa-plus-circle" style="color:var(--bw-accent);margin-right:10px;"></i> Create New Project</h1>
        <p>Start your construction journey by creating a new project. Fill in the details below.</p>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="cp-error-summary">
            <strong><i class="fas fa-exclamation-circle"></i> Please fix the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Success Message -->
    @if(session('success'))
        <div class="cp-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Form -->
    <div class="cp-card">
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <!-- Section 1: Basic Information -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-info-circle"></i> Basic Information
                </div>

                <div class="cp-form-group">
                    <label>Project Name <span class="required">*</span></label>
                    <input type="text" name="name" id="projectName" placeholder="e.g. 4-Bedroom Duplex" value="{{ old('name') }}" required>
                    <div class="help-text">Give your project a clear, descriptive name.</div>
                </div>

                <div class="cp-form-group">
                    <label>Description</label>
                    <textarea name="description" id="projectDescription" placeholder="Describe your project in detail...">{{ old('description') }}</textarea>
                    <div class="help-text">Include key details like project scope, style, and special requirements.</div>
                </div>
            </div>

            <!-- Section 2: Location & Timeline -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-map-pin"></i> Location & Timeline
                </div>

                <div class="cp-form-group">
                    <label>Location</label>
                    <input type="text" name="location" id="projectLocation" placeholder="e.g. Guzape, Abuja" value="{{ old('location') }}">
                    <div class="help-text">Where is this project located?</div>
                </div>

                <div class="cp-form-row">
                    <div class="cp-form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" id="startDate" value="{{ old('start_date') }}">
                    </div>
                    <div class="cp-form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}">
                        <div class="help-text">Expected completion date.</div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Budget -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-wallet"></i> Budget
                </div>

                <div class="cp-form-group">
                    <label>Total Budget</label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:16px;top:50%;transform:translateY(-50%);font-weight:700;color:var(--bw-slate);">₦</span>
                        <input type="number" name="budget" id="projectBudget" placeholder="e.g. 85000000" value="{{ old('budget') }}" style="padding-left:40px;">
                    </div>
                    <div class="help-text">Enter your total project budget in Naira (₦).</div>
                </div>
            </div>

            <!-- Section 4: Status -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-tasks"></i> Project Status
                </div>

                <div class="cp-form-group">
                    <label>Status <span class="required">*</span></label>
                    <select name="status" id="projectStatus" required>
                        <option value="planning" {{ old('status') == 'planning' ? 'selected' : '' }}>📋 Planning</option>
                        <option value="ongoing" {{ old('status') == 'ongoing' ? 'selected' : '' }}>🔨 Ongoing</option>
                        <option value="on_hold" {{ old('status') == 'on_hold' ? 'selected' : '' }}>⏸️ On Hold</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                    </select>
                    <div class="help-text">Select the current status of your project.</div>
                </div>
            </div>

            <!-- Section 5: Team (Updated with dropdowns) -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-users"></i> Team Members (Optional)
                </div>

                <div class="cp-form-group">
                    <label>Supplier</label>
                    <select name="supplier_id" id="supplierId">
                        <option value="">-- Select a supplier --</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ old('supplier_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    <div class="help-text">Select the primary supplier for this project. Leave empty if not applicable.</div>
                </div>

                <div class="cp-form-group">
                    <label>Contractor</label>
                    <select name="contractor_id" id="contractorId">
                        <option value="">-- Select a contractor --</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ old('contractor_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    <div class="help-text">Select the main contractor for this project. Leave empty if not applicable.</div>
                </div>
            </div>

            <!-- Actions -->
            <div class="cp-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Create Project
                </button>
                <button type="reset" class="btn btn-outline">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <a href="{{ route('projects') }}" class="btn btn-outline" style="margin-left:auto;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>

        </form>
    </div>

    <!-- Quick Tips -->
    <div style="margin-top:24px;background:#f8f6f0;border-radius:var(--bw-radius);padding:20px 24px;border:1px solid #eaedf2;">
        <div style="display:flex;align-items:flex-start;gap:12px;">
            <div style="font-size:24px;color:var(--bw-accent);">💡</div>
            <div>
                <h4 style="font-family:'Outfit',sans-serif;font-weight:700;color:var(--bw-charcoal);margin-bottom:4px;">Quick Tips</h4>
                <ul style="color:var(--bw-slate);font-size:14px;padding-left:20px;margin:0;">
                    <li>Give your project a clear, memorable name</li>
                    <li>Set a realistic budget and timeline</li>
                    <li>You can always update project details later</li>
                    <li>Add team members after project creation</li>
                    <li>Only users registered on BuildWise can be added as team members</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Example Users Info -->
    <div style="margin-top:16px;background:#fff;border-radius:var(--bw-radius);padding:16px 20px;border:1px solid #eaedf2;">
        <div style="font-size:13px;color:var(--bw-slate);">
            <strong style="color:var(--bw-charcoal);">Available Users Example:</strong>
            @if(isset($users) && $users->count() > 0)
                @foreach($users->take(3) as $user)
                    <span style="display:inline-block;background:#f0f2f5;padding:2px 12px;border-radius:20px;margin:3px;font-size:12px;">
                        {{ $user->name }} (ID: {{ $user->id }})
                    </span>
                @endforeach
                @if($users->count() > 3)
                    <span style="font-size:12px;color:var(--bw-slate);">+{{ $users->count() - 3 }} more</span>
                @endif
            @else
                <span style="color:var(--bw-slate);">No other users found. You can create projects without assigning a supplier or contractor.</span>
            @endif
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('projectName');
        const locationInput = document.getElementById('projectLocation');

        locationInput?.addEventListener('blur', function() {
            if (nameInput && !nameInput.value && this.value) {
                const suggestion = 'Project in ' + this.value;
                if (confirm('Would you like to use "' + suggestion + '" as the project name?')) {
                    nameInput.value = suggestion;
                }
            }
        });

        const startDate = document.getElementById('startDate');
        const deadline = document.getElementById('deadline');

        startDate?.addEventListener('change', function() {
            if (deadline) {
                deadline.min = this.value;
            }
        });
    });
</script>

@endsection