<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome to BuildWise Africa</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            color: #1A1A1A;
            line-height: 1.6;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        .email-header {
            background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            color: #ffffff;
        }
        .email-header .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.8rem;
            font-weight: 800;
            color: #ffffff;
        }
        .email-header .logo .logo-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #1a6b44;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.2rem;
        }
        .email-header .logo .highlight {
            color: #C7B68B;
        }
        .email-header .welcome-icon {
            font-size: 4rem;
            margin-top: 1rem;
            display: block;
        }
        .email-header h1 {
            font-size: 2rem;
            font-weight: 800;
            margin: 0.5rem 0 0.3rem;
        }
        .email-header .subtitle {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.8);
        }
        .email-body {
            padding: 2.5rem 2rem;
        }
        .email-body .greeting {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .email-body .greeting .role-badge {
            display: inline-block;
            background: rgba(13, 69, 43, 0.08);
            color: #0D452B;
            padding: 0.2rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 0.3rem;
        }
        .email-body p {
            color: #5A6A62;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            line-height: 1.7;
        }
        .email-body .info-box {
            background: #F8F6F0;
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
            margin: 1.5rem 0;
            border-left: 4px solid #C7B68B;
        }
        .email-body .info-box .info-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
            color: #1A1A1A;
            padding: 0.3rem 0;
        }
        .email-body .info-box .info-item .label {
            font-weight: 600;
            min-width: 80px;
            color: #5A6A62;
        }
        .email-body .info-box .info-item .value {
            font-weight: 500;
        }
        .email-body .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
            margin: 1.5rem 0;
        }
        .email-body .features-grid .feature-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: #F8F6F0;
            padding: 0.6rem 0.8rem;
            border-radius: 8px;
            font-size: 0.85rem;
            color: #1A1A1A;
        }
        .email-body .features-grid .feature-item .icon {
            color: #0D452B;
            font-size: 1rem;
        }
        .btn-primary {
            display: inline-block;
            padding: 0.8rem 2.5rem;
            background: #0D452B;
            color: #ffffff !important;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            margin: 0.5rem 0;
        }
        .btn-primary:hover {
            background: #072e1d;
        }
        .btn-outline {
            display: inline-block;
            padding: 0.7rem 2rem;
            background: transparent;
            color: #0D452B !important;
            border: 2px solid #0D452B;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            margin: 0.3rem 0;
        }
        .btn-outline:hover {
            background: #0D452B;
            color: #ffffff !important;
        }
        .email-body .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin: 1.5rem 0;
        }
        .email-body .verification-note {
            font-size: 0.8rem;
            color: #9AA8B8;
            background: #F8F6F0;
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .email-footer {
            background: #F8F6F0;
            padding: 1.5rem 2rem;
            text-align: center;
            font-size: 0.8rem;
            color: #9AA8B8;
            border-top: 1px solid #E8E5DC;
        }
        .email-footer .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 0.8rem;
        }
        .email-footer .social-links a {
            color: #5A6A62;
            font-size: 1.2rem;
            text-decoration: none;
        }
        .email-footer .social-links a:hover {
            color: #0D452B;
        }
        .email-footer .footer-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-bottom: 0.8rem;
        }
        .email-footer .footer-links a {
            color: #5A6A62;
            text-decoration: none;
            font-size: 0.75rem;
        }
        .email-footer .footer-links a:hover {
            color: #0D452B;
        }
        @media (max-width: 480px) {
            .email-header h1 {
                font-size: 1.5rem;
            }
            .email-body {
                padding: 1.5rem 1.2rem;
            }
            .email-body .features-grid {
                grid-template-columns: 1fr;
            }
            .email-body .info-box .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.2rem;
            }
            .email-body .info-box .info-item .label {
                min-width: auto;
            }
            .button-group {
                flex-direction: column;
            }
            .btn-primary,
            .btn-outline {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0" bgcolor="#f4f7f6" style="padding: 2rem 1rem;">
        <tr>
            <td align="center">
                <div class="email-container">
                    <div class="email-header">
                        <div class="logo">
                            <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
                            <span>Build<span class="highlight">Wise</span></span>
                        </div>
                        <span class="welcome-icon">{{ $icon }}</span>
                        <h1>Welcome to BuildWise Africa!</h1>
                        <p class="subtitle">The digital home of Africa's construction industry</p>
                    </div>

                    <div class="email-body">
                        <div class="greeting">
                            Hello {{ $user->full_name }}! 
                            <span class="role-badge">{{ $roleLabel }}</span>
                        </div>

                        <p>
                            Welcome to BuildWise Africa — the continent's leading platform for 
                            construction intelligence, procurement, and professional networking.
                        </p>

                        <p>
                            We're excited to have you join our growing community of 
                            <strong>10,000+</strong> construction professionals, suppliers, 
                            and homeowners across Africa.
                        </p>

                        <div class="info-box">
                            <div class="info-item">
                                <span class="label">👤 User ID</span>
                                <span class="value">{{ $user->user_id }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">📧 Email</span>
                                <span class="value">{{ $user->email }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">🎯 Role</span>
                                <span class="value">{{ $roleLabel }}</span>
                            </div>
                            @if($user->company)
                            <div class="info-item">
                                <span class="label">🏢 Company</span>
                                <span class="value">{{ $user->company }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="features-grid">
                            <div class="feature-item">
                                <span class="icon">📊</span>
                                <span>Real-time material prices</span>
                            </div>
                            <div class="feature-item">
                                <span class="icon">🤝</span>
                                <span>Connect with professionals</span>
                            </div>
                            <div class="feature-item">
                                <span class="icon">🤖</span>
                                <span>AI-powered assistant</span>
                            </div>
                            <div class="feature-item">
                                <span class="icon">💬</span>
                                <span>Community discussions</span>
                            </div>
                        </div>

                        <div class="button-group">
                            <a href="{{ $verificationUrl }}" class="btn-primary">
                                <i class="fa-solid fa-check-circle"></i> Verify Email Address
                            </a>
                            <a href="{{ url('/login') }}" class="btn-outline">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i> Log In
                            </a>
                        </div>

                        <div class="verification-note">
                            <i class="fa-regular fa-envelope" style="margin-right: 0.4rem;"></i>
                            <strong>Check your inbox:</strong> Please verify your email address to 
                            unlock all features.
                        </div>

                        <p style="margin-top: 1.5rem; font-size: 0.85rem; color: #5A6A62;">
                            <strong>Need help?</strong> Contact us at 
                            <a href="mailto:support@buildwise.africa" style="color: #0D452B; font-weight: 600;">
                                support@buildwise.africa
                            </a>
                        </p>
                    </div>

                    <div class="email-footer">
                        <div class="social-links">
                            <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                        <div class="footer-links">
                            <a href="#">About Us</a>
                            <a href="#">Privacy Policy</a>
                            <a href="#">Terms of Service</a>
                            <a href="#">Help Center</a>
                        </div>
                        <div style="margin-top: 0.5rem;">
                            &copy; {{ date('Y') }} BuildWise Africa. All rights reserved.
                            <br />
                            <span style="font-size: 0.7rem; color: #BCC8D8;">
                                {{ config('app.url') }}
                            </span>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>