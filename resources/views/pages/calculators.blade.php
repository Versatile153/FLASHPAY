@extends('layouts.app')

@section('title', 'Construction Cost Calculator - BuildWise')

@section('content')
<style>
    /* ============================================
       CALCULATOR PAGE STYLES
    ============================================ */

    .calculator-page {
        padding-top: 0;
        background: #ffffff;
    }

    /* ========== HERO ========== */
    .calculator-hero {
        background: linear-gradient(145deg, #0D452B 0%, #072e1d 100%);
        padding: clamp(40px, 8vw, 70px) 20px clamp(30px, 5vw, 50px);
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .calculator-hero::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -20%;
        width: 60%;
        height: 150%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.05) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .calculator-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -20%;
        width: 50%;
        height: 100%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.03) 0%, transparent 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .calculator-hero-content {
        position: relative;
        z-index: 1;
        max-width: 820px;
        margin: 0 auto;
    }

    .calculator-hero-content .badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 6px 22px;
        border-radius: 50px;
        font-size: clamp(12px, 1.2vw, 14px);
        font-weight: 600;
        color: #C7B68B;
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
    }

    .calculator-hero-content .badge i {
        margin-right: 6px;
    }

    .calculator-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(28px, 6vw, 48px);
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.1;
    }

    .calculator-hero-content h1 .highlight {
        color: #C7B68B;
    }

    .calculator-hero-content p {
        font-size: clamp(15px, 1.5vw, 19px);
        color: rgba(255, 255, 255, 0.75);
        max-width: 600px;
        margin: 0 auto clamp(24px, 4vw, 36px);
        line-height: 1.7;
    }

    .calculator-hero-stats {
        display: flex;
        justify-content: center;
        gap: clamp(20px, 5vw, 50px);
        flex-wrap: wrap;
    }

    .calculator-hero-stats .stat {
        display: flex;
        flex-direction: column;
    }

    .calculator-hero-stats .number {
        font-size: clamp(24px, 4vw, 36px);
        font-weight: 800;
        color: #34c759;
    }

    .calculator-hero-stats .label {
        font-size: clamp(12px, 1vw, 15px);
        color: rgba(255, 255, 255, 0.6);
    }

    /* ========== CALCULATOR BODY ========== */
    .calculator-body {
        max-width: 1280px;
        margin: 0 auto;
        padding: clamp(20px, 4vw, 48px) clamp(12px, 3vw, 24px);
        background: #ffffff;
    }

    /* ========== CALCULATOR LAYOUT ========== */
    .calculator-layout {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: clamp(20px, 3vw, 40px);
        margin-bottom: clamp(30px, 5vw, 56px);
    }

    /* ========== CALCULATOR FORM ========== */
    .calculator-form-wrapper {
        background: #ffffff;
        border-radius: 16px;
        padding: clamp(20px, 3vw, 36px);
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        border: 1px solid #f0f0f5;
    }

    .calculator-form-wrapper .form-header {
        margin-bottom: clamp(16px, 2vw, 24px);
    }

    .calculator-form-wrapper .form-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(22px, 3vw, 28px);
        font-weight: 800;
        color: #1E1E2A;
    }

    .calculator-form-wrapper .form-header p {
        font-size: clamp(14px, 1.1vw, 16px);
        color: #6B7A8A;
        margin-top: 2px;
    }

    .form-section {
        margin-bottom: clamp(16px, 2vw, 24px);
        padding-bottom: clamp(16px, 2vw, 24px);
        border-bottom: 1px solid #f0f0f5;
    }

    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .form-section h3 {
        font-size: clamp(15px, 1.2vw, 17px);
        font-weight: 700;
        color: #1E1E2A;
        margin-bottom: clamp(12px, 1.5vw, 18px);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-section h3 i {
        color: #0D452B;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(12px, 1.5vw, 18px);
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        font-size: clamp(13px, 1vw, 15px);
        color: #1E1E2A;
        margin-bottom: 4px;
    }

    .form-group label .required {
        color: #d14545;
    }

    .form-control {
        width: 100%;
        padding: clamp(10px, 1.2vw, 14px) clamp(14px, 1.5vw, 18px);
        border: 2px solid #E8EAED;
        border-radius: 10px;
        font-size: clamp(13px, 1vw, 15px);
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
        background: #fafbfc;
        color: #1E1E2A;
        appearance: none;
    }

    .form-control:focus {
        outline: none;
        border-color: #0D452B;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .form-control::placeholder {
        color: #aaa;
    }

    select.form-control {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23999' stroke-width='2' fill='none'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 40px;
        cursor: pointer;
    }

    /* ----- CHECKBOX GROUP ----- */
    .checkbox-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(8px, 1vw, 12px);
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: clamp(13px, 1vw, 15px);
        cursor: pointer;
        padding: clamp(6px, 0.8vw, 10px) clamp(10px, 1.2vw, 14px);
        border-radius: 8px;
        transition: background 0.3s ease;
        border: 1px solid transparent;
        color: #1E1E2A;
    }

    .checkbox-label:hover {
        background: #f5f7fa;
        border-color: #E8EAED;
    }

    .checkbox-label input[type="checkbox"] {
        display: none;
    }

    .checkbox-label .checkmark {
        width: 20px;
        height: 20px;
        border: 2px solid #d0d5dd;
        border-radius: 6px;
        display: inline-block;
        position: relative;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .checkbox-label input[type="checkbox"]:checked+.checkmark {
        background: #0d8c3c;
        border-color: #0d8c3c;
    }

    .checkbox-label input[type="checkbox"]:checked+.checkmark::after {
        content: '';
        position: absolute;
        left: 6px;
        top: 2px;
        width: 6px;
        height: 12px;
        border: solid #fff;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    /* ----- CALCULATE BUTTON ----- */
    .btn-calculate {
        width: 100%;
        padding: clamp(14px, 1.5vw, 18px);
        background: #0D452B;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: clamp(16px, 1.2vw, 18px);
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 8px;
    }

    .btn-calculate:hover {
        background: #072e1d;
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(13, 69, 43, 0.25);
    }

    .btn-calculate:active {
        transform: translateY(0);
    }

    .btn-calculate i {
        font-size: clamp(18px, 1.5vw, 22px);
    }

    /* ========== RESULTS PANEL ========== */
    .calculator-results-wrapper {
        background: #ffffff;
        border-radius: 16px;
        padding: clamp(20px, 3vw, 36px);
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        position: sticky;
        top: 100px;
        align-self: flex-start;
        border: 2px solid #e8f5ed;
    }

    .calculator-results-wrapper .result-header {
        margin-bottom: clamp(16px, 2vw, 24px);
    }

    .calculator-results-wrapper .result-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(22px, 3vw, 28px);
        font-weight: 800;
        color: #1E1E2A;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .calculator-results-wrapper .result-header h2 i {
        color: #0d8c3c;
    }

    .calculator-results-wrapper .result-header p {
        font-size: clamp(14px, 1.1vw, 16px);
        color: #6B7A8A;
        margin-top: 2px;
    }

    /* ----- TOTAL COST ----- */
    .result-total {
        background: linear-gradient(135deg, #e8f5ed 0%, #d0ebe0 100%);
        border-radius: 14px;
        padding: clamp(20px, 2.5vw, 28px);
        text-align: center;
        margin-bottom: clamp(20px, 2.5vw, 28px);
        border: 1px solid rgba(13, 140, 60, 0.1);
    }

    .result-total .total-label {
        display: block;
        font-size: clamp(12px, 1vw, 14px);
        color: #0d6b30;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .result-total .total-amount {
        display: block;
        font-family: 'Outfit', sans-serif;
        font-size: clamp(32px, 5vw, 44px);
        font-weight: 900;
        color: #0d8c3c;
        margin: 4px 0;
        line-height: 1.2;
    }

    .result-total .total-breakdown {
        font-size: clamp(12px, 0.9vw, 14px);
        color: #4a7a5a;
    }

    .result-total .total-features {
        display: block;
        font-size: clamp(12px, 0.9vw, 14px);
        color: #4a7a5a;
        margin-top: 4px;
    }

    /* ----- BREAKDOWN ----- */
    .result-breakdown h3 {
        font-size: clamp(15px, 1.2vw, 17px);
        font-weight: 700;
        color: #1E1E2A;
        margin-bottom: clamp(10px, 1.2vw, 14px);
    }

    .breakdown-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: clamp(8px, 0.8vw, 12px) 0;
        border-bottom: 1px solid #f0f0f5;
    }

    .breakdown-item:last-child {
        border-bottom: none;
    }

    .breakdown-item.total {
        border-top: 2px solid #0d8c3c;
        border-bottom: none;
        padding-top: clamp(12px, 1.2vw, 16px);
        margin-top: 4px;
    }

    .breakdown-item.total .breakdown-label {
        font-weight: 700;
        color: #1E1E2A;
        font-size: clamp(15px, 1.2vw, 17px);
    }

    .breakdown-item.total .breakdown-value {
        font-weight: 800;
        color: #1E1E2A;
        font-size: clamp(17px, 1.5vw, 20px);
    }

    .breakdown-label {
        font-size: clamp(13px, 1vw, 15px);
        color: #4a5a6a;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .breakdown-label .color-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .breakdown-value {
        font-size: clamp(14px, 1.1vw, 16px);
        font-weight: 600;
        color: #1E1E2A;
    }

    .breakdown-percent {
        font-size: clamp(12px, 0.9vw, 14px);
        color: #6B7A8A;
        min-width: 40px;
        text-align: right;
    }

    /* ----- RESULT ACTIONS ----- */
    .result-actions {
        display: flex;
        gap: clamp(8px, 1vw, 12px);
        margin-top: clamp(16px, 2vw, 24px);
        flex-wrap: wrap;
    }

    .result-actions .btn-action {
        flex: 1;
        padding: clamp(10px, 1.2vw, 14px) clamp(12px, 1.5vw, 20px);
        border-radius: 10px;
        font-weight: 600;
        font-size: clamp(12px, 1vw, 14px);
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        min-width: 70px;
    }

    .result-actions .btn-action.outline {
        background: transparent;
        color: #0D452B;
        border: 2px solid #0D452B;
    }

    .result-actions .btn-action.outline:hover {
        background: #0D452B;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .result-actions .btn-action.primary {
        background: #C7B68B;
        color: #0D452B;
        border: 2px solid #C7B68B;
    }

    .result-actions .btn-action.primary:hover {
        background: #a8946a;
        border-color: #a8946a;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(199, 182, 139, 0.3);
    }

    /* ----- DISCLAIMER ----- */
    .result-disclaimer {
        margin-top: clamp(12px, 1.5vw, 18px);
        padding: clamp(10px, 1.2vw, 14px) clamp(14px, 1.5vw, 18px);
        background: #fef5e8;
        border-radius: 10px;
        font-size: clamp(12px, 0.9vw, 14px);
        color: #8a6d30;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        border: 1px solid rgba(245, 166, 35, 0.15);
    }

    .result-disclaimer i {
        color: #f5a623;
        margin-top: 2px;
        font-size: clamp(14px, 1.1vw, 16px);
    }

    /* ========== HOW IT WORKS ========== */
    .how-it-works {
        margin: clamp(30px, 5vw, 56px) 0;
    }

    .section-header {
        text-align: center;
        margin-bottom: clamp(20px, 3vw, 36px);
    }

    .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(26px, 4vw, 36px);
        font-weight: 800;
        color: #1E1E2A;
    }

    .section-header h2 i {
        color: #C7B68B;
        margin-right: 8px;
    }

    .section-header p {
        font-size: clamp(14px, 1.2vw, 18px);
        color: #6B7A8A;
        margin-top: 4px;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: clamp(16px, 2vw, 28px);
    }

    .step-card {
        background: #ffffff;
        border-radius: 16px;
        padding: clamp(24px, 3vw, 36px) clamp(16px, 2vw, 28px);
        text-align: center;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        position: relative;
        border: 1px solid #f0f0f5;
    }

    .step-card:hover {
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.08);
        transform: translateY(-4px);
        border-color: #C7B68B;
    }

    .step-number {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        width: 32px;
        height: 32px;
        background: #0D452B;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }

    .step-icon {
        font-size: clamp(32px, 4vw, 44px);
        color: #C7B68B;
        margin-bottom: 12px;
    }

    .step-card h3 {
        font-size: clamp(16px, 1.3vw, 19px);
        font-weight: 700;
        margin-bottom: 6px;
        color: #1E1E2A;
    }

    .step-card p {
        font-size: clamp(13px, 1vw, 15px);
        color: #6B7A8A;
        line-height: 1.6;
    }

    /* ========== TRUSTED SECTION ========== */
    .trusted-section {
        margin: clamp(30px, 5vw, 50px) 0;
    }

    .trusted-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 120px), 1fr));
        gap: clamp(12px, 1.5vw, 20px);
    }

    .trusted-item {
        background: #ffffff;
        border-radius: 12px;
        padding: clamp(14px, 2vw, 24px) clamp(10px, 1.5vw, 16px);
        text-align: center;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f5;
    }

    .trusted-item:hover {
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
        border-color: #C7B68B;
    }

    .trusted-item .icon {
        font-size: clamp(24px, 3vw, 34px);
        color: #C7B68B;
        margin-bottom: 4px;
    }

    .trusted-item span {
        display: block;
        font-size: clamp(12px, 1vw, 14px);
        font-weight: 600;
        color: #1E1E2A;
    }

    /* ========== TESTIMONIALS ========== */
    .testimonials-section {
        margin: clamp(30px, 5vw, 50px) 0 clamp(20px, 3vw, 30px);
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: clamp(16px, 2vw, 28px);
    }

    .testimonial-card {
        background: #ffffff;
        border-radius: 16px;
        padding: clamp(20px, 2.5vw, 30px);
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f5;
    }

    .testimonial-card:hover {
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.08);
        transform: translateY(-4px);
        border-color: #C7B68B;
    }

    .testimonial-card .stars {
        color: #f5b342;
        font-size: clamp(13px, 1.1vw, 16px);
        margin-bottom: 10px;
        letter-spacing: 2px;
    }

    .testimonial-card p {
        font-size: clamp(14px, 1.1vw, 16px);
        color: #4a5a6a;
        line-height: 1.7;
        margin-bottom: 14px;
        font-style: italic;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .testimonial-author .avatar {
        width: clamp(40px, 4vw, 50px);
        height: clamp(40px, 4vw, 50px);
        border-radius: 50%;
        background: linear-gradient(135deg, #C7B68B, #a8946a);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(16px, 1.5vw, 20px);
        color: #ffffff;
        font-weight: 700;
    }

    .testimonial-author .name {
        display: block;
        font-weight: 700;
        font-size: clamp(13px, 1vw, 15px);
        color: #1E1E2A;
    }

    .testimonial-author .role {
        display: block;
        font-size: clamp(12px, 0.9vw, 14px);
        color: #6B7A8A;
    }

    /* ========== ANIMATIONS ========== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .calculator-results-wrapper {
        animation: fadeInUp 0.5s ease;
    }

    .breakdown-item {
        animation: fadeInUp 0.3s ease forwards;
        opacity: 0;
    }

    .breakdown-item:nth-child(1) {
        animation-delay: 0.05s;
    }
    .breakdown-item:nth-child(2) {
        animation-delay: 0.1s;
    }
    .breakdown-item:nth-child(3) {
        animation-delay: 0.15s;
    }
    .breakdown-item:nth-child(4) {
        animation-delay: 0.2s;
    }
    .breakdown-item:nth-child(5) {
        animation-delay: 0.25s;
    }
    .breakdown-item:nth-child(6) {
        animation-delay: 0.3s;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
        .calculator-layout {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .calculator-results-wrapper {
            position: static;
        }
        .testimonials-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 768px) {
        .calculator-hero {
            padding: 30px 16px 24px;
        }
        .calculator-hero-content h1 {
            font-size: clamp(22px, 5vw, 28px);
        }
        .calculator-hero-content p {
            font-size: clamp(14px, 2vw, 16px);
        }
        .calculator-hero-stats {
            gap: 16px;
        }
        .calculator-hero-stats .number {
            font-size: clamp(20px, 4vw, 26px);
        }

        .calculator-body {
            padding: 16px 12px 30px;
        }

        .calculator-form-wrapper {
            padding: 16px;
        }
        .calculator-results-wrapper {
            padding: 16px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .checkbox-group {
            grid-template-columns: 1fr;
        }

        .result-total .total-amount {
            font-size: clamp(26px, 5vw, 32px);
        }
        .result-actions {
            flex-direction: column;
        }
        .result-actions .btn-action {
            width: 100%;
        }

        .steps-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .trusted-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }

        .section-header h2 {
            font-size: clamp(20px, 4vw, 26px);
        }
        .section-header p {
            font-size: clamp(13px, 1.5vw, 15px);
        }
    }

    @media (max-width: 480px) {
        .calculator-hero-stats {
            gap: 12px;
        }
        .calculator-hero-stats .number {
            font-size: 18px;
        }
        .calculator-hero-stats .label {
            font-size: 11px;
        }

        .calculator-form-wrapper {
            padding: 12px;
            border-radius: 12px;
        }
        .calculator-results-wrapper {
            padding: 12px;
            border-radius: 12px;
        }

        .form-control {
            font-size: 13px;
            padding: 10px 12px;
        }

        .btn-calculate {
            font-size: 15px;
            padding: 12px;
        }

        .result-total {
            padding: 14px;
        }
        .result-total .total-amount {
            font-size: 24px;
        }

        .trusted-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .trusted-item {
            padding: 10px 8px;
        }
        .trusted-item .icon {
            font-size: 20px;
        }
        .trusted-item span {
            font-size: 11px;
        }

        .testimonial-card {
            padding: 14px;
        }
        .testimonial-card p {
            font-size: 13px;
        }

        .breakdown-item.total .breakdown-value {
            font-size: 15px;
        }
        .breakdown-value {
            font-size: 13px;
        }
        .breakdown-label {
            font-size: 12px;
        }

        .result-actions .btn-action {
            font-size: 12px;
            padding: 8px 12px;
        }

        .step-card {
            padding: 16px;
        }
        .step-icon {
            font-size: 28px;
        }
        .step-card h3 {
            font-size: 15px;
        }
        .step-card p {
            font-size: 12px;
        }
    }
</style>

<!-- ==========================================
   CALCULATOR PAGE
========================================== -->
<section class="calculator-page">

    <!-- HERO SECTION -->
    <div class="calculator-hero">
        <div class="calculator-hero-content">
            <div class="badge">
                <i class="fa-solid fa-calculator"></i> Smart Estimation Tool
            </div>
            <h1>Construction <span class="highlight">Cost Calculator</span></h1>
            <p>Estimate your project costs accurately in minutes with our smart calculator</p>
            <div class="calculator-hero-stats">
                <div class="stat">
                    <span class="number">50,000+</span>
                    <span class="label">Calculations Done</span>
                </div>
                <div class="stat">
                    <span class="number">95%</span>
                    <span class="label">Accuracy Rate</span>
                </div>
                <div class="stat">
                    <span class="number">5,000+</span>
                    <span class="label">Happy Users</span>
                </div>
                <div class="stat">
                    <span class="number">2 min</span>
                    <span class="label">Average Time</span>
                </div>
            </div>
        </div>
    </div>

    <!-- CALCULATOR BODY -->
    <div class="calculator-body">

        <!-- CALCULATOR LAYOUT -->
        <div class="calculator-layout">

            <!-- CALCULATOR FORM -->
            <div class="calculator-form-wrapper">
                <div class="form-header">
                    <h2>Project Details</h2>
                    <p>Fill in the details below to get an accurate estimate</p>
                </div>

                <form id="calculatorForm" onsubmit="return false;">

                    <!-- Project Information -->
                    <div class="form-section">
                        <h3><i class="fa-regular fa-file-lines"></i> Project Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="project_type">Project Type <span class="required">*</span></label>
                                <select id="project_type" class="form-control" onchange="calculateEstimate()">
                                    <option value="residential">Residential Building</option>
                                    <option value="commercial">Commercial Building</option>
                                    <option value="renovation">Renovation</option>
                                    <option value="infrastructure">Infrastructure</option>
                                    <option value="industrial">Industrial</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="location">Location <span class="required">*</span></label>
                                <select id="location" class="form-control" onchange="calculateEstimate()">
                                    <option value="abuja">Abuja</option>
                                    <option value="lagos" selected>Lagos</option>
                                    <option value="portharcourt">Port Harcourt</option>
                                    <option value="kano">Kano</option>
                                    <option value="enugu">Enugu</option>
                                    <option value="ibadan">Ibadan</option>
                                    <option value="benin">Benin City</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Building Specifications -->
                    <div class="form-section">
                        <h3><i class="fa-regular fa-building"></i> Building Specifications</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="sqm">Total Square Meters <span class="required">*</span></label>
                                <input type="number" id="sqm" class="form-control" placeholder="e.g., 200" value="200" min="10" oninput="calculateEstimate()" />
                            </div>
                            <div class="form-group">
                                <label for="bedrooms">Number of Bedrooms</label>
                                <input type="number" id="bedrooms" class="form-control" placeholder="e.g., 4" value="4" min="0" oninput="calculateEstimate()" />
                            </div>
                        </div>
                        <div class="form-row" style="margin-top: 12px;">
                            <div class="form-group">
                                <label for="floors">Number of Floors</label>
                                <input type="number" id="floors" class="form-control" placeholder="e.g., 2" value="1" min="1" oninput="calculateEstimate()" />
                            </div>
                            <div class="form-group">
                                <label for="bathrooms">Number of Bathrooms</label>
                                <input type="number" id="bathrooms" class="form-control" placeholder="e.g., 3" value="3" min="0" oninput="calculateEstimate()" />
                            </div>
                        </div>
                    </div>

                    <!-- Material Preferences -->
                    <div class="form-section">
                        <h3><i class="fa-solid fa-cubes"></i> Material Preferences</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="cement_brand">Cement Brand Preference</label>
                                <select id="cement_brand" class="form-control" onchange="calculateEstimate()">
                                    <option value="standard">Standard Quality</option>
                                    <option value="dangote">Dangote</option>
                                    <option value="bua">BUA</option>
                                    <option value="lafarge">Lafarge</option>
                                    <option value="premium">Premium Quality</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="finish_quality">Finish Quality</label>
                                <select id="finish_quality" class="form-control" onchange="calculateEstimate()">
                                    <option value="standard" selected>Standard</option>
                                    <option value="medium">Medium</option>
                                    <option value="premium">Premium</option>
                                    <option value="luxury">Luxury</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Features -->
                    <div class="form-section">
                        <h3><i class="fa-regular fa-star"></i> Additional Features</h3>
                        <div class="checkbox-group" id="featureCheckboxes">
                            <label class="checkbox-label">
                                <input type="checkbox" id="swimming_pool" onchange="calculateEstimate()" />
                                <span class="checkmark"></span>
                                Swimming Pool
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="solar_panels" onchange="calculateEstimate()" />
                                <span class="checkmark"></span>
                                Solar Panels
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="smart_home" onchange="calculateEstimate()" />
                                <span class="checkmark"></span>
                                Smart Home Automation
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="landscape" onchange="calculateEstimate()" />
                                <span class="checkmark"></span>
                                Landscaping
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="security_system" onchange="calculateEstimate()" />
                                <span class="checkmark"></span>
                                Security System
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="generator" onchange="calculateEstimate()" />
                                <span class="checkmark"></span>
                                Backup Generator
                            </label>
                        </div>
                    </div>

                    <button type="button" class="btn-calculate" id="calculateBtn" onclick="calculateEstimate()">
                        <i class="fa-solid fa-calculator"></i> Calculate Estimate
                    </button>
                </form>
            </div>

            <!-- RESULTS PANEL -->
            <div class="calculator-results-wrapper" id="resultsPanel">
                <div class="result-header">
                    <h2><i class="fa-solid fa-chart-simple"></i> Estimate Summary</h2>
                    <p>Based on your project specifications</p>
                </div>

                <!-- Total Cost -->
                <div class="result-total">
                    <span class="total-label">Estimated Total Cost</span>
                    <span class="total-amount" id="totalAmount">₦18,500,000</span>
                    <span class="total-breakdown">Includes materials, labor, and professional fees</span>
                    <span class="total-features" id="featureCostDisplay"></span>
                </div>

                <!-- Cost Breakdown -->
                <div class="result-breakdown">
                    <h3>Cost Breakdown</h3>
                    <div id="breakdownContainer">
                        <div class="breakdown-item">
                            <span class="breakdown-label"><span class="color-dot" style="background:#0D452B;"></span> Materials</span>
                            <span class="breakdown-value" id="materialsCost">₦8,325,000</span>
                            <span class="breakdown-percent">45%</span>
                        </div>
                        <div class="breakdown-item">
                            <span class="breakdown-label"><span class="color-dot" style="background:#C7B68B;"></span> Labor</span>
                            <span class="breakdown-value" id="laborCost">₦5,550,000</span>
                            <span class="breakdown-percent">30%</span>
                        </div>
                        <div class="breakdown-item">
                            <span class="breakdown-label"><span class="color-dot" style="background:#f5a623;"></span> Professional Fees</span>
                            <span class="breakdown-value" id="professionalCost">₦1,850,000</span>
                            <span class="breakdown-percent">10%</span>
                        </div>
                        <div class="breakdown-item">
                            <span class="breakdown-label"><span class="color-dot" style="background:#6B7A8A;"></span> Contingency</span>
                            <span class="breakdown-value" id="contingencyCost">₦1,295,000</span>
                            <span class="breakdown-percent">7%</span>
                        </div>
                        <div class="breakdown-item">
                            <span class="breakdown-label"><span class="color-dot" style="background:#d14545;"></span> Permits & Fees</span>
                            <span class="breakdown-value" id="permitsCost">₦925,000</span>
                            <span class="breakdown-percent">5%</span>
                        </div>
                        <div class="breakdown-item total">
                            <span class="breakdown-label">Total</span>
                            <span class="breakdown-value" id="breakdownTotal">₦18,500,000</span>
                            <span class="breakdown-percent">100%</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="result-actions">
                    <button class="btn-action outline" onclick="printResult()">
                        <i class="fa-solid fa-print"></i> Print
                    </button>
                    <button class="btn-action outline" onclick="downloadPDF()">
                        <i class="fa-solid fa-download"></i> PDF
                    </button>
                    <button class="btn-action primary" onclick="shareResult()">
                        <i class="fa-solid fa-share"></i> Share
                    </button>
                </div>

                <!-- Disclaimer -->
                <div class="result-disclaimer">
                    <i class="fa-solid fa-info-circle"></i>
                    <span>This is an estimate only. Actual costs may vary based on specific project requirements and market conditions.</span>
                </div>
            </div>
        </div>

        <!-- HOW IT WORKS -->
        <div class="how-it-works">
            <div class="section-header">
                <h2><i class="fa-solid fa-wand-magic-sparkles"></i> How It Works</h2>
                <p>Get your estimate in 3 simple steps</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon"><i class="fa-regular fa-pen-to-square"></i></div>
                    <h3>Enter Project Details</h3>
                    <p>Fill in your project specifications including size, location, and desired features.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon"><i class="fa-solid fa-gears"></i></div>
                    <h3>Select Preferences</h3>
                    <p>Choose material quality, finish standards, and additional features for your project.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon"><i class="fa-solid fa-chart-simple"></i></div>
                    <h3>Get Instant Estimate</h3>
                    <p>Receive a detailed cost breakdown including materials, labor, and professional fees.</p>
                </div>
            </div>
        </div>

        <!-- TRUSTED SECTION -->
        <div class="trusted-section">
            <div class="section-header">
                <h2><i class="fa-regular fa-circle-check"></i> Trusted By</h2>
                <p>Professionals across Africa rely on BuildWise for accurate estimates</p>
            </div>
            <div class="trusted-grid">
                <div class="trusted-item">
                    <div class="icon"><i class="fa-solid fa-user-tie"></i></div>
                    <span>Architects</span>
                </div>
                <div class="trusted-item">
                    <div class="icon"><i class="fa-solid fa-helmet-safety"></i></div>
                    <span>Engineers</span>
                </div>
                <div class="trusted-item">
                    <div class="icon"><i class="fa-solid fa-building"></i></div>
                    <span>Developers</span>
                </div>
                <div class="trusted-item">
                    <div class="icon"><i class="fa-solid fa-home"></i></div>
                    <span>Homeowners</span>
                </div>
                <div class="trusted-item">
                    <div class="icon"><i class="fa-solid fa-hard-hat"></i></div>
                    <span>Contractors</span>
                </div>
                <div class="trusted-item">
                    <div class="icon"><i class="fa-solid fa-chart-pie"></i></div>
                    <span>QS Professionals</span>
                </div>
            </div>
        </div>

        <!-- TESTIMONIALS -->
        <div class="testimonials-section">
            <div class="section-header">
                <h2><i class="fa-regular fa-comment"></i> What Our Users Say</h2>
                <p>Real feedback from professionals using BuildWise Calculator</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"The BuildWise calculator saved me weeks of manual estimation work. It's incredibly accurate and easy to use."</p>
                    <div class="testimonial-author">
                        <div class="avatar">GO</div>
                        <div>
                            <span class="name">Engr. Grace Obi</span>
                            <span class="role">Civil Engineer, Lagos</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"I've been using this calculator for all my projects. It's the most reliable estimation tool I've found for the Nigerian market."</p>
                    <div class="testimonial-author">
                        <div class="avatar">DN</div>
                        <div>
                            <span class="name">Arc. David Nwosu</span>
                            <span class="role">Architect, Abuja</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"The detailed breakdown helps me explain costs to clients clearly. It's a game-changer for my consulting practice."</p>
                    <div class="testimonial-author">
                        <div class="avatar">JO</div>
                        <div>
                            <span class="name">QS John Okafo</span>
                            <span class="role">Quantity Surveyor, Port Harcourt</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>

<script>
    // ============================================
    // CALCULATE ESTIMATE - FIXED VERSION
    // ============================================
    function calculateEstimate() {
        try {
            // Get form values
            const sqm = parseFloat(document.getElementById('sqm')?.value) || 0;
            const bedrooms = parseInt(document.getElementById('bedrooms')?.value) || 0;
            const floors = parseInt(document.getElementById('floors')?.value) || 1;
            const bathrooms = parseInt(document.getElementById('bathrooms')?.value) || 0;
            const projectType = document.getElementById('project_type')?.value || 'residential';
            const location = document.getElementById('location')?.value || 'lagos';
            const cementBrand = document.getElementById('cement_brand')?.value || 'standard';
            const finishQuality = document.getElementById('finish_quality')?.value || 'standard';

            // Additional features
            const features = {
                pool: document.getElementById('swimming_pool')?.checked || false,
                solar: document.getElementById('solar_panels')?.checked || false,
                smart: document.getElementById('smart_home')?.checked || false,
                landscape: document.getElementById('landscape')?.checked || false,
                security: document.getElementById('security_system')?.checked || false,
                generator: document.getElementById('generator')?.checked || false
            };

            // ============================================
            // BASE RATES PER SQM (₦)
            // ============================================
            const baseRates = {
                'abuja': 90000,
                'lagos': 95000,
                'portharcourt': 85000,
                'kano': 75000,
                'enugu': 78000,
                'ibadan': 72000,
                'benin': 70000
            };

            let baseRate = baseRates[location] || 80000;

            // ============================================
            // QUALITY MULTIPLIERS
            // ============================================
            const qualityMultipliers = {
                'standard': 1.0,
                'medium': 1.2,
                'premium': 1.5,
                'luxury': 2.0
            };
            let qualityMultiplier = qualityMultipliers[finishQuality] || 1.0;

            // ============================================
            // PROJECT TYPE MULTIPLIERS
            // ============================================
            const projectMultipliers = {
                'residential': 1.0,
                'commercial': 1.3,
                'renovation': 0.7,
                'infrastructure': 1.5,
                'industrial': 1.4
            };
            let projectMultiplier = projectMultipliers[projectType] || 1.0;

            // ============================================
            // CEMENT BRAND MULTIPLIERS
            // ============================================
            const cementMultipliers = {
                'standard': 1.0,
                'dangote': 1.05,
                'bua': 1.03,
                'lafarge': 1.04,
                'premium': 1.15
            };
            let cementMultiplier = cementMultipliers[cementBrand] || 1.0;

            // ============================================
            // FLOOR MULTIPLIER
            // ============================================
            let floorMultiplier = 1 + (floors - 1) * 0.08;

            // ============================================
            // FEATURE COSTS (₦)
            // ============================================
            const featureCosts = {
                'pool': 2000000,
                'solar': 1500000,
                'smart': 800000,
                'landscape': 500000,
                'security': 400000,
                'generator': 1200000
            };

            let totalFeatureCost = 0;
            let featureNames = [];
            for (const [key, checked] of Object.entries(features)) {
                if (checked) {
                    totalFeatureCost += featureCosts[key] || 0;
                    const nameMap = {
                        'pool': 'Swimming Pool',
                        'solar': 'Solar Panels',
                        'smart': 'Smart Home',
                        'landscape': 'Landscaping',
                        'security': 'Security System',
                        'generator': 'Generator'
                    };
                    featureNames.push(nameMap[key] || key);
                }
            }

            // ============================================
            // CALCULATE BASE COST
            // ============================================
            let baseCost = sqm * baseRate * qualityMultiplier * projectMultiplier * cementMultiplier * floorMultiplier;

            // Add feature costs
            let totalCost = baseCost + totalFeatureCost;

            // ============================================
            // BREAKDOWN PERCENTAGES
            // ============================================
            const breakdownPercentages = {
                'materials': 0.42,
                'labor': 0.28,
                'professional': 0.10,
                'contingency': 0.07,
                'permits': 0.05
            };

            // Adjust for features (features are added to materials)
            let adjustedBase = totalCost - totalFeatureCost;
            let materialsCost = (adjustedBase * breakdownPercentages.materials) + totalFeatureCost;
            let laborCost = adjustedBase * breakdownPercentages.labor;
            let professionalCost = adjustedBase * breakdownPercentages.professional;
            let contingencyCost = adjustedBase * breakdownPercentages.contingency;
            let permitsCost = adjustedBase * breakdownPercentages.permits;

            // Recalculate total from breakdown
            let breakdownTotal = materialsCost + laborCost + professionalCost + contingencyCost + permitsCost;

            // Format currency with ₦
            const formatCurrency = (amount) => {
                return '₦' + Math.round(amount).toLocaleString();
            };

            // ============================================
            // UPDATE DOM
            // ============================================
            document.getElementById('totalAmount').textContent = formatCurrency(breakdownTotal);
            document.getElementById('materialsCost').textContent = formatCurrency(materialsCost);
            document.getElementById('laborCost').textContent = formatCurrency(laborCost);
            document.getElementById('professionalCost').textContent = formatCurrency(professionalCost);
            document.getElementById('contingencyCost').textContent = formatCurrency(contingencyCost);
            document.getElementById('permitsCost').textContent = formatCurrency(permitsCost);
            document.getElementById('breakdownTotal').textContent = formatCurrency(breakdownTotal);

            // Update feature display
            const featureDisplay = document.getElementById('featureCostDisplay');
            if (featureNames.length > 0) {
                featureDisplay.textContent = 'Includes: ' + featureNames.join(', ') + ' (+' + formatCurrency(totalFeatureCost) + ')';
            } else {
                featureDisplay.textContent = '';
            }

            // Update percentages
            const items = document.querySelectorAll('.breakdown-item:not(.total)');
            const values = [materialsCost, laborCost, professionalCost, contingencyCost, permitsCost];
            items.forEach((item, index) => {
                const percent = breakdownTotal > 0 ? (values[index] / breakdownTotal * 100) : 0;
                const percentEl = item.querySelector('.breakdown-percent');
                if (percentEl) {
                    percentEl.textContent = Math.round(percent) + '%';
                }
            });

            // Update total percent
            const totalPercent = document.querySelector('.breakdown-item.total .breakdown-percent');
            if (totalPercent) {
                totalPercent.textContent = '100%';
            }

            // Animation
            const results = document.getElementById('resultsPanel');
            results.style.animation = 'none';
            setTimeout(() => {
                results.style.animation = 'fadeInUp 0.5s ease';
            }, 10);

        } catch (error) {
            console.error('Calculation error:', error);
            showToast('⚠️ There was an error calculating your estimate. Please check your inputs.');
        }
    }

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
                bottom: 100px;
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
        }, 4000);
    }

    // ============================================
    // PRINT RESULT
    // ============================================
    function printResult() {
        window.print();
    }

    // ============================================
    // DOWNLOAD PDF
    // ============================================
    function downloadPDF() {
        showToast('📄 PDF download will be available soon. You can print to PDF using the Print button.');
    }

    // ============================================
    // SHARE RESULT
    // ============================================
    function shareResult() {
        const total = document.getElementById('totalAmount')?.textContent || '₦0';
        const message = '🏗️ My construction estimate: ' + total + ' - Calculated with BuildWise Calculator 🏗️';

        if (navigator.share) {
            navigator.share({
                title: 'My Construction Estimate',
                text: message,
                url: window.location.href
            }).catch(() => {});
        } else {
            // Fallback - copy to clipboard
            if (navigator.clipboard) {
                navigator.clipboard.writeText(message).then(() => {
                    showToast('✅ Copied to clipboard! Share it with your contacts.');
                }).catch(() => {
                    showToast('📋 ' + message);
                });
            } else {
                showToast('📋 ' + message);
            }
        }
    }

    // ============================================
    // AUTO-CALCULATE ON INPUT CHANGE
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-calculate on any input change
        const inputs = document.querySelectorAll('#calculatorForm input, #calculatorForm select');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                clearTimeout(window.calcTimeout);
                window.calcTimeout = setTimeout(calculateEstimate, 300);
            });
            input.addEventListener('input', function() {
                clearTimeout(window.calcTimeout);
                window.calcTimeout = setTimeout(calculateEstimate, 500);
            });
        });

        // Initial calculation
        setTimeout(calculateEstimate, 500);
    });

    // ============================================
    // KEYBOARD SHORTCUT: Enter to calculate
    // ============================================
    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const activeElement = document.activeElement;
            if (activeElement && activeElement.closest('#calculatorForm')) {
                e.preventDefault();
                calculateEstimate();
                showToast('🔄 Recalculating...');
            }
        }
    });

    // ============================================
    // HANDLE CALCULATE BUTTON CLICK
    // ============================================
    document.getElementById('calculateBtn')?.addEventListener('click', function() {
        calculateEstimate();
        showToast('✅ Estimate updated!');
    });

    console.log('🏗️ BuildWise Calculator loaded successfully!');
    console.log('💡 Tip: All inputs auto-calculate. Press Enter for quick recalc.');
</script>
@endsection