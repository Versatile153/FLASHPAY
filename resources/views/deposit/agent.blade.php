@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 6px 20px rgba(0, 0, 0, 0.12);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f1f5f9;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<!-- SweetAlert2 Notifications -->
@if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({ icon: 'success', title: 'Success!', text: '{{ session("success") }}', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
        });
    </script>
@endif
@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({ icon: 'error', title: 'Error', text: '{{ session("error") }}', confirmButtonColor: '#F26A00', customClass: { popup: 'swal2-popup' } });
        });
    </script>
@endif

<!-- Agent Advertisement Banner -->
<div class="agent-banner">
    <style>
        .agent-banner {
            width: 100%;
            padding: 20px;
            background: var(--primary-gradient);
            text-align: center;
            color: #fff;
            margin-top: 1rem;
            box-shadow: var(--shadow-light);
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }
        .agent-banner h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 10px;
        }
        .agent-banner p {
            font-size: 1rem;
            margin: 0;
            opacity: 0.9;
        }
        .banner-decor {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            z-index: 0;
        }
        @media (min-width: 768px) {
            .agent-banner {
                padding: 30px;
            }
            .agent-banner h2 { font-size: 2.2rem; }
            .agent-banner p { font-size: 1.1rem; }
        }
        @media (max-width: 480px) {
            .agent-banner {
                padding: 15px;
            }
            .agent-banner h2 { font-size: 1.5rem; }
            .agent-banner p { font-size: 0.9rem; }
        }
    </style>
    <div class="banner-decor"></div>
    <h2>Join Our Agent Network</h2>
    <p>Earn rewards, grow your influence, and connect with a thriving community!</p>
</div>

<!-- Agent Benefits Section -->
<div class="agent-benefits">
    <style>
        .agent-benefits {
            width: 100%;
            padding: 20px;
            margin-top: 2rem;
            text-align: center;
        }
        .benefits-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        .benefits-header p {
            font-size: 1rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto 20px;
        }
        .benefits-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .benefit-item {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: var(--shadow-light);
            text-align: left;
            transition: transform 0.3s ease;
        }
        .benefit-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .benefit-item h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: #F26A00;
            margin: 0 0 8px;
        }
        .benefit-item p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin: 0;
        }
        @media (min-width: 768px) {
            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .agent-benefits { padding: 30px; }
            .benefits-header h2 { font-size: 2rem; }
            .benefits-header p { font-size: 1.1rem; }
            .benefit-item { padding: 20px; }
            .benefit-item h4 { font-size: 1.3rem; }
            .benefit-item p { font-size: 1rem; }
        }
        @media (min-width: 1024px) {
            .benefits-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 480px) {
            .agent-benefits { padding: 15px; }
            .benefits-header h2 { font-size: 1.5rem; }
            .benefits-header p { font-size: 0.9rem; }
            .benefit-item { padding: 12px; }
            .benefit-item h4 { font-size: 1.1rem; }
            .benefit-item p { font-size: 0.85rem; }
        }
    </style>
    <div class="benefits-header">
        <h2>Why Become an Agent?</h2>
        <p>Discover the exciting opportunities and rewards that await you as a Digital Online Products agent.</p>
    </div>
    <div class="benefits-grid">
        <div class="benefit-item">
            <h4>Earn Lucrative Commissions</h4>
            <p>Get paid generously for every new user you bring to our platform. The more you refer, the more you earn!</p>
        </div>
        <div class="benefit-item">
            <h4>Expand Your Network</h4>
            <p>Connect with like-minded individuals and businesses while promoting our cutting-edge digital solutions.</p>
        </div>
        <div class="benefit-item">
            <h4>Flexible Work Opportunity</h4>
            <p>Work on your own schedule, from anywhere. Be your own boss while partnering with a trusted brand.</p>
        </div>
        <div class="benefit-item">
            <h4>Exclusive Incentives</h4>
            <p>Unlock bonuses, rewards, and special perks as you hit milestones and grow your impact as an agent.</p>
        </div>
        <div class="benefit-item">
            <h4>Support & Training</h4>
            <p>Receive comprehensive training and ongoing support to help you succeed in your role as an agent.</p>
        </div>
        <div class="benefit-item">
            <h4>Make a Difference</h4>
            <p>Help others discover valuable digital products that enhance their lives while building your own success.</p>
        </div>
    </div>
</div>

<!-- Agent Registration Section -->
<div class="agent-section">
    <style>
        /* Same styles as in your original code */
        .agent-section {
            width: 100%;
            padding: 15px;
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            box-sizing: border-box;
        }
        .agent-card {
            width: 100%;
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .agent-card:hover { box-shadow: var(--shadow-hover); }
        .agent-header {
            background: var(--primary-gradient);
            color: #fff;
            padding: 15px;
            text-align: center;
            border-bottom: 3px solid rgba(255, 255, 255, 0.2);
        }
        .agent-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.3;
        }
        .agent-content {
            padding: 15px;
        }
        .agent-instructions {
            font-size: 0.9rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .agent-form {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            border-top: 3px solid #F26A00;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
            display: block;
        }
        .form-input, .form-textarea {
            width: 100%;
            padding: 10px 12px;
            font-size: 0.85rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fafafa;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-input:focus, .form-textarea:focus {
            border-color: #F26A00;
            box-shadow: 0 0 5px rgba(242, 106, 0, 0.2);
            outline: none;
        }
        .form-textarea {
            min-height: 80px;
            resize: vertical;
        }
        .form-error {
            color: #ef4444;
            font-size: 0.8rem;
            margin-bottom: 10px;
            background: #fee2e2;
            padding: 6px 10px;
            border-radius: 6px;
        }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #FF8C00);
            transform: translateY(-2px);
        }
        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        /* Media Queries remain the same as in your original code */
    </style>
    <div class="agent-card">
        <div class="agent-header">
            <h3>Become an Agent</h3>
        </div>
        <div class="agent-content">
            <p class="agent-instructions">
                Ready to join us? As an agent, you’ll bridge the gap between Digital Online Products and new users, promoting our innovative solutions, referring clients, and representing our brand. Fill out the form below to get started!
            </p>
            <form action="{{ route('agent.register') }}" method="POST" class="agent-form" id="agent-form">
                @csrf
                @if($errors->any())
                    <div class="form-error">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif
                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name *</label>
                    <input type="text" name="full_name" id="full_name" class="form-input" value="{{ old('full_name') }}" required placeholder="e.g., John Doe">
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}" required placeholder="e.g., john.doe@example.com">
                </div>
                <div class="form-group">
                    <label for="phone_number" class="form-label">Phone Number *</label>
                    <input type="tel" name="phone_number" id="phone_number" class="form-input" value="{{ old('phone_number') }}" required placeholder="e.g., +1234567890" pattern="^\+?[1-9]\d{1,14}$">
                </div>
                <div class="form-group">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" id="address" class="form-input" value="{{ old('address') }}" placeholder="e.g., 123 Main St, City">
                </div>
                <div class="form-group">
                    <label for="additional_information" class="form-label">Additional Information</label>
                    <textarea name="additional_information" id="additional_information" class="form-textarea" placeholder="Tell us why you’d be a great agent and how you plan to bring users to Digital Online Products">{{ old('additional_information') }}</textarea>
                </div>
                <button type="submit" class="submit-btn" id="submit-btn">Submit Application</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('agent-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const fullName = form.full_name.value;
        const email = form.email.value;
        const phoneNumber = form.phone_number.value;
        const address = form.address.value;
        const additionalInfo = form.additional_information.value;
        const submitBtn = document.getElementById('submit-btn');

        if (!/^\+?[1-9]\d{1,14}$/.test(phoneNumber)) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Phone Number',
                text: 'Please enter a valid phone number (e.g., +1234567890).',
                confirmButtonColor: '#F26A00',
                customClass: { popup: 'swal2-popup' }
            });
            return;
        }

        Swal.fire({
            title: 'Confirm Application',
            html: `<div style="text-align: left;">
                   <p><strong>Name:</strong> ${fullName}</p>
                   <p><strong>Email:</strong> ${email}</p>
                   <p><strong>Phone:</strong> ${phoneNumber}</p>
                   <p><strong>Address:</strong> ${address || 'Not provided'}</p>
                   <p><strong>Info:</strong> ${additionalInfo || 'Not provided'}</p>
                   <p style="margin-top: 10px;">Ready to submit?</p>
                   </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
            confirmButtonColor: '#F26A00',
            cancelButtonColor: '#d1d5db',
            customClass: { popup: 'swal2-popup' }
        }).then((result) => {
            if (result.isConfirmed) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
                form.submit();
            }
        });
    });
</script>

<style>
    .swal2-popup {
        font-size: 0.9rem;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.3rem; }
    .swal2-html-container { font-size: 0.9rem; }
    @media (max-width: 480px) {
        .swal2-popup { font-size: 0.8rem; padding: 15px; border-radius: 8px; }
        .swal2-title { font-size: 1.1rem; }
        .swal2-html-container { font-size: 0.8rem; }
    }
</style>

@endsection