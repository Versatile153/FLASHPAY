@extends('layouts.app')

@section('title', 'BuildWise AI Assistant - Your Construction Copilot')

@section('content')
<style>
    /* ============================================
    AI ASSISTANT PAGE STYLES - COMPLETE REDESIGN
    ============================================ */
    
    :root {
        --ai-primary: #0D452B;
        --ai-primary-dark: #072e1d;
        --ai-accent: #C7B68B;
        --ai-accent-dark: #a8946a;
        --ai-white: #FDFDFD;
        --ai-cream: #F8F6F0;
        --ai-slate: #6B7A8A;
        --ai-charcoal: #1E1E2A;
        --ai-success: #0d8c3c;
        --ai-warning: #f5a623;
        --ai-danger: #dc2626;
        --ai-info: #3b82f6;
        --ai-shadow: 0 2px 16px rgba(0,0,0,0.04);
        --ai-shadow-hover: 0 12px 48px rgba(0,0,0,0.08);
        --ai-radius: 16px;
        --ai-radius-sm: 10px;
        --ai-transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ai-page {
        padding-top: 0;
        background: #f8fafc;
    }

    /* ============================================
    HERO SECTION
    ============================================ */
    .ai-hero {
        background: linear-gradient(145deg, var(--ai-primary) 0%, var(--ai-primary-dark) 100%);
        padding: clamp(50px, 8vw, 80px) 20px clamp(40px, 5vw, 60px);
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .ai-hero::before {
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

    .ai-hero::after {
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

    .ai-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
    }

    .ai-hero-content .ai-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        padding: 6px 22px;
        border-radius: 50px;
        font-size: clamp(12px, 1.2vw, 14px);
        font-weight: 600;
        color: var(--ai-accent);
        border: 1px solid rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
        letter-spacing: 0.5px;
    }

    .ai-hero-content .ai-badge i {
        margin-right: 6px;
    }

    .ai-hero-content h1 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(32px, 6vw, 56px);
        font-weight: 800;
        margin-bottom: 12px;
        line-height: 1.1;
    }

    .ai-hero-content h1 .highlight {
        color: var(--ai-accent);
    }

    .ai-hero-content p {
        font-size: clamp(16px, 1.5vw, 20px);
        color: rgba(255, 255, 255, 0.75);
        max-width: 600px;
        margin: 0 auto clamp(24px, 3vw, 36px);
        line-height: 1.7;
    }

    /* ============================================
    AI PROMPT BOX
    ============================================ */
    .ai-prompt-box {
        max-width: 750px;
        margin: 0 auto 20px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: var(--ai-radius);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 4px;
        display: flex;
        align-items: center;
        transition: var(--ai-transition);
        backdrop-filter: blur(10px);
    }

    .ai-prompt-box:focus-within {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 4px rgba(199, 182, 139, 0.1);
    }

    .ai-prompt-box input {
        flex: 1;
        padding: clamp(14px, 1.2vw, 18px) clamp(16px, 1.5vw, 22px);
        background: transparent;
        border: none;
        color: #fff;
        font-size: clamp(15px, 1vw, 17px);
        outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ai-prompt-box input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .ai-prompt-box .btn-ai {
        padding: clamp(12px, 1vw, 16px) clamp(24px, 2.5vw, 36px);
        background: var(--ai-accent);
        color: var(--ai-primary);
        border: none;
        border-radius: var(--ai-radius-sm);
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        cursor: pointer;
        transition: var(--ai-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .ai-prompt-box .btn-ai:hover {
        background: var(--ai-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(199, 182, 139, 0.3);
    }

    .ai-prompt-examples {
        display: flex;
        gap: clamp(8px, 1vw, 14px);
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .ai-prompt-examples .example-tag {
        padding: clamp(4px, 0.5vw, 8px) clamp(12px, 1vw, 18px);
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.06);
        font-size: clamp(11px, 0.8vw, 13px);
        color: rgba(255, 255, 255, 0.6);
        cursor: pointer;
        transition: var(--ai-transition);
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .ai-prompt-examples .example-tag:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        transform: translateY(-2px);
    }

    .ai-prompt-examples .example-tag i {
        margin-right: 4px;
    }

    /* ============================================
    QUICK ACTIONS
    ============================================ */
    .quick-actions-section {
        padding: clamp(30px, 5vw, 50px) 20px;
        max-width: 1280px;
        margin: 0 auto;
    }

    .quick-actions-section .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .quick-actions-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--ai-charcoal);
    }

    .quick-actions-section .section-header p {
        font-size: clamp(14px, 1.2vw, 17px);
        color: var(--ai-slate);
        margin-top: 4px;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr));
        gap: clamp(14px, 1.5vw, 20px);
    }

    .quick-action-card {
        background: #fff;
        border-radius: var(--ai-radius);
        padding: clamp(20px, 2vw, 28px);
        text-align: center;
        box-shadow: var(--ai-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--ai-transition);
        cursor: pointer;
    }

    .quick-action-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--ai-shadow-hover);
        border-color: var(--ai-accent);
    }

    .quick-action-card .icon {
        font-size: clamp(32px, 3vw, 44px);
        display: block;
        margin-bottom: 10px;
    }

    .quick-action-card .title {
        font-weight: 700;
        font-size: clamp(13px, 1vw, 15px);
        color: var(--ai-charcoal);
    }

    .quick-action-card .desc {
        font-size: clamp(11px, 0.8vw, 13px);
        color: var(--ai-slate);
        margin-top: 2px;
        line-height: 1.5;
    }

    /* ============================================
    CHAT INTERFACE SECTION
    ============================================ */
    .chat-section {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .chat-section .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .chat-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--ai-charcoal);
    }

    .chat-section .section-header p {
        font-size: clamp(14px, 1.2vw, 17px);
        color: var(--ai-slate);
        margin-top: 4px;
    }

    .chat-interface {
        background: #fff;
        border-radius: var(--ai-radius);
        overflow: hidden;
        box-shadow: var(--ai-shadow);
        border: 1px solid #f0f0f5;
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        min-height: 500px;
    }

    /* Chat Sidebar */
    .chat-sidebar {
        background: var(--ai-cream);
        padding: clamp(20px, 2.5vw, 28px);
        border-right: 1px solid #f0f0f5;
        display: flex;
        flex-direction: column;
    }

    .chat-sidebar .sidebar-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(16px, 1.3vw, 18px);
        font-weight: 700;
        color: var(--ai-charcoal);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chat-sidebar .sidebar-title i {
        color: var(--ai-success);
    }

    .chat-sidebar .sidebar-subtitle {
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--ai-slate);
        margin-bottom: 16px;
    }

    .chat-sidebar .suggestion-item {
        padding: clamp(10px, 1vw, 14px) clamp(12px, 1.2vw, 16px);
        background: #fff;
        border-radius: var(--ai-radius-sm);
        margin-bottom: 6px;
        cursor: pointer;
        transition: var(--ai-transition);
        border: 1px solid transparent;
        font-size: clamp(13px, 0.8vw, 14px);
        color: var(--ai-charcoal);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chat-sidebar .suggestion-item:hover {
        border-color: var(--ai-accent);
        transform: translateX(4px);
        box-shadow: var(--ai-shadow);
    }

    .chat-sidebar .suggestion-item .suggestion-icon {
        color: var(--ai-accent);
        font-size: clamp(14px, 0.9vw, 16px);
    }

    .chat-sidebar .suggestion-item .suggestion-badge {
        margin-left: auto;
        font-size: clamp(9px, 0.6vw, 11px);
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 50px;
        background: #e8f5ed;
        color: var(--ai-success);
    }

    .chat-sidebar .sidebar-footer {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #f0f0f5;
        font-size: clamp(11px, 0.7vw, 13px);
        color: var(--ai-slate);
        display: flex;
        justify-content: space-between;
    }

    /* Chat Main */
    .chat-main {
        display: flex;
        flex-direction: column;
        height: 500px;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: clamp(16px, 2vw, 24px);
        display: flex;
        flex-direction: column;
        gap: 14px;
        background: #fafbfc;
    }

    .chat-messages::-webkit-scrollbar {
        width: 4px;
    }
    .chat-messages::-webkit-scrollbar-thumb {
        background: var(--ai-accent);
        border-radius: 4px;
    }

    .message {
        display: flex;
        gap: 10px;
        max-width: 85%;
        animation: messageIn 0.4s ease;
    }

    @keyframes messageIn {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .message.ai-message { align-self: flex-start; }
    .message.user-message { align-self: flex-end; flex-direction: row-reverse; }

    .message-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #e8f5ed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: var(--ai-success);
        flex-shrink: 0;
    }

    .user-message .message-avatar {
        background: var(--ai-primary);
        color: #fff;
    }

    .message-bubble {
        background: #fff;
        padding: clamp(10px, 1vw, 14px) clamp(14px, 1.2vw, 18px);
        border-radius: 12px;
        border-top-left-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        font-size: clamp(13px, 0.8vw, 15px);
        line-height: 1.7;
        color: var(--ai-charcoal);
    }

    .user-message .message-bubble {
        background: var(--ai-primary);
        color: #fff;
        border-top-left-radius: 12px;
        border-top-right-radius: 4px;
    }

    .message-bubble p { margin-bottom: 8px; }
    .message-bubble p:last-child { margin-bottom: 0; }

    .message-bubble .message-list {
        list-style: none;
        padding: 0;
        margin: 8px 0;
    }
    .message-bubble .message-list li {
        padding: 4px 0 4px 20px;
        position: relative;
    }
    .message-bubble .message-list li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--ai-success);
        font-weight: bold;
    }

    .message-actions {
        margin-top: 8px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .message-actions .action-btn {
        padding: clamp(4px, 0.4vw, 6px) clamp(12px, 1vw, 16px);
        border-radius: 20px;
        border: 1px solid #f0f0f5;
        background: #fff;
        font-size: clamp(11px, 0.7vw, 12px);
        font-weight: 600;
        color: var(--ai-slate);
        cursor: pointer;
        transition: var(--ai-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .message-actions .action-btn:hover {
        border-color: var(--ai-primary);
        color: var(--ai-primary);
        background: #f8fafc;
    }

    .message-actions .action-btn.primary {
        background: var(--ai-primary);
        color: #fff;
        border-color: var(--ai-primary);
    }

    .message-actions .action-btn.primary:hover {
        background: var(--ai-primary-dark);
    }

    .message-time {
        font-size: 10px;
        color: var(--ai-slate);
        margin-top: 4px;
        display: block;
    }
    .user-message .message-time { text-align: right; }

    /* Chat Input */
    .chat-input-area {
        border-top: 1px solid #f0f0f5;
        padding: clamp(10px, 1vw, 14px) clamp(16px, 1.5vw, 20px);
        background: #fff;
        flex-shrink: 0;
    }

    .chat-input-wrapper {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        background: #f5f7fa;
        border-radius: var(--ai-radius-sm);
        padding: 4px 4px 4px 14px;
        border: 2px solid #f0f0f5;
        transition: var(--ai-transition);
    }

    .chat-input-wrapper:focus-within {
        border-color: var(--ai-primary);
        background: #fff;
    }

    .chat-input-wrapper textarea {
        flex: 1;
        border: none;
        background: transparent;
        padding: 8px 0;
        font-size: clamp(13px, 0.8vw, 15px);
        font-family: 'Plus Jakarta Sans', sans-serif;
        resize: none;
        outline: none;
        max-height: 100px;
        min-height: 40px;
        color: var(--ai-charcoal);
    }

    .chat-input-wrapper textarea::placeholder {
        color: var(--ai-slate);
    }

    .chat-input-wrapper .send-btn {
        width: 44px;
        height: 44px;
        border: none;
        background: var(--ai-primary);
        color: #fff;
        border-radius: var(--ai-radius-sm);
        cursor: pointer;
        transition: var(--ai-transition);
        font-size: 16px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chat-input-wrapper .send-btn:hover {
        background: var(--ai-primary-dark);
        transform: scale(1.05);
    }

    .chat-input-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 6px;
        font-size: clamp(11px, 0.7vw, 12px);
        color: var(--ai-slate);
    }

    /* Typing Indicator */
    .typing-dots {
        display: flex;
        gap: 4px;
        padding: 4px 0;
    }
    .typing-dots span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--ai-slate);
        animation: typingDot 1.4s infinite both;
    }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typingDot {
        0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* ============================================
    COST ESTIMATOR SECTION
    ============================================ */
    .estimator-section {
        max-width: 1280px;
        margin: clamp(40px, 6vw, 60px) auto;
        padding: 0 20px;
    }

    .estimator-section .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .estimator-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--ai-charcoal);
    }

    .estimator-section .section-header p {
        font-size: clamp(14px, 1.2vw, 17px);
        color: var(--ai-slate);
        margin-top: 4px;
    }

    .estimator-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(20px, 2.5vw, 32px);
        background: #fff;
        border-radius: var(--ai-radius);
        padding: clamp(24px, 3vw, 36px);
        box-shadow: var(--ai-shadow);
        border: 1px solid #f0f0f5;
    }

    .estimator-inputs {
        display: flex;
        flex-direction: column;
        gap: clamp(12px, 1.2vw, 16px);
    }

    .estimator-inputs .input-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .estimator-inputs .input-group label {
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--ai-charcoal);
    }

    .estimator-inputs .input-group select,
    .estimator-inputs .input-group input {
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1vw, 16px);
        border: 2px solid #f0f0f5;
        border-radius: var(--ai-radius-sm);
        font-size: clamp(13px, 0.8vw, 15px);
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: var(--ai-transition);
        background: #fafbfc;
        color: var(--ai-charcoal);
        width: 100%;
    }

    .estimator-inputs .input-group select:focus,
    .estimator-inputs .input-group input:focus {
        border-color: var(--ai-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .estimator-result {
        background: var(--ai-cream);
        border-radius: var(--ai-radius);
        padding: clamp(20px, 2vw, 28px);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .estimator-result .result-label {
        font-size: clamp(13px, 0.9vw, 15px);
        color: var(--ai-slate);
        font-weight: 500;
        text-align: center;
    }

    .estimator-result .result-total {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(36px, 5vw, 48px);
        font-weight: 900;
        color: var(--ai-primary);
        text-align: center;
        margin: 4px 0;
    }

    .estimator-result .result-breakdown {
        margin-top: 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .estimator-result .result-breakdown .breakdown-item {
        display: flex;
        justify-content: space-between;
        padding: clamp(4px, 0.4vw, 6px) 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--ai-charcoal);
    }

    .estimator-result .result-breakdown .breakdown-item:last-child {
        border-bottom: none;
    }

    .estimator-result .result-breakdown .breakdown-item .amount {
        font-weight: 600;
        color: var(--ai-primary);
    }

    .estimator-result .btn-estimate {
        margin-top: 16px;
        padding: clamp(10px, 1vw, 14px);
        background: var(--ai-primary);
        color: #fff;
        border: none;
        border-radius: var(--ai-radius-sm);
        font-weight: 700;
        font-size: clamp(14px, 0.9vw, 16px);
        cursor: pointer;
        transition: var(--ai-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        width: 100%;
    }

    .estimator-result .btn-estimate:hover {
        background: var(--ai-primary-dark);
        transform: translateY(-2px);
    }

    /* ============================================
    BOQ GENERATOR
    ============================================ */
    .boq-section {
        max-width: 1280px;
        margin: clamp(40px, 6vw, 60px) auto;
        padding: 0 20px;
    }

    .boq-section .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .boq-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--ai-charcoal);
    }

    .boq-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(20px, 2.5vw, 32px);
        background: #fff;
        border-radius: var(--ai-radius);
        padding: clamp(24px, 3vw, 36px);
        box-shadow: var(--ai-shadow);
        border: 1px solid #f0f0f5;
    }

    .boq-inputs {
        display: flex;
        flex-direction: column;
        gap: clamp(12px, 1.2vw, 16px);
    }

    .boq-inputs .input-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .boq-inputs .input-group label {
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--ai-charcoal);
    }

    .boq-inputs .input-group select,
    .boq-inputs .input-group input {
        padding: clamp(8px, 0.8vw, 12px) clamp(12px, 1vw, 16px);
        border: 2px solid #f0f0f5;
        border-radius: var(--ai-radius-sm);
        font-size: clamp(13px, 0.8vw, 15px);
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: var(--ai-transition);
        background: #fafbfc;
        color: var(--ai-charcoal);
        width: 100%;
    }

    .boq-inputs .input-group select:focus,
    .boq-inputs .input-group input:focus {
        border-color: var(--ai-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(13, 69, 43, 0.06);
    }

    .boq-result {
        background: var(--ai-cream);
        border-radius: var(--ai-radius);
        padding: clamp(20px, 2vw, 28px);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .boq-result .boq-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .boq-result .boq-list .boq-item {
        display: flex;
        justify-content: space-between;
        padding: clamp(4px, 0.4vw, 6px) 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        font-size: clamp(12px, 0.8vw, 14px);
        color: var(--ai-charcoal);
    }

    .boq-result .boq-list .boq-item:last-child {
        border-bottom: none;
    }

    .boq-result .boq-list .boq-item .material {
        font-weight: 500;
    }

    .boq-result .boq-list .boq-item .quantity {
        color: var(--ai-slate);
    }

    .boq-result .boq-list .boq-item .price {
        font-weight: 600;
        color: var(--ai-primary);
    }

    .boq-result .boq-total {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 2px solid var(--ai-primary);
        display: flex;
        justify-content: space-between;
        font-weight: 700;
        font-size: clamp(16px, 1.2vw, 18px);
        color: var(--ai-charcoal);
    }

    .boq-result .boq-total .amount {
        color: var(--ai-primary);
    }

    .boq-result .boq-actions {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .boq-result .boq-actions .btn {
        flex: 1;
        padding: clamp(8px, 0.8vw, 12px);
        border-radius: var(--ai-radius-sm);
        font-weight: 600;
        font-size: clamp(12px, 0.8vw, 14px);
        cursor: pointer;
        transition: var(--ai-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        text-align: center;
        min-width: 80px;
    }

    .boq-result .boq-actions .btn.primary {
        background: var(--ai-primary);
        color: #fff;
    }

    .boq-result .boq-actions .btn.primary:hover {
        background: var(--ai-primary-dark);
        transform: translateY(-2px);
    }

    .boq-result .boq-actions .btn.outline {
        background: transparent;
        color: var(--ai-primary);
        border: 2px solid var(--ai-primary);
    }

    .boq-result .boq-actions .btn.outline:hover {
        background: var(--ai-primary);
        color: #fff;
        transform: translateY(-2px);
    }

    /* ============================================
    KNOWLEDGE CENTER
    ============================================ */
    .knowledge-section {
        max-width: 1280px;
        margin: clamp(40px, 6vw, 60px) auto;
        padding: 0 20px;
    }

    .knowledge-section .section-header {
        text-align: center;
        margin-bottom: clamp(24px, 3vw, 36px);
    }

    .knowledge-section .section-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: var(--ai-charcoal);
    }

    .knowledge-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr));
        gap: clamp(14px, 1.5vw, 20px);
    }

    .knowledge-card {
        background: #fff;
        border-radius: var(--ai-radius);
        padding: clamp(20px, 2vw, 28px);
        text-align: center;
        box-shadow: var(--ai-shadow);
        border: 1px solid #f0f0f5;
        transition: var(--ai-transition);
        cursor: pointer;
    }

    .knowledge-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--ai-shadow-hover);
        border-color: var(--ai-accent);
    }

    .knowledge-card .icon {
        font-size: clamp(32px, 3vw, 40px);
        display: block;
        margin-bottom: 8px;
    }

    .knowledge-card .title {
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        color: var(--ai-charcoal);
    }

    .knowledge-card .desc {
        font-size: clamp(12px, 0.8vw, 13px);
        color: var(--ai-slate);
        margin-top: 2px;
    }

    .knowledge-card .count {
        display: inline-block;
        margin-top: 8px;
        font-size: clamp(11px, 0.7vw, 12px);
        font-weight: 600;
        color: var(--ai-success);
        background: #e8f5ed;
        padding: 2px 14px;
        border-radius: 50px;
    }

    /* ============================================
    CTA SECTION
    ============================================ */
    .ai-cta-section {
        max-width: 1280px;
        margin: clamp(30px, 5vw, 50px) auto;
        padding: 0 20px;
    }

    .ai-cta-box {
        background: linear-gradient(145deg, var(--ai-primary) 0%, var(--ai-primary-dark) 100%);
        border-radius: var(--ai-radius);
        padding: clamp(40px, 5vw, 60px);
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .ai-cta-box::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 40%;
        height: 80%;
        background: radial-gradient(circle, rgba(199, 182, 139, 0.06), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ai-cta-box .content {
        position: relative;
        z-index: 1;
    }

    .ai-cta-box h2 {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(24px, 3vw, 36px);
        font-weight: 800;
        margin-bottom: 8px;
    }

    .ai-cta-box h2 i {
        color: var(--ai-accent);
    }

    .ai-cta-box p {
        font-size: clamp(14px, 1.2vw, 18px);
        color: rgba(255, 255, 255, 0.7);
        max-width: 600px;
        margin: 0 auto 24px;
    }

    .ai-cta-box .cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .ai-cta-box .cta-buttons .btn {
        padding: clamp(12px, 1.2vw, 16px) clamp(28px, 3vw, 40px);
        border-radius: var(--ai-radius-sm);
        font-weight: 700;
        font-size: clamp(14px, 1vw, 16px);
        cursor: pointer;
        transition: var(--ai-transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .ai-cta-box .cta-buttons .btn-white {
        background: #fff;
        color: var(--ai-primary);
    }

    .ai-cta-box .cta-buttons .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(255, 255, 255, 0.2);
    }

    .ai-cta-box .cta-buttons .btn-outline-white {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .ai-cta-box .cta-buttons .btn-outline-white:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-3px);
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
        .chat-interface {
            grid-template-columns: 1fr;
        }
        .chat-sidebar {
            border-right: none;
            border-bottom: 1px solid #f0f0f5;
        }
        .chat-sidebar .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .chat-sidebar .suggestion-item {
            width: auto;
            margin-bottom: 0;
            padding: 6px 12px;
            font-size: 12px;
        }
        .chat-sidebar .suggestion-item .suggestion-badge {
            display: none;
        }
        .chat-main {
            height: 450px;
        }
        .estimator-grid,
        .boq-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .ai-hero {
            padding: 36px 16px 28px;
        }
        .ai-hero-content h1 {
            font-size: clamp(24px, 5vw, 30px);
        }

        .ai-prompt-box {
            flex-direction: column;
            background: rgba(255,255,255,0.04);
            padding: 8px;
        }
        .ai-prompt-box input {
            padding: 12px 16px;
            width: 100%;
        }
        .ai-prompt-box .btn-ai {
            width: 100%;
            justify-content: center;
            padding: 12px;
        }

        .ai-prompt-examples .example-tag {
            font-size: 10px;
            padding: 3px 10px;
        }

        .chat-main {
            height: 400px;
        }
        .chat-messages {
            padding: 12px;
        }
        .message {
            max-width: 95%;
        }

        .quick-actions-grid {
            grid-template-columns: 1fr 1fr;
        }

        .ai-cta-box .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        .ai-cta-box .cta-buttons .btn {
            width: 100%;
            max-width: 300px;
            justify-content: center;
        }

        .knowledge-grid {
            grid-template-columns: 1fr 1fr;
        }

        .estimator-result .result-total {
            font-size: clamp(28px, 4vw, 34px);
        }
    }

    @media (max-width: 480px) {
        .quick-actions-grid {
            grid-template-columns: 1fr 1fr;
        }
        .knowledge-grid {
            grid-template-columns: 1fr;
        }
        .chat-main {
            height: 350px;
        }
        .message-bubble {
            font-size: 13px;
            padding: 8px 12px;
        }
        .chat-input-wrapper textarea {
            font-size: 13px;
            min-height: 32px;
        }
        .chat-input-wrapper .send-btn {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }
        .message-actions .action-btn {
            font-size: 10px;
            padding: 2px 10px;
        }
        .boq-result .boq-actions {
            flex-direction: column;
        }
        .boq-result .boq-actions .btn {
            width: 100%;
        }
        .ai-cta-box {
            padding: 24px 16px;
        }
    }

    @media (max-width: 360px) {
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
        .chat-sidebar .suggestions {
            flex-direction: column;
        }
        .chat-sidebar .suggestion-item {
            width: 100%;
        }
    }
</style>

<!-- ==========================================
AI ASSISTANT PAGE
========================================== -->
<div class="ai-page">

    <!-- ===== HERO SECTION ===== -->
    <div class="ai-hero">
        <div class="ai-hero-content">
            <div class="ai-badge">
                <i class="fa-solid fa-robot"></i> AI Construction Copilot
            </div>
            <h1>Meet <span class="highlight">BuildWise AI</span></h1>
            <p>Your intelligent construction assistant for procurement, pricing, project management, and market intelligence.</p>

            <!-- AI Prompt Box -->
            <div class="ai-prompt-box">
                <input type="text" id="mainPrompt" placeholder="Ask BuildWise AI anything..." />
                <button class="btn-ai" onclick="askFromHero()">
                    <i class="fa-solid fa-arrow-right"></i> Ask BuildWise AI
                </button>
            </div>

            <div class="ai-prompt-examples">
                <span class="example-tag" onclick="setPrompt('Cost of building a duplex in Abuja.')">
                    <i class="fa-solid fa-naira-sign"></i> Cost of duplex in Abuja
                </span>
                <span class="example-tag" onclick="setPrompt('Find suppliers for roofing sheets in Lagos.')">
                    <i class="fa-solid fa-warehouse"></i> Find roofing suppliers
                </span>
                <span class="example-tag" onclick="setPrompt('Generate a BOQ for a 3-bedroom bungalow.')">
                    <i class="fa-solid fa-file-lines"></i> Generate BOQ
                </span>
                <span class="example-tag" onclick="setPrompt('Explain raft foundation.')">
                    <i class="fa-solid fa-book"></i> Explain raft foundation
                </span>
            </div>
        </div>
    </div>

    <!-- ===== QUICK ACTIONS ===== -->
    <div class="quick-actions-section">
        <div class="section-header">
            <h2>⚡ Quick Actions</h2>
            <p>Get started with AI-powered tools for your construction needs</p>
        </div>
        <div class="quick-actions-grid">
            <div class="quick-action-card" onclick="scrollToSection('estimator')">
                <span class="icon">💰</span>
                <div class="title">Cost Estimator</div>
                <div class="desc">Estimate the cost of your project</div>
            </div>
            <div class="quick-action-card" onclick="scrollToSection('boq')">
                <span class="icon">📋</span>
                <div class="title">Generate BOQ</div>
                <div class="desc">Create Bills of Quantities in seconds</div>
            </div>
            <div class="quick-action-card" onclick="openChat()">
                <span class="icon">🔍</span>
                <div class="title">Supplier Finder</div>
                <div class="desc">Discover trusted suppliers near you</div>
            </div>
            <div class="quick-action-card" onclick="openChat()">
                <span class="icon">📊</span>
                <div class="title">Quote Analyzer</div>
                <div class="desc">Compare supplier quotations</div>
            </div>
            <div class="quick-action-card" onclick="openChat()">
                <span class="icon">📈</span>
                <div class="title">Price Checker</div>
                <div class="desc">View current market prices</div>
            </div>
            <div class="quick-action-card" onclick="openChat()">
                <span class="icon">🛠️</span>
                <div class="title">Construction Advisor</div>
                <div class="desc">Get expert construction answers</div>
            </div>
        </div>
    </div>

    <!-- ===== CHAT INTERFACE ===== -->
    <div class="chat-section" id="chatSection">
        <div class="section-header">
            <h2>💬 Chat with BuildWise AI</h2>
            <p>Ask anything and get instant, intelligent answers</p>
        </div>
        <div class="chat-interface">
            <!-- Sidebar -->
            <div class="chat-sidebar">
                <div class="sidebar-title">
                    <i class="fa-solid fa-robot"></i> Suggested Questions
                </div>
                <div class="sidebar-subtitle">Click to ask instantly</div>
                <div class="suggestions">
                    <div class="suggestion-item" onclick="askSuggestion('How much will it cost to build a 5-bedroom duplex in Guzape?')">
                        <span class="suggestion-icon">🏠</span>
                        Cost of 5-bedroom duplex in Guzape
                        <span class="suggestion-badge">Popular</span>
                    </div>
                    <div class="suggestion-item" onclick="askSuggestion('Find roofing suppliers in Abuja with good reviews.')">
                        <span class="suggestion-icon">🏗️</span>
                        Find roofing suppliers in Abuja
                    </div>
                    <div class="suggestion-item" onclick="askSuggestion('Generate a BOQ for a bungalow project.')">
                        <span class="suggestion-icon">📋</span>
                        Generate BOQ for a bungalow
                    </div>
                    <div class="suggestion-item" onclick="askSuggestion('Compare Dangote vs BUA cement quality.')">
                        <span class="suggestion-icon">⚖️</span>
                        Compare Dangote vs BUA cement
                    </div>
                    <div class="suggestion-item" onclick="askSuggestion('What is the current price of 12mm iron rod?')">
                        <span class="suggestion-icon">💰</span>
                        Price of 12mm iron rod
                    </div>
                    <div class="suggestion-item" onclick="askSuggestion('Find a structural engineer in Lagos.')">
                        <span class="suggestion-icon">👷</span>
                        Find structural engineer in Lagos
                    </div>
                </div>
                <div class="sidebar-footer">
                    <span><i class="fa-regular fa-circle-check"></i> AI v2.1</span>
                    <span><i class="fa-regular fa-clock"></i> 24/7 Available</span>
                </div>
            </div>

            <!-- Chat Main -->
            <div class="chat-main">
                <div class="chat-messages" id="chatMessages">
                    <!-- Welcome Message -->
                    <div class="message ai-message">
                        <div class="message-avatar"><i class="fa-solid fa-robot"></i></div>
                        <div class="message-content">
                            <div class="message-bubble">
                                <p>👋 Hello! I'm your BuildWise AI Assistant.</p>
                                <p>I can help you with:</p>
                                <ul class="message-list">
                                    <li>💰 Check real-time material prices</li>
                                    <li>🏗️ Estimate construction costs</li>
                                    <li>📋 Generate Bills of Quantities</li>
                                    <li>🔍 Find suppliers and professionals</li>
                                    <li>📊 Compare quotes and materials</li>
                                    <li>📐 Get expert construction advice</li>
                                </ul>
                                <p>What would you like to know today?</p>
                                <div class="message-actions">
                                    <button class="action-btn" onclick="askSuggestion('How much is cement today?')">💰 Cement price</button>
                                    <button class="action-btn" onclick="askSuggestion('Find suppliers for tiles.')">🪨 Find tile suppliers</button>
                                    <button class="action-btn primary" onclick="askSuggestion('Generate a BOQ for my project.')">📋 Generate BOQ</button>
                                </div>
                            </div>
                            <span class="message-time">Just now</span>
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="chat-input-area">
                    <div class="chat-input-wrapper">
                        <textarea id="chatInput" rows="1" placeholder="Ask anything about construction..." maxlength="500"></textarea>
                        <button class="send-btn" onclick="sendChatMessage()">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                    <div class="chat-input-footer">
                        <span><span id="charCount">0</span>/500</span>
                        <span><i class="fa-regular fa-lightbulb"></i> Ask about prices, materials, costs, or professionals</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== COST ESTIMATOR ===== -->
    <div class="estimator-section" id="estimator">
        <div class="section-header">
            <h2>💰 Construction Cost Estimator</h2>
            <p>Get an instant estimate for your construction project</p>
        </div>
        <div class="estimator-grid">
            <div class="estimator-inputs">
                <div class="input-group">
                    <label for="estType">Project Type</label>
                    <select id="estType">
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="renovation">Renovation</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="estLocation">Location</label>
                    <select id="estLocation">
                        <option value="abuja">Abuja</option>
                        <option value="lagos">Lagos</option>
                        <option value="portharcourt">Port Harcourt</option>
                        <option value="kano">Kano</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="estSqm">Size (sqm)</label>
                    <input type="number" id="estSqm" value="200" min="50" max="10000" />
                </div>
                <div class="input-group">
                    <label for="estFloors">Number of Floors</label>
                    <input type="number" id="estFloors" value="1" min="1" max="20" />
                </div>
                <div class="input-group">
                    <label for="estFinish">Finish Level</label>
                    <select id="estFinish">
                        <option value="standard">Standard</option>
                        <option value="medium">Medium</option>
                        <option value="premium">Premium</option>
                        <option value="luxury">Luxury</option>
                    </select>
                </div>
                <button class="btn-estimate" onclick="calculateEstimate()">
                    <i class="fa-solid fa-calculator"></i> Calculate Estimate
                </button>
            </div>
            <div class="estimator-result" id="estimatorResult">
                <span class="result-label">Estimated Total Cost</span>
                <span class="result-total" id="estTotal">₦0</span>
                <div class="result-breakdown">
                    <div class="breakdown-item">
                        <span>Foundation</span>
                        <span class="amount" id="estFoundation">₦0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Structure</span>
                        <span class="amount" id="estStructure">₦0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Roofing</span>
                        <span class="amount" id="estRoofing">₦0</span>
                    </div>
                    <div class="breakdown-item">
                        <span>Finishing</span>
                        <span class="amount" id="estFinishing">₦0</span>
                    </div>
                </div>
                <div class="result-breakdown" style="margin-top:8px;padding-top:8px;border-top:2px solid var(--ai-primary);">
                    <div class="breakdown-item" style="font-weight:700;font-size:clamp(14px,1vw,16px);">
                        <span>Total</span>
                        <span class="amount" id="estTotalBreakdown">₦0</span>
                    </div>
                </div>
                <button class="btn-estimate" onclick="sendEstimateToChat()" style="margin-top:8px;background:var(--ai-accent);color:var(--ai-primary);">
                    <i class="fa-regular fa-comment"></i> Send to AI Chat
                </button>
            </div>
        </div>
    </div>

    <!-- ===== BOQ GENERATOR ===== -->
    <div class="boq-section" id="boq">
        <div class="section-header">
            <h2>📋 BOQ Generator</h2>
            <p>Generate Bills of Quantities in minutes</p>
        </div>
        <div class="boq-grid">
            <div class="boq-inputs">
                <div class="input-group">
                    <label for="boqType">Project Type</label>
                    <select id="boqType">
                        <option value="bungalow">Bungalow</option>
                        <option value="duplex">Duplex</option>
                        <option value="commercial">Commercial</option>
                        <option value="renovation">Renovation</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="boqBedrooms">Number of Bedrooms</label>
                    <input type="number" id="boqBedrooms" value="3" min="1" max="10" />
                </div>
                <div class="input-group">
                    <label for="boqFloors">Number of Floors</label>
                    <input type="number" id="boqFloors" value="1" min="1" max="10" />
                </div>
                <div class="input-group">
                    <label for="boqLocation">Location</label>
                    <select id="boqLocation">
                        <option value="abuja">Abuja</option>
                        <option value="lagos">Lagos</option>
                        <option value="portharcourt">Port Harcourt</option>
                        <option value="kano">Kano</option>
                    </select>
                </div>
                <button class="btn-estimate" onclick="generateBOQ()">
                    <i class="fa-solid fa-file-lines"></i> Generate BOQ
                </button>
            </div>
            <div class="boq-result" id="boqResult">
                <div class="boq-list" id="boqList">
                    <div class="boq-item">
                        <span class="material">Cement (50kg)</span>
                        <span class="quantity">0 bags</span>
                        <span class="price">₦0</span>
                    </div>
                    <div class="boq-item">
                        <span class="material">Iron Rods (various sizes)</span>
                        <span class="quantity">0 tons</span>
                        <span class="price">₦0</span>
                    </div>
                    <div class="boq-item">
                        <span class="material">Sand (building)</span>
                        <span class="quantity">0 trips</span>
                        <span class="price">₦0</span>
                    </div>
                    <div class="boq-item">
                        <span class="material">Granite (3/4")</span>
                        <span class="quantity">0 trips</span>
                        <span class="price">₦0</span>
                    </div>
                    <div class="boq-item">
                        <span class="material">Roofing Sheets</span>
                        <span class="quantity">0 sheets</span>
                        <span class="price">₦0</span>
                    </div>
                    <div class="boq-item">
                        <span class="material">Tiles (floor & wall)</span>
                        <span class="quantity">0 sqm</span>
                        <span class="price">₦0</span>
                    </div>
                    <div class="boq-item">
                        <span class="material">Doors (various)</span>
                        <span class="quantity">0 units</span>
                        <span class="price">₦0</span>
                    </div>
                </div>
                <div class="boq-total">
                    <span>Total Estimated Cost</span>
                    <span class="amount" id="boqTotal">₦0</span>
                </div>
                <div class="boq-actions">
                    <button class="btn primary" onclick="exportBOQ('pdf')"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                    <button class="btn outline" onclick="exportBOQ('excel')"><i class="fa-solid fa-file-excel"></i> Excel</button>
                    <button class="btn outline" onclick="exportBOQ('csv')"><i class="fa-solid fa-file-csv"></i> CSV</button>
                    <button class="btn primary" onclick="sendBOQToChat()" style="background:var(--ai-accent);color:var(--ai-primary);">
                        <i class="fa-regular fa-comment"></i> Send to Chat
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== KNOWLEDGE CENTER ===== -->
    <div class="knowledge-section">
        <div class="section-header">
            <h2>📚 Knowledge Center</h2>
            <p>Learn construction concepts, materials, and best practices</p>
        </div>
        <div class="knowledge-grid">
            <div class="knowledge-card" onclick="askSuggestion('What is a strip foundation?')">
                <span class="icon">🏗️</span>
                <div class="title">Architecture</div>
                <div class="desc">Foundation types, building design</div>
                <span class="count">24 topics</span>
            </div>
            <div class="knowledge-card" onclick="askSuggestion('What is reinforced concrete?')">
                <span class="icon">🛠️</span>
                <div class="title">Engineering</div>
                <div class="desc">Structural, civil, mechanical</div>
                <span class="count">31 topics</span>
            </div>
            <div class="knowledge-card" onclick="askSuggestion('How does procurement work in construction?')">
                <span class="icon">📊</span>
                <div class="title">Procurement</div>
                <div class="desc">Sourcing, tendering, contracts</div>
                <span class="count">18 topics</span>
            </div>
            <div class="knowledge-card" onclick="askSuggestion('What are the best materials for roofing?')">
                <span class="icon">🧱</span>
                <div class="title">Materials</div>
                <div class="desc">Cement, steel, tiles, roofing</div>
                <span class="count">42 topics</span>
            </div>
            <div class="knowledge-card" onclick="askSuggestion('What is quantity surveying?')">
                <span class="icon">📐</span>
                <div class="title">Quantity Surveying</div>
                <div class="desc">Cost estimation, BOQ, measurement</div>
                <span class="count">15 topics</span>
            </div>
            <div class="knowledge-card" onclick="askSuggestion('Difference between porcelain and ceramic tiles?')">
                <span class="icon">🎨</span>
                <div class="title">Design & Finishes</div>
                <div class="desc">Tiles, paint, finishes</div>
                <span class="count">22 topics</span>
            </div>
        </div>
    </div>

    <!-- ===== CTA SECTION ===== -->
    <div class="ai-cta-section">
        <div class="ai-cta-box">
            <div class="content">
                <h2><i class="fa-solid fa-robot"></i> Ready to Build Smarter?</h2>
                <p>Start using BuildWise AI today and get instant answers to all your construction questions.</p>
                <div class="cta-buttons">
                    <a href="#chatSection" class="btn btn-white">
                        <i class="fa-regular fa-comment"></i> Start Chatting Now
                    </a>
                    <a href="#estimator" class="btn btn-outline-white">
                        <i class="fa-solid fa-calculator"></i> Try Cost Estimator
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    // ==========================================
    // HERO PROMPT
    // ==========================================
    function setPrompt(text) {
        document.getElementById('mainPrompt').value = text;
        askFromHero();
    }

    function askFromHero() {
        const text = document.getElementById('mainPrompt').value.trim();
        if (!text) {
            alert('Please enter a question.');
            return;
        }
        document.getElementById('chatInput').value = text;
        sendChatMessage();
        document.getElementById('chatSection').scrollIntoView({ behavior: 'smooth' });
    }

    // ==========================================
    // CHAT FUNCTIONS
    // ==========================================
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const charCount = document.getElementById('charCount');

    // Auto-resize textarea
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        charCount.textContent = this.value.length;
    });

    // Send message
    function sendChatMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        addMessage(message, 'user');
        chatInput.value = '';
        chatInput.style.height = 'auto';
        charCount.textContent = '0';

        showTypingIndicator();

        setTimeout(() => {
            removeTypingIndicator();
            const response = generateAIResponse(message);
            addMessage(response, 'ai');
            scrollToBottom();
        }, 1000 + Math.random() * 1500);
    }

    function askSuggestion(text) {
        document.getElementById('chatInput').value = text;
        sendChatMessage();
        document.getElementById('chatSection').scrollIntoView({ behavior: 'smooth' });
    }

    function openChat() {
        document.getElementById('chatSection').scrollIntoView({ behavior: 'smooth' });
        document.getElementById('chatInput').focus();
    }

    // Add message
    function addMessage(text, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}-message`;

        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = type === 'ai' ? '<i class="fa-solid fa-robot"></i>' : '<i class="fa-solid fa-user"></i>';

        const content = document.createElement('div');
        content.className = 'message-content';

        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';
        bubble.innerHTML = text;

        const time = document.createElement('span');
        time.className = 'message-time';
        time.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        content.appendChild(bubble);
        content.appendChild(time);
        messageDiv.appendChild(avatar);
        messageDiv.appendChild(content);

        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    function showTypingIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'message ai-message typing-indicator';
        indicator.id = 'typingIndicator';
        indicator.innerHTML = `
            <div class="message-avatar"><i class="fa-solid fa-robot"></i></div>
            <div class="message-content">
                <div class="message-bubble" style="padding: 12px 20px;">
                    <div class="typing-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        `;
        chatMessages.appendChild(indicator);
        scrollToBottom();
    }

    function removeTypingIndicator() {
        const indicator = document.getElementById('typingIndicator');
        if (indicator) indicator.remove();
    }

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // ==========================================
    // AI RESPONSE GENERATOR
    // ==========================================
    function generateAIResponse(question) {
        const q = question.toLowerCase();

        // BOQ Generation
        if (q.includes('boq') || q.includes('bill of quantities')) {
            return `<p><strong>📋 Generating Bill of Quantities...</strong></p>
            <p>Based on your request, here's a sample BOQ for a standard project:</p>
            <ul class="message-list">
                <li><strong>Cement (50kg):</strong> 500 bags — ₦3,900,000</li>
                <li><strong>Iron Rods (12mm):</strong> 200 pieces — ₦2,070,000</li>
                <li><strong>Sand:</strong> 15 trips — ₦975,000</li>
                <li><strong>Granite:</strong> 12 trips — ₦624,000</li>
                <li><strong>Roofing Sheets:</strong> 150 sheets — ₦2,475,000</li>
                <li><strong>Tiles:</strong> 300 sqm — ₦750,000</li>
            </ul>
            <p><strong>Total Estimated Cost:</strong> ₦10,794,000</p>
            <div class="message-actions">
                <button class="action-btn primary" onclick="scrollToSection('boq')">📋 Generate Full BOQ</button>
                <button class="action-btn" onclick="askSuggestion('Can you break down the BOQ by category?')">📊 Break Down</button>
            </div>`;
        }

        // Cost Estimation
        if (q.includes('cost') || q.includes('estimate') || q.includes('price') || q.includes('how much')) {
            if (q.includes('duplex')) {
                return `<p><strong>🏠 Cost Estimate: 5-Bedroom Duplex in Guzape, Abuja</strong></p>
                <p><strong>Estimated Range:</strong> ₦180,000,000 – ₦250,000,000</p>
                <p><strong>Breakdown:</strong></p>
                <ul class="message-list">
                    <li>🏗️ Foundation: ₦18,000,000</li>
                    <li>🏗️ Structure: ₦40,000,000</li>
                    <li>🏗️ Roofing: ₦15,000,000</li>
                    <li>🏗️ Finishing: ₦80,000,000</li>
                    <li>🏗️ Professional Fees: ₦15,000,000</li>
                    <li>🏗️ Contingency: ₦12,000,000</li>
                </ul>
                <p><strong>Key Factors:</strong> Premium finish, high-end materials, complex design.</p>
                <div class="message-actions">
                    <button class="action-btn primary" onclick="scrollToSection('estimator')">💰 Get Detailed Estimate</button>
                    <button class="action-btn" onclick="askSuggestion('Find architects in Abuja.')">👷 Find Architects</button>
                </div>`;
            } else if (q.includes('cement')) {
                return `<p><strong>🧱 Current Cement Prices in Nigeria</strong></p>
                <ul class="message-list">
                    <li><strong>Dangote Cement 50kg:</strong> ₦10,500 (Lagos) | ₦10,800 (Abuja)</li>
                    <li><strong>BUA Cement 50kg:</strong> ₦10,300 (Lagos) | ₦10,500 (Abuja)</li>
                    <li><strong>Lafarge Cement 50kg:</strong> ₦10,700 (Lagos) | ₦11,000 (Abuja)</li>
                </ul>
                <p><strong>Trend:</strong> Prices increased by 2% this month. Expect slight increases due to demand.</p>
                <div class="message-actions">
                    <button class="action-btn primary" onclick="askSuggestion('Compare Dangote vs BUA cement quality.')">⚖️ Compare Brands</button>
                    <button class="action-btn" onclick="askSuggestion('Find cement suppliers near me.')">🔍 Find Suppliers</button>
                </div>`;
            } else {
                return `<p><strong>💰 Cost Estimation</strong></p>
                <p>I can help you estimate the cost of your construction project.</p>
                <p>Please provide me with the following details:</p>
                <ul class="message-list">
                    <li>📍 Location (city/area)</li>
                    <li>📐 Project type (residential/commercial)</li>
                    <li>📏 Size (square meters)</li>
                    <li>🏗️ Number of floors</li>
                    <li>✨ Finish level (standard/premium/luxury)</li>
                </ul>
                <div class="message-actions">
                    <button class="action-btn primary" onclick="scrollToSection('estimator')">💰 Use Cost Estimator</button>
                </div>`;
            }
        }

        // Supplier Finder
        if (q.includes('supplier') || q.includes('find') || q.includes('roofing') || q.includes('tiles')) {
            return `<p><strong>🔍 Top Suppliers for Your Request</strong></p>
            <p>Based on your query, here are recommended suppliers:</p>
            <ul class="message-list">
                <li><strong>🏆 Prime Axis International Ltd.</strong> — 4.9⭐ (Dei-Dei, Abuja) <br>Security Doors, Roofing</li>
                <li><strong>🥈 Tiles & More Ltd.</strong> — 4.7⭐ (Wuse, Abuja) <br>Tiles, Marble, Finishing</li>
                <li><strong>🥉 SteelWorks Nigeria</strong> — 4.6⭐ (Kubwa, Abuja) <br>Steel, Iron, Structural</li>
            </ul>
            <p>Would you like to contact any of these suppliers?</p>
            <div class="message-actions">
                <button class="action-btn primary" onclick="askSuggestion('Contact Prime Axis International.')">📞 Contact</button>
                <button class="action-btn" onclick="askSuggestion('Compare quotes from these suppliers.')">📊 Compare Quotes</button>
            </div>`;
        }

        // Professional Finder
        if (q.includes('engineer') || q.includes('architect') || q.includes('professional') || q.includes('surveyor')) {
            return `<p><strong>👷 Recommended Professionals</strong></p>
            <p>Based on your request, here are top-rated professionals:</p>
            <ul class="message-list">
                <li><strong>🏆 Engr. Grace Obi</strong> — 4.8⭐ (31 reviews) <br>Civil Engineer, Lagos</li>
                <li><strong>🥈 Arc. David Nwosu</strong> — 4.9⭐ (27 reviews) <br>Architect, Abuja</li>
                <li><strong>🥉 QS John Okafo</strong> — 4.8⭐ (22 reviews) <br>Quantity Surveyor, P/Harcourt</li>
            </ul>
            <div class="message-actions">
                <button class="action-btn primary" onclick="askSuggestion('Contact Engr. Grace Obi.')">📞 Contact</button>
                <button class="action-btn" onclick="askSuggestion('View Engr. Grace Obi\'s portfolio.')">📁 View Portfolio</button>
            </div>`;
        }

        // Knowledge / Concepts
        if (q.includes('what is') || q.includes('explain') || q.includes('difference') || q.includes('how')) {
            if (q.includes('foundation')) {
                return `<p><strong>🏗️ What is a Strip Foundation?</strong></p>
                <p>A strip foundation is a type of shallow foundation used to support load-bearing walls. It consists of a continuous strip of concrete that distributes the weight of the building across the ground.</p>
                <p><strong>Key Characteristics:</strong></p>
                <ul class="message-list">
                    <li>✅ Suitable for most residential buildings</li>
                    <li>✅ Cost-effective for light to medium loads</li>
                    <li>✅ Can be used on stable soil conditions</li>
                    <li>✅ Width typically 600-900mm depending on load</li>
                </ul>
                <p>Would you like to learn about other foundation types?</p>
                <div class="message-actions">
                    <button class="action-btn" onclick="askSuggestion('What is a raft foundation?')">🏗️ Raft Foundation</button>
                    <button class="action-btn" onclick="askSuggestion('What is a pile foundation?')">🏗️ Pile Foundation</button>
                </div>`;
            } else if (q.includes('concrete')) {
                return `<p><strong>🧱 What is Reinforced Concrete?</strong></p>
                <p>Reinforced concrete is a composite material where concrete is combined with steel reinforcement bars (rebar) to increase its tensile strength.</p>
                <p><strong>Benefits:</strong></p>
                <ul class="message-list">
                    <li>✅ High compressive strength</li>
                    <li>✅ Excellent fire resistance</li>
                    <li>✅ Durable and low maintenance</li>
                    <li>✅ Can be molded into any shape</li>
                </ul>
                <p>Common applications: foundations, columns, beams, slabs, and retaining walls.</p>`;
            } else if (q.includes('tiles') || q.includes('porcelain') || q.includes('ceramic')) {
                return `<p><strong>🎨 Porcelain vs Ceramic Tiles: What's the Difference?</strong></p>
                <p><strong>Porcelain Tiles:</strong></p>
                <ul class="message-list">
                    <li>✅ Highly durable and scratch-resistant</li>
                    <li>✅ Low water absorption (ideal for wet areas)</li>
                    <li>✅ Premium look and feel</li>
                    <li>✅ Suitable for high-traffic areas</li>
                </ul>
                <p><strong>Ceramic Tiles:</strong></p>
                <ul class="message-list">
                    <li>✅ More affordable option</li>
                    <li>✅ Good variety of designs</li>
                    <li>✅ Suitable for walls and low-traffic floors</li>
                    <li>✅ Easier to cut and install</li>
                </ul>
                <p><strong>Recommendation:</strong> For living rooms and high-traffic areas, choose porcelain. For walls and low-traffic areas, ceramic is a great budget-friendly option.</p>`;
            } else {
                return `<p><strong>📚 Construction Knowledge</strong></p>
                <p>I can help you understand construction concepts, materials, and best practices.</p>
                <p>Here are some topics I can explain:</p>
                <ul class="message-list">
                    <li>🏗️ Foundation types (strip, raft, pile)</li>
                    <li>🧱 Building materials (cement, steel, concrete)</li>
                    <li>🎨 Finishes (tiles, paint, roofing)</li>
                    <li>📐 Construction methods and techniques</li>
                    <li>📊 Procurement and contracting</li>
                </ul>
                <p>What would you like to learn about?</p>
                <div class="message-actions">
                    <button class="action-btn" onclick="askSuggestion('What is a raft foundation?')">🏗️ Raft Foundation</button>
                    <button class="action-btn" onclick="askSuggestion('What is reinforced concrete?')">🧱 Reinforced Concrete</button>
                    <button class="action-btn" onclick="askSuggestion('Difference between Dangote and BUA cement.')">⚖️ Cement Comparison</button>
                </div>`;
            }
        }

        // Default response
        return `<p>🤖 Thanks for your question!</p>
        <p>I'm here to help with all your construction needs. I can assist with:</p>
        <ul class="message-list">
            <li>💰 Check material prices</li>
            <li>🏗️ Calculate construction costs</li>
            <li>📋 Generate Bills of Quantities</li>
            <li>🔍 Find suppliers and professionals</li>
            <li>📊 Compare quotes and materials</li>
            <li>📐 Get expert construction advice</li>
        </ul>
        <p>Could you provide more details about what you're looking for?</p>
        <div class="message-actions">
            <button class="action-btn" onclick="askSuggestion('How much is cement today?')">💰 Cement Price</button>
            <button class="action-btn primary" onclick="scrollToSection('estimator')">💰 Cost Estimator</button>
        </div>`;
    }

    // ==========================================
    // COST ESTIMATOR
    // ==========================================
    function calculateEstimate() {
        const type = document.getElementById('estType').value;
        const location = document.getElementById('estLocation').value;
        const sqm = parseInt(document.getElementById('estSqm').value) || 0;
        const floors = parseInt(document.getElementById('estFloors').value) || 1;
        const finish = document.getElementById('estFinish').value;

        const baseRates = {
            'abuja': { 'residential': 90000, 'commercial': 120000, 'renovation': 65000 },
            'lagos': { 'residential': 95000, 'commercial': 130000, 'renovation': 70000 },
            'portharcourt': { 'residential': 85000, 'commercial': 110000, 'renovation': 60000 },
            'kano': { 'residential': 75000, 'commercial': 100000, 'renovation': 55000 }
        };

        const finishMultipliers = {
            'standard': 1.0,
            'medium': 1.2,
            'premium': 1.5,
            'luxury': 2.0
        };

        let rate = (baseRates[location] && baseRates[location][type]) ? baseRates[location][type] : 80000;
        let multiplier = finishMultipliers[finish] || 1.0;
        let floorMultiplier = 1 + (floors - 1) * 0.08;

        let total = sqm * rate * multiplier * floorMultiplier;

        // Breakdown
        const foundation = total * 0.12;
        const structure = total * 0.25;
        const roofing = total * 0.10;
        const finishing = total * 0.53;

        function formatCurrency(amount) {
            return '₦' + Math.round(amount).toLocaleString();
        }

        document.getElementById('estTotal').textContent = formatCurrency(total);
        document.getElementById('estFoundation').textContent = formatCurrency(foundation);
        document.getElementById('estStructure').textContent = formatCurrency(structure);
        document.getElementById('estRoofing').textContent = formatCurrency(roofing);
        document.getElementById('estFinishing').textContent = formatCurrency(finishing);
        document.getElementById('estTotalBreakdown').textContent = formatCurrency(total);

        // Animate result
        const result = document.getElementById('estimatorResult');
        result.style.animation = 'none';
        setTimeout(() => {
            result.style.animation = 'messageIn 0.5s ease';
        }, 10);
    }

    function sendEstimateToChat() {
        const total = document.getElementById('estTotal').textContent;
        const foundation = document.getElementById('estFoundation').textContent;
        const structure = document.getElementById('estStructure').textContent;
        const roofing = document.getElementById('estRoofing').textContent;
        const finishing = document.getElementById('estFinishing').textContent;

        const message = `📊 <strong>Cost Estimate Summary</strong>
        <p><strong>Total Estimated Cost:</strong> ${total}</p>
        <p><strong>Breakdown:</strong></p>
        <ul class="message-list">
            <li>Foundation: ${foundation}</li>
            <li>Structure: ${structure}</li>
            <li>Roofing: ${roofing}</li>
            <li>Finishing: ${finishing}</li>
        </ul>
        <p>Would you like me to help you find professionals for this project?</p>`;

        document.getElementById('chatInput').value = "Here's the cost estimate from the calculator: " + message.replace(/<[^>]*>/g, '');
        sendChatMessage();
        document.getElementById('chatSection').scrollIntoView({ behavior: 'smooth' });
    }

    // ==========================================
    // BOQ GENERATOR
    // ==========================================
    function generateBOQ() {
        const type = document.getElementById('boqType').value;
        const bedrooms = parseInt(document.getElementById('boqBedrooms').value) || 3;
        const floors = parseInt(document.getElementById('boqFloors').value) || 1;
        const location = document.getElementById('boqLocation').value;

        const baseCost = {
            'abuja': 85000,
            'lagos': 90000,
            'portharcourt': 80000,
            'kano': 70000
        };

        const typeMultiplier = {
            'bungalow': 1.0,
            'duplex': 1.4,
            'commercial': 1.8,
            'renovation': 0.7
        };

        let rate = baseCost[location] || 80000;
        let multiplier = typeMultiplier[type] || 1.0;
        let sqm = 100 + (bedrooms * 30) + (floors * 50);

        let total = sqm * rate * multiplier;

        // BOQ Items
        const cement = Math.round(sqm * 0.8);
        const rods = Math.round(sqm * 0.6);
        const sand = Math.round(sqm * 0.03);
        const granite = Math.round(sqm * 0.025);
        const roofing = Math.round(sqm * 0.06);
        const tiles = Math.round(sqm * 0.8);
        const doors = (bedrooms * 2) + 2;

        function formatCurrency(amount) {
            return '₦' + Math.round(amount).toLocaleString();
        }

        document.querySelector('#boqList .boq-item:nth-child(1) .quantity').textContent = `${cement} bags`;
        document.querySelector('#boqList .boq-item:nth-child(1) .price').textContent = formatCurrency(cement * 7800);

        document.querySelector('#boqList .boq-item:nth-child(2) .quantity').textContent = `${rods} pieces`;
        document.querySelector('#boqList .boq-item:nth-child(2) .price').textContent = formatCurrency(rods * 10350);

        document.querySelector('#boqList .boq-item:nth-child(3) .quantity').textContent = `${sand} trips`;
        document.querySelector('#boqList .boq-item:nth-child(3) .price').textContent = formatCurrency(sand * 65000);

        document.querySelector('#boqList .boq-item:nth-child(4) .quantity').textContent = `${granite} trips`;
        document.querySelector('#boqList .boq-item:nth-child(4) .price').textContent = formatCurrency(granite * 48000);

        document.querySelector('#boqList .boq-item:nth-child(5) .quantity').textContent = `${roofing} sheets`;
        document.querySelector('#boqList .boq-item:nth-child(5) .price').textContent = formatCurrency(roofing * 16500);

        document.querySelector('#boqList .boq-item:nth-child(6) .quantity').textContent = `${tiles} sqm`;
        document.querySelector('#boqList .boq-item:nth-child(6) .price').textContent = formatCurrency(tiles * 2500);

        document.querySelector('#boqList .boq-item:nth-child(7) .quantity').textContent = `${doors} units`;
        document.querySelector('#boqList .boq-item:nth-child(7) .price').textContent = formatCurrency(doors * 380000);

        document.getElementById('boqTotal').textContent = formatCurrency(total);

        // Animate
        const result = document.getElementById('boqResult');
        result.style.animation = 'none';
        setTimeout(() => {
            result.style.animation = 'messageIn 0.5s ease';
        }, 10);
    }

    function exportBOQ(format) {
        const formatNames = {
            'pdf': 'PDF',
            'excel': 'Excel',
            'csv': 'CSV'
        };
        alert(`📄 ${formatNames[format]} export will be available soon! You can download the BOQ in ${formatNames[format]} format.`);
    }

    function sendBOQToChat() {
        const items = document.querySelectorAll('#boqList .boq-item');
        let message = '📋 <strong>Bill of Quantities (BOQ)</strong><br><br>';

        items.forEach(item => {
            const material = item.querySelector('.material').textContent;
            const quantity = item.querySelector('.quantity').textContent;
            const price = item.querySelector('.price').textContent;
            message += `• ${material}: ${quantity} — ${price}<br>`;
        });

        const total = document.getElementById('boqTotal').textContent;
        message += `<br><strong>Total Estimated Cost:</strong> ${total}`;

        document.getElementById('chatInput').value = "Can you review this BOQ for me? " + message.replace(/<[^>]*>/g, '');
        sendChatMessage();
        document.getElementById('chatSection').scrollIntoView({ behavior: 'smooth' });
    }

    // ==========================================
    // SCROLL TO SECTION
    // ==========================================
    function scrollToSection(id) {
        document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
    }

    // ==========================================
    // KEYBOARD SHORTCUT
    // ==========================================
    document.getElementById('chatInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendChatMessage();
        }
    });

    // ==========================================
    // INIT
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            calculateEstimate();
            generateBOQ();
        }, 500);

        console.log('🤖 BuildWise AI Assistant loaded successfully!');
        console.log('💡 Try asking about costs, materials, suppliers, or BOQs.');
    });
</script>
@endsection