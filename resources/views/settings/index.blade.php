{{-- resources/views/settings/index.blade.php --}}

@extends('layouts.app1')

@section('title', 'Settings - BuildWise Africa')

@section('content')
<style>
    /* ============================================
    SETTINGS PAGE STYLES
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

    .settings-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 16px 60px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .sp-header {
        margin: 20px 0 28px;
    }

    .sp-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 3vw, 36px);
        font-weight: 800;
        color: var(--bw-charcoal);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sp-header h1 i {
        color: var(--bw-accent);
    }

    .sp-header .sub {
        color: var(--bw-slate);
        font-size: 15px;
        margin-top: 2px;
    }

    .sp-alert {
        padding: 12px 18px;
        border-radius: var(--bw-radius-sm);
        margin-bottom: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sp-alert-success {
        background: #e8f5ed;
        color: var(--bw-success);
        border: 1px solid #b8d9c8;
    }

    .sp-alert-error {
        background: #fde8e8;
        color: var(--bw-danger);
        border: 1px solid #f5c6c6;
    }

    .sp-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 28px;
        background: #fff;
        padding: 6px;
        border-radius: var(--bw-radius);
        border: 1px solid #eaedf2;
        box-shadow: var(--bw-shadow);
    }

    .sp-nav .nav-item {
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: var(--bw-transition);
        border: none;
        background: transparent;
        color: var(--bw-slate);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sp-nav .nav-item:hover {
        color: var(--bw-charcoal);
        background: #f0f2f5;
    }

    .sp-nav .nav-item.active {
        background: var(--bw-primary);
        color: #fff;
    }

    .sp-nav .nav-item i {
        font-size: 14px;
    }

    .sp-section {
        display: none;
        animation: fadeSlideUp 0.3s ease;
    }

    .sp-section.active {
        display: block;
    }

    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .sp-card {
        background: #fff;
        border-radius: var(--bw-radius);
        padding: 24px 28px;
        border: 1px solid #eaedf2;
        box-shadow: var(--bw-shadow);
        margin-bottom: 20px;
        transition: var(--bw-transition);
    }

    .sp-card:hover {
        border-color: var(--bw-accent);
    }

    .sp-card .card-title {
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--bw-charcoal);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sp-card .card-title i {
        color: var(--bw-accent);
    }

    .sp-card .card-subtitle {
        font-size: 14px;
        color: var(--bw-slate);
        margin-bottom: 16px;
    }

    .sp-form-group {
        margin-bottom: 16px;
    }

    .sp-form-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: var(--bw-charcoal);
        margin-bottom: 4px;
    }

    .sp-form-group label .required {
        color: var(--bw-danger);
    }

    .sp-form-group .help-text {
        font-size: 12px;
        color: var(--bw-slate);
        margin-top: 3px;
    }

    .sp-form-group input,
    .sp-form-group select,
    .sp-form-group textarea {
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

    .sp-form-group input:focus,
    .sp-form-group select:focus,
    .sp-form-group textarea:focus {
        border-color: var(--bw-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .sp-form-group input.is-invalid,
    .sp-form-group select.is-invalid {
        border-color: var(--bw-danger);
    }

    .sp-form-group .error-text {
        color: var(--bw-danger);
        font-size: 13px;
        margin-top: 4px;
        display: block;
    }

    .sp-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .sp-btn {
        padding: 10px 24px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 14px;
        border: none;
        cursor: pointer;
        transition: var(--bw-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .sp-btn-primary {
        background: var(--bw-primary);
        color: #fff;
    }
    .sp-btn-primary:hover {
        background: var(--bw-primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 69, 43, 0.2);
    }

    .sp-btn-secondary {
        background: var(--bw-accent);
        color: var(--bw-primary-dark);
    }
    .sp-btn-secondary:hover {
        background: var(--bw-accent-dark);
        transform: translateY(-2px);
    }

    .sp-btn-outline {
        background: transparent;
        color: var(--bw-charcoal);
        border: 2px solid #d0d8e0;
    }
    .sp-btn-outline:hover {
        border-color: var(--bw-primary);
        background: #f4faf7;
        transform: translateY(-2px);
    }

    .sp-btn-danger {
        background: var(--bw-danger);
        color: #fff;
    }
    .sp-btn-danger:hover {
        background: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 38, 38, 0.2);
    }

    .sp-btn-success {
        background: var(--bw-success);
        color: #fff;
    }
    .sp-btn-success:hover {
        background: #0a7a33;
        transform: translateY(-2px);
    }

    .sp-btn-sm {
        padding: 6px 16px;
        font-size: 12px;
    }

    .sp-toggle-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f0f2f5;
    }

    .sp-toggle-row:last-child {
        border-bottom: none;
    }

    .sp-toggle-row .info .name {
        font-weight: 600;
        font-size: 14px;
        color: var(--bw-charcoal);
    }

    .sp-toggle-row .info .desc {
        font-size: 12px;
        color: var(--bw-slate);
    }

    .sp-toggle {
        position: relative;
        width: 48px;
        height: 26px;
        background: #d0d8e0;
        border-radius: 30px;
        cursor: pointer;
        transition: var(--bw-transition);
        flex-shrink: 0;
    }

    .sp-toggle.active {
        background: var(--bw-primary);
    }

    .sp-toggle .slider {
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

    .sp-toggle.active .slider {
        left: 25px;
    }

    .sp-plan {
        background: linear-gradient(145deg, var(--bw-primary) 0%, var(--bw-primary-dark) 100%);
        border-radius: var(--bw-radius);
        padding: 24px 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .sp-plan::before {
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

    .sp-plan .content {
        position: relative;
        z-index: 1;
    }

    .sp-plan .plan-name {
        font-size: 22px;
        font-weight: 800;
        font-family: 'Outfit', sans-serif;
    }

    .sp-plan .plan-price {
        font-size: 14px;
        opacity: 0.8;
        margin-top: 2px;
    }

    .sp-plan .plan-features {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 24px;
        margin-top: 12px;
    }

    .sp-plan .plan-features .feature {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        opacity: 0.9;
    }

    .sp-plan .plan-features .feature i {
        color: var(--bw-accent);
    }

    .sp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .sp-table th {
        text-align: left;
        padding: 10px 0 8px;
        font-weight: 700;
        color: var(--bw-slate);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #eaedf2;
    }

    .sp-table td {
        padding: 10px 0;
        border-bottom: 1px solid #f0f2f5;
        color: var(--bw-charcoal);
    }

    .sp-table tr:last-child td {
        border-bottom: none;
    }

    .sp-health {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
        padding: 12px 0;
    }

    .sp-health .score {
        font-size: 48px;
        font-weight: 800;
        font-family: 'Outfit', sans-serif;
        color: var(--bw-primary);
        line-height: 1;
    }

    .sp-health .score .total {
        font-size: 20px;
        color: var(--bw-slate);
        font-weight: 600;
    }

    .sp-health .factors {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
    }

    .sp-health .factors .factor {
        font-size: 13px;
        color: var(--bw-slate);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sp-health .factors .factor .dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 4px;
    }

    .sp-health .factors .factor .dot.good {
        background: var(--bw-success);
    }
    .sp-health .factors .factor .dot.warning {
        background: var(--bw-warning);
    }
    .sp-health .factors .factor .dot.danger {
        background: var(--bw-danger);
    }

    .sp-recommendation {
        background: #fef5e8;
        border-radius: var(--bw-radius-sm);
        padding: 12px 16px;
        margin-top: 12px;
        border-left: 4px solid var(--bw-warning);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sp-recommendation .text {
        font-size: 14px;
        color: var(--bw-charcoal);
    }

    .sp-recommendation .text i {
        color: var(--bw-warning);
        margin-right: 8px;
    }

    .sp-danger-zone {
        border: 2px solid var(--bw-danger);
        background: #fde8e8;
        border-radius: var(--bw-radius);
        padding: 20px 24px;
    }

    .sp-danger-zone .title {
        font-weight: 700;
        font-size: 16px;
        color: var(--bw-danger);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sp-danger-zone .description {
        font-size: 14px;
        color: var(--bw-slate);
        margin: 4px 0 12px;
    }

    .sp-activity-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f0f2f5;
        font-size: 14px;
    }

    .sp-activity-item:last-child {
        border-bottom: none;
    }

    .sp-activity-item .action {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sp-activity-item .action i {
        color: var(--bw-accent);
    }

    .sp-activity-item .date {
        color: var(--bw-slate);
        font-size: 13px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sp-nav {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding: 4px;
            gap: 4px;
        }

        .sp-nav .nav-item {
            font-size: 12px;
            padding: 8px 14px;
            white-space: nowrap;
        }

        .sp-card {
            padding: 16px 18px;
        }

        .sp-form-row {
            grid-template-columns: 1fr;
        }

        .sp-health {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .sp-plan .plan-features {
            flex-direction: column;
            gap: 6px;
        }

        .sp-table {
            font-size: 12px;
            display: block;
            overflow-x: auto;
        }

        .sp-recommendation {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 480px) {
        .settings-page {
            padding: 0 10px 40px;
        }

        .sp-header h1 {
            font-size: 24px;
        }

        .sp-nav .nav-item {
            font-size: 11px;
            padding: 6px 12px;
        }

        .sp-card .card-title {
            font-size: 16px;
        }

        .sp-health .score {
            font-size: 36px;
        }

        .sp-plan {
            padding: 18px 20px;
        }

        .sp-plan .plan-name {
            font-size: 18px;
        }
    }
</style>

<div class="settings-page">

    <!-- ===== HEADER ===== -->
    <div class="sp-header">
        <h1>
            <i class="fas fa-cog"></i> Settings
        </h1>
        <div class="sub">Manage your account preferences and personalize your BuildWise experience.</div>
    </div>

    <!-- ===== ALERT MESSAGES ===== -->
    @if(session('success'))
        <div class="sp-alert sp-alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="sp-alert sp-alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="sp-alert sp-alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <ul style="margin:0;padding-left:16px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ===== SETTINGS NAV ===== -->
    <div class="sp-nav" id="settingsNav">
        <button class="nav-item active" data-section="profile" onclick="switchSection('profile')">
            <i class="fas fa-user"></i> Profile
        </button>
        <button class="nav-item" data-section="security" onclick="switchSection('security')">
            <i class="fas fa-lock"></i> Security
        </button>
        <button class="nav-item" data-section="notifications" onclick="switchSection('notifications')">
            <i class="fas fa-bell"></i> Notifications
        </button>
        <button class="nav-item" data-section="subscription" onclick="switchSection('subscription')">
            <i class="fas fa-crown"></i> Subscription
        </button>
        <button class="nav-item" data-section="billing" onclick="switchSection('billing')">
            <i class="fas fa-credit-card"></i> Billing
        </button>
        <button class="nav-item" data-section="privacy" onclick="switchSection('privacy')">
            <i class="fas fa-shield-alt"></i> Privacy
        </button>
        <button class="nav-item" data-section="integrations" onclick="switchSection('integrations')">
            <i class="fas fa-plug"></i> Integrations
        </button>
        <button class="nav-item" data-section="support" onclick="switchSection('support')">
            <i class="fas fa-headset"></i> Support
        </button>
    </div>

    <!-- ==========================================
    SECTION 1: PROFILE (UPDATED)
    ========================================== -->
    <div class="sp-section active" id="section-profile">

        <!-- Personal Information -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-id-card"></i> Personal Information</div>

            <form action="{{ route('settings.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="sp-form-row">
                    <div class="sp-form-group">
                        <label>First Name <span class="required">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" placeholder="Enter your first name" required>
                        @error('first_name')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="sp-form-group">
                        <label>Last Name <span class="required">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" placeholder="Enter your last name" required>
                        @error('last_name')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="sp-form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Enter your email" required>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sp-form-row">
                    <div class="sp-form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '') }}" placeholder="+234 XXX XXX XXXX">
                        @error('phone')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="sp-form-group">
                        <label>Location</label>
                        <input type="text" name="location" value="{{ old('location', $user->location ?? '') }}" placeholder="City, Country">
                        @error('location')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="sp-form-row">
                    <div class="sp-form-group">
                        <label>Profession</label>
                        <select name="profession">
                            <option value="">Select profession</option>
                            <option value="Civil Engineer" {{ old('profession', $user->profession ?? '') == 'Civil Engineer' ? 'selected' : '' }}>Civil Engineer</option>
                            <option value="Architect" {{ old('profession', $user->profession ?? '') == 'Architect' ? 'selected' : '' }}>Architect</option>
                            <option value="Contractor" {{ old('profession', $user->profession ?? '') == 'Contractor' ? 'selected' : '' }}>Contractor</option>
                            <option value="Quantity Surveyor" {{ old('profession', $user->profession ?? '') == 'Quantity Surveyor' ? 'selected' : '' }}>Quantity Surveyor</option>
                            <option value="Supplier" {{ old('profession', $user->profession ?? '') == 'Supplier' ? 'selected' : '' }}>Supplier</option>
                            <option value="Homeowner" {{ old('profession', $user->profession ?? '') == 'Homeowner' ? 'selected' : '' }}>Homeowner</option>
                            <option value="Interior Designer" {{ old('profession', $user->profession ?? '') == 'Interior Designer' ? 'selected' : '' }}>Interior Designer</option>
                        </select>
                        @error('profession')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="sp-form-group">
                        <label>Company</label>
                        <input type="text" name="company" value="{{ old('company', $user->company ?? '') }}" placeholder="Your company name">
                        @error('company')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:4px;">
                    <button type="submit" class="sp-btn sp-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                    <button type="button" class="sp-btn sp-btn-secondary"><i class="fas fa-camera"></i> Upload Photo</button>
                    <button type="button" class="sp-btn sp-btn-outline"><i class="fas fa-image"></i> Cover Photo</button>
                </div>
            </form>
        </div>

        <!-- Public Profile -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-globe"></i> Public Profile</div>
            <div class="card-subtitle">
                <i class="fas fa-link"></i> {{ config('app.url') }}/u/{{ strtolower(str_replace(' ', '-', $user->full_name ?? 'user')) }}
            </div>

            <div class="sp-form-group">
                <label>Profile Visibility</label>
                <select name="profile_visibility" form="privacy-form">
                    <option value="public" {{ old('profile_visibility', $user->profile_visibility ?? 'private') == 'public' ? 'selected' : '' }}>Public</option>
                    <option value="private" {{ old('profile_visibility', $user->profile_visibility ?? 'private') == 'private' ? 'selected' : '' }}>Private</option>
                    <option value="connections" {{ old('profile_visibility', $user->profile_visibility ?? 'private') == 'connections' ? 'selected' : '' }}>Connections Only</option>
                </select>
            </div>

            <button class="sp-btn sp-btn-secondary"><i class="fas fa-download"></i> Download Profile</button>
        </div>
    </div>

    <!-- ==========================================
    SECTION 2: SECURITY
    ========================================== -->
    <div class="sp-section" id="section-security">

        <!-- Change Password -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-key"></i> Change Password</div>

            <form action="{{ route('settings.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="sp-form-group">
                    <label>Current Password <span class="required">*</span></label>
                    <input type="password" name="current_password" placeholder="Enter current password" required>
                    @error('current_password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sp-form-row">
                    <div class="sp-form-group">
                        <label>New Password <span class="required">*</span></label>
                        <input type="password" name="password" placeholder="Enter new password" required>
                        @error('password')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="sp-form-group">
                        <label>Confirm New Password <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Confirm new password" required>
                    </div>
                </div>

                <button type="submit" class="sp-btn sp-btn-primary"><i class="fas fa-save"></i> Update Password</button>
            </form>
        </div>

        <!-- Two-Factor Authentication -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-shield-alt"></i> Two-Factor Authentication</div>
            <div class="card-subtitle">Add an extra layer of security to your account.</div>

            <div class="sp-form-group">
                <label>2FA Method</label>
                <select name="two_factor_method">
                    <option value="disabled" {{ old('two_factor_method', $user->two_factor_method ?? 'disabled') == 'disabled' ? 'selected' : '' }}>Disabled</option>
                    <option value="sms" {{ old('two_factor_method', $user->two_factor_method ?? 'disabled') == 'sms' ? 'selected' : '' }}>SMS</option>
                    <option value="email" {{ old('two_factor_method', $user->two_factor_method ?? 'disabled') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="authenticator" {{ old('two_factor_method', $user->two_factor_method ?? 'disabled') == 'authenticator' ? 'selected' : '' }}>Authenticator App</option>
                    <option value="whatsapp" {{ old('two_factor_method', $user->two_factor_method ?? 'disabled') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                </select>
            </div>

            <button class="sp-btn sp-btn-success"><i class="fas fa-check"></i> Enable 2FA</button>
        </div>

        <!-- Active Sessions -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-desktop"></i> Active Sessions</div>

            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-mobile-alt"></i> Android</div>
                <span class="badge" style="color:var(--bw-success);font-weight:600;">Active</span>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-chrome"></i> Chrome</div>
                <span class="badge" style="color:var(--bw-success);font-weight:600;">Active</span>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-safari"></i> Safari</div>
                <span style="color:var(--bw-slate);">Inactive</span>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;">
                <button class="sp-btn sp-btn-outline sp-btn-sm"><i class="fas fa-sign-out-alt"></i> Logout This Device</button>
                <button class="sp-btn sp-btn-danger sp-btn-sm"><i class="fas fa-sign-out-alt"></i> Logout All Devices</button>
            </div>
        </div>
    </div>

    <!-- ==========================================
    SECTION 3: NOTIFICATIONS
    ========================================== -->
    <div class="sp-section" id="section-notifications">

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-bell"></i> Notification Preferences</div>

            <form action="{{ route('settings.notifications.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom:16px;font-weight:600;color:var(--bw-charcoal);">Quotes</div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Push Notifications</div>
                        <div class="desc">Receive push notifications for quote updates</div>
                    </div>
                    <div class="sp-toggle {{ old('push_notifications', $user->push_notifications ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="push_notifications" value="{{ old('push_notifications', $user->push_notifications ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Email Notifications</div>
                        <div class="desc">Receive email alerts for quotes</div>
                    </div>
                    <div class="sp-toggle {{ old('email_notifications', $user->email_notifications ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="email_notifications" value="{{ old('email_notifications', $user->email_notifications ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">WhatsApp Notifications</div>
                        <div class="desc">Get quote updates via WhatsApp</div>
                    </div>
                    <div class="sp-toggle {{ old('whatsapp_notifications', $user->whatsapp_notifications ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="whatsapp_notifications" value="{{ old('whatsapp_notifications', $user->whatsapp_notifications ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div style="margin:16px 0 12px;font-weight:600;color:var(--bw-charcoal);">Projects</div>

                <div class="sp-form-group">
                    <label>Project Update Frequency</label>
                    <select name="project_update_frequency">
                        <option value="instant" {{ old('project_update_frequency', $user->project_update_frequency ?? 'daily') == 'instant' ? 'selected' : '' }}>Instant</option>
                        <option value="daily" {{ old('project_update_frequency', $user->project_update_frequency ?? 'daily') == 'daily' ? 'selected' : '' }}>Daily Summary</option>
                        <option value="weekly" {{ old('project_update_frequency', $user->project_update_frequency ?? 'daily') == 'weekly' ? 'selected' : '' }}>Weekly Summary</option>
                    </select>
                </div>

                <div style="margin:16px 0 12px;font-weight:600;color:var(--bw-charcoal);">Marketing</div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Enable Promotions</div>
                        <div class="desc">Receive promotional offers and deals</div>
                    </div>
                    <div class="sp-toggle {{ old('promotions', $user->promotions ?? false) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="promotions" value="{{ old('promotions', $user->promotions ?? false) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Receive Newsletters</div>
                        <div class="desc">Weekly newsletters with industry updates</div>
                    </div>
                    <div class="sp-toggle {{ old('newsletters', $user->newsletters ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="newsletters" value="{{ old('newsletters', $user->newsletters ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div style="margin:16px 0 12px;font-weight:600;color:var(--bw-charcoal);">Market Intelligence</div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Daily Price Alerts</div>
                        <div class="desc">Get daily updates on material prices</div>
                    </div>
                    <div class="sp-toggle {{ old('price_alerts', $user->price_alerts ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="price_alerts" value="{{ old('price_alerts', $user->price_alerts ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Weekly Reports</div>
                        <div class="desc">Weekly market intelligence reports</div>
                    </div>
                    <div class="sp-toggle {{ old('weekly_reports', $user->weekly_reports ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="weekly_reports" value="{{ old('weekly_reports', $user->weekly_reports ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <button type="submit" class="sp-btn sp-btn-primary" style="margin-top:12px;"><i class="fas fa-save"></i> Save Preferences</button>
            </form>
        </div>
    </div>

    <!-- ==========================================
    SECTION 4: SUBSCRIPTION
    ========================================== -->
    <div class="sp-section" id="section-subscription">

        <div class="sp-plan">
            <div class="content">
                <div class="plan-name">{{ $user->subscription_plan ?? 'BuildWise Growth Pro' }}</div>
                <div class="plan-price">{{ $user->subscription_price ?? '₦150,000/year' }}</div>
                <div class="plan-features">
                    <span class="feature"><i class="fas fa-check-circle"></i> Verification Badge</span>
                    <span class="feature"><i class="fas fa-check-circle"></i> Featured Listings</span>
                    <span class="feature"><i class="fas fa-check-circle"></i> AI Assistant Access</span>
                    <span class="feature"><i class="fas fa-check-circle"></i> Unlimited Projects</span>
                    <span class="feature"><i class="fas fa-check-circle"></i> Priority Support</span>
                </div>
            </div>
        </div>

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-list"></i> Plan Details</div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-check-circle" style="color:var(--bw-success);"></i> Verification</div>
                <span style="color:var(--bw-success);font-weight:600;">{{ $user->is_verified ? 'Active' : 'Inactive' }}</span>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-check-circle" style="color:var(--bw-success);"></i> Featured Listings</div>
                <span style="color:var(--bw-success);font-weight:600;">Active</span>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-check-circle" style="color:var(--bw-success);"></i> AI Access</div>
                <span style="color:var(--bw-success);font-weight:600;">Active</span>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-check-circle" style="color:var(--bw-success);"></i> Project Management</div>
                <span style="color:var(--bw-success);font-weight:600;">Active</span>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;">
                <button class="sp-btn sp-btn-primary"><i class="fas fa-arrow-up"></i> Upgrade Plan</button>
                <button class="sp-btn sp-btn-outline"><i class="fas fa-arrow-down"></i> Downgrade Plan</button>
                <button class="sp-btn sp-btn-danger"><i class="fas fa-times"></i> Cancel Subscription</button>
            </div>
        </div>
    </div>

    <!-- ==========================================
    SECTION 5: BILLING
    ========================================== -->
    <div class="sp-section" id="section-billing">

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-credit-card"></i> Payment Methods</div>

            <div class="sp-toggle-row">
                <div class="info">
                    <div class="name"><i class="fas fa-credit-card"></i> Debit Card</div>
                    <div class="desc">•••• •••• •••• 4242 (Expires 12/26)</div>
                </div>
                <span style="color:var(--bw-success);font-weight:600;">Default</span>
            </div>
            <div class="sp-toggle-row">
                <div class="info">
                    <div class="name"><i class="fas fa-university"></i> Bank Transfer</div>
                    <div class="desc">GTBank - 0123456789</div>
                </div>
                <span style="color:var(--bw-slate);">Verified</span>
            </div>

            <button class="sp-btn sp-btn-secondary" style="margin-top:8px;"><i class="fas fa-plus"></i> Add Payment Method</button>
        </div>

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-history"></i> Billing History</div>
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>BW-1003</td>
                        <td>₦150,000</td>
                        <td><span style="color:var(--bw-success);font-weight:600;">Paid</span></td>
                        <td><button class="sp-btn sp-btn-outline sp-btn-sm"><i class="fas fa-download"></i></button></td>
                    </tr>
                    <tr>
                        <td>BW-1002</td>
                        <td>₦50,000</td>
                        <td><span style="color:var(--bw-success);font-weight:600;">Paid</span></td>
                        <td><button class="sp-btn sp-btn-outline sp-btn-sm"><i class="fas fa-download"></i></button></td>
                    </tr>
                    <tr>
                        <td>BW-1001</td>
                        <td>₦50,000</td>
                        <td><span style="color:var(--bw-success);font-weight:600;">Paid</span></td>
                        <td><button class="sp-btn sp-btn-outline sp-btn-sm"><i class="fas fa-download"></i></button></td>
                    </tr>
                </tbody>
            </table>

            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px;">
                <button class="sp-btn sp-btn-secondary"><i class="fas fa-file-invoice"></i> View All Invoices</button>
                <button class="sp-btn sp-btn-primary"><i class="fas fa-sync"></i> Enable Auto Renew</button>
            </div>
        </div>
    </div>

    <!-- ==========================================
    SECTION 6: PRIVACY
    ========================================== -->
    <div class="sp-section" id="section-privacy">

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-shield-alt"></i> Privacy Settings</div>

            <form action="{{ route('settings.privacy.update') }}" method="POST" id="privacy-form">
                @csrf
                @method('PUT')

                <div class="sp-form-group">
                    <label>Profile Visibility</label>
                    <select name="profile_visibility">
                        <option value="public" {{ old('profile_visibility', $user->profile_visibility ?? 'private') == 'public' ? 'selected' : '' }}>Public</option>
                        <option value="private" {{ old('profile_visibility', $user->profile_visibility ?? 'private') == 'private' ? 'selected' : '' }}>Private</option>
                        <option value="connections" {{ old('profile_visibility', $user->profile_visibility ?? 'private') == 'connections' ? 'selected' : '' }}>Connections Only</option>
                    </select>
                    <div class="help-text">Control who can see your profile information.</div>
                </div>

                <div style="margin:16px 0 12px;font-weight:600;color:var(--bw-charcoal);">Data Sharing</div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Allow Recommendations</div>
                        <div class="desc">Help us recommend relevant products and services</div>
                    </div>
                    <div class="sp-toggle {{ old('allow_recommendations', $user->allow_recommendations ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="allow_recommendations" value="{{ old('allow_recommendations', $user->allow_recommendations ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Allow Analytics</div>
                        <div class="desc">Help us improve BuildWise with usage data</div>
                    </div>
                    <div class="sp-toggle {{ old('allow_analytics', $user->allow_analytics ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="allow_analytics" value="{{ old('allow_analytics', $user->allow_analytics ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div class="sp-toggle-row">
                    <div class="info">
                        <div class="name">Personalized Experiences</div>
                        <div class="desc">Tailor your BuildWise experience</div>
                    </div>
                    <div class="sp-toggle {{ old('personalized', $user->personalized ?? true) ? 'active' : '' }}" onclick="toggleSwitch(this)">
                        <input type="hidden" name="personalized" value="{{ old('personalized', $user->personalized ?? true) ? 1 : 0 }}">
                        <div class="slider"></div>
                    </div>
                </div>

                <div style="margin:16px 0 12px;font-weight:600;color:var(--bw-charcoal);">Search Visibility</div>

                <div class="sp-form-group">
                    <select name="search_visibility">
                        <option value="visible" {{ old('search_visibility', $user->search_visibility ?? 'visible') == 'visible' ? 'selected' : '' }}>Appear in Search Results</option>
                        <option value="hidden" {{ old('search_visibility', $user->search_visibility ?? 'visible') == 'hidden' ? 'selected' : '' }}>Hide from Search Results</option>
                    </select>
                </div>

                <button type="submit" class="sp-btn sp-btn-primary"><i class="fas fa-save"></i> Save Privacy Settings</button>
            </form>
        </div>
    </div>

    <!-- ==========================================
    SECTION 7: INTEGRATIONS
    ========================================== -->
    <div class="sp-section" id="section-integrations">

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-plug"></i> Connected Accounts</div>

            <div class="sp-toggle-row">
                <div class="info">
                    <div class="name"><i class="fab fa-google" style="color:#ea4335;"></i> Google</div>
                    <div class="desc">Connected as {{ $user->email ?? 'user@example.com' }}</div>
                </div>
                <span style="color:var(--bw-success);font-weight:600;">Connected</span>
            </div>

            <div class="sp-toggle-row">
                <div class="info">
                    <div class="name"><i class="fab fa-linkedin" style="color:#0a66c2;"></i> LinkedIn</div>
                    <div class="desc">Not connected</div>
                </div>
                <button class="sp-btn sp-btn-secondary sp-btn-sm" onclick="showToast('🔗 LinkedIn connection initiated.')">Connect</button>
            </div>

            <div class="sp-toggle-row">
                <div class="info">
                    <div class="name"><i class="fab fa-whatsapp" style="color:#25d366;"></i> WhatsApp</div>
                    <div class="desc">{{ $user->phone ? 'Connected to ' . $user->phone : 'Not connected' }}</div>
                </div>
                @if($user->phone)
                    <span style="color:var(--bw-success);font-weight:600;">Connected</span>
                @else
                    <button class="sp-btn sp-btn-secondary sp-btn-sm" onclick="showToast('📱 Please add your phone number in profile settings first.')">Connect</button>
                @endif
            </div>

            <div style="margin-top:12px;padding-top:12px;border-top:2px solid #f0f2f5;">
                <div style="font-weight:600;color:var(--bw-charcoal);margin-bottom:8px;">Coming Soon</div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <span style="background:#f0f2f5;padding:4px 14px;border-radius:20px;font-size:13px;color:var(--bw-slate);"><i class="fab fa-microsoft"></i> Microsoft Teams</span>
                    <span style="background:#f0f2f5;padding:4px 14px;border-radius:20px;font-size:13px;color:var(--bw-slate);"><i class="fab fa-slack"></i> Slack</span>
                    <span style="background:#f0f2f5;padding:4px 14px;border-radius:20px;font-size:13px;color:var(--bw-slate);"><i class="fas fa-video"></i> Zoom</span>
                    <span style="background:#f0f2f5;padding:4px 14px;border-radius:20px;font-size:13px;color:var(--bw-slate);"><i class="fas fa-calendar"></i> Google Calendar</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
    SECTION 8: SUPPORT
    ========================================== -->
    <div class="sp-section" id="section-support">

        <div class="sp-card">
            <div class="card-title"><i class="fas fa-headset"></i> Need Help?</div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <a href="#" class="sp-btn sp-btn-primary" style="justify-content:center;width:100%;text-decoration:none;">
                    <i class="fas fa-comment-dots"></i> Contact Support
                </a>
                <a href="#" class="sp-btn sp-btn-secondary" style="justify-content:center;width:100%;text-decoration:none;">
                    <i class="fas fa-book"></i> Help Center
                </a>
                <button class="sp-btn sp-btn-outline" style="justify-content:center;width:100%;" onclick="showToast('📝 Report issue form opening...')">
                    <i class="fas fa-flag"></i> Report Issue
                </button>
                <button class="sp-btn sp-btn-outline" style="justify-content:center;width:100%;" onclick="showToast('💬 Feedback form opening...')">
                    <i class="fas fa-comment"></i> Submit Feedback
                </button>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-clock"></i> Recent Activity</div>

            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-key"></i> Password Changed</div>
                <div class="date">July 15, 2026</div>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-crown"></i> Subscription Upgraded</div>
                <div class="date">July 12, 2026</div>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-user-edit"></i> Profile Updated</div>
                <div class="date">July 10, 2026</div>
            </div>
            <div class="sp-activity-item">
                <div class="action"><i class="fas fa-file-invoice"></i> Invoice Generated</div>
                <div class="date">July 8, 2026</div>
            </div>
        </div>

        <!-- Account Health -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-heartbeat"></i> Account Health</div>

            @php
                $healthScore = 0;
                if ($user->email_verified_at) $healthScore += 25;
                if ($user->phone) $healthScore += 25;
                if ($user->first_name && $user->last_name) $healthScore += 25;
                if ($user->two_factor_method && $user->two_factor_method !== 'disabled') $healthScore += 25;
                $healthScore = min(100, $healthScore);
            @endphp

            <div class="sp-health">
                <div class="score">{{ $healthScore }} <span class="total">/100</span></div>
                <div class="factors">
                    <span class="factor"><span class="dot {{ $user->email_verified_at ? 'good' : 'danger' }}"></span> Verified Email</span>
                    <span class="factor"><span class="dot {{ $user->phone ? 'good' : 'warning' }}"></span> Verified Phone</span>
                    <span class="factor"><span class="dot {{ $user->first_name && $user->last_name ? 'good' : 'warning' }}"></span> Complete Profile</span>
                    <span class="factor"><span class="dot {{ $user->two_factor_method && $user->two_factor_method !== 'disabled' ? 'good' : 'danger' }}"></span> Security Enabled</span>
                </div>
            </div>

            @if($healthScore < 100)
                <div class="sp-recommendation">
                    <div class="text">
                        <i class="fas fa-lightbulb"></i>
                        <strong>Recommendations:</strong>
                        @if(!$user->two_factor_method || $user->two_factor_method === 'disabled')
                            Enable 2FA for extra security.
                        @endif
                        @if(!$user->phone)
                            Add your phone number.
                        @endif
                        @if(!$user->email_verified_at)
                            Verify your email address.
                        @endif
                    </div>
                    <button class="sp-btn sp-btn-primary sp-btn-sm" onclick="showToast('🔒 Setting up 2FA...')"><i class="fas fa-shield-alt"></i> Enable 2FA</button>
                </div>
            @else
                <div style="background:#e8f5ed;border-radius:var(--bw-radius-sm);padding:12px 16px;margin-top:8px;color:var(--bw-success);font-weight:600;">
                    <i class="fas fa-check-circle"></i> Your account is in excellent health!
                </div>
            @endif
        </div>

        <!-- Legal -->
        <div class="sp-card">
            <div class="card-title"><i class="fas fa-gavel"></i> Legal</div>
            <div style="display:flex;flex-wrap:wrap;gap:12px;">
                <a href="#" style="color:var(--bw-primary);font-weight:600;text-decoration:none;">Privacy Policy</a>
                <a href="#" style="color:var(--bw-primary);font-weight:600;text-decoration:none;">Terms & Conditions</a>
                <a href="#" style="color:var(--bw-primary);font-weight:600;text-decoration:none;">Cookie Policy</a>
                <a href="#" style="color:var(--bw-primary);font-weight:600;text-decoration:none;">Refund Policy</a>
            </div>
        </div>

        <!-- Delete Account - Danger Zone -->
        <div class="sp-danger-zone">
            <div class="title"><i class="fas fa-exclamation-triangle"></i> Danger Zone</div>
            <div class="description">
                Deleting your account is <strong>permanent</strong> and cannot be undone. All your data, projects, and quotes will be permanently removed.
            </div>
            <button class="sp-btn sp-btn-danger" onclick="if(confirm('⚠️ Are you sure you want to delete your account? This action cannot be undone. All your data will be permanently removed.')){ showToast('🗑️ Account deletion request submitted. You will receive a confirmation email.'); }">
                <i class="fas fa-trash"></i> Delete Account
            </button>
        </div>
    </div>

</div>

<script>
    // ==========================================
    // SETTINGS PAGE INTERACTIONS
    // ==========================================

    // Switch between settings sections
    function switchSection(section) {
        // Update nav
        document.querySelectorAll('.sp-nav .nav-item').forEach(item => {
            item.classList.toggle('active', item.dataset.section === section);
        });

        // Update sections
        document.querySelectorAll('.sp-section').forEach(item => {
            item.classList.toggle('active', item.id === 'section-' + section);
        });

        // Scroll to top of section
        const sectionEl = document.getElementById('section-' + section);
        if (sectionEl) {
            sectionEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Update URL hash
        history.pushState(null, '', '#section-' + section);
    }

    // Toggle switch
    function toggleSwitch(el) {
        el.classList.toggle('active');
        const row = el.closest('.sp-toggle-row');
        const name = row ? row.querySelector('.name')?.textContent : 'Setting';

        // Update hidden input value
        const hiddenInput = row?.querySelector('input[type="hidden"]');
        if (hiddenInput) {
            hiddenInput.value = el.classList.contains('active') ? 1 : 0;
        }

        const status = el.classList.contains('active') ? 'enabled' : 'disabled';
        showToast(`📱 ${name} ${status}`);
    }

    // Show toast notification
    function showToast(msg) {
        document.querySelectorAll('.sp-toast').forEach(el => el.remove());

        const toast = document.createElement('div');
        toast.className = 'sp-toast';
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
    if (!document.querySelector('#sp-animations')) {
        const style = document.createElement('style');
        style.id = 'sp-animations';
        style.textContent = `
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateX(-50%) translateY(20px); }
                to { opacity: 1; transform: translateX(-50%) translateY(0); }
            }
        `;
        document.head.appendChild(style);
    }

    // Handle hash on load
    document.addEventListener('DOMContentLoaded', function() {
        const hash = window.location.hash;
        if (hash && hash.startsWith('#section-')) {
            const section = hash.replace('#section-', '');
            switchSection(section);
        }

        console.log('⚙️ BuildWise Settings Page loaded successfully!');
        console.log('👤 User: {{ $user->full_name ?? 'Guest' }}');
        console.log('📧 Email: {{ $user->email ?? 'N/A' }}');
        console.log('📊 Health Score: {{ $healthScore ?? 0 }}%');
    });
</script>

@endsection