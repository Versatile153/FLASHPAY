
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TEKTAWA WMS | Admin Portal</title>

    <!-- Same favicon as landing page -->
    <link rel="icon" type="image/png" href="https://i.imgur.com/ucPp5v7.jpeg">
    <link rel="shortcut icon" href="https://i.imgur.com/ucPp5v7.jpeg">
    <link rel="apple-touch-icon" href="https://i.imgur.com/ucPp5v7.jpeg">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1A3A8A',
                        secondary: '#2B5FC9',
                        accent: '#4A8CE5',
                        brandYellow: '#FBBB02',
                        brandDark: '#0B1A3A',
                        brandLight: '#E8F0FE',
                        adminPurple: '#7C3AED',
                    },
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Clash+Grotesk:wght@400;500;600;700;800;900&family=Satoshi:wght@400;500;700;900&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Satoshi', system-ui, sans-serif;
            background: #F1F5F9;
            overflow-x: hidden;
        }
        h1, h2, h3, .font-clash {
            font-family: 'Clash Grotesk', system-ui, sans-serif;
        }

        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0B1A3A;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease;
        }
        .preloader.fade-out { opacity: 0; visibility: hidden; }
        .preloader-ring {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(251,187,2,0.15);
            border-top: 3px solid #FBBB02;
            border-radius: 50%;
            margin: 0 auto 15px;
            animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .sidebar {
            position: fixed;
            top: 0;
            left: -100%;
            width: 85%;
            max-width: 280px;
            height: 100vh;
            background: #FFFFFF;
            z-index: 1000;
            transition: left 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 4px 0 20px rgba(0,0,0,0.04);
            overflow-y: auto;
            border-right: 1px solid #E8EEF4;
        }
        .sidebar.open { left: 0; }
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(2px);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s;
        }
        .sidebar-overlay.active { opacity: 1; visibility: visible; }

        .mobile-menu-toggle {
            position: fixed;
            top: 14px;
            left: 14px;
            z-index: 1001;
            background: #FFFFFF;
            border-radius: 10px;
            padding: 10px 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            cursor: pointer;
            display: none;
            border: 1px solid #E8EEF4;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #FFFFFF;
            border-top: 1px solid #E8EEF4;
            display: none;
            justify-content: space-around;
            padding: 6px 12px 18px;
            z-index: 998;
        }
        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 30px;
            color: #94A3B8;
            font-size: 10px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .bottom-nav-item i { font-size: 18px; }
        .bottom-nav-item.active { color: #1A3A8A; background: #E8EEF4; }
        .bottom-nav-item.logout { background: #FEE2E2; color: #EF4444; }

        @media (max-width: 768px) {
            .bottom-nav { display: flex; }
            .mobile-menu-toggle { display: flex; }
            .main-content { padding-bottom: 76px !important; }
            .main-header-padding { padding-left: 70px !important; }
        }

        @media (min-width: 769px) {
            .sidebar { position: relative; left: 0 !important; width: 280px; }
            .close-sidebar, .mobile-menu-toggle, .bottom-nav { display: none !important; }
            .main-content { flex: 1; }
        }

        .close-sidebar {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 30px;
            height: 30px;
            background: #F1F5F9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .close-sidebar:hover { background: #E2E8F0; }

        .nav-item {
            transition: all 0.2s;
            border-radius: 10px;
            cursor: pointer;
            position: relative;
        }
        .nav-item:hover { background: #F1F5F9; transform: translateX(4px); }
        .nav-item.active { background: #E8EEF4; color: #1A3A8A; font-weight: 600; }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            width: 3px;
            height: 60%;
            background: #1A3A8A;
            border-radius: 0 4px 4px 0;
            top: 20%;
        }

        .stat-card {
            transition: all 0.2s ease;
            border-radius: 16px;
            cursor: pointer;
            background: #FFFFFF;
            border: 1px solid #E8EEF4;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            border-color: #1A3A8A;
        }

        .btn-primary {
            background: #1A3A8A;
            transition: all 0.2s;
            color: #FFFFFF;
            border: none;
        }
        .btn-primary:hover {
            background: #0F2A6A;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26,58,138,0.2);
        }

        .btn-yellow {
            background: #FBBB02;
            color: #0B1A3A;
            transition: all 0.2s;
            border: none;
        }
        .btn-yellow:hover {
            background: #D4A002;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(251,187,2,0.25);
        }

        .btn-outline {
            background: transparent;
            color: #1A3A8A;
            border: 1.5px solid #1A3A8A;
            transition: all 0.2s;
        }
        .btn-outline:hover {
            background: #1A3A8A;
            color: #FFFFFF;
        }

        .gradient-text {
            background: linear-gradient(135deg, #1A3A8A, #2B5FC9, #FBBB02);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(2px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }

        .modal-content {
            background: #FFFFFF;
            border-radius: 16px;
            max-width: 480px;
            width: 100%;
            margin: 0 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            border: 1px solid #E8EEF4;
            padding: 28px 32px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .input-solid {
            background: #F8FAFC;
            border: 1.5px solid #E8EEF4;
            border-radius: 10px;
            padding: 10px 14px;
            width: 100%;
            transition: all 0.2s;
            color: #1E293B;
            font-family: 'Satoshi', sans-serif;
            font-size: 0.9rem;
        }
        .input-solid:focus {
            border-color: #1A3A8A;
            outline: none;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(26,58,138,0.05);
        }
        .input-solid::placeholder { color: #94A3B8; }

        .loading-spinner {
            width: 22px;
            height: 22px;
            border: 2px solid rgba(26,58,138,0.12);
            border-top-color: #1A3A8A;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .staff-card, .request-card, .task-card-item {
            transition: all 0.15s;
            border-radius: 10px;
            border: 1px solid #E8EEF4;
            background: #FFFFFF;
        }
        .staff-card:hover, .request-card:hover, .task-card-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: #1A3A8A;
        }

        .department-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }
        .badge-dev { background: #E0E7FF; color: #4338CA; }
        .badge-design { background: #FCE7F3; color: #BE185D; }
        .badge-marketing { background: #FEF3C7; color: #B45309; }
        .badge-sales { background: #D1FAE5; color: #047857; }
        .badge-support { background: #DBEAFE; color: #1E40AF; }
        .badge-hr { background: #EDE9FE; color: #6D28D9; }
        .badge-finance { background: #CCFBF1; color: #0F766E; }
        .badge-admin { background: #E9D5FF; color: #6B21A5; }
        .badge-default { background: #F3F4F6; color: #374151; }

        .status-badge {
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }
        .status-pending { background: #FEF3C7; color: #D97706; }
        .status-progress { background: #DBEAFE; color: #2563EB; }
        .status-completed { background: #D1FAE5; color: #059669; }

        .fc { font-family: 'Satoshi', system-ui, sans-serif; }
        .fc-toolbar-title { font-size: 1.1rem !important; font-weight: 700 !important; }
        select[multiple] option:checked { background: #1A3A8A linear-gradient(0deg, #1A3A8A, #1A3A8A); color: white; }

        .hover-lift:hover { transform: translateY(-2px); transition: all 0.2s; }

        .logo-image {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 10px;
            border: 2px solid rgba(251,187,2,0.12);
        }
        @media (max-width: 640px) {
            .logo-image { width: 34px; height: 34px; }
        }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #1A3A8A; border-radius: 10px; }

        .progress-track {
            background: #E8EEF4;
            border-radius: 100px;
            overflow: hidden;
            height: 6px;
        }
        .progress-fill {
            height: 100%;
            border-radius: 100px;
            transition: width 0.6s ease;
            background: #1A3A8A;
        }
    </style>
</head>
<body>

<!-- Preloader -->
<div id="preloader" class="preloader">
    <div class="text-center">
        <div class="preloader-ring"></div>
        <p class="text-white/60 text-sm mt-3 font-satoshi">Loading Admin Portal...</p>
    </div>
</div>

<!-- Mobile Menu Toggle -->
<button onclick="toggleSidebar()" class="mobile-menu-toggle shadow-sm">
    <i class="fas fa-bars text-primary text-lg"></i>
</button>
<div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar">
        <div class="close-sidebar" onclick="closeSidebar()"><i class="fas fa-times text-gray-500"></i></div>
        <div class="px-5 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <img src="https://i.imgur.com/ucPp5v7.jpeg" alt="TEKTAWA" class="logo-image shadow-sm">
                <div>
                    <h1 class="text-lg font-extrabold font-clash text-[#1A3A8A]">TEKTAWA</h1>
                    <p class="text-[10px] text-gray-400 font-satoshi">Admin Portal</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-3 py-2 space-y-0.5">
            <a href="#" onclick="loadDashboard(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="dashboard">
                <i class="fas fa-tachometer-alt w-4 text-[#1A3A8A]"></i><span class="text-sm">Dashboard</span>
            </a>
            <a href="#" onclick="loadStaff(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="staff">
                <i class="fas fa-users w-4 text-[#2B5FC9]"></i><span class="text-sm">Staff Management</span>
            </a>
            <a href="#" onclick="loadTaskRequests(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="requests">
                <i class="fas fa-clipboard-list w-4 text-[#FBBB02]"></i><span class="text-sm">Task Requests</span>
            </a>
            <a href="#" onclick="loadStaffFeedback(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="feedback">
                <i class="fas fa-comment-dots w-4 text-pink-500"></i><span class="text-sm">Staff Feedback</span>
            </a>
            <a href="#" onclick="loadClarifications(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="clarifications">
                <i class="fas fa-question-circle w-4 text-purple-500"></i><span class="text-sm">Clarifications</span>
            </a>
            <a href="#" onclick="loadAssignTask(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="assign">
                <i class="fas fa-tasks w-4 text-emerald-500"></i><span class="text-sm">Assign Tasks</span>
            </a>
            <a href="#" onclick="loadProjects(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="projects">
                <i class="fas fa-project-diagram w-4 text-cyan-500"></i><span class="text-sm">Projects</span>
            </a>
            <a href="#" onclick="loadMeetings(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="meetings">
                <i class="fas fa-calendar-check w-4 text-[#7C3AED]"></i><span class="text-sm">Schedule Meeting</span>
            </a>
            <a href="#" onclick="loadCommunications(); return false;" class="nav-item flex items-center gap-3 px-4 py-2.5 text-gray-600 font-satoshi" data-page="comms">
                <i class="fas fa-envelope w-4 text-orange-500"></i><span class="text-sm">Communications</span>
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100">
            <div class="bg-[#F8FAFC] rounded-xl p-3 mb-3">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->full_name) }}&background=1A3A8A&color=fff&bold=true&size=36" class="w-9 h-9 rounded-full ring-2 ring-white">
                    <div>
                        <p class="text-sm font-bold truncate font-satoshi text-[#1E293B]">{{ Auth::user()->full_name }}</p>
                        <p class="text-[10px] text-gray-500 font-satoshi">Administrator</p>
                    </div>
                </div>
            </div>
            <a href="/dashboard" class="w-full bg-[#F8FAFC] hover:bg-[#F1F5F9] text-gray-700 py-2 rounded-xl text-sm font-medium flex items-center justify-center gap-2 mb-2 transition font-satoshi">
                <i class="fas fa-arrow-left"></i> Back to Staff Dashboard
            </a>
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">@csrf
                <button type="submit" class="w-full bg-[#FEE2E2] hover:bg-[#FECACA] text-[#EF4444] py-2 rounded-xl text-sm font-medium flex items-center justify-center gap-2 transition font-satoshi">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content flex-1 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 sticky top-0 z-10">
            <div class="px-4 sm:px-6 lg:px-7 py-3 main-header-padding">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#1E293B] font-clash" id="pageTitle">Admin Dashboard</h2>
                    <p class="text-gray-400 text-xs sm:text-sm mt-0.5 font-satoshi" id="pageSubtitle">Manage team, tasks, and communications</p>
                </div>
            </div>
        </header>

        <!-- Loading Indicator -->
        <div id="loadingIndicator" class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-50 hidden">
            <div class="bg-white rounded-xl p-4 shadow-lg flex gap-3 border border-gray-100">
                <div class="loading-spinner"></div>
                <span class="text-gray-600 font-satoshi">Loading...</span>
            </div>
        </div>

        <!-- Content Sections -->
        <div id="dashboardContent" class="p-4 sm:p-6 md:p-7"></div>
        <div id="staffContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="requestsContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="feedbackContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="clarificationsContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="assignContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="projectsContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="meetingsContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
        <div id="commsContent" class="p-4 sm:p-6 md:p-7 hidden"></div>
    </main>
</div>

<!-- Bottom Navigation -->
<div class="bottom-nav" id="bottomNav">
    <div class="bottom-nav-item active" data-nav="dashboard" onclick="loadDashboard()"><i class="fas fa-tachometer-alt"></i><span>Home</span></div>
    <div class="bottom-nav-item" data-nav="staff" onclick="loadStaff()"><i class="fas fa-users"></i><span>Staff</span></div>
    <div class="bottom-nav-item" data-nav="requests" onclick="loadTaskRequests()"><i class="fas fa-clipboard-list"></i><span>Requests</span></div>
    <div class="bottom-nav-item" data-nav="assign" onclick="loadAssignTask()"><i class="fas fa-tasks"></i><span>Assign</span></div>
    <div class="bottom-nav-item" data-nav="projects" onclick="loadProjects()"><i class="fas fa-project-diagram"></i><span>Projects</span></div>
</div>

<!-- ===== MODALS ===== -->

<!-- Assign Task Modal -->
<div id="assignTaskModal" class="modal">
    <div class="modal-content animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]">Assign Task to Staff</h3>
            <button onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <form id="assignTaskForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Select Staff (Multiple) *</label>
                <select id="assignStaffIds" multiple required class="input-solid h-32"></select>
                <p class="text-xs text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple</p>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Task Title *</label>
                <input type="text" id="assignTitle" required class="input-solid" placeholder="Enter task title">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Description</label>
                <textarea id="assignDesc" rows="2" class="input-solid" placeholder="Describe the task"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="text-sm font-semibold font-satoshi text-[#1E293B]">Priority</label>
                    <select id="assignPriority" class="input-solid">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-semibold font-satoshi text-[#1E293B]">Due Date</label>
                    <input type="date" id="assignDueDate" class="input-solid">
                </div>
            </div>
            <button type="submit" class="btn-primary w-full py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 font-satoshi">
                <i class="fas fa-paper-plane"></i> Assign Task
            </button>
        </form>
    </div>
</div>

<!-- Assign Staff to Project Modal -->
<div id="assignProjectStaffModal" class="modal">
    <div class="modal-content animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]">Assign Staff to Project</h3>
            <button onclick="closeAssignProjectStaffModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <form id="assignProjectStaffForm">
            @csrf
            <input type="hidden" id="assignProjectId">
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Select Staff to Assign *</label>
                <select id="assignProjectStaffIds" multiple required class="input-solid h-32"></select>
                <p class="text-xs text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple</p>
            </div>
            <button type="submit" class="btn-primary w-full py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 font-satoshi">
                <i class="fas fa-user-plus"></i> Assign to Project
            </button>
        </form>
    </div>
</div>

<!-- Staff Profile Modal -->
<div id="staffProfileModal" class="modal">
    <div class="modal-content animate-fade-in" style="max-width: 560px;">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]" id="profileName">Staff Profile</h3>
            <button onclick="closeStaffProfileModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <div id="profileContent"></div>
    </div>
</div>

<!-- Create Project Modal -->
<div id="projectModal" class="modal">
    <div class="modal-content animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]">Create New Project</h3>
            <button onclick="closeProjectModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <form id="createProjectForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Project Name *</label>
                <input type="text" id="projectName" required class="input-solid" placeholder="Enter project name">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Project Code *</label>
                <input type="text" id="projectCode" required class="input-solid" placeholder="e.g. PRJ-001">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Description</label>
                <textarea id="projectDesc" rows="2" class="input-solid" placeholder="Describe the project"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Department</label>
                <select id="projectDepartment" class="input-solid">
                    <option value="">Select Department</option>
                    <option value="development">Development</option>
                    <option value="design">Design</option>
                    <option value="marketing">Marketing</option>
                    <option value="sales">Sales</option>
                    <option value="support">Support</option>
                    <option value="hr">Human Resources</option>
                    <option value="finance">Finance</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="text-sm font-semibold font-satoshi text-[#1E293B]">Start Date</label>
                    <input type="date" id="projectStartDate" class="input-solid">
                </div>
                <div>
                    <label class="text-sm font-semibold font-satoshi text-[#1E293B]">End Date</label>
                    <input type="date" id="projectEndDate" class="input-solid">
                </div>
            </div>
            <button type="submit" class="btn-primary w-full py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 font-satoshi">
                <i class="fas fa-plus-circle"></i> Create Project
            </button>
        </form>
    </div>
</div>

<!-- Answer Clarification Modal -->
<div id="answerModal" class="modal">
    <div class="modal-content animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]">Answer Clarification Request</h3>
            <button onclick="closeAnswerModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <form id="answerForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Question</label>
                <textarea id="answerQuestion" readonly rows="2" class="input-solid bg-[#F1F5F9] text-gray-600 cursor-not-allowed"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Your Answer *</label>
                <textarea id="answerText" rows="3" required class="input-solid" placeholder="Provide a clear answer..."></textarea>
            </div>
            <input type="hidden" id="answerClarificationId">
            <button type="submit" class="btn-primary w-full py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 font-satoshi">
                <i class="fas fa-paper-plane"></i> Submit Answer
            </button>
        </form>
    </div>
</div>

<!-- Email Modal -->
<div id="emailModal" class="modal">
    <div class="modal-content animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]">Send Email to Staff</h3>
            <button onclick="closeEmailModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <form id="emailForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">To</label>
                <input type="text" id="emailTo" readonly class="input-solid bg-[#F1F5F9] text-gray-600 cursor-not-allowed">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Subject *</label>
                <input type="text" id="emailSubject" required class="input-solid" placeholder="Email subject">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Message *</label>
                <textarea id="emailMessage" rows="4" required class="input-solid" placeholder="Write your message..."></textarea>
            </div>
            <button type="submit" class="btn-primary w-full py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 font-satoshi">
                <i class="fas fa-envelope"></i> Send Email
            </button>
        </form>
    </div>
</div>

<!-- Schedule Meeting Modal -->
<div id="meetingModal" class="modal">
    <div class="modal-content animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold font-clash text-[#1E293B]">Schedule Meeting</h3>
            <button onclick="closeMeetingModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-lg"></i></button>
        </div>
        <form id="meetingForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Title *</label>
                <input type="text" id="meetingTitle" required class="input-solid" placeholder="Meeting title">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Date & Time *</label>
                <input type="datetime-local" id="meetingDateTime" required class="input-solid">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Duration (minutes)</label>
                <select id="meetingDuration" class="input-solid">
                    <option value="15">15 min</option>
                    <option value="30" selected>30 min</option>
                    <option value="45">45 min</option>
                    <option value="60">1 hour</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Invite Staff (Multiple)</label>
                <select id="meetingAttendees" multiple class="input-solid h-24"></select>
                <p class="text-xs text-gray-400 mt-1">Hold Ctrl/Cmd to select multiple</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Location / Link</label>
                <input type="text" id="meetingLocation" class="input-solid" placeholder="Zoom link, Google Meet, or Office room">
            </div>
            <button type="submit" class="btn-primary w-full py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 font-satoshi">
                <i class="fas fa-calendar-plus"></i> Schedule Meeting
            </button>
        </form>
    </div>
</div>

<!-- Call Modal -->
<div id="callModal" class="modal">
    <div class="bg-white rounded-xl p-6 max-w-sm w-full mx-4 shadow-xl border border-gray-100 text-center">
        <i class="fas fa-phone-alt text-4xl text-green-500 mb-3 block"></i>
        <h3 class="text-xl font-bold font-clash text-[#1E293B] mb-2">Call Staff</h3>
        <p class="text-gray-600 text-sm mb-4 font-satoshi" id="callStaffInfo">Calling...</p>
        <div class="flex gap-3 justify-center">
            <a id="callLink" href="#" target="_blank" class="btn-primary px-5 py-2 rounded-xl text-sm font-bold">Open Call</a>
            <button onclick="closeCallModal()" class="bg-[#F1F5F9] hover:bg-[#E2E8F0] px-5 py-2 rounded-xl text-sm font-semibold text-[#1E293B]">Cancel</button>
        </div>
    </div>
</div>

<script>
    // Preloader
    window.addEventListener('load', () => {
        setTimeout(() => {
            const p = document.getElementById('preloader');
            p.classList.add('fade-out');
            setTimeout(() => p.style.display = 'none', 400);
        }, 600);
    });

    let meetingsCalendar = null;
    let staffList = [];
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function toggleSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }
    document.querySelectorAll('.nav-item').forEach(el => el.addEventListener('click', () => { if(window.innerWidth <= 768) closeSidebar(); }));

    function showLoading() { document.getElementById('loadingIndicator').classList.remove('hidden'); }
    function hideLoading() { document.getElementById('loadingIndicator').classList.add('hidden'); }

    function setActiveNav(page) {
        document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
        document.querySelectorAll('.bottom-nav-item').forEach(i => i.classList.remove('active'));
        document.querySelector(`.nav-item[data-page="${page}"]`)?.classList.add('active');
        document.querySelector(`.bottom-nav-item[data-nav="${page}"]`)?.classList.add('active');
    }

    function escapeHtml(text) { if(!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }

    function getDepartmentBadgeClass(dept) {
        const deptMap = {
            'development': 'badge-dev', 'design': 'badge-design', 'marketing': 'badge-marketing',
            'sales': 'badge-sales', 'support': 'badge-support', 'hr': 'badge-hr',
            'finance': 'badge-finance', 'product': 'badge-dev', 'quality': 'badge-default'
        };
        return deptMap[dept?.toLowerCase()] || 'badge-default';
    }

    // ============ DASHBOARD ============
    async function loadDashboard() {
        setActiveNav('dashboard'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('dashboardContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Admin Dashboard';

        try {
            const response = await fetch('/admin/stats');
            const stats = await response.json();

            document.getElementById('dashboardContent').innerHTML = `
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="stat-card p-5 hover-lift">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wider font-satoshi">Total Staff</p>
                                <p class="text-3xl font-bold mt-1 font-clash text-[#1E293B]">${stats.total_staff || 0}</p>
                            </div>
                            <div class="bg-[#1A3A8A]/10 p-3 rounded-xl"><i class="fas fa-users text-[#1A3A8A] text-lg"></i></div>
                        </div>
                    </div>
                    <div class="stat-card p-5 hover-lift">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wider font-satoshi">Active Tasks</p>
                                <p class="text-3xl font-bold mt-1 font-clash text-[#1E293B]">${stats.total_tasks || 0}</p>
                            </div>
                            <div class="bg-amber-50 p-3 rounded-xl"><i class="fas fa-tasks text-amber-500 text-lg"></i></div>
                        </div>
                    </div>
                    <div class="stat-card p-5 hover-lift">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wider font-satoshi">Pending Requests</p>
                                <p class="text-3xl font-bold mt-1 font-clash text-[#1E293B]">${stats.pending_requests || 0}</p>
                            </div>
                            <div class="bg-[#FBBB02]/10 p-3 rounded-xl"><i class="fas fa-clock text-[#FBBB02] text-lg"></i></div>
                        </div>
                    </div>
                    <div class="stat-card p-5 hover-lift">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wider font-satoshi">Completed Tasks</p>
                                <p class="text-3xl font-bold mt-1 font-clash text-[#1E293B]">${stats.completed_tasks || 0}</p>
                            </div>
                            <div class="bg-green-50 p-3 rounded-xl"><i class="fas fa-check-circle text-green-500 text-lg"></i></div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100"><h3 class="font-semibold text-gray-700 mb-3 font-clash">Task Distribution</h3><canvas id="taskDistChart" height="180"></canvas></div>
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100"><h3 class="font-semibold text-gray-700 mb-3 font-clash">Weekly Task Completion</h3><canvas id="weeklyChart" height="180"></canvas></div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 font-semibold font-clash text-[#1E293B]"><i class="fas fa-clock text-[#1A3A8A] mr-2"></i>Recent Activity</div>
                    <div id="recentActivity" class="p-4 text-center text-gray-400 font-satoshi">Dashboard ready</div>
                </div>
            `;

            const ctx = document.getElementById('taskDistChart')?.getContext('2d');
            if(ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'In Progress', 'Completed'],
                        datasets: [{
                            data: [45, 30, 25],
                            backgroundColor: ['#F59E0B', '#3B82F6', '#10B981'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { font: { size: 11, family: 'Satoshi' }, usePointStyle: true, padding: 20 }
                            }
                        }
                    }
                });
            }
        } finally { hideLoading(); }
    }

    // ============ STAFF MANAGEMENT ============
    async function loadStaff() {
        setActiveNav('staff'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('staffContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Staff Management';

        try {
            const response = await fetch('/admin/staff');
            const staff = await response.json();
            staffList = staff;

            document.getElementById('staffContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                        <h3 class="font-bold text-[#1E293B] font-clash">All Staff Members (${staff.length})</h3>
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" id="staffSearch" placeholder="Search by name, department..." class="pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm w-64 focus:ring-2 focus:ring-[#1A3A8A] focus:border-transparent transition font-satoshi bg-[#F8FAFC]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="staffGrid"></div>
                </div>`;

            renderStaffGrid(staff);
            document.getElementById('staffSearch')?.addEventListener('input', (e) => {
                const search = e.target.value.toLowerCase();
                const filtered = staff.filter(s => s.name.toLowerCase().includes(search) || (s.department || '').toLowerCase().includes(search));
                renderStaffGrid(filtered);
            });
        } finally { hideLoading(); }
    }

    function renderStaffGrid(staff) {
        const grid = document.getElementById('staffGrid');
        if(!grid) return;
        grid.innerHTML = staff.map(s => `
            <div class="staff-card p-4">
                <div class="flex items-start gap-3 mb-3">
                    <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(s.name)}&background=1A3A8A&color=fff&size=48" class="w-12 h-12 rounded-full">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h4 class="font-bold text-[#1E293B] font-clash">${escapeHtml(s.name)}</h4>
                            <span class="department-badge ${s.role === 'admin' ? 'badge-admin' : getDepartmentBadgeClass(s.department)}">${s.role === 'admin' ? 'Admin' : (s.department || 'General')}</span>
                        </div>
                        <p class="text-xs text-gray-500 font-satoshi">${s.position || 'Staff Member'}</p>
                        <p class="text-xs text-gray-400 mt-1 font-satoshi"><i class="far fa-envelope mr-1"></i>${s.email}</p>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap mt-2">
                    <button onclick="viewStaffProfile('${s.id}', '${escapeHtml(s.name)}')" class="text-xs bg-[#E8EEF4] hover:bg-[#D1DDE9] text-[#1A3A8A] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-user-circle mr-1"></i>Profile</button>
                    <button onclick="sendEmailTo('${s.email}', '${escapeHtml(s.name)}')" class="text-xs bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#2563EB] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-envelope mr-1"></i>Email</button>
                    <button onclick="callStaff('${s.phone || 'N/A'}', '${escapeHtml(s.name)}')" class="text-xs bg-[#D1FAE5] hover:bg-[#A7F3D0] text-[#059669] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-phone mr-1"></i>Call</button>
                    <button onclick="assignTaskTo('${s.id}', '${escapeHtml(s.name)}')" class="text-xs bg-[#EDE9FE] hover:bg-[#DDD6FE] text-[#7C3AED] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-tasks mr-1"></i>Task</button>
                    ${s.role !== 'admin' ?
                        `<button onclick="makeAdmin(${s.id}, '${escapeHtml(s.name)}')" class="text-xs bg-[#FEF3C7] hover:bg-[#FDE68A] text-[#D97706] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-crown mr-1"></i>Make Admin</button>` :
                        `<button onclick="removeAdmin(${s.id}, '${escapeHtml(s.name)}')" class="text-xs bg-[#FEE2E2] hover:bg-[#FECACA] text-[#DC2626] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-user mr-1"></i>Remove Admin</button>`
                    }
                    ${s.is_active !== false ? '<span class="text-xs bg-green-100 text-green-600 px-2.5 py-1 rounded-full ml-auto font-satoshi">Active</span>' : '<span class="text-xs bg-red-100 text-red-600 px-2.5 py-1 rounded-full ml-auto font-satoshi">Inactive</span>'}
                </div>
                <div class="mt-2 text-xs text-gray-400 font-satoshi"><i class="fas fa-tasks mr-1"></i>${s.tasks_count || 0} tasks | <i class="fas fa-check-circle ml-2 mr-1"></i>${s.completed_count || 0} completed</div>
            </div>
        `).join('');
    }

    async function viewStaffProfile(staffId, staffName) {
        showLoading();
        try {
            const response = await fetch(`/admin/staff/${staffId}/tasks`);
            const tasks = await response.json();

            const pendingTasks = tasks.filter(t => t.status === 'pending');
            const inProgressTasks = tasks.filter(t => t.status === 'in-progress');
            const completedTasks = tasks.filter(t => t.status === 'completed');

            document.getElementById('profileName').innerHTML = `${staffName}'s Profile`;
            document.getElementById('profileContent').innerHTML = `
                <div class="space-y-4">
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-[#FEF3C7] p-3 rounded-xl text-center"><p class="text-2xl font-bold text-[#D97706] font-clash">${pendingTasks.length}</p><p class="text-xs text-gray-600 font-satoshi">Pending</p></div>
                        <div class="bg-[#DBEAFE] p-3 rounded-xl text-center"><p class="text-2xl font-bold text-[#2563EB] font-clash">${inProgressTasks.length}</p><p class="text-xs text-gray-600 font-satoshi">In Progress</p></div>
                        <div class="bg-[#D1FAE5] p-3 rounded-xl text-center"><p class="text-2xl font-bold text-[#059669] font-clash">${completedTasks.length}</p><p class="text-xs text-gray-600 font-satoshi">Completed</p></div>
                    </div>
                    <div><h4 class="font-semibold text-[#1E293B] mb-2 font-clash">Assigned Tasks</h4><div class="divide-y border border-gray-100 rounded-xl max-h-64 overflow-y-auto">${tasks.length ? tasks.map(t => `
                        <div class="task-card-item p-3"><p class="font-medium text-[#1E293B] font-satoshi">${escapeHtml(t.title)}</p><div class="flex gap-2 mt-1 flex-wrap"><span class="text-xs px-2.5 py-0.5 rounded-full ${t.priority==='high'?'bg-red-100 text-red-600':t.priority==='medium'?'bg-amber-100 text-amber-600':'bg-green-100 text-green-600'} font-satoshi">${t.priority}</span><span class="status-badge ${t.status==='completed'?'status-completed':t.status==='in-progress'?'status-progress':'status-pending'} font-satoshi">${t.status}</span><span class="text-xs text-gray-400 font-satoshi">Due ${t.due_date || '—'}</span></div></div>
                    `).join('') : '<p class="text-center text-gray-400 py-4 font-satoshi">No tasks assigned</p>'}</div></div>
                    <div class="flex gap-2 pt-2"><button onclick="assignTaskTo('${staffId}', '${escapeHtml(staffName)}')" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-bold"><i class="fas fa-plus mr-1"></i>Assign New Task</button><button onclick="closeStaffProfileModal()" class="bg-[#F1F5F9] hover:bg-[#E2E8F0] px-4 py-2 rounded-lg text-sm font-satoshi">Close</button></div>
                </div>
            `;
            document.getElementById('staffProfileModal').classList.add('active');
        } finally { hideLoading(); }
    }

    function closeStaffProfileModal() { document.getElementById('staffProfileModal').classList.remove('active'); }

    async function makeAdmin(userId, userName) {
        const result = await Swal.fire({
            title: 'Make Admin?',
            text: `Are you sure you want to make ${userName} an administrator?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1A3A8A',
            confirmButtonText: 'Yes, Make Admin'
        });
        if(result.isConfirmed) {
            showLoading();
            try {
                const response = await fetch(`/admin/users/${userId}/toggle-role`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await response.json();
                if(data.success) {
                    Swal.fire('Success!', `${userName} is now an admin.`, 'success');
                    loadStaff();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch(e) { Swal.fire('Error', 'Something went wrong', 'error'); }
            hideLoading();
        }
    }

    async function removeAdmin(userId, userName) {
        const result = await Swal.fire({
            title: 'Remove Admin?',
            text: `Are you sure you want to remove admin privileges from ${userName}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Yes, Remove'
        });
        if(result.isConfirmed) {
            showLoading();
            try {
                const response = await fetch(`/admin/users/${userId}/toggle-role`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await response.json();
                if(data.success) {
                    Swal.fire('Success!', `${userName} is now a staff member.`, 'success');
                    loadStaff();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch(e) { Swal.fire('Error', 'Something went wrong', 'error'); }
            hideLoading();
        }
    }

    // ============ TASK REQUESTS ============
    async function loadTaskRequests() {
        setActiveNav('requests'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('requestsContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Task Requests';

        try {
            const response = await fetch('/admin/task-requests');
            let requests = await response.json();

            document.getElementById('requestsContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="mb-5"><h3 class="font-bold text-[#1E293B] font-clash">Staff Task Requests</h3><p class="text-sm text-gray-500 font-satoshi">Approve or reject task requests from staff members</p></div>
                    <div class="divide-y divide-gray-50">${requests.length ? requests.map(r => `
                        <div class="request-card p-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 flex-wrap mb-1"><span class="font-semibold text-[#1E293B] font-satoshi">${escapeHtml(r.staff_name)}</span><span class="text-xs px-2.5 py-0.5 rounded-full ${r.priority==='high'?'bg-red-100 text-red-600':r.priority==='medium'?'bg-amber-100 text-amber-600':'bg-green-100 text-green-600'} font-satoshi">${r.priority}</span><span class="text-xs text-gray-400 font-satoshi">Due: ${r.due_date || 'Not set'}</span></div>
                                    <p class="font-medium text-[#1E293B] font-satoshi">${escapeHtml(r.title)}</p>
                                    <p class="text-sm text-gray-500 font-satoshi">${escapeHtml(r.description || 'No description')}</p>
                                    ${r.reason ? `<p class="text-xs text-gray-400 mt-1 font-satoshi"><i class="fas fa-comment mr-1"></i>Reason: ${escapeHtml(r.reason)}</p>` : ''}
                                </div>
                                <div class="flex gap-2 ml-3"><button onclick="approveRequest(${r.id})" class="bg-[#059669] hover:bg-[#047857] text-white px-3 py-1.5 rounded-lg text-sm font-satoshi">Approve</button><button onclick="rejectRequest(${r.id})" class="bg-[#DC2626] hover:bg-[#B91C1C] text-white px-3 py-1.5 rounded-lg text-sm font-satoshi">Reject</button></div>
                            </div>
                        </div>
                    `).join('') : '<div class="p-10 text-center text-gray-400 font-satoshi">No pending task requests</div>'}</div>
                </div>`;
        } finally { hideLoading(); }
    }

    async function approveRequest(id) {
        const result = await Swal.fire({ title: 'Approve Request?', text: 'This will assign the task to the staff member.', icon: 'question', showCancelButton: true, confirmButtonColor: '#1A3A8A' });
        if(result.isConfirmed) {
            showLoading();
            const response = await fetch(`/admin/task-requests/${id}/approve`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ feedback: '' }) });
            const data = await response.json();
            if(data.success) { Swal.fire('Approved!', 'Task has been assigned.', 'success'); loadTaskRequests(); loadDashboard(); }
            else { Swal.fire('Error', data.message, 'error'); }
            hideLoading();
        }
    }

    async function rejectRequest(id) {
        const result = await Swal.fire({ title: 'Reject Request?', text: 'Enter feedback:', icon: 'warning', input: 'textarea', showCancelButton: true, confirmButtonColor: '#DC2626' });
        if(result.isConfirmed) {
            showLoading();
            const response = await fetch(`/admin/task-requests/${id}/reject`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ feedback: result.value }) });
            const data = await response.json();
            if(data.success) { Swal.fire('Rejected!', 'Task request rejected.', 'success'); loadTaskRequests(); }
            else { Swal.fire('Error', data.message, 'error'); }
            hideLoading();
        }
    }

    // ============ STAFF FEEDBACK ============
    async function loadStaffFeedback() {
        setActiveNav('feedback'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('feedbackContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Staff Feedback';

        try {
            const response = await fetch('/admin/task-feedback');
            const feedback = await response.json();

            document.getElementById('feedbackContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-bold text-[#1E293B] font-clash mb-4"><i class="fas fa-check-circle text-green-500 mr-2"></i>Task Status Updates</h3>
                    <div class="divide-y divide-gray-50">${feedback.data && feedback.data.length ? feedback.data.map(f => `
                        <div class="py-3">
                            <div class="flex justify-between flex-wrap gap-2">
                                <div>
                                    <p class="font-medium text-[#1E293B] font-satoshi">${escapeHtml(f.staff_name)}</p>
                                    <p class="text-sm text-gray-600 font-satoshi">Task: ${escapeHtml(f.task_title)}</p>
                                    <div class="flex gap-2 mt-1 flex-wrap">
                                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#D97706] font-satoshi">${f.old_status}</span>
                                        <i class="fas fa-arrow-right text-gray-400 mx-1"></i>
                                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-[#D1FAE5] text-[#059669] font-satoshi">${f.new_status}</span>
                                    </div>
                                    ${f.comments ? `<p class="text-xs text-gray-500 mt-1 font-satoshi">"${escapeHtml(f.comments)}"</p>` : ''}
                                </div>
                                <span class="text-xs text-gray-400 font-satoshi">${new Date(f.created_at).toLocaleString()}</span>
                            </div>
                        </div>
                    `).join('') : '<div class="text-center py-4 text-gray-400 font-satoshi">No feedback yet</div>'}</div>
                </div>`;
        } finally { hideLoading(); }
    }

    // ============ CLARIFICATIONS ============
    async function loadClarifications() {
        setActiveNav('clarifications'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('clarificationsContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Clarification Requests';

        try {
            const response = await fetch('/admin/clarification-requests');
            const requests = await response.json();

            document.getElementById('clarificationsContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-bold text-[#1E293B] font-clash mb-4"><i class="fas fa-question-circle text-blue-500 mr-2"></i>Pending Clarification Requests</h3>
                    <div class="divide-y divide-gray-50">${requests.data && requests.data.length ? requests.data.map(r => `
                        <div class="py-3">
                            <div class="flex justify-between items-start flex-wrap gap-2">
                                <div>
                                    <p class="font-medium text-[#1E293B] font-satoshi">${escapeHtml(r.staff_name)}</p>
                                    <p class="text-sm text-gray-600 font-satoshi">Task: ${escapeHtml(r.task_title)}</p>
                                    <p class="text-sm text-gray-700 mt-1 font-satoshi">Question: "${escapeHtml(r.question)}"</p>
                                </div>
                                <button onclick="answerClarification(${r.id}, '${escapeHtml(r.question)}')" class="btn-primary text-white px-3 py-1.5 rounded-lg text-sm font-satoshi">Answer</button>
                            </div>
                        </div>
                    `).join('') : '<div class="text-center py-4 text-gray-400 font-satoshi">No pending clarifications</div>'}</div>
                </div>`;
        } finally { hideLoading(); }
    }

    function answerClarification(id, question) {
        document.getElementById('answerQuestion').value = question;
        document.getElementById('answerClarificationId').value = id;
        document.getElementById('answerModal').classList.add('active');
    }
    function closeAnswerModal() { document.getElementById('answerModal').classList.remove('active'); document.getElementById('answerForm').reset(); }

    document.getElementById('answerForm')?.addEventListener('submit', async(e) => {
        e.preventDefault(); showLoading();
        const id = document.getElementById('answerClarificationId').value;
        await fetch(`/admin/clarification-requests/${id}/answer`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ answer: document.getElementById('answerText').value }) });
        closeAnswerModal(); loadClarifications(); Swal.fire('Answered!', 'Staff has been notified.', 'success'); hideLoading();
    });

    // ============ ASSIGN TASK ============
    async function loadAssignTask() {
        setActiveNav('assign'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('assignContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Assign Tasks';

        try {
            const response = await fetch('/admin/staff');
            const staff = await response.json();
            window.staffForAssign = staff;

            const tasksResponse = await fetch('/admin/tasks');
            const tasks = await tasksResponse.json();

            document.getElementById('assignContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
                        <h3 class="font-bold text-[#1E293B] font-clash">Assign New Task</h3>
                        <div class="flex gap-2 flex-wrap">
                            <button onclick="openAssignModal()" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-bold"><i class="fas fa-plus mr-1"></i>Assign Task</button>
                            <button onclick="sendBulkReminders()" class="bg-[#FEF3C7] hover:bg-[#FDE68A] text-[#D97706] px-4 py-2 rounded-lg text-sm font-satoshi"><i class="fas fa-bell mr-1"></i>Bulk Reminders</button>
                        </div>
                    </div>
                    <div class="mt-4"><h4 class="font-semibold text-[#1E293B] mb-3 font-clash">Assigned Tasks</h4><div id="assignedTasksList" class="divide-y divide-gray-50 border border-gray-100 rounded-xl max-h-96 overflow-y-auto">${tasks.map(task => `
                        <div class="p-3 border-b hover:bg-[#F8FAFC]">
                            <div class="flex justify-between items-start flex-wrap gap-2">
                                <div>
                                    <p class="font-medium text-[#1E293B] font-satoshi">${escapeHtml(task.title)}</p>
                                    <p class="text-sm text-gray-500 font-satoshi">Assigned to: ${escapeHtml(task.assignee)}</p>
                                    <div class="flex gap-2 mt-1 flex-wrap">
                                        <span class="text-xs px-2.5 py-0.5 rounded-full ${task.priority==='high'?'bg-red-100 text-red-600':task.priority==='medium'?'bg-amber-100 text-amber-600':'bg-green-100 text-green-600'} font-satoshi">${task.priority}</span>
                                        <span class="text-xs px-2.5 py-0.5 rounded-full ${task.status==='completed'?'bg-green-100 text-green-600':task.status==='in-progress'?'bg-blue-100 text-blue-600':'bg-gray-100 text-gray-600'} font-satoshi">${task.status}</span>
                                        ${task.due_date ? `<span class="text-xs text-gray-400 font-satoshi">Due: ${task.due_date}</span>` : ''}
                                    </div>
                                </div>
                                <button onclick="sendReminder(${task.id})" class="text-xs bg-[#EDE9FE] hover:bg-[#DDD6FE] text-[#7C3AED] px-3 py-1.5 rounded-lg font-satoshi"><i class="fas fa-bell mr-1"></i>Remind</button>
                            </div>
                        </div>
                    `).join('')}</div></div>
                </div>`;

            const staffSelect = document.getElementById('assignStaffIds');
            if(staffSelect) staffSelect.innerHTML = staff.map(s => `<option value="${s.id}">${s.name} (${s.department || 'Staff'})</option>`).join('');
        } finally { hideLoading(); }
    }

    async function sendReminder(taskId) {
        showLoading();
        try {
            const response = await fetch(`/admin/tasks/${taskId}/remind`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            });
            const data = await response.json();
            if(data.success) { Swal.fire('Reminder Sent!', 'Email notification sent.', 'success'); }
            else { Swal.fire('Error', data.message, 'error'); }
        } catch(e) { Swal.fire('Error', 'Something went wrong', 'error'); }
        hideLoading();
    }

    async function sendBulkReminders() {
        const result = await Swal.fire({ title: 'Send Bulk Reminders?', text: 'Send reminders for all overdue tasks.', icon: 'question', showCancelButton: true, confirmButtonColor: '#1A3A8A' });
        if(result.isConfirmed) {
            showLoading();
            const response = await fetch('/admin/tasks/bulk-remind', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken } });
            const data = await response.json();
            if(data.success) { Swal.fire('Sent!', `${data.sent_count} reminders sent.`, 'success'); }
            else { Swal.fire('Error', data.message, 'error'); }
            hideLoading();
        }
    }

    function openAssignModal() {
        if(window.staffForAssign) {
            const select = document.getElementById('assignStaffIds');
            if(select) select.innerHTML = window.staffForAssign.map(s => `<option value="${s.id}">${s.name} (${s.department || 'Staff'})</option>`).join('');
        }
        document.getElementById('assignTaskModal').classList.add('active');
    }
    function closeAssignModal() { document.getElementById('assignTaskModal').classList.remove('active'); document.getElementById('assignTaskForm').reset(); }
    function assignTaskTo(staffId) { openAssignModal(); setTimeout(() => { const select = document.getElementById('assignStaffIds'); if(select) Array.from(select.options).forEach(opt => { if(opt.value == staffId) opt.selected = true; }); }, 100); }

    document.getElementById('assignTaskForm')?.addEventListener('submit', async(e) => {
        e.preventDefault();
        const selectedStaff = Array.from(document.getElementById('assignStaffIds').selectedOptions).map(opt => opt.value);
        if(selectedStaff.length === 0) { Swal.fire('Error', 'Select at least one staff', 'error'); return; }
        showLoading();
        let success = 0;
        for(const staffId of selectedStaff) {
            const res = await fetch('/admin/assign-task', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ user_id: staffId, title: document.getElementById('assignTitle').value, description: document.getElementById('assignDesc').value, priority: document.getElementById('assignPriority').value, due_date: document.getElementById('assignDueDate').value }) });
            const data = await res.json();
            if(data.success) success++;
        }
        if(success > 0) { Swal.fire('Success!', `Assigned to ${success} staff.`, 'success'); closeAssignModal(); loadAssignTask(); loadDashboard(); }
        else { Swal.fire('Error', 'Failed to assign', 'error'); }
        hideLoading();
    });

    // ============ PROJECTS ============
    async function loadProjects() {
        setActiveNav('projects'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('projectsContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Projects';

        try {
            const response = await fetch('/admin/projects');
            const projects = await response.json();
            const staffResponse = await fetch('/admin/staff');
            const allStaff = await staffResponse.json();
            window.allStaff = allStaff;

            document.getElementById('projectsContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
                        <h3 class="font-bold text-[#1E293B] font-clash">All Projects</h3>
                        <button onclick="openProjectModal()" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-bold"><i class="fas fa-plus mr-1"></i>Create Project</button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">${projects.map(p => `
                        <div class="border border-gray-100 rounded-xl p-4 hover:shadow-md transition bg-white">
                            <h4 class="font-bold text-[#1E293B] font-clash">${escapeHtml(p.name)}</h4>
                            <p class="text-xs text-gray-400 font-satoshi">${p.code}</p>
                            <p class="text-sm text-gray-600 mt-2 font-satoshi">${p.description || 'No description'}</p>
                            <div class="mt-3 flex justify-between text-sm font-satoshi">
                                <span class="department-badge ${getDepartmentBadgeClass(p.department)}">${p.department || 'Unassigned'}</span>
                                <span class="text-[#1A3A8A] font-semibold font-clash">${p.progress}%</span>
                            </div>
                            <div class="progress-track mt-2">
                                <div class="progress-fill" style="width:${p.progress}%"></div>
                            </div>
                            <div class="mt-3 flex gap-2 flex-wrap">
                                <button onclick="openAssignProjectStaffModal(${p.id})" class="text-xs bg-[#EDE9FE] hover:bg-[#DDD6FE] text-[#7C3AED] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-user-plus mr-1"></i>Assign Staff</button>
                                <button onclick="viewProjectStaff(${p.id}, '${escapeHtml(p.name)}')" class="text-xs bg-[#DBEAFE] hover:bg-[#BFDBFE] text-[#2563EB] px-2.5 py-1 rounded font-satoshi"><i class="fas fa-users mr-1"></i>View Staff</button>
                            </div>
                        </div>
                    `).join('')}</div>
                </div>`;
        } finally { hideLoading(); }
    }

    function openAssignProjectStaffModal(projectId) {
        document.getElementById('assignProjectId').value = projectId;
        const staffSelect = document.getElementById('assignProjectStaffIds');
        if(staffSelect && window.allStaff) staffSelect.innerHTML = window.allStaff.map(s => `<option value="${s.id}">${s.name} (${s.department || 'Staff'})</option>`).join('');
        document.getElementById('assignProjectStaffModal').classList.add('active');
    }
    function closeAssignProjectStaffModal() { document.getElementById('assignProjectStaffModal').classList.remove('active'); document.getElementById('assignProjectStaffForm').reset(); }

    async function viewProjectStaff(projectId, projectName) {
        showLoading();
        try {
            const response = await fetch(`/admin/projects/${projectId}/staff`);
            const staff = await response.json();
            Swal.fire({
                title: `Staff in ${projectName}`,
                html: `<div class="text-left">${staff.length ? staff.map(s => `<div class="p-2 border-b"><strong class="font-satoshi">${escapeHtml(s.name)}</strong><br><span class="text-sm text-gray-500 font-satoshi">${s.department || 'General'}</span></div>`).join('') : '<p class="text-gray-500 font-satoshi">No staff assigned</p>'}</div>`,
                icon: 'info',
                confirmButtonColor: '#1A3A8A',
                confirmButtonText: 'Close'
            });
        } finally { hideLoading(); }
    }

    document.getElementById('assignProjectStaffForm')?.addEventListener('submit', async(e) => {
        e.preventDefault(); showLoading();
        const projectId = document.getElementById('assignProjectId').value;
        const selectedStaff = Array.from(document.getElementById('assignProjectStaffIds').selectedOptions).map(opt => opt.value);
        if(selectedStaff.length === 0) { Swal.fire('Error', 'Select staff', 'error'); hideLoading(); return; }
        const response = await fetch('/admin/projects/assign-staff', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ project_id: projectId, staff_ids: selectedStaff }) });
        const data = await response.json();
        if(data.success) { Swal.fire('Success!', `${selectedStaff.length} staff assigned.`, 'success'); closeAssignProjectStaffModal(); loadProjects(); }
        else { Swal.fire('Error', data.message, 'error'); }
        hideLoading();
    });

    function openProjectModal() { document.getElementById('projectModal').classList.add('active'); }
    function closeProjectModal() { document.getElementById('projectModal').classList.remove('active'); document.getElementById('createProjectForm').reset(); }

    document.getElementById('createProjectForm')?.addEventListener('submit', async(e) => {
        e.preventDefault(); showLoading();
        await fetch('/admin/projects', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ name: document.getElementById('projectName').value, code: document.getElementById('projectCode').value, description: document.getElementById('projectDesc').value, department: document.getElementById('projectDepartment').value, start_date: document.getElementById('projectStartDate').value, end_date: document.getElementById('projectEndDate').value }) });
        closeProjectModal(); loadProjects(); Swal.fire('Created!', 'Project created.', 'success'); hideLoading();
    });

    // ============ MEETINGS ============
    async function loadMeetings() {
        setActiveNav('meetings'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('meetingsContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Schedule Meetings';

        try {
            const staffResponse = await fetch('/admin/staff');
            const staff = await staffResponse.json();

            document.getElementById('meetingsContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
                        <h3 class="font-bold text-[#1E293B] font-clash">Meeting Calendar</h3>
                        <button onclick="openMeetingModal()" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-bold"><i class="fas fa-plus mr-1"></i>Schedule Meeting</button>
                    </div>
                    <div id="calendarContainer" style="height: 500px;"></div>
                </div>`;

            const attendeesSelect = document.getElementById('meetingAttendees');
            if(attendeesSelect) attendeesSelect.innerHTML = staff.map(s => `<option value="${s.id}">${s.name} (${s.department || 'Staff'})</option>`).join('');

            if(meetingsCalendar) meetingsCalendar.destroy();
            const calendarEl = document.getElementById('calendarContainer');
            if(calendarEl) {
                meetingsCalendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
                    height: 'auto'
                });
                meetingsCalendar.render();
            }
        } finally { hideLoading(); }
    }

    function openMeetingModal() { document.getElementById('meetingModal').classList.add('active'); }
    function closeMeetingModal() { document.getElementById('meetingModal').classList.remove('active'); document.getElementById('meetingForm').reset(); }

    document.getElementById('meetingForm')?.addEventListener('submit', async(e) => {
        e.preventDefault();
        const selectedAttendees = Array.from(document.getElementById('meetingAttendees').selectedOptions || []).map(opt => opt.value);
        showLoading();
        const response = await fetch('/admin/schedule-meeting', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ title: document.getElementById('meetingTitle').value, date_time: document.getElementById('meetingDateTime').value, duration: document.getElementById('meetingDuration').value, attendees: selectedAttendees, location: document.getElementById('meetingLocation').value }) });
        const data = await response.json();
        if(data.success) { Swal.fire('Scheduled!', 'Meeting scheduled.', 'success'); closeMeetingModal(); loadMeetings(); }
        else { Swal.fire('Error', data.message, 'error'); }
        hideLoading();
    });

    // ============ COMMUNICATIONS ============
    async function loadCommunications() {
        setActiveNav('comms'); showLoading();
        document.querySelectorAll('[id$=Content]').forEach(el => el.classList.add('hidden'));
        document.getElementById('commsContent').classList.remove('hidden');
        document.getElementById('pageTitle').innerHTML = 'Communications';

        try {
            const staffResponse = await fetch('/admin/staff');
            const staff = await staffResponse.json();

            document.getElementById('commsContent').innerHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="font-bold text-[#1E293B] font-clash mb-4">Send Broadcast Message</h3>
                    <form id="broadcastForm">
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Subject</label>
                            <input type="text" id="broadcastSubject" required class="input-solid" placeholder="Message subject">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Message</label>
                            <textarea id="broadcastMessage" rows="4" required class="input-solid" placeholder="Write your broadcast message..."></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold mb-1.5 font-satoshi text-[#1E293B]">Department (Optional)</label>
                            <select id="broadcastDepartment" class="input-solid">
                                <option value="">All Departments</option>
                                <option value="development">Development</option>
                                <option value="design">Design</option>
                                <option value="marketing">Marketing</option>
                                <option value="sales">Sales</option>
                                <option value="support">Support</option>
                                <option value="hr">HR</option>
                                <option value="finance">Finance</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-white font-bold flex items-center gap-2 font-satoshi">
                            <i class="fas fa-paper-plane mr-2"></i>Send Broadcast
                        </button>
                    </form>
                </div>`;

            document.getElementById('broadcastForm')?.addEventListener('submit', async(e) => {
                e.preventDefault(); showLoading();
                const response = await fetch('/admin/send-broadcast', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ subject: document.getElementById('broadcastSubject').value, message: document.getElementById('broadcastMessage').value, department: document.getElementById('broadcastDepartment').value }) });
                const data = await response.json();
                if(data.success) { Swal.fire('Sent!', 'Broadcast delivered.', 'success'); e.target.reset(); }
                else { Swal.fire('Error', data.message, 'error'); }
                hideLoading();
            });
        } finally { hideLoading(); }
    }

    // Email functions
    function sendEmailTo(email, name) {
        document.getElementById('emailTo').value = `${name} <${email}>`;
        document.getElementById('emailModal').classList.add('active');
    }
    function closeEmailModal() { document.getElementById('emailModal').classList.remove('active'); document.getElementById('emailForm').reset(); }

    document.getElementById('emailForm')?.addEventListener('submit', async(e) => {
        e.preventDefault(); showLoading();
        const response = await fetch('/admin/send-email', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ to: [1], subject: document.getElementById('emailSubject').value, message: document.getElementById('emailMessage').value }) });
        const data = await response.json();
        if(data.success) { Swal.fire('Sent!', 'Email delivered.', 'success'); closeEmailModal(); }
        else { Swal.fire('Error', data.message, 'error'); }
        hideLoading();
    });

    function callStaff(phone, name) {
        document.getElementById('callStaffInfo').innerHTML = `Calling ${name}<br>${phone}`;
        document.getElementById('callLink').href = `tel:${phone}`;
        document.getElementById('callModal').classList.add('active');
    }
    function closeCallModal() { document.getElementById('callModal').classList.remove('active'); }

    loadDashboard();
</script>
</body>
</html>