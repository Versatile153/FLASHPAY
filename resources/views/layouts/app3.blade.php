<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Farm Marketing Ads</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" type="image/png" href="https://i.imgur.com/DIpVGXw.png">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <style>
        :root {
            --primary:    #F26A00;
            --primary-d:  #d55a00;
            --secondary:  #551A8A;
            --bg-light:   #f9faff;
            --bg-dark:    #1e1635;
            --card:       #ffffff;
            --card-dark:  #2a2147;
            --text:       #1f2937;
            --text-light: #4b5563;
            --text-dark:  #e5e7eb;
            --border:     #e2e8f0;
            --shadow-sm:  0 3px 12px rgba(0,0,0,0.07);
            --shadow-md:  0 8px 24px rgba(0,0,0,0.11);
            --radius-lg:  16px;
            --radius:     12px;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', system-ui, sans-serif;
            background: var(--bg-light);
            color: var(--text);
            line-height: 1.6;
            font-size: 15px;
            min-height: 100vh;
        }

        body.night-mode {
            background: var(--bg-dark);
            color: var(--text-dark);
        }

        .container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Top Navbar */
        .top-navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.8rem;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
        }

        body.night-mode .top-navbar {
            background: var(--secondary);
            border-bottom-color: #3a2a5e;
        }

        .top-navbar .logo img {
            height: 46px;
            width: auto;
            display: block;
        }

        .top-navbar .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
        }

        .top-navbar .hamburger span {
            width: 28px;
            height: 3px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        body.night-mode .top-navbar .hamburger span {
            background: white;
        }

        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(6px, 6px); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(6px, -6px); }

        .top-navbar .right {
            display: flex;
            align-items: center;
            gap: 1.3rem;
        }

        .night-toggle {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 0.6rem 1.3rem;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.22s;
        }

        .night-toggle:hover {
            background: #3e1366;
            transform: translateY(-1px);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 72px;
            left: 0;
            bottom: 0;
            width: 268px;
            background: white;
            border-right: 1px solid var(--border);
            padding: 2rem 1.2rem 2.5rem;
            overflow-y: auto;
            transition: transform 0.35s ease, width 0.3s ease;
            z-index: 900;
        }

        body.night-mode .sidebar {
            background: var(--card-dark);
            border-right-color: #3a2a5e;
        }

        .sidebar.collapsed {
            width: 80px;
            padding: 2rem 0.7rem 2.5rem;
        }

        .sidebar.collapsed .sidebar-toggle i { transform: rotate(180deg); }

        .sidebar ul { list-style: none; }

        .sidebar ul li { margin: 0.4rem 0; }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.95rem 1.2rem;
            color: var(--text);
            text-decoration: none;
            border-radius: var(--radius);
            font-weight: 500;
            font-size: 0.97rem;
            transition: all 0.22s;
        }

        body.night-mode .sidebar ul li a { color: var(--text-dark); }

        .sidebar ul li a:hover,
        .sidebar ul li.active a {
            background: var(--primary);
            color: white;
        }

        .sidebar ul li a i {
            font-size: 1.3rem;
            width: 26px;
            text-align: center;
        }

        .sidebar-toggle {
            width: 44px;
            height: 44px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.8rem;
            cursor: pointer;
            transition: all 0.25s;
        }

        .sidebar-toggle:hover { transform: scale(1.09); }

        /* Backdrop for mobile sidebar */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 800;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
        }

        .sidebar-backdrop.active {
            opacity: 1;
            pointer-events: all;
        }

        /* Main Content */
        .main-content {
            margin-left: 268px;
            padding: 92px 0 3.5rem;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded { margin-left: 80px; }

        /* Dashboard Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.8rem;
            margin-bottom: 2.5rem;
        }

        .welcome h1 {
            font-size: clamp(2rem, 4.8vw, 2.6rem);
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.4rem;
        }

        body.night-mode .welcome h1 { color: white; }

        .welcome p {
            color: var(--text-light);
            font-size: 1.08rem;
        }

        body.night-mode .welcome p { color: #cbd5e1; }

        /* Balance + Quick Actions */
        .header-right {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            flex-wrap: wrap;
        }

        .balance-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem 2rem;
            box-shadow: var(--shadow-md);
            min-width: 260px;
            text-align: center;
        }

        body.night-mode .balance-card { background: var(--card-dark); }

        .balance-card .amount {
            font-size: 2.1rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0.5rem 0 0.4rem;
        }

        .balance-card .label {
            font-size: 1rem;
            color: var(--text-light);
            font-weight: 500;
        }

        body.night-mode .balance-card .label { color: #94a3b8; }

        .quick-actions {
            position: relative;
        }

        .quick-actions-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.25s;
        }

        .quick-actions-btn:hover {
            background: var(--primary-d);
            transform: translateY(-2px);
        }

        .quick-actions-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            min-width: 220px;
            margin-top: 0.6rem;
            padding: 0.6rem 0;
            display: none;
            z-index: 20;
        }

        body.night-mode .quick-actions-dropdown { background: var(--card-dark); }

        .quick-actions-dropdown.active { display: block; }

        .quick-actions-dropdown a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.85rem 1.4rem;
            color: var(--text);
            text-decoration: none;
            font-size: 0.94rem;
            transition: all 0.2s;
        }

        body.night-mode .quick-actions-dropdown a { color: var(--text-dark); }

        .quick-actions-dropdown a:hover {
            background: rgba(242,106,0,0.08);
            color: var(--primary);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
            gap: 1.6rem;
            margin-bottom: 2.8rem;
        }

        .stat-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.6rem;
            box-shadow: var(--shadow-sm);
            border-left: 6px solid var(--primary);
            transition: all 0.28s ease;
        }

        body.night-mode .stat-card { background: var(--card-dark); }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .stat-card h3 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 0.7rem;
        }

        body.night-mode .stat-card h3 { color: #cbd5e1; }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .status-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            background: var(--primary);
            color: white;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Referral Section - WHITE BACKGROUND */
        .referral-section {
            background: white;
            color: #1f2937;
            border-radius: var(--radius-lg);
            padding: 2.5rem 2.2rem;
            box-shadow: var(--shadow-md);
            text-align: center;
            margin-bottom: 3rem;
            border: 1px solid rgba(242,106,0,0.15);
            position: relative;
            overflow: hidden;
        }

        body.night-mode .referral-section {
            background: var(--card-dark);
            color: var(--text-dark);
            border-color: rgba(242,106,0,0.25);
        }

        .referral-section h2 {
            font-size: 1.8rem;
            margin-bottom: 0.9rem;
            color: var(--primary);
        }

        body.night-mode .referral-section h2 {
            color: #ff8c00;
        }

        .referral-section .subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 1.8rem;
        }

        .referral-link-wrapper {
            max-width: 560px;
            margin: 0 auto 1.8rem;
            display: flex;
            gap: 1rem;
            position: relative;
        }

        .referral-link-wrapper input {
            flex: 1;
            padding: 1rem 1.4rem;
            border: none;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 1rem;
            background: rgba(242,106,0,0.08);
            color: #1f2937;
        }

        body.night-mode .referral-link-wrapper input {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .qr-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 58px;
            border-radius: var(--radius);
            font-size: 1.4rem;
            cursor: pointer;
            transition: background 0.22s;
        }

        .qr-btn:hover { background: var(--primary-d); }

        .btn-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }

        .btn-group .btn {
            background: var(--primary);
            color: white;
            padding: 0.85rem 1.6rem;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.24s;
            box-shadow: 0 3px 10px rgba(242,106,0,0.25);
        }

        .btn-group .btn:hover {
            background: var(--primary-d);
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .top-navbar .hamburger { display: flex; }
            .sidebar {
                transform: translateX(-100%);
                width: 300px;
                box-shadow: 4px 0 25px rgba(0,0,0,0.25);
            }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0 !important; padding-top: 100px; }
        }

        @media (max-width: 768px) {
            .dashboard-header { flex-direction: column; text-align: center; }
            .header-right { flex-direction: column; width: 100%; }
            .balance-card { min-width: auto; width: 100%; max-width: 380px; margin: 0 auto; }
            .stats-grid { grid-template-columns: 1fr; }
            .referral-link-wrapper { flex-direction: column; }
            .referral-link-wrapper input { text-align: center; }
            .btn-group { flex-direction: column; }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <!-- Top Navbar -->
    <nav class="top-navbar">
      <div class="logo">
    <a href="/">
        <img src="https://i.imgur.com/0G0craC.png" alt="Digital Online Products Logo" style="height:100px;">
    </a>
</div>

        <div class="hamburger" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

       <div class="right">
   
    <button class="night-toggle" id="nightToggle">
        <i class="fa-solid fa-moon"></i>
    </button>
</div>
    </nav>

    <!-- Mobile Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-angle-double-left"></i>
        </button>

        <ul>
            <li class="active"><a href="/home"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="/instapadi/profile"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li><a href="/deposit"><i class="fas fa-donate"></i><span>Add Funds</span></a></li>
            <li><a href="/advertise"><i class="fas fa-box"></i><span>Product Sale</span></a></li>
            <li><a href="/wallets"><i class="fas fa-wallet"></i><span>Wallets</span></a></li>
            <li><a href="/withdraw"><i class="fas fa-money-check-alt"></i><span>Withdrawal</span></a></li>
            <li><a href="/user/roi"><i class="fas fa-box"></i><span>User ROI</span></a></li>
            
            <li><a href="/affiliates"><i class="fas fa-box"></i><span>Referals</span></a></li>
           
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </li>
        </ul>
    </aside>
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        @yield('content')
    </main>

     <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const nightToggle       = document.getElementById('nightToggle');
            const sidebar           = document.getElementById('sidebar');
            const sidebarToggle     = document.getElementById('sidebarToggle');
            const mainContent       = document.getElementById('mainContent');
            const menuToggle        = document.getElementById('menuToggle');
            const sidebarBackdrop   = document.getElementById('sidebarBackdrop');
            const quickBtn          = document.querySelector('.quick-actions-btn');
            const quickDropdown     = document.querySelector('.quick-actions-dropdown');

            // Night mode
            nightToggle.addEventListener('click', () => {
                document.body.classList.toggle('night-mode');
                nightToggle.textContent = document.body.classList.contains('night-mode') ? 'Day' : 'Night';
            });

            // Desktop sidebar collapse
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            });

            // Mobile menu toggle
            menuToggle.addEventListener('click', () => {
                menuToggle.classList.toggle('active');
                sidebar.classList.toggle('active');
                sidebarBackdrop.classList.toggle('active');
            });

            // Close mobile sidebar on backdrop click
            sidebarBackdrop.addEventListener('click', () => {
                menuToggle.classList.remove('active');
                sidebar.classList.remove('active');
                sidebarBackdrop.classList.remove('active');
            });

            // Close mobile sidebar when clicking a link
            document.querySelectorAll('.sidebar a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 992) {
                        menuToggle.classList.remove('active');
                        sidebar.classList.remove('active');
                        sidebarBackdrop.classList.remove('active');
                    }
                });
            });

            // Quick Actions Dropdown
            quickBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                quickDropdown.classList.toggle('active');
            });

            document.addEventListener('click', (e) => {
                if (!quickBtn.contains(e.target) && !quickDropdown.contains(e.target)) {
                    quickDropdown.classList.remove('active');
                }
            });

            // Session messages
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Success', text: "{{ session('success') }}", timer: 2200, showConfirmButton: false });
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Error', text: "{{ session('error') }}", timer: 2200, showConfirmButton: false });
            @endif
        });

        function copyReferralLink() {
            const el = document.getElementById('referralLink');
            el.select();
            navigator.clipboard.writeText(el.value).then(() => {
                Swal.fire({ icon: 'success', title: 'Copied!', timer: 1400, showConfirmButton: false });
            }).catch(() => {
                Swal.fire({ icon: 'error', title: 'Failed', timer: 1800 });
            });
        }

        function showQRCode() {
            const div = document.getElementById('qrCode');
            const img = document.getElementById('qrImage');
            const link = document.getElementById('referralLink').value;
            const isVisible = div.style.display !== 'none';

            if (isVisible) {
                div.style.display = 'none';
            } else {
                img.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(link)}`;
                div.style.display = 'block';
            }
        }
    </script>
    <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/69beeb6290b2fa1c403644ff/1jk8sev8f';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

<!-- Scroll Up Button -->
<button id="scrollUpBtn">↑</button>

<style>
#scrollUpBtn {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 50px;
    border: none;
    border-radius: 50%;
    background: #f26a00;
    color: #fff;
    font-size: 24px;
    cursor: pointer;
    display: none; /* hidden by default */
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

#scrollUpBtn:hover {
    background: #d95e00;
}
</style>

<script>
const btn = document.getElementById("scrollUpBtn");

window.onscroll = function () {
    btn.style.display = window.scrollY > 200 ? "block" : "none";
};

btn.onclick = function () {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
};
</script>
</body>
</html>