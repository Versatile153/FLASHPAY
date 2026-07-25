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

<!-- New Advertising Promotion Section -->
<div class="promo-section">
    <style>
        .promo-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 2rem;
            text-align: center;
        }
        .promo-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            padding: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .promo-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .promo-card h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 15px;
        }
        .promo-card p {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 800px;
            margin: 0 auto 20px;
            line-height: 1.6;
        }
        .promo-card .cta-btn {
            display: inline-block;
            padding: 12px 24px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 25px;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(242, 106, 0, 0.2);
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .promo-card .cta-btn:hover {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.05);
        }
        @media (max-width: 768px) {
            .promo-section { padding: 15px; }
            .promo-card { padding: 20px; }
            .promo-card h2 { font-size: 1.6rem; }
            .promo-card p { font-size: 1rem; }
            .promo-card .cta-btn { padding: 10px 20px; font-size: 0.9rem; }
        }
        @media (max-width: 480px) {
            .promo-card h2 { font-size: 1.4rem; }
            .promo-card p { font-size: 0.9rem; }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .promo-card {
            animation: fadeIn 0.8s ease-in;
        }
    </style>
    <div class="promo-card">
        <h2>Boost Your Sales with Us!</h2>
        <p>Want to advertise your products and skyrocket your sales? We’ve got you covered! For just a small fee, our team will help you reach more customers and grow your business. Fill out the form below to connect with our customer care team and get started today!</p>
        <a href="#advertise-form" class="cta-btn">Get in Touch</a>
    </div>
</div>

<!-- Advertise Container -->
<div class="advertise-container">
    <style>
        .advertise-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 4rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .advertise-card {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .advertise-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .form-container, .info-container {
            padding: 30px;
        }
        .form-container {
            background: #fff;
            border-right: 1px solid #e5e7eb;
            position: relative;
        }
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-gradient);
        }
        .info-container {
            background: #fafafa;
        }
        .form-container h4 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 6px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            font-size: 0.95rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }
        .form-control:focus {
            border-color: #F26A00;
            box-shadow: 0 0 6px rgba(242, 106, 0, 0.2);
            outline: none;
        }
        .form-control:invalid:not(:placeholder-shown) { border-color: #ef4444; }
        .form-control:valid:not(:placeholder-shown) { border-color: #22c55e; }
        .btn-submit {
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
        .btn-submit:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.03);
        }
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .btn-submit.loading::after {
            content: 'Submitting...';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 1;
            transition: opacity 0.3s ease;
        }
        .btn-submit.loading span { opacity: 0; }
        .info-container h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 15px;
            letter-spacing: 0.3px;
        }
        .info-container ul {
            list-style: none;
            padding: 0;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .info-container li {
            margin-bottom: 12px;
            padding-left: 24px;
            position: relative;
            transition: color 0.3s ease;
        }
        .info-container li:hover { color: var(--text-dark); }
        .info-container li::before {
            content: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23F26A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>');
            position: absolute;
            left: 0;
            top: 2px;
        }
        .info-container p {
            background: #fef3e8;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            color: var(--text-dark);
            margin-top: 20px;
            text-align: center;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .advertise-container { margin-top: 3rem; padding: 15px; }
            .advertise-card { grid-template-columns: 1fr; }
            .form-container { border-right: none; border-bottom: 1px solid #e5e7eb; }
            .form-container, .info-container { padding: 20px; }
            .form-container h4 { font-size: 1.6rem; }
            .info-container h3 { font-size: 1.3rem; }
            .form-control, .btn-submit { font-size: 0.9rem; }
            .info-container ul { font-size: 0.85rem; }
        }
        @media (max-width: 480px) {
            .advertise-container { margin-top: 2rem; }
            .form-container h4 { font-size: 1.4rem; }
            .info-container h3 { font-size: 1.2rem; }
            .form-control { padding: 8px 12px; }
            .btn-submit { padding: 10px; }
        }

        /* Animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .advertise-card {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
    <div class="advertise-card">
        <!-- Form Section -->
        <div class="form-container">
            <h4>Place Your Ad</h4>
            <form action="{{ route('advertise.store') }}" method="POST" id="advertise-form">
                @csrf
                <div class="form-group">
                    <label class="form-label">Business Name</label>
                    <input type="text" name="business_name" class="form-control" required placeholder="e.g., Acme Corp">
                </div>
                <div class="form-group">
                    <label class="form-label">Ad Type</label>
                    <input type="text" name="ad_type" class="form-control" required placeholder="e.g., Banner Ad">
                </div>
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required placeholder="e.g., New York">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Contact</label>
                    <input type="text" name="phone_contact" class="form-control" required placeholder="e.g., +1 123-456-7890" pattern="^\+?[1-9]\d{1,14}$">
                </div>
                <button type="submit" class="btn-submit" id="submit-btn"><span>Submit Now</span></button>
            </form>
        </div>

        <!-- Information Section -->
        <div class="info-container">
            <h3>Why Choose Us?</h3>
            <ul>
                <li>Expand your reach effortlessly.</li>
                <li>Connect with your ideal audience.</li>
                <li>Affordable and flexible ad plans.</li>
                <li>Boost sales with targeted ads.</li>
                <li>Expert support for ad creation.</li>
            </ul>
            <h3>Get Started</h3>
            <ul>
                <li>Enter your business details.</li>
                <li>Choose your ad type.</li>
                <li>Submit and await our call.</li>
                <li>Review pricing and setup.</li>
                <li>Watch your ad go live!</li>
            </ul>
            <p>Questions? Reach out to support!</p>
        </div>
    </div>
</div>

<script>
    document.getElementById('advertise-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const businessName = form.business_name.value;
        const adType = form.ad_type.value;
        const location = form.location.value;
        const phoneContact = form.phone_contact.value;
        const submitBtn = document.getElementById('submit-btn');

        if (!/^\+?[1-9]\d{1,14}$/.test(phoneContact)) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Phone Number',
                text: 'Please enter a valid phone number (e.g., +11234567890).',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
            return;
        }

        Swal.fire({
            title: 'Confirm Your Ad',
            html: `<p><strong>Business:</strong> ${businessName}</p>
                   <p><strong>Type:</strong> ${adType}</p>
                   <p><strong>Location:</strong> ${location}</p>
                   <p><strong>Phone:</strong> ${phoneContact}</p>
                   <p>Ready to proceed?</p>`,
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