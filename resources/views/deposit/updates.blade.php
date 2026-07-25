@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 6px 20px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(150deg, #f1f5f9, #e2e8f0);
            min-height: 100vh;
            overflow-x: hidden;
            color: #1e293b;
        }
    </style>
</head>

<!-- SweetAlert2 Notifications -->
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
        });
    </script>
@endif
@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session("error") }}',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
        });
    </script>
@endif

<div class="announcement-container">
    <style>
        .announcement-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            margin-top: 3rem;
            max-width: 1300px;
            margin-left: auto;
            margin-right: auto;
        }
        .announcement-card {
            width: 100%;
            max-width: 1200px;
            display: flex;
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease-out;
        }
        .announcement-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .form-container, .info-container {
            padding: 35px;
            flex: 1;
        }
        .form-container {
            background: #fff;
            position: relative;
        }
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary-gradient);
        }
        .info-container {
            background: #f8fafc;
        }
        .form-container h4 {
            font-size: 2rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 25px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-label {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
            transition: color 0.3s ease;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 1rem;
            border: 2px solid #d1d5db;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: #fff;
        }
        .form-control:focus {
            border-color: #F26A00;
            box-shadow: 0 0 8px rgba(242, 106, 0, 0.3);
            outline: none;
        }
        .form-control:invalid:not(:placeholder-shown) { border-color: #ef4444; }
        .form-control:valid:not(:placeholder-shown) { border-color: #22c55e; }
        .form-control[rows] {
            min-height: 120px;
            resize: vertical;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(242, 106, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-submit:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.05);
        }
        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .btn-submit::after {
            content: 'Submitting...';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .btn-submit.loading::after { opacity: 1; }
        .btn-submit.loading span { opacity: 0; }
        .info-container h3 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 20px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }
        .info-container ul {
            list-style: none;
            padding-left: 0;
            font-size: 0.95rem;
            color: #475569;
        }
        .info-container li {
            margin-bottom: 15px;
            padding-left: 28px;
            position: relative;
            transition: color 0.3s ease;
        }
        .info-container li:hover { color: #1e293b; }
        .info-container li:before {
            content: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="%23F26A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>');
            position: absolute;
            left: 0;
            top: 2px;
        }
        .info-container p {
            background: #e5efff;
            padding: 15px;
            border-radius: 12px;
            font-size: 0.9rem;
            color: #1e293b;
            margin-top: 25px;
            text-align: center;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        @media (max-width: 768px) {
            .announcement-card { flex-direction: column; }
            .form-container, .info-container { padding: 25px; }
            .form-container h4 { font-size: 1.8rem; }
            .info-container h3 { font-size: 1.4rem; }
            .form-control, .btn-submit { font-size: 0.95rem; }
            .info-container ul { font-size: 0.9rem; }
            .form-control[rows] { min-height: 100px; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <div class="announcement-card">
        <!-- Form Section -->
        <div class="form-container">
            <h4>Post an Announcement</h4>
            <form action="{{ route('announcement.store') }}" method="POST" id="announcement-form">
                @csrf
                <div class="form-group">
                    <label class="form-label">Announcement Title</label>
                    <input type="text" name="announcement_title" class="form-control" required placeholder="e.g., New Feature Launch">
                </div>
                <div class="form-group">
                    <label class="form-label">Announcement Type</label>
                    <input type="text" name="announcement_type" class="form-control" required placeholder="e.g., Update">
                </div>
                <div class="form-group">
                    <label class="form-label">Details</label>
                    <textarea name="details" class="form-control" rows="5" required placeholder="Provide the details of your announcement..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Contact Info (Optional)</label>
                    <input type="text" name="contact_info" class="form-control" placeholder="e.g., support@example.com or +1234567890">
                </div>
                <button type="submit" class="btn-submit" id="submit-btn"><span>Submit Announcement</span></button>
            </form>
        </div>

        <!-- Information Section -->
        <div class="info-container">
            <h3>1. Why Post an Announcement?</h3>
            <ul>
                <li>Share important updates with a wide audience.</li>
                <li>Reach people interested in your news and events.</li>
                <li>Get your message across clearly and effectively.</li>
                <li>Boost engagement and visibility for your announcements.</li>
                <li>Get assistance in creating clear, compelling announcements.</li>
            </ul>
            <h3>2. How to Post an Announcement</h3>
            <ul>
                <li>Fill out the form with your announcement details.</li>
                <li>Specify the type and content of your announcement.</li>
                <li>Submit the form; our team will review it.</li>
                <li>Once approved, your announcement will be published.</li>
            </ul>
            <p>For more information, contact our support team.</p>
        </div>
    </div>
</div>

<script>
    document.getElementById('announcement-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const title = form.announcement_title.value;
        const type = form.announcement_type.value;
        const details = form.details.value;
        const contactInfo = form.contact_info.value;
        const submitBtn = document.getElementById('submit-btn');

        Swal.fire({
            title: 'Confirm Announcement',
            html: `<p><strong>Title:</strong> ${title}</p>
                   <p><strong>Type:</strong> ${type}</p>
                   <p><strong>Details:</strong> ${details.slice(0, 100)}${details.length > 100 ? '...' : ''}</p>
                   <p><strong>Contact Info:</strong> ${contactInfo || 'Not provided'}</p>
                   <p>Are you sure you want to submit?</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'No, Cancel',
            confirmButtonColor: '#F26A00',
            cancelButtonColor: '#6b7280',
            customClass: { popup: 'swal2-popup' }
        }).then((result) => {
            if (result.isConfirmed) {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                setTimeout(() => form.submit(), 500); // Simulate loading
            }
        });
    });
</script>

<style>
    .swal2-popup {
        font-size: 1rem !important;
        border-radius: 15px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.5rem !important; }
    .swal2-html-container { font-size: 1rem !important; }
</style>

@endsection