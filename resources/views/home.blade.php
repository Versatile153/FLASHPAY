
<style>
    /* ============================================
    SIMPLE DASHBOARD STYLES
    ============================================ */
    .dashboard-container {
        max-width: 100%;
        padding: 1rem 0;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #0D452B 0%, #072e1d 100%);
        border-radius: 20px;
        padding: 2.5rem 3rem;
        color: #fff;
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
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

    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 30%;
        height: 60%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.05), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .welcome-banner .text {
        position: relative;
        z-index: 1;
    }

    .welcome-banner .text h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.3rem;
    }

    .welcome-banner .text p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1rem;
        max-width: 500px;
        margin: 0 auto;
    }

    .welcome-banner .text .user-email {
        display: inline-block;
        margin-top: 0.5rem;
        padding: 0.3rem 1.2rem;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50px;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* Quick Stats */
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.2rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        border: 1px solid rgba(13, 69, 43, 0.04);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 24px rgba(13, 69, 43, 0.06);
    }

    .stat-card .stat-number {
        font-family: 'Outfit', sans-serif;
        font-size: 2rem;
        font-weight: 800;
        color: #0D452B;
    }

    .stat-card .stat-label {
        font-size: 0.85rem;
        color: #6B7A8A;
        margin-top: 0.2rem;
    }

    /* Logout Section */
    .logout-section {
        background: #fff;
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        border: 1px solid rgba(13, 69, 43, 0.04);
        max-width: 500px;
        margin: 0 auto;
    }

    .logout-section .logout-icon {
        font-size: 3rem;
        color: #dc2626;
        margin-bottom: 0.8rem;
    }

    .logout-section h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #1E1E2A;
        margin-bottom: 0.3rem;
    }

    .logout-section p {
        color: #6B7A8A;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .logout-section .btn-logout {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.8rem 2.5rem;
        background: #dc2626;
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
    }

    .logout-section .btn-logout:hover {
        background: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 38, 38, 0.25);
    }

    .logout-section .btn-logout:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* ============================================
    LOGOUT CONFIRMATION MODAL
    ============================================ */
    .logout-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .logout-modal.active {
        display: flex;
    }

    .logout-modal .modal-content {
        background: #fff;
        border-radius: 20px;
        padding: 2.5rem;
        max-width: 420px;
        width: 90%;
        text-align: center;
        animation: slideUp 0.4s ease;
        box-shadow: 0 24px 72px rgba(0, 0, 0, 0.15);
    }

    .logout-modal .modal-content .modal-icon {
        font-size: 3.5rem;
        color: #dc2626;
        margin-bottom: 0.8rem;
    }

    .logout-modal .modal-content h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: #1E1E2A;
        margin-bottom: 0.3rem;
    }

    .logout-modal .modal-content p {
        color: #6B7A8A;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .logout-modal .modal-content .modal-actions {
        display: flex;
        gap: 0.8rem;
        justify-content: center;
    }

    .logout-modal .modal-content .modal-actions .btn {
        padding: 0.7rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        min-width: 100px;
    }

    .logout-modal .modal-content .modal-actions .btn-cancel {
        background: #F8F6F0;
        color: #1E1E2A;
    }

    .logout-modal .modal-content .modal-actions .btn-cancel:hover {
        background: #E8E5DC;
    }

    .logout-modal .modal-content .modal-actions .btn-logout {
        background: #dc2626;
        color: #fff;
    }

    .logout-modal .modal-content .modal-actions .btn-logout:hover {
        background: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 38, 38, 0.25);
    }

    .logout-modal .modal-content .modal-actions .btn-logout:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    @keyframes slideUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .welcome-banner {
            padding: 1.8rem 1.5rem;
        }

        .welcome-banner .text h2 {
            font-size: 1.5rem;
        }

        .quick-stats {
            grid-template-columns: 1fr 1fr;
        }

        .logout-section {
            padding: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .welcome-banner {
            padding: 1.5rem 1rem;
        }

        .welcome-banner .text h2 {
            font-size: 1.2rem;
        }

        .welcome-banner .text p {
            font-size: 0.85rem;
        }

        .quick-stats {
            grid-template-columns: 1fr;
        }

        .logout-section .btn-logout {
            width: 100%;
            justify-content: center;
        }

        .logout-modal .modal-content {
            padding: 1.8rem;
        }

        .logout-modal .modal-content .modal-actions {
            flex-direction: column;
        }

        .logout-modal .modal-content .modal-actions .btn {
            width: 100%;
        }
    }
</style>

<!-- ==========================================
DASHBOARD
========================================== -->
<div class="dashboard-container">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="text">
            <h2>Welcome, {{ Auth::user()->first_name }}! 👋</h2>
            <p>You are logged in to your BuildWise Homeowner Dashboard.</p>
            <span class="user-email">
                <i class="fa-regular fa-envelope"></i> {{ Auth::user()->email }}
            </span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="stat-card">
            <div class="stat-number">{{ Auth::user()->created_at->diffForHumans() }}</div>
            <div class="stat-label">Member Since</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ Auth::user()->role_label }}</div>
            <div class="stat-label">Account Type</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ Auth::user()->is_verified ? '✓ Verified' : 'Pending' }}</div>
            <div class="stat-label">Verification Status</div>
        </div>
    </div>

    <!-- Logout Section -->
    <div class="logout-section">
        <div class="logout-icon">
            <i class="fa-regular fa-circle-question"></i>
        </div>
        <h3>Ready to Leave?</h3>
        <p>Click the button below to securely logout from your BuildWise account.</p>
        <button class="btn-logout" onclick="openLogoutModal()">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
    </div>
</div>

<!-- ==========================================
LOGOUT CONFIRMATION MODAL
========================================== -->
<div class="logout-modal" id="logoutModal">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fa-regular fa-circle-question"></i>
        </div>
        <h3>Logout Confirmation</h3>
        <p>Are you sure you want to logout? You'll need to login again to access your dashboard.</p>
        <div class="modal-actions">
            <button class="btn btn-cancel" onclick="closeLogoutModal()">
                <i class="fa-solid fa-xmark"></i> Cancel
            </button>
            <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout" id="logoutBtn">
                    <i class="fa-solid fa-right-from-bracket"></i> Yes, Logout
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // ==========================================
    // LOGOUT FUNCTIONALITY
    // ==========================================

    // Open logout modal
    function openLogoutModal() {
        const modal = document.getElementById('logoutModal');
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    // Close logout modal
    function closeLogoutModal() {
        const modal = document.getElementById('logoutModal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLogoutModal();
        }
    });

    // Close modal on overlay click
    document.getElementById('logoutModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogoutModal();
        }
    });

    // Handle logout form submission
    document.getElementById('logoutForm')?.addEventListener('submit', function(e) {
        const btn = document.getElementById('logoutBtn');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging out...';
        btn.disabled = true;
        // Form will submit normally to the logout route
    });

    // ==========================================
    // EXPOSE LOGOUT FUNCTION TO GLOBAL SCOPE
    // ==========================================
    window.openLogoutModal = openLogoutModal;
    window.closeLogoutModal = closeLogoutModal;

    console.log('🏗️ Dashboard loaded successfully!');
    console.log('👤 User: {{ Auth::user()->full_name }}');
    console.log('📧 Email: {{ Auth::user()->email }}');
    console.log('🎭 Role: {{ Auth::user()->role_label }}');
</script>
