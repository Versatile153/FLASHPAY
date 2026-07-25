@extends('layouts.app')

@section('title', 'Professional Dashboard - BuildWise Africa')

@section('content')
<style>
    /* ============================================
       PROFESSIONAL DASHBOARD STYLES
    ============================================ */

    .dashboard-page {
        background: #f0f2f5;
        min-height: 100vh;
        padding: 0;
    }

    /* ----- DASHBOARD HEADER ----- */
    .dashboard-header {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        padding: 30px 0 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 60%;
        height: 150%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .dashboard-header-content {
        position: relative;
        z-index: 1;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
    }

    .dashboard-header-left .greeting {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.6);
        font-weight: 500;
    }

    .dashboard-header-left h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        margin: 2px 0 4px;
    }

    .dashboard-header-left .subheading {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.7);
    }

    .dashboard-header-left .subheading i {
        color: var(--color-accent);
        margin-right: 6px;
    }

    .dashboard-header-right {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .dashboard-header-right .quick-btn {
        padding: 10px 20px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dashboard-header-right .quick-btn:hover {
        background: rgba(255, 255, 255, 0.12);
        transform: translateY(-2px);
    }

    .dashboard-header-right .quick-btn.primary {
        background: var(--color-accent);
        color: #0D452B;
        border-color: var(--color-accent);
    }

    .dashboard-header-right .quick-btn.primary:hover {
        background: #a8946a;
        border-color: #a8946a;
    }

    /* ----- DASHBOARD BODY ----- */
    .dashboard-body {
        max-width: 1280px;
        margin: 0 auto;
        padding: 24px 20px 40px;
    }

    /* ----- STATS GRID ----- */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 18px 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        text-align: center;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .stat-card .stat-icon {
        font-size: 22px;
        color: #0D452B;
        margin-bottom: 4px;
        display: block;
    }

    .stat-card .stat-number {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #0d1b2a;
        display: block;
        line-height: 1.2;
    }

    .stat-card .stat-label {
        font-size: 13px;
        color: #6b7a8a;
        font-weight: 500;
    }

    .stat-card .stat-change {
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        margin-top: 2px;
        padding: 1px 10px;
        border-radius: 20px;
    }

    .stat-card .stat-change.up {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .stat-card .stat-change.down {
        color: #d14545;
        background: #fde8e8;
    }

    .stat-card .stat-change .highlight {
        color: #f5a623;
    }

    /* ----- DASHBOARD GRID LAYOUT ----- */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 24px;
    }

    .dashboard-grid .left-column {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .dashboard-grid .right-column {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* ----- SECTION CARDS ----- */
    .section-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
    }

    .section-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
    }

    .section-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .section-card .card-header h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #0d1b2a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-card .card-header h3 i {
        color: #0D452B;
        font-size: 18px;
    }

    .section-card .card-header .card-action {
        font-size: 13px;
        color: #0D452B;
        font-weight: 600;
        cursor: pointer;
        transition: color 0.3s ease;
        background: none;
        border: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .section-card .card-header .card-action:hover {
        color: var(--color-accent);
    }

    /* ----- PROFILE CARD ----- */
    .profile-card {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--color-accent), #0D452B);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        position: relative;
    }

    .profile-avatar .verified-badge {
        position: absolute;
        bottom: -2px;
        right: -2px;
        background: #0d8c3c;
        color: #fff;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #fff;
    }

    .profile-info h4 {
        font-size: 20px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .profile-info .title {
        font-size: 14px;
        color: #6b7a8a;
        font-weight: 500;
    }

    .profile-info .location {
        font-size: 13px;
        color: #6b7a8a;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 2px;
    }

    .profile-info .experience {
        font-size: 13px;
        color: #0d8c3c;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 2px;
    }

    .profile-info .profile-strength {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-info .profile-strength .progress-bar {
        flex: 1;
        height: 6px;
        background: #f0f0f5;
        border-radius: 10px;
        overflow: hidden;
        max-width: 120px;
    }

    .profile-info .profile-strength .progress-bar .fill {
        height: 100%;
        background: linear-gradient(90deg, #0D452B, var(--color-accent));
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .profile-info .profile-strength .strength-text {
        font-size: 13px;
        font-weight: 600;
        color: #0D452B;
    }

    .profile-actions {
        display: flex;
        gap: 8px;
        margin-top: 4px;
        flex-wrap: wrap;
    }

    .profile-actions .action-btn {
        padding: 6px 16px;
        border-radius: 8px;
        border: 1px solid #e8eaed;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        color: #6b7a8a;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .profile-actions .action-btn:hover {
        border-color: #0D452B;
        color: #0D452B;
        transform: translateY(-2px);
    }

    /* ----- PORTFOLIO ----- */
    .portfolio-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .portfolio-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        border: 1px solid #f0f0f5;
        transition: all 0.3s ease;
    }

    .portfolio-item:hover {
        border-color: var(--color-accent);
        transform: translateY(-2px);
    }

    .portfolio-item .portfolio-icon {
        font-size: 28px;
        display: block;
        margin-bottom: 6px;
    }

    .portfolio-item h4 {
        font-size: 14px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .portfolio-item .portfolio-meta {
        font-size: 12px;
        color: #6b7a8a;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin: 4px 0;
    }

    .portfolio-item .portfolio-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .portfolio-item .portfolio-status {
        font-size: 11px;
        font-weight: 600;
        padding: 2px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 4px;
    }

    .portfolio-item .portfolio-status.completed {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .portfolio-item .portfolio-status.ongoing {
        color: #f5a623;
        background: #fef5e8;
    }

    .portfolio-item .portfolio-status.planned {
        color: #6b7a8a;
        background: #f0f0f5;
    }

    .add-portfolio-btn {
        width: 100%;
        padding: 12px;
        border: 2px dashed #e8eaed;
        border-radius: 12px;
        background: transparent;
        font-size: 13px;
        font-weight: 600;
        color: #6b7a8a;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 8px;
    }

    .add-portfolio-btn:hover {
        border-color: #0D452B;
        color: #0D452B;
        background: #f8fafc;
    }

    /* ----- ENQUIRIES ----- */
    .enquiry-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .enquiry-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        background: #f8fafc;
        border-radius: 10px;
        border-left: 4px solid #e8eaed;
        transition: all 0.3s ease;
    }

    .enquiry-item:hover {
        background: #f0f5f0;
    }

    .enquiry-item .enquiry-info .client-name {
        font-weight: 600;
        font-size: 14px;
        color: #0d1b2a;
    }

    .enquiry-item .enquiry-info .service-type {
        font-size: 13px;
        color: #6b7a8a;
        display: block;
    }

    .enquiry-item .enquiry-status {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
    }

    .enquiry-item .enquiry-status.new {
        color: #0d8c3c;
        background: #e8f5ed;
    }

    .enquiry-item .enquiry-status.pending {
        color: #f5a623;
        background: #fef5e8;
    }

    .enquiry-item .enquiry-status.closed {
        color: #6b7a8a;
        background: #f0f0f5;
    }

    .enquiry-item .enquiry-actions {
        display: flex;
        gap: 6px;
    }

    .enquiry-item .enquiry-actions button {
        padding: 4px 10px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .enquiry-item .enquiry-actions .btn-call {
        background: #0d8c3c;
        color: #fff;
    }

    .enquiry-item .enquiry-actions .btn-call:hover {
        background: #0a6f30;
    }

    .enquiry-item .enquiry-actions .btn-whatsapp {
        background: #25D366;
        color: #fff;
    }

    .enquiry-item .enquiry-actions .btn-whatsapp:hover {
        background: #1da851;
    }

    .enquiry-item .enquiry-actions .btn-respond {
        background: var(--color-accent);
        color: #0D452B;
    }

    .enquiry-item .enquiry-actions .btn-respond:hover {
        background: #a8946a;
    }

    /* ----- OPPORTUNITIES ----- */
    .opportunity-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .opportunity-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 14px;
        background: #f8fafc;
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .opportunity-item:hover {
        border-color: var(--color-accent);
        background: #fdfcf8;
    }

    .opportunity-item .opp-info .opp-title {
        font-weight: 600;
        font-size: 14px;
        color: #0d1b2a;
    }

    .opportunity-item .opp-info .opp-location {
        font-size: 13px;
        color: #6b7a8a;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .opportunity-item .opp-action {
        padding: 6px 18px;
        border: none;
        border-radius: 8px;
        background: #0D452B;
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .opportunity-item .opp-action:hover {
        background: #072e1d;
        transform: translateY(-2px);
    }

    /* ----- VERIFICATION STATUS ----- */
    .verification-status {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: #e8f5ed;
        border-radius: 12px;
        border: 1px solid #c8e6d9;
    }

    .verification-status .verify-icon {
        font-size: 36px;
        color: #0d8c3c;
    }

    .verification-status .verify-info h4 {
        font-size: 16px;
        font-weight: 700;
        color: #0d1b2a;
    }

    .verification-status .verify-info .verify-details {
        font-size: 13px;
        color: #4a5a6a;
    }

    .verification-status .verify-info .verify-details span {
        font-weight: 600;
        color: #0d1b2a;
    }

    .verification-status .verify-action {
        margin-left: auto;
        padding: 8px 24px;
        border: none;
        border-radius: 8px;
        background: #0D452B;
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .verification-status .verify-action:hover {
        background: #072e1d;
        transform: translateY(-2px);
    }

    .verification-status.unverified {
        background: #fef5e8;
        border-color: #f5a623;
    }

    .verification-status.unverified .verify-icon {
        color: #f5a623;
    }

    /* ----- NETWORK ----- */
    .network-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

    .network-item {
        text-align: center;
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .network-item:hover {
        background: #f0f5f0;
        transform: translateY(-2px);
    }

    .network-item .network-number {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #0D452B;
        display: block;
    }

    .network-item .network-label {
        font-size: 12px;
        color: #6b7a8a;
    }

    .network-actions {
        display: flex;
        gap: 6px;
        margin-top: 12px;
        flex-wrap: wrap;
    }

    .network-actions .net-btn {
        padding: 6px 14px;
        border: 1px solid #e8eaed;
        border-radius: 8px;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        color: #6b7a8a;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        flex: 1;
    }

    .network-actions .net-btn:hover {
        border-color: #0D452B;
        color: #0D452B;
    }

    .network-actions .net-btn.primary {
        background: #0D452B;
        color: #fff;
        border-color: #0D452B;
    }

    .network-actions .net-btn.primary:hover {
        background: #072e1d;
    }

    /* ----- AI ASSISTANT ----- */
    .ai-chat {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ai-examples {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .ai-examples .ai-tag {
        padding: 6px 14px;
        border-radius: 20px;
        background: #f0f5f0;
        font-size: 12px;
        color: #0D452B;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        font-weight: 500;
    }

    .ai-examples .ai-tag:hover {
        background: #0D452B;
        color: #fff;
        transform: translateY(-2px);
    }

    .ai-input-group {
        display: flex;
        gap: 8px;
    }

    .ai-input-group input {
        flex: 1;
        padding: 10px 16px;
        border: 2px solid #e8eaed;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .ai-input-group input:focus {
        border-color: #0D452B;
    }

    .ai-input-group button {
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        background: #0D452B;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ai-input-group button:hover {
        background: #072e1d;
        transform: translateY(-2px);
    }

    /* ----- INSIGHTS ----- */
    .insights-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .insight-tag {
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 13px;
        color: #2d3a4a;
        display: flex;
        align-items: center;
        gap: 8px;
        border-left: 3px solid var(--color-accent);
        transition: all 0.3s ease;
    }

    .insight-tag:hover {
        background: #f0f5f0;
        transform: translateX(4px);
    }

    .insight-tag .trend-up {
        color: #0d8c3c;
        font-weight: 700;
    }

    .insight-tag .trend-down {
        color: #d14545;
        font-weight: 700;
    }

    .insight-tag .trend-neutral {
        color: #f5a623;
        font-weight: 700;
    }

    /* ----- DIGITAL CV ----- */
    .cv-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .cv-option {
        padding: 14px;
        border: 2px solid #e8eaed;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fff;
    }

    .cv-option:hover {
        border-color: #0D452B;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    }

    .cv-option .cv-icon {
        font-size: 28px;
        display: block;
        margin-bottom: 4px;
    }

    .cv-option .cv-label {
        font-size: 13px;
        font-weight: 600;
        color: #0d1b2a;
    }

    .cv-option .cv-sub {
        font-size: 11px;
        color: #6b7a8a;
    }

    .cv-url {
        margin-top: 10px;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 13px;
        color: #0D452B;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: monospace;
        border: 1px solid #e8eaed;
    }

    .cv-url .copy-btn {
        padding: 4px 12px;
        border: none;
        border-radius: 6px;
        background: #0D452B;
        color: #fff;
        font-size: 12px;
        cursor: pointer;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .cv-url .copy-btn:hover {
        background: #072e1d;
    }

    /* ----- APPOINTMENTS ----- */
    .appointment-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .appointment-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .appointment-item:hover {
        background: #f0f5f0;
    }

    .appointment-item .appt-info .appt-client {
        font-weight: 600;
        font-size: 14px;
        color: #0d1b2a;
    }

    .appointment-item .appt-info .appt-date {
        font-size: 13px;
        color: #6b7a8a;
        display: block;
    }

    .appointment-item .appt-actions {
        display: flex;
        gap: 4px;
    }

    .appointment-item .appt-actions button {
        padding: 4px 10px;
        border: none;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .appointment-item .appt-actions .btn-join {
        background: #0d8c3c;
        color: #fff;
    }

    .appointment-item .appt-actions .btn-join:hover {
        background: #0a6f30;
    }

    .appointment-item .appt-actions .btn-reschedule {
        background: var(--color-accent);
        color: #0D452B;
    }

    .appointment-item .appt-actions .btn-reschedule:hover {
        background: #a8946a;
    }

    .appointment-item .appt-actions .btn-cancel {
        background: #fde8e8;
        color: #d14545;
    }

    .appointment-item .appt-actions .btn-cancel:hover {
        background: #f5d0d0;
    }

    /* ----- EARNINGS ----- */
    .earnings-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .earning-item {
        text-align: center;
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .earning-item:hover {
        background: #f0f5f0;
    }

    .earning-item .earning-month {
        font-size: 12px;
        color: #6b7a8a;
        font-weight: 600;
    }

    .earning-item .earning-amount {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #0D452B;
        display: block;
    }

    /* ----- REVIEWS ----- */
    .review-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .review-item {
        padding: 12px 14px;
        background: #f8fafc;
        border-radius: 10px;
        border-left: 3px solid #f5b342;
    }

    .review-item .review-stars {
        color: #f5b342;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .review-item .review-text {
        font-size: 14px;
        color: #2d3a4a;
        font-style: italic;
    }

    .review-item .review-author {
        font-size: 12px;
        color: #6b7a8a;
        font-weight: 500;
        margin-top: 2px;
    }

    /* ----- LEARNING CENTER ----- */
    .learning-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .learning-item {
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .learning-item:hover {
        background: #f0f5f0;
        transform: translateY(-2px);
    }

    .learning-item .learn-icon {
        font-size: 24px;
        display: block;
        margin-bottom: 4px;
    }

    .learning-item .learn-label {
        font-size: 12px;
        font-weight: 600;
        color: #0d1b2a;
    }

    /* ----- NOTIFICATIONS ----- */
    .notification-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .notification-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 13px;
        color: #2d3a4a;
        transition: all 0.3s ease;
        border-left: 3px solid var(--color-accent);
    }

    .notification-item:hover {
        background: #f0f5f0;
    }

    .notification-item .notif-icon {
        font-size: 18px;
        color: #0D452B;
        flex-shrink: 0;
    }

    .notification-item .notif-time {
        margin-left: auto;
        font-size: 11px;
        color: #6b7a8a;
        flex-shrink: 0;
    }

    .notification-item.unread {
        background: #f0f7f0;
        border-left-color: #0d8c3c;
    }

    /* ----- SETTINGS QUICK LINKS ----- */
    .settings-links {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .settings-links .setting-link {
        padding: 8px 16px;
        border-radius: 8px;
        border: 1px solid #e8eaed;
        background: #fff;
        font-size: 13px;
        font-weight: 500;
        color: #6b7a8a;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .settings-links .setting-link:hover {
        border-color: #0D452B;
        color: #0D452B;
        transform: translateY(-2px);
    }

    /* ============================================
       RESPONSIVE
    ============================================ */

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        .insights-list {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .network-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .cv-options {
            grid-template-columns: 1fr 1fr;
        }
        .learning-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .earnings-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .dashboard-header {
            padding: 20px 0 16px;
        }
        .dashboard-header-content {
            flex-direction: column;
        }
        .dashboard-header-left h1 {
            font-size: 24px;
        }
        .dashboard-header-right {
            width: 100%;
        }
        .dashboard-header-right .quick-btn {
            flex: 1;
            justify-content: center;
            font-size: 12px;
            padding: 8px 14px;
        }

        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .stat-card {
            padding: 12px;
        }
        .stat-card .stat-number {
            font-size: 20px;
        }

        .dashboard-body {
            padding: 16px 12px 30px;
        }
        .section-card {
            padding: 16px;
        }
        .section-card .card-header h3 {
            font-size: 17px;
        }

        .profile-card {
            flex-direction: column;
            text-align: center;
        }
        .profile-avatar {
            width: 64px;
            height: 64px;
            font-size: 24px;
        }
        .profile-info .profile-strength {
            justify-content: center;
        }
        .profile-actions {
            justify-content: center;
        }

        .portfolio-grid {
            grid-template-columns: 1fr;
        }

        .enquiry-item {
            flex-wrap: wrap;
            gap: 8px;
        }
        .enquiry-item .enquiry-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .opportunity-item {
            flex-wrap: wrap;
            gap: 8px;
        }
        .opportunity-item .opp-action {
            width: 100%;
        }

        .verification-status {
            flex-wrap: wrap;
            text-align: center;
            justify-content: center;
        }
        .verification-status .verify-action {
            margin-left: 0;
            width: 100%;
        }

        .insights-list {
            grid-template-columns: 1fr;
        }

        .cv-options {
            grid-template-columns: 1fr;
        }
        .cv-url {
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            font-size: 12px;
        }

        .earnings-grid {
            grid-template-columns: 1fr 1fr;
        }

        .learning-grid {
            grid-template-columns: 1fr 1fr;
        }

        .network-grid {
            grid-template-columns: 1fr 1fr;
        }

        .settings-links {
            justify-content: center;
        }
        .settings-links .setting-link {
            font-size: 12px;
            padding: 6px 12px;
        }

        .ai-examples .ai-tag {
            font-size: 11px;
            padding: 4px 10px;
        }
        .ai-input-group {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .stat-card .stat-number {
            font-size: 18px;
        }
        .stat-card .stat-label {
            font-size: 11px;
        }

        .dashboard-header-left h1 {
            font-size: 20px;
        }
        .dashboard-header-left .subheading {
            font-size: 14px;
        }

        .dashboard-header-right .quick-btn {
            font-size: 11px;
            padding: 6px 10px;
            gap: 4px;
        }
        .dashboard-header-right .quick-btn span {
            display: none;
        }

        .section-card {
            padding: 12px;
        }
        .section-card .card-header h3 {
            font-size: 15px;
        }

        .enquiry-item .enquiry-actions button {
            font-size: 10px;
            padding: 3px 8px;
        }

        .opportunity-item .opp-action {
            font-size: 12px;
            padding: 6px 14px;
        }

        .network-grid {
            grid-template-columns: 1fr 1fr;
        }
        .network-item .network-number {
            font-size: 18px;
        }

        .earnings-grid {
            grid-template-columns: 1fr 1fr;
        }
        .earning-item .earning-amount {
            font-size: 16px;
        }

        .learning-grid {
            grid-template-columns: 1fr 1fr;
        }
        .learning-item {
            padding: 8px;
        }
        .learning-item .learn-icon {
            font-size: 18px;
        }
        .learning-item .learn-label {
            font-size: 10px;
        }

        .settings-links .setting-link {
            font-size: 11px;
            padding: 4px 10px;
            gap: 4px;
        }
        .settings-links .setting-link span {
            display: none;
        }

        .notification-item {
            font-size: 12px;
            padding: 8px 10px;
        }
        .notification-item .notif-icon {
            font-size: 14px;
        }
        .notification-item .notif-time {
            font-size: 10px;
        }

        .review-item .review-text {
            font-size: 13px;
        }
        .review-item .review-stars {
            font-size: 12px;
        }
    }
</style>

<!-- ==========================================
   PROFESSIONAL DASHBOARD
========================================== -->
<section class="dashboard-page">

    <!-- DASHBOARD HEADER -->
    <div class="dashboard-header">
        <div class="dashboard-header-content">
            <div class="dashboard-header-left">
                <span class="greeting"><i class="fa-regular fa-hand-peace"></i> Welcome back,</span>
                <h1>Engr. Dominion Ndubuisi</h1>
                <div class="subheading">
                    <i class="fa-solid fa-chart-line"></i> Here's an overview of your professional activity.
                </div>
            </div>
            <div class="dashboard-header-right">
                <button class="quick-btn" onclick="showToast('Opening portfolio editor...')">
                    <i class="fa-solid fa-folder-open"></i> <span>Update Portfolio</span>
                </button>
                <button class="quick-btn primary" onclick="showToast('Starting verification process...')">
                    <i class="fa-solid fa-shield-check"></i> <span>Apply for Verification</span>
                </button>
                <button class="quick-btn" onclick="showToast('Showing opportunities...')">
                    <i class="fa-solid fa-briefcase"></i> <span>Find Opportunities</span>
                </button>
                <button class="quick-btn" onclick="shareProfile()">
                    <i class="fa-solid fa-share-nodes"></i> <span>Share Profile</span>
                </button>
                <button class="quick-btn" onclick="downloadCV()">
                    <i class="fa-solid fa-download"></i> <span>Download CV</span>
                </button>
            </div>
        </div>
    </div>

    <!-- DASHBOARD BODY -->
    <div class="dashboard-body">

        <!-- STATS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon">👁️</span>
                <span class="stat-number">435</span>
                <span class="stat-label">Profile Views</span>
                <span class="stat-change up"><i class="fa-solid fa-arrow-up"></i> +12%</span>
            </div>
            <div class="stat-card">
                <span class="stat-icon">🏗️</span>
                <span class="stat-number">18</span>
                <span class="stat-label">Projects Completed</span>
                <span class="stat-change up"><i class="fa-solid fa-arrow-up"></i> +3</span>
            </div>
            <div class="stat-card">
                <span class="stat-icon">📩</span>
                <span class="stat-number">12</span>
                <span class="stat-label">Client Enquiries</span>
                <span class="stat-change up"><i class="fa-solid fa-arrow-up"></i> +5</span>
            </div>
            <div class="stat-card">
                <span class="stat-icon">🖼️</span>
                <span class="stat-number">267</span>
                <span class="stat-label">Portfolio Views</span>
                <span class="stat-change up"><i class="fa-solid fa-arrow-up"></i> +8%</span>
            </div>
            <div class="stat-card">
                <span class="stat-icon">⭐</span>
                <span class="stat-number">24</span>
                <span class="stat-label">Reviews</span>
                <span class="stat-change up"><i class="fa-solid fa-arrow-up"></i> +2</span>
            </div>
            <div class="stat-card">
                <span class="stat-icon">📊</span>
                <span class="stat-number">92%</span>
                <span class="stat-label">Profile Strength</span>
                <span class="stat-change" style="color:#f5a623; background:#fef5e8;">Excellent</span>
            </div>
        </div>

        <!-- DASHBOARD GRID -->
        <div class="dashboard-grid">

            <!-- LEFT COLUMN -->
            <div class="left-column">

                <!-- MY PROFILE -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-user"></i> My Profile</h3>
                        <button class="card-action" onclick="editProfile()">Edit Profile <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="profile-card">
                        <div class="profile-avatar">
                            DN
                            <span class="verified-badge"><i class="fa-solid fa-check"></i></span>
                        </div>
                        <div class="profile-info">
                            <h4>Engr. Dominion Ndubuisi</h4>
                            <span class="title">Civil Engineer | Project Manager</span>
                            <span class="location"><i class="fa-solid fa-location-dot"></i> Abuja, Nigeria</span>
                            <span class="experience"><i class="fa-solid fa-calendar-check"></i> 8+ Years Experience</span>
                            <div class="profile-strength">
                                <span style="font-size:13px; font-weight:500; color:#6b7a8a;">Profile Strength</span>
                                <div class="progress-bar">
                                    <div class="fill" style="width:92%;"></div>
                                </div>
                                <span class="strength-text">92%</span>
                            </div>
                            <div class="profile-actions">
                                <button class="action-btn" onclick="editProfile()"><i class="fa-solid fa-pen"></i> Edit</button>
                                <button class="action-btn" onclick="shareProfile()"><i class="fa-solid fa-share-nodes"></i> Share</button>
                                <button class="action-btn" onclick="downloadCV()"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PORTFOLIO -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-folder-open"></i> My Portfolio</h3>
                        <button class="card-action" onclick="addProject()">Add Project <i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="portfolio-grid">
                        <div class="portfolio-item">
                            <span class="portfolio-icon">🏠</span>
                            <h4>4-Bedroom Duplex</h4>
                            <div class="portfolio-meta">
                                <span><i class="fa-solid fa-location-dot"></i> Abuja</span>
                                <span><i class="fa-solid fa-naira-sign"></i> ₦120M</span>
                            </div>
                            <span class="portfolio-status completed">Completed</span>
                        </div>
                        <div class="portfolio-item">
                            <span class="portfolio-icon">🏢</span>
                            <h4>Commercial Plaza</h4>
                            <div class="portfolio-meta">
                                <span><i class="fa-solid fa-location-dot"></i> Lagos</span>
                                <span><i class="fa-solid fa-naira-sign"></i> ₦500M</span>
                            </div>
                            <span class="portfolio-status ongoing">Ongoing</span>
                        </div>
                        <div class="portfolio-item">
                            <span class="portfolio-icon">🏘️</span>
                            <h4>Housing Estate</h4>
                            <div class="portfolio-meta">
                                <span><i class="fa-solid fa-location-dot"></i> Enugu</span>
                                <span><i class="fa-solid fa-naira-sign"></i> ₦800M</span>
                            </div>
                            <span class="portfolio-status planned">Planned</span>
                        </div>
                        <div class="portfolio-item">
                            <span class="portfolio-icon">🏛️</span>
                            <h4>Office Complex</h4>
                            <div class="portfolio-meta">
                                <span><i class="fa-solid fa-location-dot"></i> Abuja</span>
                                <span><i class="fa-solid fa-naira-sign"></i> ₦350M</span>
                            </div>
                            <span class="portfolio-status completed">Completed</span>
                        </div>
                    </div>
                    <button class="add-portfolio-btn" onclick="addProject()">
                        <i class="fa-solid fa-plus-circle"></i> Add New Project
                    </button>
                </div>

                <!-- CLIENT ENQUIRIES -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-envelope"></i> Client Enquiries</h3>
                        <button class="card-action" onclick="viewAllEnquiries()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="enquiry-list">
                        <div class="enquiry-item">
                            <div class="enquiry-info">
                                <span class="client-name">John D.</span>
                                <span class="service-type">Structural Design</span>
                            </div>
                            <span class="enquiry-status new">New</span>
                            <div class="enquiry-actions">
                                <button class="btn-call" onclick="makeCall('John D.')"><i class="fa-solid fa-phone"></i></button>
                                <button class="btn-whatsapp" onclick="sendWhatsApp('John D.')"><i class="fa-brands fa-whatsapp"></i></button>
                                <button class="btn-respond" onclick="respondEnquiry('John D.')">Respond</button>
                            </div>
                        </div>
                        <div class="enquiry-item">
                            <div class="enquiry-info">
                                <span class="client-name">Sarah A.</span>
                                <span class="service-type">Cost Estimation</span>
                            </div>
                            <span class="enquiry-status pending">Pending</span>
                            <div class="enquiry-actions">
                                <button class="btn-call" onclick="makeCall('Sarah A.')"><i class="fa-solid fa-phone"></i></button>
                                <button class="btn-whatsapp" onclick="sendWhatsApp('Sarah A.')"><i class="fa-brands fa-whatsapp"></i></button>
                                <button class="btn-respond" onclick="respondEnquiry('Sarah A.')">Respond</button>
                            </div>
                        </div>
                        <div class="enquiry-item">
                            <div class="enquiry-info">
                                <span class="client-name">Michael O.</span>
                                <span class="service-type">Consultation</span>
                            </div>
                            <span class="enquiry-status closed">Closed</span>
                            <div class="enquiry-actions">
                                <button class="btn-call" onclick="makeCall('Michael O.')"><i class="fa-solid fa-phone"></i></button>
                                <button class="btn-whatsapp" onclick="sendWhatsApp('Michael O.')"><i class="fa-brands fa-whatsapp"></i></button>
                                <button class="btn-respond" onclick="respondEnquiry('Michael O.')">Respond</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PROJECT OPPORTUNITIES -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-briefcase"></i> Recommended Opportunities</h3>
                        <button class="card-action" onclick="viewAllOpportunities()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="opportunity-list">
                        <div class="opportunity-item">
                            <div class="opp-info">
                                <span class="opp-title">Duplex Design & Supervision</span>
                                <span class="opp-location"><i class="fa-solid fa-location-dot"></i> Abuja</span>
                            </div>
                            <button class="opp-action" onclick="applyOpportunity('Duplex Design')">Apply</button>
                        </div>
                        <div class="opportunity-item">
                            <div class="opp-info">
                                <span class="opp-title">Quantity Surveying Services</span>
                                <span class="opp-location"><i class="fa-solid fa-location-dot"></i> Lagos</span>
                            </div>
                            <button class="opp-action" onclick="applyOpportunity('Quantity Surveying')">Apply</button>
                        </div>
                        <div class="opportunity-item">
                            <div class="opp-info">
                                <span class="opp-title">Site Supervision - 5-Storey Building</span>
                                <span class="opp-location"><i class="fa-solid fa-location-dot"></i> Enugu</span>
                            </div>
                            <button class="opp-action" onclick="applyOpportunity('Site Supervision')">Apply</button>
                        </div>
                    </div>
                </div>

                <!-- REVIEWS -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-star"></i> Client Reviews</h3>
                        <button class="card-action" onclick="viewAllReviews()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="review-list">
                        <div class="review-item">
                            <div class="review-stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p class="review-text">"Very professional and delivered ahead of schedule."</p>
                            <span class="review-author">— Mr. Adebayo, Lagos</span>
                        </div>
                        <div class="review-item">
                            <div class="review-stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p class="review-text">"Excellent communication throughout the project."</p>
                            <span class="review-author">— Mrs. Okafor, Abuja</span>
                        </div>
                        <div class="review-item">
                            <div class="review-stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-regular fa-star"></i>
                            </div>
                            <p class="review-text">"Great attention to detail and cost management."</p>
                            <span class="review-author">— Chief Eze, Enugu</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN -->
            <div class="right-column">

                <!-- VERIFICATION STATUS -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-shield-check"></i> Verification Status</h3>
                    </div>
                    <div class="verification-status">
                        <span class="verify-icon"><i class="fa-solid fa-circle-check"></i></span>
                        <div class="verify-info">
                            <h4>Verified Professional</h4>
                            <div class="verify-details">
                                Member #: <span>BW-2024-0042</span> • Verified: <span>15 Jan 2024</span><br>
                                Institution: <span>COREN, NSE</span>
                            </div>
                        </div>
                        <button class="verify-action" onclick="verifyProfile()">Verify My Profile</button>
                    </div>
                </div>

                <!-- BUILDWISE NETWORK -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-users"></i> My Network</h3>
                        <button class="card-action" onclick="viewNetwork()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="network-grid">
                        <div class="network-item">
                            <span class="network-number">54</span>
                            <span class="network-label">Suppliers</span>
                        </div>
                        <div class="network-item">
                            <span class="network-number">22</span>
                            <span class="network-label">Architects</span>
                        </div>
                        <div class="network-item">
                            <span class="network-number">41</span>
                            <span class="network-label">Engineers</span>
                        </div>
                        <div class="network-item">
                            <span class="network-number">36</span>
                            <span class="network-label">Contractors</span>
                        </div>
                    </div>
                    <div class="network-actions">
                        <button class="net-btn primary" onclick="connectNetwork()"><i class="fa-solid fa-user-plus"></i> Connect</button>
                        <button class="net-btn" onclick="messageNetwork()"><i class="fa-regular fa-comment"></i> Message</button>
                        <button class="net-btn" onclick="followNetwork()"><i class="fa-regular fa-eye"></i> Follow</button>
                    </div>
                </div>

                <!-- BUILDWISE AI -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-robot"></i> Ask BuildWise AI</h3>
                        <span style="font-size:11px; color:#6b7a8a; background:#f0f0f5; padding:2px 12px; border-radius:20px;">Beta</span>
                    </div>
                    <div class="ai-chat">
                        <div class="ai-examples">
                            <span class="ai-tag" onclick="askAI('What\'s the average cost per square meter in Abuja?')">💰 Cost per m² in Abuja</span>
                            <span class="ai-tag" onclick="askAI('Recommend suppliers for roofing materials in Lagos.')">🏠 Roofing suppliers</span>
                            <span class="ai-tag" onclick="askAI('Generate a BOQ for a 3-bedroom bungalow.')">📋 Generate BOQ</span>
                            <span class="ai-tag" onclick="askAI('What\'s trending in construction this month?')">📈 Trends</span>
                        </div>
                        <div class="ai-input-group">
                            <input type="text" id="aiQuery" placeholder="Ask BuildWise AI anything..." />
                            <button onclick="askAI(document.getElementById('aiQuery').value)"><i class="fa-solid fa-paper-plane"></i> Ask</button>
                        </div>
                    </div>
                </div>

                <!-- PROFESSIONAL INSIGHTS -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-lightbulb"></i> Market Intelligence</h3>
                        <button class="card-action" onclick="viewInsights()">View More <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="insights-list">
                        <div class="insight-tag">
                            <span class="trend-up"><i class="fa-solid fa-arrow-up"></i> +2%</span>
                            Cement prices increased
                        </div>
                        <div class="insight-tag">
                            <span class="trend-up"><i class="fa-solid fa-arrow-up"></i> +15%</span>
                            Roofing demand in Abuja
                        </div>
                        <div class="insight-tag">
                            <span class="trend-up"><i class="fa-solid fa-arrow-up"></i> +22%</span>
                            Smart Locks trending
                        </div>
                        <div class="insight-tag">
                            <span class="trend-neutral"><i class="fa-solid fa-plus"></i> +40</span>
                            New projects this month
                        </div>
                    </div>
                </div>

                <!-- DIGITAL CV -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-file"></i> My Professional Profile</h3>
                    </div>
                    <div class="cv-options">
                        <div class="cv-option" onclick="downloadCV()">
                            <span class="cv-icon">📄</span>
                            <span class="cv-label">Download CV</span>
                            <span class="cv-sub">PDF Format</span>
                        </div>
                        <div class="cv-option" onclick="shareProfile()">
                            <span class="cv-icon">🔗</span>
                            <span class="cv-label">Share Profile</span>
                            <span class="cv-sub">Public Link</span>
                        </div>
                        <div class="cv-option" onclick="showQRCode()" style="grid-column: span 2;">
                            <span class="cv-icon">📱</span>
                            <span class="cv-label">QR Code Profile</span>
                            <span class="cv-sub">Scan to view</span>
                        </div>
                    </div>
                    <div class="cv-url">
                        <span>buildwise.africa/pro/dominion-ndubuisi</span>
                        <button class="copy-btn" onclick="copyProfileUrl()"><i class="fa-regular fa-copy"></i> Copy</button>
                    </div>
                </div>

                <!-- APPOINTMENTS -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-calendar-check"></i> Upcoming Meetings</h3>
                        <button class="card-action" onclick="viewAppointments()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="appointment-list">
                        <div class="appointment-item">
                            <div class="appt-info">
                                <span class="appt-client">John Doe</span>
                                <span class="appt-date"><i class="fa-regular fa-clock"></i> Monday, 10:00 AM</span>
                            </div>
                            <div class="appt-actions">
                                <button class="btn-join" onclick="joinMeeting()"><i class="fa-solid fa-video"></i> Join</button>
                                <button class="btn-reschedule" onclick="rescheduleMeeting()"><i class="fa-regular fa-calendar"></i></button>
                                <button class="btn-cancel" onclick="cancelMeeting()"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        </div>
                        <div class="appointment-item">
                            <div class="appt-info">
                                <span class="appt-client">ABC Developers</span>
                                <span class="appt-date"><i class="fa-regular fa-clock"></i> Wednesday, 2:30 PM</span>
                            </div>
                            <div class="appt-actions">
                                <button class="btn-join" onclick="joinMeeting()"><i class="fa-solid fa-video"></i> Join</button>
                                <button class="btn-reschedule" onclick="rescheduleMeeting()"><i class="fa-regular fa-calendar"></i></button>
                                <button class="btn-cancel" onclick="cancelMeeting()"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EARNINGS TRACKER -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-wallet"></i> Earnings Overview</h3>
                        <button class="card-action" onclick="viewEarnings()">View Details <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="earnings-grid">
                        <div class="earning-item">
                            <span class="earning-month">January</span>
                            <span class="earning-amount">₦1.2M</span>
                        </div>
                        <div class="earning-item">
                            <span class="earning-month">February</span>
                            <span class="earning-amount">₦850K</span>
                        </div>
                        <div class="earning-item">
                            <span class="earning-month">March</span>
                            <span class="earning-amount">₦1.5M</span>
                        </div>
                    </div>
                    <div style="margin-top:10px; font-size:12px; color:#6b7a8a; text-align:center; background:#f8fafc; padding:8px; border-radius:8px;">
                        <i class="fa-regular fa-eye"></i> Visible only to you
                    </div>
                </div>

                <!-- LEARNING CENTER -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-graduation-cap"></i> Professional Resources</h3>
                        <button class="card-action" onclick="viewLearning()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="learning-grid">
                        <div class="learning-item" onclick="viewResource('Construction Trends Report')">
                            <span class="learn-icon">📊</span>
                            <span class="learn-label">Trends Report</span>
                        </div>
                        <div class="learning-item" onclick="viewResource('Cost Guides')">
                            <span class="learn-icon">📋</span>
                            <span class="learn-label">Cost Guides</span>
                        </div>
                        <div class="learning-item" onclick="viewResource('Industry News')">
                            <span class="learn-icon">📰</span>
                            <span class="learn-label">Industry News</span>
                        </div>
                        <div class="learning-item" onclick="viewResource('Webinars')">
                            <span class="learn-icon">🎓</span>
                            <span class="learn-label">Webinars</span>
                        </div>
                        <div class="learning-item" onclick="viewResource('Certification Opportunities')" style="grid-column: span 1;">
                            <span class="learn-icon">🏅</span>
                            <span class="learn-label">Certifications</span>
                        </div>
                    </div>
                </div>

                <!-- NOTIFICATIONS -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-bell"></i> Recent Activity</h3>
                        <button class="card-action" onclick="viewAllNotifications()">View All <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="notification-list">
                        <div class="notification-item unread">
                            <span class="notif-icon">📩</span>
                            New enquiry received from John D.
                            <span class="notif-time">2 min ago</span>
                        </div>
                        <div class="notification-item">
                            <span class="notif-icon">👁️</span>
                            Portfolio viewed by 12 people
                            <span class="notif-time">1 hour ago</span>
                        </div>
                        <div class="notification-item unread">
                            <span class="notif-icon">✅</span>
                            Verification approved
                            <span class="notif-time">3 hours ago</span>
                        </div>
                        <div class="notification-item">
                            <span class="notif-icon">💼</span>
                            New opportunity posted in Abuja
                            <span class="notif-time">5 hours ago</span>
                        </div>
                    </div>
                </div>

                <!-- SETTINGS -->
                <div class="section-card">
                    <div class="card-header">
                        <h3><i class="fa-solid fa-gear"></i> Settings</h3>
                    </div>
                    <div class="settings-links">
                        <button class="setting-link" onclick="editProfile()"><i class="fa-solid fa-user-pen"></i> <span>Edit Profile</span></button>
                        <button class="setting-link" onclick="manageNotifications()"><i class="fa-solid fa-bell"></i> <span>Notifications</span></button>
                        <button class="setting-link" onclick="managePrivacy()"><i class="fa-solid fa-lock"></i> <span>Privacy</span></button>
                        <button class="setting-link" onclick="manageSubscription()"><i class="fa-solid fa-crown"></i> <span>Subscription</span></button>
                        <button class="setting-link" onclick="manageSecurity()"><i class="fa-solid fa-shield"></i> <span>Security</span></button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>

<script>
    // ============================================
    // TOAST NOTIFICATION
    // ============================================
    function showToast(message) {
        let toast = document.querySelector('.toast-notification');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.style.cssText = `
                position: fixed;
                bottom: 24px;
                left: 50%;
                transform: translateX(-50%);
                background: #0D452B;
                color: #fff;
                padding: 14px 28px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 14px;
                box-shadow: 0 8px 40px rgba(13, 69, 43, 0.25);
                z-index: 9999;
                opacity: 0;
                transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
                pointer-events: none;
                font-family: 'Plus Jakarta Sans', sans-serif;
                max-width: 90%;
                text-align: center;
            `;
            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.style.opacity = '1';
        toast.style.transform = 'translateX(-50%) translateY(0)';

        clearTimeout(toast._timeout);
        toast._timeout = setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(-50%) translateY(20px)';
        }, 3000);
    }

    // ============================================
    // PROFILE ACTIONS
    // ============================================
    function editProfile() {
        showToast('📝 Opening profile editor...');
    }

    function shareProfile() {
        const url = 'buildwise.africa/pro/dominion-ndubuisi';
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(() => {
                showToast('✅ Profile link copied to clipboard!');
            });
        } else {
            showToast('🔗 Share your profile: ' + url);
        }
    }

    function downloadCV() {
        showToast('📄 Downloading CV...');
    }

    function copyProfileUrl() {
        const url = 'buildwise.africa/pro/dominion-ndubuisi';
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(() => {
                showToast('✅ Profile URL copied!');
            });
        } else {
            showToast('🔗 ' + url);
        }
    }

    function showQRCode() {
        showToast('📱 QR Code for your profile will appear here');
    }

    // ============================================
    // PORTFOLIO
    // ============================================
    function addProject() {
        showToast('🏗️ Opening add project form...');
    }

    // ============================================
    // ENQUIRIES
    // ============================================
    function makeCall(client) {
        showToast('📞 Calling ' + client + '...');
    }

    function sendWhatsApp(client) {
        showToast('💬 Opening WhatsApp for ' + client + '...');
    }

    function respondEnquiry(client) {
        showToast('✉️ Responding to ' + client + '...');
    }

    function viewAllEnquiries() {
        showToast('📩 Viewing all enquiries...');
    }

    // ============================================
    // OPPORTUNITIES
    // ============================================
    function applyOpportunity(title) {
        showToast('✅ Applied for: ' + title);
    }

    function viewAllOpportunities() {
        showToast('💼 Viewing all opportunities...');
    }

    // ============================================
    // VERIFICATION
    // ============================================
    function verifyProfile() {
        showToast('🛡️ Starting verification process...');
    }

    // ============================================
    // NETWORK
    // ============================================
    function viewNetwork() {
        showToast('👥 Viewing your network...');
    }

    function connectNetwork() {
        showToast('👤 Opening connection requests...');
    }

    function messageNetwork() {
        showToast('💬 Opening messages...');
    }

    function followNetwork() {
        showToast('👀 Opening follow suggestions...');
    }

    // ============================================
    // AI ASSISTANT
    // ============================================
    function askAI(query) {
        if (!query || query.trim() === '') {
            showToast('🤖 Please ask me something!');
            return;
        }
        showToast('🤖 AI: "' + query + '" — Processing...');
        document.getElementById('aiQuery').value = '';
    }

    // ============================================
    // INSIGHTS
    // ============================================
    function viewInsights() {
        showToast('📊 Viewing all market insights...');
    }

    // ============================================
    // APPOINTMENTS
    // ============================================
    function viewAppointments() {
        showToast('📅 Viewing all appointments...');
    }

    function joinMeeting() {
        showToast('🎥 Joining meeting...');
    }

    function rescheduleMeeting() {
        showToast('📅 Rescheduling meeting...');
    }

    function cancelMeeting() {
        if (confirm('Are you sure you want to cancel this meeting?')) {
            showToast('❌ Meeting cancelled');
        }
    }

    // ============================================
    // EARNINGS
    // ============================================
    function viewEarnings() {
        showToast('💰 Viewing earnings details...');
    }

    // ============================================
    // REVIEWS
    // ============================================
    function viewAllReviews() {
        showToast('⭐ Viewing all reviews...');
    }

    // ============================================
    // LEARNING
    // ============================================
    function viewResource(resource) {
        showToast('📚 Opening: ' + resource);
    }

    function viewLearning() {
        showToast('📚 Viewing all resources...');
    }

    // ============================================
    // NOTIFICATIONS
    // ============================================
    function viewAllNotifications() {
        showToast('🔔 Viewing all notifications...');
    }

    // ============================================
    // SETTINGS
    // ============================================
    function manageNotifications() {
        showToast('🔔 Managing notifications...');
    }

    function managePrivacy() {
        showToast('🔒 Managing privacy settings...');
    }

    function manageSubscription() {
        showToast('👑 Managing subscription...');
    }

    function manageSecurity() {
        showToast('🛡️ Managing security settings...');
    }

    // ============================================
    // INIT - Mark unread notifications
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Any initialization logic
        console.log('Professional Dashboard loaded');
    });
</script>
@endsection