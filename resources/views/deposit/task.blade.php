@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 8px 25px rgba(0, 0, 0, 0.15);
            --text-dark: #1e293b;
            --text-muted: #475569;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(150deg, #f1f5f9, #e2e8f0);
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-dark);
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

<div class="task-section">
    <style>
        .task-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 6rem; /* Reduced from 10rem to 6rem */
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .task-card {
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.6s ease-out;
        }
        .task-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .task-header {
            background: var(--primary-gradient);
            color: #fff;
            padding: 25px;
            text-align: center;
        }
        .task-header h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .task-content {
            padding: 25px;
        }
        .task-instructions {
            font-size: 1.1rem;
            color: var(--text-dark);
            margin-bottom: 20px;
            font-weight: 500;
        }
        .task-instructions ul {
            list-style: none;
            padding: 0;
        }
        .task-instructions li {
            font-size: 1rem;
            color: var(--text-muted);
            margin-bottom: 12px;
            padding-left: 24px;
            position: relative;
            transition: color 0.3s ease;
        }
        .task-instructions li:hover { color: var(--text-dark); }
        .task-instructions li::before {
            content: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23F26A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>');
            position: absolute;
            left: 0;
            top: 2px;
        }
        .task-form {
            background: #fafafa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .task-form label {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: block;
        }
        .task-form input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #fff;
            font-size: 0.95rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .task-form input[type="file"]:focus {
            border-color: #F26A00;
            box-shadow: 0 0 6px rgba(242, 106, 0, 0.2);
            outline: none;
        }
        .task-form input[type="file"]:invalid:not(:placeholder-shown) { border-color: #ef4444; }
        .task-form input[type="file"]:valid:not(:placeholder-shown) { border-color: #22c55e; }
        .task-form .error {
            color: #ef4444;
            font-size: 0.85rem;
            margin-bottom: 12px;
            background: #fee2e2;
            padding: 6px 10px;
            border-radius: 6px;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(242, 106, 0, 0.2);
            transition: transform 0.3s ease, background 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.03);
        }
        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .submit-btn.loading::after {
            content: 'Submitting...';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 1;
            transition: opacity 0.3s ease;
        }
        .submit-btn.loading span { opacity: 0; }
        .reward-info {
            background: linear-gradient(135deg, #FFD700, #FFC107);
            padding: 25px;
            text-align: center;
            color: var(--text-dark);
        }
        .reward-info p {
            font-size: 1.1rem;
            margin-bottom: 12px;
            font-weight: 500;
        }
        .reward-info a {
            color: #F26A00;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .reward-info a:hover { color: #e65c00; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .task-section { margin-top: 4rem; padding: 15px; }
            .task-header h3 { font-size: 1.8rem; }
            .task-instructions { font-size: 1rem; }
            .task-instructions li { font-size: 0.9rem; }
            .task-form, .task-content, .reward-info, .task-header { padding: 20px; }
            .task-form input[type="file"], .submit-btn { font-size: 0.9rem; }
            .reward-info p { font-size: 1rem; }
        }
        @media (max-width: 480px) {
            .task-section { margin-top: 3rem; }
            .task-header h3 { font-size: 1.6rem; }
            .task-form input[type="file"] { padding: 8px; }
            .submit-btn { padding: 10px; }
        }

        /* Animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <div class="task-card">
        <!-- Task Header -->
        <div class="task-header">
            <h3>Daily Task Challenge</h3>
        </div>

        <!-- Task Content -->
        <div class="task-content">
            <p class="task-instructions">Follow these steps to earn rewards:</p>
            <ul class="task-instructions">
                <li>Share our site on social media.</li>
                <li>Add a caption about us.</li>
                <li>Screenshot your post.</li>
                <li>Upload it below.</li>
            </ul>

            <!-- Task Form -->
            <form action="{{ route('daily-task.submit') }}" method="POST" enctype="multipart/form-data" class="task-form" id="task-form">
                @csrf
                @if($errors->any())
                    <div class="error">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif
                <label for="screenshot">Upload Proof</label>
                <input type="file" name="screenshot" id="screenshot" accept="image/*" required>
                <button type="submit" class="submit-btn" id="submit-btn"><span>Submit</span></button>
            </form>
        </div>

        <!-- Reward Info -->
        <div class="reward-info">
            <p>Unlock discounts and bonuses!</p>
            <p>Need help? <a href="mailto:support@digitalonlineproducts.com">Contact us</a>.</p>
        </div>
    </div>
</div>

<div class="referral-section">
    <style>
        .referral-section {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
            text-align: center;
            animation: fadeInUp 0.6s ease-out;
        }
        .referral-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 20px;
            letter-spacing: 0.3px;
        }
        .referral-input-group {
            max-width: 500px;
            margin: 0 auto 25px;
            display: flex;
            gap: 10px;
            background: #fff;
            padding: 8px;
            border-radius: 10px;
            box-shadow: var(--shadow-light);
            transition: box-shadow 0.3s ease;
        }
        .referral-input-group:hover { box-shadow: var(--shadow-hover); }
        .referral-link {
            flex: 1;
            padding: 10px;
            font-size: 0.95rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fafafa;
            color: var(--text-muted);
            outline: none;
            transition: border-color 0.3s ease;
        }
        .referral-link:focus { border-color: #F26A00; }
        .copy-btn {
            padding: 10px 18px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .copy-btn:hover {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.03);
        }
        .copy-btn svg { width: 16px; height: 16px; fill: #fff; }
        .social-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .social-btn {
            padding: 10px 20px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        .social-btn:hover {
            transform: scale(1.03);
            opacity: 0.95;
        }
        .social-btn svg { width: 18px; height: 18px; fill: #fff; }
        .btn-facebook { background: #3b5998; }
        .btn-twitter { background: #1DA1F2; }
        .btn-whatsapp { background: #25D366; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .referral-section { padding: 30px 15px; }
            .referral-title { font-size: 1.4rem; }
            .referral-input-group { flex-direction: column; max-width: 100%; }
            .referral-link, .copy-btn { font-size: 0.9rem; padding: 8px; }
            .social-btn { font-size: 0.85rem; padding: 8px 18px; }
        }
    </style>
    <h5 class="referral-title">Share Your Referral Code</h5>
    <div class="referral-input-group">
        <input type="text" id="referralLink" class="referral-link" value="{{ url('/register?ref=' . auth()->user()->referral_code) }}" readonly>
        <button class="copy-btn" onclick="copyReferralLink()">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M16 1H4a2 2 0 00-2 2v14h2V3h12V1zm3 4H8a2 2 0 00-2 2v14a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2zm0 16H8V7h11v14z"/></svg>
            Copy
        </button>
    </div>
    <div class="social-buttons">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url('/register?ref=' . auth()->user()->referral_code) }}" target="_blank" class="social-btn btn-facebook">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
            Facebook
        </a>
        <a href="https://twitter.com/intent/tweet?text=Join%20us%20using%20my%20referral%20link:%20{{ url('/register?ref=' . auth()->user()->referral_code) }}" target="_blank" class="social-btn btn-twitter">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
            Twitter
        </a>
        <a href="https://api.whatsapp.com/send?text=Join%20us%20using%20my%20referral%20link:%20{{ url('/register?ref=' . auth()->user()->referral_code) }}" target="_blank" class="social-btn btn-whatsapp">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20.1 3.9C17.9 1.7 15 .6 12 .6 5.8.6 1 5.5 1 11.7c0 2 .7 3.9 1.9 5.6L1.3 22l4.8-1.6c1.6 1 3.5 1.6 5.6 1.6 6.2 0 11.1-5 11.1-11.2 0-3-1.2-5.9-3.2-8zM12 20.4c-1.7 0-3.3-.5-4.7-1.4l-.3-.2-2.8.9.9-2.8-.2-.3c-.9-1.4-1.4-3-1.4-4.7 0-5.1 4.2-9.3 9.3-9.3 2.5 0 4.8 1 6.6 2.8 1.8 1.8 2.8 4.1 2.8 6.6 0 5.1-4.1 9.3-9.2 9.3zm5.1-6.8c-.3-.1-1.7-.8-1.9-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1s-1.2-.5-2.3-1.5c-.9-.8-1.5-1.8-1.7-2.1-.2-.2 0-.4.1-.5.1-.1.2-.3.3-.4.1-.1.2-.2.3-.3.1-.1.1-.3.2-.4s0-.3-.1-.5c-.1-.2-.9-2.1-1.2-2.9-.3-.8-.6-.7-.8-.7h-.6c-.2 0-.5.1-.8.3-.3.3-1 1-1 2.4s1 2.8 1.1 3c.2.2 2 3.2 4.8 4.5.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.6-.1 1.1-.5 1.3-.9.1-.2.1-.4.1-.6s-.2-.3-.3-.4z"/></svg>
            WhatsApp
        </a>
    </div>
</div>

<script>
    function copyReferralLink() {
        const referralLink = document.getElementById('referralLink');
        referralLink.select();
        document.execCommand('copy');
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Referral link copied to clipboard.',
            confirmButtonColor: '#F26A00',
            customClass: { popup: 'swal2-popup' }
        });
    }

    document.getElementById('task-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const fileInput = document.getElementById('screenshot');
        const file = fileInput.files[0];
        const submitBtn = document.getElementById('submit-btn');

        if (!file) {
            Swal.fire({
                icon: 'warning',
                title: 'No File Selected',
                text: 'Please upload a screenshot.',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
            return;
        }

        Swal.fire({
            title: 'Confirm Submission',
            html: `<p><strong>File:</strong> ${file.name}</p>
                   <p>Ready to submit?</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'No, Edit',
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
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.4rem !important; }
    .swal2-html-container { font-size: 0.95rem !important; }
</style>

@endsection