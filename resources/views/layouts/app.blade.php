<!DOCTYPE html>
<html lang="en">
<head>
  <!-- ============================================
       META TAGS
  ============================================ -->
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  
  <!-- Primary Meta Tags -->
  <title>@yield('title', 'BuildWise — Building Africa\'s Construction Future')</title>
  <meta name="title" content="@yield('title', 'BuildWise — Building Africa\'s Construction Future')" />
  <meta name="description" content="@yield('description', 'Real-time material prices, verified suppliers, trusted professionals, and smart tools for every construction project in Africa.')" />
  <meta name="keywords" content="construction, building materials, contractors, architects, engineers, building cost, construction prices, Nigeria, Africa, real estate" />
  <meta name="robots" content="index, follow" />
  <meta name="language" content="English" />
  <meta name="author" content="BuildWise Africa" />
  <meta name="theme-color" content="#0d8c3c" />
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://buildwise.africa/" />
  <meta property="og:title" content="@yield('title', 'BuildWise — Building Africa\'s Construction Future')" />
  <meta property="og:description" content="@yield('description', 'Real-time material prices, verified suppliers, trusted professionals, and smart tools for every construction project in Africa.')" />
  <meta property="og:image" content="https://buildwise.africa/images/og-image.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:site_name" content="BuildWise Africa" />
  <meta property="og:locale" content="en_US" />
  
  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:url" content="https://buildwise.africa/" />
  <meta name="twitter:title" content="@yield('title', 'BuildWise — Building Africa\'s Construction Future')" />
  <meta name="twitter:description" content="@yield('description', 'Real-time material prices, verified suppliers, trusted professionals, and smart tools for every construction project in Africa.')" />
  <meta name="twitter:image" content="https://buildwise.africa/images/twitter-image.jpg" />
  <meta name="twitter:site" content="@BuildWiseAfrica" />
  <meta name="twitter:creator" content="@BuildWiseAfrica" />
  
  <!-- Canonical URL -->
  <link rel="canonical" href="https://buildwise.africa/" />
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="32x32" href="https://i.imgur.com/GYtLyMn.png" />
  <link rel="icon" type="image/png" sizes="16x16" href="https://i.imgur.com/GYtLyMn.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="https://i.imgur.com/GYtLyMn.png" />
  <link rel="manifest" href="/site.webmanifest" />
  
  <!-- Preconnect for performance -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" />
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
  
  <style>
    /* ============================================
       RESET & BASE
    ============================================ */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    html {
      scroll-behavior: smooth;
    }
    body {
      font-family: 'Inter', sans-serif;
      background: #f5f7fa;
      color: #1e1e2a;
      overflow-x: hidden;
      min-height: 100vh;
    }
    a {
      text-decoration: none;
      color: inherit;
    }
    .container {
      width: 92%;
      max-width: 1400px;
      margin: 0 auto;
    }

    /* ============================================
       .app LAYOUT
    ============================================ */
    .app {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ============================================
       PRELOADER
    ============================================ */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #0d1b2a;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      z-index: 99999;
      transition: opacity 0.6s ease, visibility 0.6s ease;
    }
    #preloader.hidden {
      opacity: 0;
      visibility: hidden;
    }
    .loader-logo {
      font-size: 48px;
      font-weight: 800;
      color: #fff;
      margin-bottom: 30px;
    }
    .loader-logo span {
      color: #34c759;
    }
    .loader-spinner {
      width: 60px;
      height: 60px;
      border: 4px solid rgba(255,255,255,0.1);
      border-top-color: #34c759;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    .loader-text {
      color: #9aabb8;
      margin-top: 20px;
      font-size: 14px;
      letter-spacing: 2px;
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* ============================================
       SCROLL TO TOP
    ============================================ */
    .scroll-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: #158b39;
      color: #fff;
      border: none;
      border-radius: 14px;
      font-size: 22px;
      cursor: pointer;
      box-shadow: 0 6px 20px rgba(21, 139, 57, 0.35);
      transition: all 0.3s ease;
      opacity: 0;
      visibility: hidden;
      transform: translateY(20px);
      z-index: 999;
    }
    .scroll-top.show {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    .scroll-top:hover {
      background: #0f722e;
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(21, 139, 57, 0.45);
    }

    /* ============================================
       HEADER
    ============================================ */
    .header {
      width: 100%;
      background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.04);
      position: sticky;
      top: 0;
      z-index: 1000;
      flex-shrink: 0;
    }
    .navbar {
      height: 72px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .logo-box {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      background: #0d8c3c;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      font-size: 20px;
      flex-shrink: 0;
    }
    .logo h2 {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.3px;
    }
    .logo h2 span {
      color: #0d8c3c;
    }
    .logo small {
      display: block;
      font-size: 10px;
      letter-spacing: 2.5px;
      color: #7a7a8a;
      margin-top: -2px;
    }

    .nav-desktop {
      display: flex;
      gap: 18px;
      font-size: 14px;
      font-weight: 600;
    }
    .nav-desktop a {
      position: relative;
      padding: 6px 0;
      white-space: nowrap;
      cursor: pointer;
      transition: color 0.2s;
    }
    .nav-desktop a:hover {
      color: #0d8c3c;
    }
    .nav-desktop a.active {
      color: #0d8c3c;
    }
    .nav-desktop a.active::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 3px;
      background: #19a84a;
      bottom: -24px;
      left: 0;
    }

    .actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .lang {
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: 600;
      font-size: 13px;
    }
    .login {
      padding: 10px 22px;
      border: 2px solid #e0e0e8;
      border-radius: 10px;
      font-weight: 600;
      background: #fff;
      transition: 0.2s;
      font-size: 14px;
    }
    .login:hover {
      border-color: #0d8c3c;
    }
    .signup {
      padding: 10px 24px;
      background: #158b39;
      color: #fff;
      border-radius: 10px;
      font-weight: 700;
      transition: 0.2s;
      font-size: 14px;
    }
    .signup:hover {
      background: #0f722e;
    }

    .menu-toggle {
      display: none;
      font-size: 26px;
      cursor: pointer;
      color: #1e1e2a;
      background: none;
      border: none;
      padding: 6px;
      z-index: 1001;
      position: relative;
    }

    /* ============================================
       MOBILE OVERLAY NAV
    ============================================ */
    .mobile-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(13, 27, 42, 0.95);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      z-index: 9999;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      opacity: 0;
      visibility: hidden;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 40px 24px;
    }
    .mobile-overlay.open {
      opacity: 1;
      visibility: visible;
    }
    .mobile-overlay-close {
      position: absolute;
      top: 24px;
      right: 24px;
      font-size: 32px;
      color: #fff;
      background: none;
      border: none;
      cursor: pointer;
      padding: 8px;
      transition: transform 0.3s ease;
    }
    .mobile-overlay-close:hover {
      transform: rotate(90deg);
    }
    .mobile-overlay-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px 16px;
      max-width: 380px;
      width: 100%;
    }
    .mobile-overlay a {
      font-weight: 600;
      font-size: 16px;
      padding: 14px 16px;
      text-align: center;
      border-radius: 12px;
      background: rgba(255,255,255,0.08);
      color: #fff;
      transition: all 0.3s ease;
      display: block;
      border: 1px solid transparent;
      cursor: pointer;
    }
    .mobile-overlay a:hover {
      background: rgba(255,255,255,0.18);
      transform: translateY(-2px);
      border-color: rgba(52, 199, 89, 0.3);
    }
    .mobile-overlay a.active {
      background: rgba(21, 139, 57, 0.25);
      border-color: #158b39;
      color: #34c759;
    }
    .mobile-overlay .mobile-actions {
      display: flex;
      gap: 14px;
      margin-top: 28px;
      width: 100%;
      max-width: 280px;
    }
    .mobile-overlay .mobile-actions a {
      flex: 1;
      padding: 12px 16px;
      font-size: 15px;
      border-radius: 12px;
      text-align: center;
      background: rgba(255,255,255,0.08);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.1);
    }
    .mobile-overlay .mobile-actions .mobile-signup {
      background: #158b39;
      border-color: #158b39;
    }
    .mobile-overlay .mobile-actions .mobile-signup:hover {
      background: #0f722e;
    }

    /* ============================================
       MAIN
    ============================================ */
    .main {
      flex: 1 0 auto;
    }

    /* ============================================
       SECTION PAGES
    ============================================ */
    .page-section {
      scroll-margin-top: 75px;
      padding: 40px 0 30px;
    }
    .page-section .section-header {
      text-align: center;
      margin-bottom: 28px;
    }
    .page-section .section-header h2 {
      font-size: 32px;
      font-weight: 800;
      color: #0d1b2a;
    }
    .page-section .section-header p {
      font-size: 16px;
      color: #5a6a7a;
      margin-top: 4px;
    }

    .section-actions {
      display: flex;
      justify-content: center;
      gap: 16px;
      margin-top: 24px;
      flex-wrap: wrap;
    }
    .btn-outline {
      padding: 10px 28px;
      border: 2px solid #0d8c3c;
      color: #0d8c3c;
      border-radius: 10px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: transparent;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-outline:hover {
      background: #0d8c3c;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(13, 140, 60, 0.3);
    }
    .btn-primary {
      padding: 10px 28px;
      background: #158b39;
      color: #fff;
      border: none;
      border-radius: 10px;
      font-weight: 700;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-primary:hover {
      background: #0f722e;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(21, 139, 57, 0.35);
    }
    .btn-primary-outline {
      padding: 10px 28px;
      border: 2px solid #fff;
      color: #fff;
      border-radius: 10px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: transparent;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-primary-outline:hover {
      background: #fff;
      color: #0d1b2a;
      transform: translateY(-2px);
    }

    /* ============================================
       HERO (Home Section)
    ============================================ */
    #home .hero {
      background: linear-gradient(rgba(7,18,37,0.82), rgba(7,18,37,0.72)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80');
      background-size: cover;
      background-position: center;
      padding: 50px 0 40px;
      color: #fff;
      border-radius: 0;
      margin: -40px 0 0;
    }
    .hero-wrapper {
      display: grid;
      grid-template-columns: 1.4fr 0.8fr;
      gap: 40px;
      align-items: flex-start;
    }
    .hero h1 {
      font-size: 54px;
      line-height: 1.1;
      margin-bottom: 12px;
      font-weight: 800;
    }
    .hero h1 span {
      color: #34c759;
    }
    .hero p {
      font-size: 18px;
      line-height: 1.6;
      max-width: 650px;
      margin-bottom: 24px;
      color: #d7d7e6;
    }

    .hero-buttons {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 28px;
    }

    .search-box {
      background: #fff;
      border-radius: 16px;
      padding: 16px 18px 18px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }
    .tabs {
      display: flex;
      gap: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid #eee;
      flex-wrap: wrap;
    }
    .tab {
      font-weight: 600;
      color: #777;
      cursor: pointer;
      font-size: 13px;
      display: flex;
      align-items: center;
      gap: 5px;
      transition: color 0.2s;
      padding: 4px 0;
    }
    .tab i {
      font-size: 13px;
    }
    .tab.active {
      color: #148c39;
    }
    .tab:hover {
      color: #148c39;
    }
    .search-fields {
      display: flex;
      margin-top: 14px;
      gap: 10px;
      align-items: stretch;
    }
    .search-fields .input-wrapper {
      flex: 1;
      position: relative;
      display: flex;
      align-items: center;
      background: #f5f7fa;
      border-radius: 10px;
      border: 2px solid #e8eaed;
      transition: border-color 0.2s;
    }
    .search-fields .input-wrapper:focus-within {
      border-color: #158b39;
      background: #fff;
    }
    .search-fields .input-wrapper i {
      position: absolute;
      left: 14px;
      color: #999;
      font-size: 16px;
    }
    .search-fields .input-wrapper input {
      width: 100%;
      height: 50px;
      padding: 0 16px 0 42px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      background: transparent;
      outline: none;
    }
    .search-fields select {
      height: 50px;
      min-width: 130px;
      border: 2px solid #e8eaed;
      border-radius: 10px;
      padding: 0 14px;
      font-size: 14px;
      background: #f5f7fa;
      cursor: pointer;
      transition: border-color 0.2s;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23999' stroke-width='2' fill='none'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
    }
    .search-fields select:focus {
      outline: none;
      border-color: #158b39;
      background-color: #fff;
    }
    .search-fields button {
      height: 50px;
      padding: 0 32px;
      border: none;
      background: #158b39;
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.2s;
      white-space: nowrap;
    }
    .search-fields button:hover {
      background: #0f722e;
      transform: scale(1.02);
    }

    .tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 18px;
    }
    .tags span {
      background: rgba(255,255,255,0.12);
      padding: 8px 16px;
      border-radius: 30px;
      font-size: 13px;
      font-weight: 500;
      transition: 0.2s;
      cursor: pointer;
    }
    .tags span:hover {
      background: rgba(255,255,255,0.25);
      transform: translateY(-2px);
    }

    .stats-section {
      background: #ffffff;
      border-radius: 16px;
      padding: 18px 22px;
      margin-top: 24px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px 16px;
    }
    .stat-item {
      display: flex;
      flex-direction: column;
      line-height: 1.2;
    }
    .stat-number {
      font-size: 22px;
      font-weight: 800;
      color: #0d1b2a;
      letter-spacing: 0.3px;
    }
    .stat-label {
      font-size: 12px;
      font-weight: 500;
      color: #5a6a7a;
    }

    .ai-card {
      background: #081829;
      padding: 24px 24px 22px;
      border-radius: 18px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.35);
    }
    .ai-card h3 {
      font-size: 26px;
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }
    .beta {
      background: #27c44c;
      font-size: 11px;
      padding: 3px 10px;
      border-radius: 20px;
      font-weight: 600;
      color: #fff;
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.6; }
    }
    .ai-card p {
      font-size: 15px;
      line-height: 1.5;
      margin: 14px 0 18px;
      color: #cdd5e0;
    }
    .ai-card input {
      width: 100%;
      height: 48px;
      border: none;
      border-radius: 10px;
      padding: 0 16px;
      margin-bottom: 20px;
      background: #0f1f30;
      color: #fff;
      font-size: 14px;
    }
    .ai-card input::placeholder {
      color: #8f9db0;
    }
    .question {
      display: flex;
      justify-content: space-between;
      padding: 11px 0;
      border-bottom: 1px solid rgba(255,255,255,0.07);
      color: #d0d8e4;
      font-size: 14px;
      cursor: pointer;
      transition: 0.2s;
    }
    .question:hover {
      color: #38d46a;
      padding-left: 6px;
    }
    .question i {
      color: #6a7b8f;
      font-size: 13px;
      transition: 0.2s;
    }
    .question:hover i {
      color: #38d46a;
      transform: translateX(4px);
    }

    /* ============================================
       COMMUNITY SECTION
    ============================================ */
    .community-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }
    .community-card {
      background: #fff;
      border-radius: 16px;
      padding: 24px 20px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
      transition: all 0.3s ease;
      text-align: center;
    }
    .community-card:hover {
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      transform: translateY(-4px);
    }
    .community-card .icon {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: #e8f5ed;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 14px;
      font-size: 24px;
      color: #0d8c3c;
    }
    .community-card h3 {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 6px;
    }
    .community-card p {
      color: #5a6a7a;
      font-size: 14px;
      line-height: 1.5;
    }
    .community-card .badge {
      display: inline-block;
      margin-top: 10px;
      padding: 3px 12px;
      border-radius: 30px;
      font-size: 11px;
      font-weight: 600;
      background: #e3f5e9;
      color: #0d8c3c;
    }

    /* ============================================
       PRICES SECTION
    ============================================ */
    .price-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }
    .price-card-full {
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    }
    .price-card-full .price-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 12px;
      border-bottom: 1px solid #f0f0f5;
      margin-bottom: 12px;
    }
    .price-card-full .price-header h4 {
      font-size: 16px;
      font-weight: 700;
    }
    .price-card-full .price-header span {
      font-size: 11px;
      color: #6b7a8a;
    }
    .price-item-full {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid #f5f5f8;
    }
    .price-item-full:last-child {
      border-bottom: none;
    }
    .price-item-full .name {
      font-weight: 500;
      font-size: 14px;
    }
    .price-item-full .market {
      font-size: 12px;
      color: #6b7a8a;
    }
    .price-item-full .amount {
      font-weight: 700;
      font-size: 15px;
    }
    .price-item-full .change {
      font-size: 12px;
      font-weight: 600;
      color: #0d8c3c;
      margin-left: 8px;
    }

    /* ============================================
       COST CALCULATOR SECTION
    ============================================ */
    .calculator-container {
      max-width: 680px;
      margin: 0 auto;
      background: #fff;
      border-radius: 18px;
      padding: 32px 36px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    }
    .calculator-container .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .calculator-container .form-group {
      margin-bottom: 16px;
    }
    .calculator-container label {
      display: block;
      font-weight: 600;
      margin-bottom: 4px;
      font-size: 14px;
    }
    .calculator-container input,
    .calculator-container select {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid #ddd;
      border-radius: 10px;
      font-size: 15px;
      transition: border-color 0.2s;
    }
    .calculator-container input:focus,
    .calculator-container select:focus {
      outline: none;
      border-color: #158b39;
    }
    .calculator-container .calc-result {
      background: #e8f5ed;
      padding: 16px 20px;
      border-radius: 12px;
      text-align: center;
      margin-top: 18px;
    }
    .calculator-container .calc-result h3 {
      font-size: 26px;
      color: #0d8c3c;
    }
    .calculator-container .calc-result p {
      color: #5a6a7a;
      font-size: 13px;
    }

    /* ============================================
       PROFESSIONALS SECTION
    ============================================ */
    .pro-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .pro-card-full {
      background: #fff;
      border-radius: 16px;
      padding: 22px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
      text-align: center;
      transition: all 0.3s ease;
    }
    .pro-card-full:hover {
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      transform: translateY(-4px);
    }
    .pro-card-full .avatar {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: #e8f5ed;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 14px;
      font-size: 28px;
      color: #0d8c3c;
    }
    .pro-card-full h4 {
      font-size: 17px;
      font-weight: 700;
    }
    .pro-card-full .role {
      color: #6b7a8a;
      font-size: 13px;
    }
    .pro-card-full .rating {
      margin-top: 6px;
      color: #f5b342;
      font-weight: 600;
      font-size: 14px;
    }
    .pro-card-full .rating span {
      color: #1e1e2a;
    }

    /* ============================================
       SUPPLIERS SECTION
    ============================================ */
    .supplier-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
    .supplier-card {
      background: #fff;
      border-radius: 16px;
      padding: 18px 20px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .supplier-card:hover {
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      transform: translateY(-2px);
    }
    .supplier-card .icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: #e8f5ed;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: #0d8c3c;
      flex-shrink: 0;
    }
    .supplier-card .info h4 {
      font-size: 16px;
      font-weight: 700;
    }
    .supplier-card .info p {
      font-size: 13px;
      color: #6b7a8a;
    }
    .supplier-card .verified {
      color: #0d8c3c;
      font-size: 12px;
      font-weight: 600;
    }

    /* ============================================
       AI ASSISTANT SECTION
    ============================================ */
    .ai-container {
      max-width: 680px;
      margin: 0 auto;
      background: #081829;
      padding: 32px 36px;
      border-radius: 18px;
      color: #fff;
    }
    .ai-container h2 {
      font-size: 28px;
      margin-bottom: 4px;
    }
    .ai-container p {
      color: #cdd5e0;
      margin-bottom: 20px;
      font-size: 15px;
    }
    .ai-container .ai-input {
      display: flex;
      gap: 12px;
    }
    .ai-container .ai-input input {
      flex: 1;
      padding: 12px 16px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      background: #0f1f30;
      color: #fff;
    }
    .ai-container .ai-input input::placeholder {
      color: #8f9db0;
    }
    .ai-container .ai-input button {
      padding: 12px 28px;
      background: #158b39;
      color: #fff;
      border: none;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.2s;
    }
    .ai-container .ai-input button:hover {
      background: #0f722e;
    }
    .ai-container .ai-questions {
      margin-top: 18px;
    }
    .ai-container .ai-questions .q-item {
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.07);
      display: flex;
      justify-content: space-between;
      color: #d0d8e4;
      cursor: pointer;
      transition: 0.2s;
      font-size: 14px;
    }
    .ai-container .ai-questions .q-item:hover {
      color: #38d46a;
    }

    /* ============================================
       RESOURCES SECTION
    ============================================ */
    .resource-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .resource-card {
      background: #fff;
      border-radius: 16px;
      padding: 22px 20px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
      transition: all 0.3s ease;
    }
    .resource-card:hover {
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      transform: translateY(-4px);
    }
    .resource-card .icon {
      font-size: 28px;
      color: #0d8c3c;
      margin-bottom: 10px;
    }
    .resource-card h4 {
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 4px;
    }
    .resource-card p {
      color: #5a6a7a;
      font-size: 14px;
      line-height: 1.5;
    }
    .resource-card .link {
      display: inline-block;
      margin-top: 10px;
      color: #0d8c3c;
      font-weight: 600;
      font-size: 13px;
    }

    /* ============================================
       FOOTER - 4 COLUMNS
    ============================================ */
    .footer {
      background: #0d1b2a;
      color: #c8d0dc;
      padding: 40px 0 24px;
      flex-shrink: 0;
      margin-top: 20px;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 30px;
      margin-bottom: 30px;
    }
    .footer-brand h3 {
      font-size: 24px;
      font-weight: 800;
      color: #fff;
      margin-bottom: 10px;
    }
    .footer-brand h3 span {
      color: #34c759;
    }
    .footer-brand p {
      font-size: 14px;
      line-height: 1.6;
      max-width: 320px;
      color: #9aabb8;
    }
    .footer-social {
      display: flex;
      gap: 12px;
      margin-top: 14px;
    }
    .footer-social a {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: rgba(255,255,255,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 18px;
      transition: all 0.3s ease;
    }
    .footer-social a:hover {
      background: #158b39;
      transform: translateY(-3px) scale(1.05);
    }

    .footer h4 {
      color: #fff;
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 14px;
    }
    .footer-links {
      list-style: none;
    }
    .footer-links li {
      margin-bottom: 8px;
    }
    .footer-links a {
      color: #9aabb8;
      font-size: 14px;
      transition: all 0.2s;
    }
    .footer-links a:hover {
      color: #34c759;
      padding-left: 4px;
    }

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding-top: 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      font-size: 13px;
      color: #7a8b9a;
    }
    .footer-bottom-links {
      display: flex;
      gap: 20px;
    }
    .footer-bottom-links a {
      color: #7a8b9a;
      transition: 0.2s;
    }
    .footer-bottom-links a:hover {
      color: #34c759;
    }

    /* ============================================
       RESPONSIVE
    ============================================ */
    @media (max-width: 1024px) {
      .hero-wrapper {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      .hero h1 {
        font-size: 42px;
        text-align: center;
      }
      .hero p {
        text-align: center;
        margin-left: auto;
        margin-right: auto;
      }
      .hero-buttons {
        justify-content: center;
      }
      .hero .tags {
        justify-content: center;
      }
      .price-grid {
        grid-template-columns: 1fr 1fr;
      }
      .community-grid {
        grid-template-columns: 1fr 1fr;
      }
      .pro-grid {
        grid-template-columns: 1fr 1fr;
      }
      .supplier-grid {
        grid-template-columns: 1fr 1fr;
      }
      .resource-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 768px) {
      .nav-desktop {
        display: none !important;
      }
      .menu-toggle {
        display: block !important;
      }

      .actions .signup {
        display: none !important;
      }
      .actions .login {
        padding: 8px 14px;
        font-size: 13px;
      }
      .actions .lang {
        font-size: 13px;
      }
      .actions .lang span {
        display: none;
      }
      .actions {
        gap: 8px;
      }

      .navbar {
        height: 60px;
      }
      .logo h2 {
        font-size: 20px;
      }
      .logo small {
        font-size: 9px;
        letter-spacing: 2px;
      }
      .logo-box {
        width: 36px;
        height: 36px;
        font-size: 18px;
      }

      #home .hero {
        padding: 30px 0 24px;
        margin: -30px 0 0;
      }
      .hero h1 {
        font-size: 30px;
        text-align: center;
      }
      .hero p {
        font-size: 16px;
        text-align: center;
      }
      .hero-buttons {
        justify-content: center;
        gap: 10px;
      }
      .hero-buttons .btn-primary,
      .hero-buttons .btn-primary-outline {
        padding: 8px 18px;
        font-size: 13px;
      }
      .hero .tags {
        justify-content: center;
      }

      .search-box {
        padding: 12px 14px 16px;
      }
      .tabs {
        gap: 8px 12px;
        padding-bottom: 10px;
        justify-content: center;
      }
      .tab {
        font-size: 12px;
        padding: 4px 6px;
      }
      .search-fields {
        flex-direction: column;
        gap: 10px;
      }
      .search-fields .input-wrapper {
        width: 100%;
      }
      .search-fields .input-wrapper input {
        height: 46px;
        font-size: 14px;
        padding: 0 14px 0 38px;
      }
      .search-fields .input-wrapper i {
        left: 12px;
        font-size: 14px;
      }
      .search-fields select {
        height: 46px;
        width: 100%;
        min-width: unset;
        font-size: 14px;
        padding: 0 14px;
      }
      .search-fields button {
        height: 46px;
        width: 100%;
        font-size: 14px;
        padding: 0 20px;
        justify-content: center;
      }

      .tags span {
        font-size: 12px;
        padding: 6px 12px;
      }

      .stats-section {
        padding: 14px 16px;
        gap: 10px 14px;
      }
      .stat-number {
        font-size: 18px;
      }
      .stat-label {
        font-size: 11px;
      }

      .ai-card {
        padding: 18px 16px;
      }
      .ai-card h3 {
        font-size: 22px;
      }
      .ai-card input {
        height: 44px;
        font-size: 14px;
      }
      .question {
        font-size: 13px;
        padding: 10px 0;
      }

      .page-section {
        padding: 28px 0 20px;
        scroll-margin-top: 60px;
      }
      .page-section .section-header h2 {
        font-size: 26px;
      }
      .page-section .section-header p {
        font-size: 14px;
      }

      .calculator-container {
        padding: 20px;
      }
      .calculator-container .form-row {
        grid-template-columns: 1fr;
        gap: 0;
      }
      .ai-container {
        padding: 20px;
      }
      .ai-container .ai-input {
        flex-direction: column;
      }
      .ai-container h2 {
        font-size: 24px;
      }

      .price-grid {
        grid-template-columns: 1fr 1fr;
        gap: 14px;
      }
      .community-grid {
        grid-template-columns: 1fr 1fr;
        gap: 14px;
      }
      .pro-grid {
        grid-template-columns: 1fr 1fr;
        gap: 14px;
      }
      .supplier-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }
      .resource-grid {
        grid-template-columns: 1fr 1fr;
        gap: 14px;
      }

      /* FOOTER - 2 COLUMNS ON MOBILE */
      .footer-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 24px;
      }
      .footer-brand {
        grid-column: 1 / -1;
      }
      .footer-brand p {
        max-width: 100%;
      }

      .footer-bottom {
        flex-direction: column;
        text-align: center;
      }
      .footer-bottom-links {
        justify-content: center;
        flex-wrap: wrap;
      }

      .scroll-top {
        width: 40px;
        height: 40px;
        bottom: 16px;
        right: 16px;
        font-size: 16px;
        border-radius: 10px;
      }

      .mobile-overlay-grid {
        gap: 10px 14px;
        max-width: 320px;
      }
      .mobile-overlay a {
        font-size: 15px;
        padding: 12px 14px;
      }
      .mobile-overlay .mobile-actions {
        flex-direction: column;
        max-width: 240px;
      }

      .section-actions {
        gap: 12px;
      }
      .btn-outline, .btn-primary {
        padding: 8px 20px;
        font-size: 13px;
      }
    }

    @media (max-width: 480px) {
      .price-grid {
        grid-template-columns: 1fr;
      }
      .community-grid {
        grid-template-columns: 1fr;
      }
      .pro-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
      }
      .pro-card-full {
        padding: 16px 12px;
      }
      .pro-card-full .avatar {
        width: 56px;
        height: 56px;
        font-size: 22px;
        margin: 0 auto 10px;
      }
      .pro-card-full h4 {
        font-size: 15px;
      }
      .pro-card-full .role {
        font-size: 12px;
      }
      .pro-card-full .rating {
        font-size: 13px;
      }
      .resource-grid {
        grid-template-columns: 1fr;
      }
      .footer-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 18px;
      }
      .hero h1 {
        font-size: 26px;
      }
      .page-section .section-header h2 {
        font-size: 22px;
      }
      .calculator-container {
        padding: 16px;
      }
      .ai-container {
        padding: 16px;
      }
      .stats-section {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
      }
      .search-box {
        padding: 10px 12px 14px;
      }
      .tabs {
        gap: 6px 10px;
      }
      .tab {
        font-size: 11px;
      }
      .tab i {
        font-size: 11px;
      }
      .search-fields .input-wrapper input {
        height: 42px;
        font-size: 13px;
        padding: 0 12px 0 34px;
      }
      .search-fields select {
        height: 42px;
        font-size: 13px;
      }
      .search-fields button {
        height: 42px;
        font-size: 13px;
      }
    }
  </style>
</head>
<body>

<!-- PRELOADER -->
<div id="preloader">
  <div class="loader-logo">Build<span>Wise</span></div>
  <div class="loader-spinner"></div>
  <div class="loader-text">Loading...</div>
</div>

<!-- SCROLL TO TOP -->
<button class="scroll-top" id="scrollTopBtn" aria-label="Scroll to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<!-- MOBILE OVERLAY -->
<div class="mobile-overlay" id="mobileOverlay">
  <button class="mobile-overlay-close" id="mobileOverlayClose">
    <i class="fa-solid fa-xmark"></i>
  </button>
  <div class="mobile-overlay-grid">
    <a href="{{ route('home') }}" class="active" data-section="home">Home</a>
    <a href="{{ route('about') }}" data-section="about">About</a>
    <a href="{{ route('pricing') }}" data-section="prices">Prices</a>
    <a href="{{ route('calculate') }}" data-section="calculator">Calculator</a>
    <a href="{{ route('professionals') }}" data-section="professionals">Professionals</a>
    <a href="{{ route('materials') }}" data-section="suppliers">Suppliers</a>
    <a href="{{ route('ai') }}" data-section="ai-assistant">AI Assistant</a>
    <a href="{{ route('resources') }}" data-section="resources">Resources</a>
  
  </div>
  <div class="mobile-actions">
    <a href="{{ route('login') }}">Log In</a>
    <a href="{{ route('register') }}" class="mobile-signup">Sign Up</a>
  </div>
</div>

<!-- .app -->
<div class="app">

  <!-- HEADER -->
  <header class="header">
    <div class="container navbar">
      <div class="logo">
        <div class="logo-box"><i class="fa-solid fa-cube"></i></div>
        <div><h2>Build<span>Wise</span></h2><small>AFRICA</small></div>
      </div>
      <nav class="nav-desktop">
        <a href="{{ route('home') }}" class="active" data-section="home">Home</a>
        <a href="{{ route('about') }}" data-section="about">About</a>
        <a href="{{ route('pricing') }}" data-section="prices">Prices</a>
        <a href="{{ route('calculate') }}" data-section="calculator">Calculator</a>
        <a href="{{ route('professionals') }}" data-section="professionals">Professionals</a>
        <a href="{{ route('materials') }}" data-section="suppliers">Suppliers</a>
        <a href="{{ route('ai') }}" data-section="ai-assistant">AI Assistant</a>
        <a href="{{ route('resources') }}" data-section="resources">Resources</a>
      </nav>
      <div class="actions">
        <div class="lang"><i class="fa-solid fa-globe"></i> <span>EN</span></div>
        <a href="{{ route('login') }}" class="login">Log In</a>
        <a href="{{ route('register') }}" class="signup">Sign Up</a>
        <button class="menu-toggle" id="menuToggle">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="main">
    @yield('content')
  </main>

  <!-- FOOTER - 4 COLUMNS -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <!-- Column 1: Brand -->
        <div class="footer-brand">
          <h3>Build<span>Wise</span></h3>
          <p>Real-time material prices, verified suppliers, trusted professionals, and smart tools for every construction project across Africa.</p>
          <div class="footer-social">
            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>

        <!-- Column 2: Platform -->
        <div>
          <h4>Platform</h4>
          <ul class="footer-links">
            <li><a href="{{ route('pricing') }}">Prices</a></li>
            <li><a href="{{ route('calculate') }}">Calculator</a></li>
            <!--<li><a href="{{ route('professionals') }}">Professionals</a></li>-->
            <a href="/quote/generation" data-section="resources">Quote Management</a>
            <li><a href="{{ route('materials') }}">Suppliers</a></li>
            <li><a href="{{ route('ai') }}">AI Assistant</a></li>
            <a href="/market/place" data-section="resources">Market Place</a>
            
          </ul>
        </div>

        <!-- Column 3: Community -->
        <div>
          <h4>Community</h4>
          <ul class="footer-links">
            <li><a href="{{ route('community') }}">Community</a></li>
            <li><a href="#">Discussions</a></li>
            <li><a href="#">Events</a></li>
            <li><a href="/helpcenter">Help Center</a></li>
          </ul>
        </div>

        <!-- Column 4: Company -->
        <div>
          <h4>Company</h4>
          <ul class="footer-links">
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
            <li><a href="#">Partners</a></li>
            <li><a href="/vendor/directory">Vendor Directory</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 BuildWise Africa. All rights reserved.</span>
        <div class="footer-bottom-links">
          <a href="{{ route('privacy') }}">Privacy Policy</a>
          <a href="{{ route('terms') }}">Terms of Service</a>
          <a href="{{ route('cookie') }}">Cookie Policy</a>
          <a href="{{ route('site') }}">Sitemap</a>
        </div>
      </div>
    </div>
  </footer>

</div>

<script>
  // ============================================
  // PRELOADER
  // ============================================
  window.addEventListener('load', function() {
    document.getElementById('preloader').classList.add('hidden');
  });

  // ============================================
  // NAVIGATION - Set active state based on current page
  // ============================================
  document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-desktop a, .mobile-overlay a[data-section]');
    
    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      if (href && href !== '#') {
        const linkPath = href.replace(/\/$/, '');
        const currentPathClean = currentPath.replace(/\/$/, '');
        
        if (linkPath === currentPathClean || 
            (linkPath === '' && currentPathClean === '') ||
            (linkPath === '/' && currentPathClean === '')) {
          link.classList.add('active');
        } else {
          link.classList.remove('active');
        }
      }
    });
  });

  // ============================================
  // MOBILE MENU
  // ============================================
  const menuToggle = document.getElementById('menuToggle');
  const mobileOverlay = document.getElementById('mobileOverlay');
  const mobileOverlayClose = document.getElementById('mobileOverlayClose');

  function openMobileMenu() {
    mobileOverlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    menuToggle.querySelector('i').className = 'fa-solid fa-xmark';
  }

  function closeMobileMenu() {
    mobileOverlay.classList.remove('open');
    document.body.style.overflow = '';
    menuToggle.querySelector('i').className = 'fa-solid fa-bars';
  }

  menuToggle.addEventListener('click', () => {
    mobileOverlay.classList.contains('open') ? closeMobileMenu() : openMobileMenu();
  });

  mobileOverlayClose.addEventListener('click', closeMobileMenu);
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && mobileOverlay.classList.contains('open')) closeMobileMenu(); });
  mobileOverlay.addEventListener('click', e => { if (e.target === this) closeMobileMenu(); });

  // ============================================
  // SCROLL TO TOP
  // ============================================
  const scrollTopBtn = document.getElementById('scrollTopBtn');
  window.addEventListener('scroll', function() {
    scrollTopBtn.classList.toggle('show', window.scrollY > 300);
  });
  scrollTopBtn.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // ============================================
  // TABS (Home page search tabs)
  // ============================================
  document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', function() {
      document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      this.classList.add('active');
    });
  });
</script>

</body>
</html>