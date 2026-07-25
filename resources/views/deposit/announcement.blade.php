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

<div class="announcement-section">
    <style>
        /* Base Mobile Styles */
        .announcement-section {
            width: 100%;
            padding: 15px;
            margin-top: 1.5rem;
            display: flex;
            justify-content: center;
            box-sizing: border-box;
        }
        .announcement-card {
            width: 100%;
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .announcement-card:hover { box-shadow: var(--shadow-hover); }
        .announcement-header {
            background: var(--primary-gradient);
            color: #fff;
            padding: 15px;
            text-align: center;
            border-bottom: 3px solid rgba(255, 255, 255, 0.2);
        }
        .announcement-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        .announcement-content {
            padding: 15px;
        }
        .announcement-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .announcement-item {
            background: #fafafa;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            border-left: 4px solid #F26A00;
        }
        .announcement-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .announcement-item h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 6px;
        }
        .announcement-item p {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin: 4px 0;
            line-height: 1.5;
        }
        .announcement-item strong {
            color: var(--text-dark);
            font-weight: 600;
        }
        .announcement-contact {
            font-size: 0.85rem;
            color: #F26A00;
            font-weight: 600;
            margin-top: 6px;
            display: block;
            transition: color 0.3s ease;
        }
        .announcement-contact:hover { color: #e65c00; }
        .no-announcements {
            font-size: 0.9rem;
            color: var(--text-muted);
            text-align: center;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }
        .contact-us {
            background: #fff;
            padding: 15px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .contact-us h4 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 8px;
        }
        .contact-us p {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 10px;
        }
        .contact-links {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .contact-link {
            font-size: 0.85rem;
            color: #fff;
            background: var(--primary-gradient);
            padding: 8px 14px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .contact-link:hover {
            background: linear-gradient(135deg, #e65c00, #FF8C00);
            transform: scale(1.02);
        }
        .contact-link svg {
            width: 12px;
            height: 12px;
            fill: #fff;
        }

        /* Tablet (768px and up) */
        @media (min-width: 768px) {
            .announcement-section {
                padding: 30px 15px;
                margin-top: 2rem;
            }
            .announcement-card {
                max-width: 900px;
            }
            .announcement-header {
                padding: 20px;
            }
            .announcement-header h3 {
                font-size: 1.8rem;
            }
            .announcement-content {
                padding: 20px;
            }
            .announcement-item {
                padding: 15px;
                margin-bottom: 15px;
            }
            .announcement-item h4 {
                font-size: 1.4rem;
            }
            .announcement-item p, .announcement-contact {
                font-size: 0.9rem;
            }
            .no-announcements {
                font-size: 1rem;
                padding: 20px;
            }
            .contact-us {
                padding: 20px;
            }
            .contact-us h4 {
                font-size: 1.4rem;
            }
            .contact-us p {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }
            .contact-link {
                font-size: 0.9rem;
                padding: 10px 18px;
                gap: 6px;
            }
            .contact-link svg {
                width: 14px;
                height: 14px;
            }
        }

        /* Desktop (1024px and up) */
        @media (min-width: 1024px) {
            .announcement-card {
                max-width: 1100px;
            }
            .announcement-header h3 {
                font-size: 2rem;
            }
            .announcement-item h4 {
                font-size: 1.5rem;
            }
            .announcement-item p, .announcement-contact {
                font-size: 1rem;
            }
            .contact-us h4 {
                font-size: 1.5rem;
            }
            .contact-link {
                font-size: 1rem;
                padding: 12px 20px;
            }
            .contact-link svg {
                width: 16px;
                height: 16px;
            }
        }

        /* Small Mobile (below 480px) */
        @media (max-width: 480px) {
            .announcement-section {
                padding: 10px;
            }
            .announcement-header {
                padding: 12px;
            }
            .announcement-header h3 {
                font-size: 1.3rem;
            }
            .announcement-content {
                padding: 12px;
            }
            .announcement-item {
                padding: 10px;
                margin-bottom: 8px;
            }
            .announcement-item h4 {
                font-size: 1.1rem;
            }
            .announcement-item p, .announcement-contact {
                font-size: 0.8rem;
            }
            .no-announcements {
                font-size: 0.85rem;
                padding: 12px;
            }
            .contact-us {
                padding: 12px;
            }
            .contact-us h4 {
                font-size: 1.1rem;
            }
            .contact-us p {
                font-size: 0.8rem;
            }
            .contact-link {
                font-size: 0.8rem;
                padding: 6px 12px;
            }
            .contact-link svg {
                width: 10px;
                height: 10px;
            }
        }
    </style>
    <div class="announcement-card">
        <!-- Announcement Header -->
        <div class="announcement-header">
            <h3>Latest Announcements</h3>
        </div>

        <!-- Announcement List -->
        <div class="announcement-content">
            @if($announcements->isEmpty())
                <p class="no-announcements">No announcements available at this time.</p>
            @else
                <ul class="announcement-list">
                    @foreach($announcements as $announcement)
                        <li class="announcement-item">
                            <h4>{{ $announcement->announcement_title }}</h4>
                            <p><strong>Type:</strong> {{ $announcement->announcement_type }}</p>
                            <p>{{ $announcement->details }}</p>
                            @if($announcement->contact_info)
                                <p class="announcement-contact"><strong>Contact:</strong> {{ $announcement->contact_info }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Contact Us Section -->
        <div class="contact-us">
            <h4>Need More Info?</h4>
            <p>Contact us for clarification or additional details!</p>
            <div class="contact-links">
                <a href="mailto:support@digitalonlineproducts.com" target="_blank" class="contact-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 2l-8 5-8-5h16zM4 18V8l8 5 8-5v10H4z"/></svg>
                    Email
                </a>
                <a href="tel:+1234567890" target="_blank" class="contact-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M6.62 10.79a15.77 15.77 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21 11.36 11.36 0 003.54.56 1 1 0 011 1V20a1 1 0 01-1 1A18 18 0 013 6a1 1 0 011-1h3.34a1 1 0 011 1 11.36 11.36 0 00.56 3.54 1 1 0 01-.21 1.11l-2.2 2.2z"/></svg>
                    Call
                </a>
                <a href="#" class="contact-link" onclick="Swal.fire({title: 'Coming Soon', text: 'Contact form under development!', icon: 'info', confirmButtonColor: '#F26A00'})">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-8 14H7v-2h4v2zm6-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    Form
                </a>
            </div>
        </div>
    </div>
</div>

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
        .swal2-popup {
            font-size: 0.8rem;
            border-radius: 8px;
            padding: 15px;
        }
        .swal2-title { font-size: 1.1rem; }
        .swal2-html-container { font-size: 0.8rem; }
    }
</style>

@endsection