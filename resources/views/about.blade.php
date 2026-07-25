@extends('layouts.app')

@section('title', 'About Us - BuildWise Africa')

@section('content')
<style>
  /* ============================================
     ABOUT PAGE STYLES
     ============================================ */
  .about-page {
    padding-top: 40px;
  }

  /* ========== HERO ========== */
  .about-hero {
    background: linear-gradient(rgba(7, 18, 37, 0.85), rgba(7, 18, 37, 0.75)), url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    padding: 80px 0 60px;
    color: #fff;
    margin-bottom: 40px;
    border-radius: 0;
  }
  .about-hero-wrapper {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 60px;
    align-items: center;
  }
  .about-hero-content h1 {
    font-size: 52px;
    font-weight: 800;
    margin-bottom: 16px;
    line-height: 1.1;
  }
  .about-hero-content h1 span {
    color: #34c759;
  }
  .about-hero-content p {
    font-size: 18px;
    color: #d7d7e6;
    line-height: 1.7;
    margin-bottom: 24px;
  }
  .about-hero-buttons {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
  }
  .about-hero-right {
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .about-hero-stats-card {
    background: rgba(255,255,255,0.06);
    border-radius: 20px;
    padding: 32px 28px;
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(8px);
    width: 100%;
    max-width: 380px;
  }
  .about-hero-stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  .about-hero-stats-card .stat-item {
    padding: 14px 12px;
    text-align: center;
    background: rgba(255,255,255,0.04);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.04);
    transition: all 0.3s ease;
  }
  .about-hero-stats-card .stat-item:hover {
    background: rgba(255,255,255,0.08);
    transform: translateY(-2px);
  }
  .about-hero-stats-card .stat-number {
    font-size: 28px;
    font-weight: 800;
    color: #34c759;
    display: block;
    line-height: 1.2;
  }
  .about-hero-stats-card .stat-label {
    font-size: 13px;
    color: rgba(255,255,255,0.7);
    display: block;
    margin-top: 2px;
  }
  .about-hero-stats-card .stat-icon {
    display: none;
  }

  /* ========== SECTION TAG ========== */
  .section-tag {
    display: inline-block;
    background: #e8f5ed;
    color: #0d8c3c;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    padding: 4px 16px;
    border-radius: 30px;
    margin-bottom: 12px;
  }

  /* ========== ABOUT SECTION ========== */
  .about-section {
    padding: 40px 0;
  }
  .about-section .section-header {
    text-align: center;
    margin-bottom: 40px;
  }
  .about-section .section-header h2 {
    font-size: 36px;
    font-weight: 800;
    color: #0d1b2a;
    margin-bottom: 8px;
  }
  .about-section .section-header p {
    font-size: 18px;
    color: #5a6a7a;
    max-width: 700px;
    margin: 0 auto;
  }

  /* ========== OUR STORY ========== */
  .story-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
  }
  .story-text p {
    font-size: 16px;
    line-height: 1.8;
    color: #4a5a6a;
    margin-bottom: 16px;
  }
  .story-list {
    list-style: none;
    padding: 0;
    margin: 16px 0;
  }
  .story-list li {
    padding: 8px 0;
    font-size: 15px;
    color: #4a5a6a;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #f5f5f8;
  }
  .story-list li:last-child {
    border-bottom: none;
  }
  .story-list li i {
    color: #d14545;
    font-size: 16px;
  }
  .story-image-placeholder {
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%);
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    min-height: 350px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #fff;
  }
  .story-image-placeholder i {
    font-size: 72px;
    color: #34c759;
    margin-bottom: 16px;
  }
  .story-image-placeholder span {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
  }

  /* ========== MISSION & VISION ========== */
  .mission-vision-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
  }
  .mv-card {
    background: #fff;
    border-radius: 16px;
    padding: 40px 30px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid transparent;
  }
  .mv-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
    border-color: #e8f5ed;
  }
  .mv-card .icon {
    font-size: 48px;
    color: #0d8c3c;
    margin-bottom: 16px;
  }
  .mv-card h3 {
    font-size: 24px;
    font-weight: 800;
    color: #0d1b2a;
    margin-bottom: 12px;
  }
  .mv-card p {
    font-size: 15px;
    color: #4a5a6a;
    line-height: 1.7;
  }
  .mv-card ul {
    list-style: none;
    padding: 0;
    margin-top: 12px;
    text-align: left;
  }
  .mv-card ul li {
    padding: 6px 0;
    font-size: 14px;
    color: #4a5a6a;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .mv-card ul li i {
    color: #0d8c3c;
  }

  /* ========== WHAT WE DO ========== */
  .offerings-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }
  .offering-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 20px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    text-align: center;
  }
  .offering-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
  }
  .offering-card .icon {
    font-size: 32px;
    color: #0d8c3c;
    margin-bottom: 10px;
  }
  .offering-card h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0d1b2a;
    margin-bottom: 6px;
  }
  .offering-card ul {
    list-style: none;
    padding: 0;
    text-align: left;
  }
  .offering-card ul li {
    font-size: 13px;
    color: #5a6a7a;
    padding: 4px 0;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .offering-card ul li i {
    color: #0d8c3c;
    font-size: 12px;
  }

  /* ========== PROBLEMS ========== */
  .problems-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }
  .problem-item {
    background: #fff;
    border-radius: 12px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    border-left: 3px solid #d14545;
  }
  .problem-item:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
  }
  .problem-item i {
    color: #d14545;
    font-size: 20px;
    flex-shrink: 0;
  }
  .problem-item span {
    font-size: 14px;
    color: #1e1e2a;
  }
  .problem-conclusion {
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    color: #0d8c3c;
    margin-top: 30px;
  }

  /* ========== CORE VALUES ========== */
  .values-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
  }
  .value-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .value-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
  }
  .value-card .icon {
    font-size: 36px;
    color: #0d8c3c;
    margin-bottom: 10px;
  }
  .value-card h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0d1b2a;
    margin-bottom: 4px;
  }
  .value-card p {
    font-size: 13px;
    color: #5a6a7a;
    line-height: 1.5;
  }

  /* ========== WHY MATTERS ========== */
  .matters-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }
  .matter-item {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .matter-item:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
  }
  .matter-item i {
    font-size: 32px;
    color: #0d8c3c;
    margin-bottom: 8px;
  }
  .matter-item span {
    font-size: 14px;
    font-weight: 600;
    color: #0d1b2a;
  }

  /* ========== BY THE NUMBERS ========== */
  .numbers-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    text-align: center;
  }
  .number-item .number {
    font-size: 42px;
    font-weight: 800;
    color: #34c759;
    display: block;
  }
  .number-item .label {
    font-size: 16px;
    color: #bcc8d8;
  }

  /* ========== JOIN US ========== */
  .join-cta {
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%);
    border-radius: 20px;
    padding: 50px 40px;
    margin: 40px 0 60px;
    text-align: center;
    color: #fff;
  }
  .join-cta h2 {
    font-size: 38px;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .join-cta p {
    font-size: 18px;
    color: #bcc8d8;
    margin-bottom: 24px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }
  .join-cta .cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }

  /* ========== FOOTER STATEMENT ========== */
  .about-footer-statement {
    text-align: center;
    padding: 30px 0 10px;
    border-top: 1px solid #e8eaed;
  }
  .about-footer-statement h3 {
    font-size: 20px;
    font-weight: 800;
    color: #0d1b2a;
  }
  .about-footer-statement h3 span {
    color: #0d8c3c;
  }
  .about-footer-statement p {
    font-size: 14px;
    color: #5a6a7a;
    margin-top: 4px;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1024px) {
    .about-hero-wrapper {
      grid-template-columns: 1fr;
      gap: 40px;
      text-align: center;
    }
    .about-hero-buttons {
      justify-content: center;
    }
    .about-hero-right {
      justify-content: center;
    }
    .story-grid {
      grid-template-columns: 1fr;
      gap: 30px;
    }
    .offerings-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .values-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    .matters-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .numbers-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .mission-vision-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 768px) {
    .about-hero {
      padding: 50px 0 40px;
    }
    .about-hero-content h1 {
      font-size: 36px;
    }
    .about-hero-content p {
      font-size: 17px;
    }
    .about-hero-stats-card {
      padding: 20px 16px;
      max-width: 100%;
    }
    .about-hero-stats-grid {
      gap: 10px;
    }
    .about-hero-stats-card .stat-number {
      font-size: 22px;
    }
    .about-hero-stats-card .stat-label {
      font-size: 11px;
    }
    .about-hero-stats-card .stat-item {
      padding: 10px 8px;
    }

    .about-section .section-header h2 {
      font-size: 28px;
    }
    .about-section .section-header p {
      font-size: 16px;
    }

    .offerings-grid {
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }
    .values-grid {
      grid-template-columns: 1fr 1fr;
    }
    .problems-grid {
      grid-template-columns: 1fr 1fr;
    }
    .matters-grid {
      grid-template-columns: 1fr;
    }
    .numbers-grid {
      grid-template-columns: 1fr 1fr;
    }

    .join-cta {
      padding: 30px 20px;
    }
    .join-cta h2 {
      font-size: 28px;
    }
    .join-cta p {
      font-size: 16px;
    }

    .story-image-placeholder {
      min-height: 200px;
      padding: 30px 20px;
    }
    .story-image-placeholder i {
      font-size: 48px;
    }

    .number-item .number {
      font-size: 32px;
    }
  }

  @media (max-width: 480px) {
    .offerings-grid {
      grid-template-columns: 1fr;
    }
    .values-grid {
      grid-template-columns: 1fr;
    }
    .problems-grid {
      grid-template-columns: 1fr;
    }
    .numbers-grid {
      grid-template-columns: 1fr 1fr;
    }
    .number-item .number {
      font-size: 28px;
    }
    .number-item .label {
      font-size: 13px;
    }
    .about-hero-buttons {
      flex-direction: column;
      align-items: center;
    }
    .about-hero-buttons a {
      width: 100%;
      max-width: 280px;
      justify-content: center;
    }
    .join-cta .cta-buttons {
      flex-direction: column;
      align-items: center;
    }
    .join-cta .cta-buttons a {
      width: 100%;
      max-width: 280px;
      justify-content: center;
    }
    .mv-card {
      padding: 24px 18px;
    }
    .mv-card h3 {
      font-size: 20px;
    }
    .about-hero-content h1 {
      font-size: 30px;
    }
    .about-hero-stats-grid {
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }
    .about-hero-stats-card .stat-number {
      font-size: 20px;
    }
    .about-hero-stats-card .stat-label {
      font-size: 10px;
    }
  }
</style>

<!-- ==========================================
     ABOUT PAGE
========================================== -->
<section class="about-page">
  <!-- ========== HERO WITH LEFT & RIGHT SECTION ========== -->
  <div class="about-hero">
    <div class="container">
      <div class="about-hero-wrapper">
        <!-- Left Section -->
        <div class="about-hero-content">
          <h1>Building Africa's<br><span>Construction Future</span></h1>
          <p>BuildWise Africa is building the trusted digital infrastructure for the African built environment—connecting homeowners, suppliers, contractors, engineers, architects, and developers through technology, data, and AI.</p>
          <div class="about-hero-buttons">
            <a href="/register" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Get Started</a>
            <a href="/materials" class="btn-primary-outline"><i class="fa-solid fa-check-circle"></i> Find Verified Suppliers</a>
          </div>
        </div>

        <!-- Right Section - Stats Card (2 Columns) -->
        <div class="about-hero-right">
          <div class="about-hero-stats-card">
            <div class="about-hero-stats-grid">
              <div class="stat-item">
                <span class="stat-number">10,000+</span>
                <span class="stat-label">Active Users</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">100+</span>
                <span class="stat-label">Verified Suppliers</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">100+</span>
                <span class="stat-label">Verified Professionals</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">AI Support</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <!-- ========== SECTION 1: OUR STORY ========== -->
    <section class="about-section">
      <div class="story-grid">
        <div class="story-text">
          <span class="section-tag">Our Story</span>
          <h2>Why BuildWise Exists</h2>
          <p>Construction is one of Africa's largest industries, yet millions of people still struggle with:</p>
          <ul class="story-list">
            <li><i class="fa-solid fa-circle-exclamation"></i> Finding trusted suppliers</li>
            <li><i class="fa-solid fa-circle-exclamation"></i> Comparing material prices</li>
            <li><i class="fa-solid fa-circle-exclamation"></i> Avoiding procurement fraud</li>
            <li><i class="fa-solid fa-circle-exclamation"></i> Discovering qualified professionals</li>
            <li><i class="fa-solid fa-circle-exclamation"></i> Growing construction businesses</li>
            <li><i class="fa-solid fa-circle-exclamation"></i> Accessing reliable market information</li>
          </ul>
          <p style="margin-top:16px;">For decades, the construction ecosystem has relied on word-of-mouth, fragmented information, and trust built through personal relationships.</p>
          <p><strong>BuildWise was created to change that.</strong></p>
          <p>We believe every homeowner deserves transparency, every business deserves visibility, and every professional deserves the opportunity to build a trusted digital reputation.</p>
        </div>
        <div class="story-image-placeholder">
          <i class="fa-solid fa-people-group"></i>
          <span>Building Africa Together</span>
        </div>
      </div>
    </section>

    <!-- ========== SECTION 2: MISSION ========== -->
    <section class="about-section" style="padding-top:0;">
      <div class="mission-vision-grid">
        <div class="mv-card">
          <div class="icon"><i class="fa-solid fa-bullseye"></i></div>
          <h3>Our Mission</h3>
          <p>To make construction in Africa more transparent, trustworthy, and efficient through technology, data, and artificial intelligence.</p>
          <p style="margin-top:12px;">We are committed to helping millions of people make better construction decisions by providing trusted information, verified businesses, and digital tools designed specifically for Africa.</p>
        </div>
        <div class="mv-card">
          <div class="icon"><i class="fa-solid fa-eye"></i></div>
          <h3>Our Vision</h3>
          <p>To become Africa's most trusted digital infrastructure for the built environment.</p>
          <ul>
            <li><i class="fa-solid fa-check-circle"></i> Every supplier has a digital presence</li>
            <li><i class="fa-solid fa-check-circle"></i> Every homeowner can build with confidence</li>
            <li><i class="fa-solid fa-check-circle"></i> Every contractor can grow their business</li>
            <li><i class="fa-solid fa-check-circle"></i> Every professional can build trust online</li>
            <li><i class="fa-solid fa-check-circle"></i> Every construction decision is backed by reliable data</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ========== SECTION 3: WHAT WE DO ========== -->
    <section class="about-section">
      <div class="section-header">
        <span class="section-tag">What We Offer</span>
        <h2>What BuildWise Offers</h2>
        <p>Comprehensive solutions for every stakeholder in the construction ecosystem</p>
      </div>
      <div class="offerings-grid">
        <div class="offering-card">
          <div class="icon"><i class="fa-solid fa-house"></i></div>
          <h4>For Homeowners</h4>
          <ul>
            <li><i class="fa-solid fa-check"></i> Find verified suppliers</li>
            <li><i class="fa-solid fa-check"></i> Compare material prices</li>
            <li><i class="fa-solid fa-check"></i> Request quotations</li>
            <li><i class="fa-solid fa-check"></i> Estimate project costs</li>
            <li><i class="fa-solid fa-check"></i> Access construction insights</li>
          </ul>
        </div>
        <div class="offering-card">
          <div class="icon"><i class="fa-solid fa-store"></i></div>
          <h4>For Businesses</h4>
          <ul>
            <li><i class="fa-solid fa-check"></i> Business profiles</li>
            <li><i class="fa-solid fa-check"></i> Lead generation</li>
            <li><i class="fa-solid fa-check"></i> Digital catalogues</li>
            <li><i class="fa-solid fa-check"></i> Analytics and reporting</li>
            <li><i class="fa-solid fa-check"></i> Marketplace visibility</li>
          </ul>
        </div>
        <div class="offering-card">
          <div class="icon"><i class="fa-solid fa-user-tie"></i></div>
          <h4>For Professionals</h4>
          <ul>
            <li><i class="fa-solid fa-check"></i> Professional profiles</li>
            <li><i class="fa-solid fa-check"></i> Portfolio management</li>
            <li><i class="fa-solid fa-check"></i> Verification</li>
            <li><i class="fa-solid fa-check"></i> Networking opportunities</li>
            <li><i class="fa-solid fa-check"></i> Business growth tools</li>
          </ul>
        </div>
        <div class="offering-card">
          <div class="icon"><i class="fa-solid fa-building-columns"></i></div>
          <h4>For Enterprises</h4>
          <ul>
            <li><i class="fa-solid fa-check"></i> Market intelligence</li>
            <li><i class="fa-solid fa-check"></i> Data and analytics</li>
            <li><i class="fa-solid fa-check"></i> Enterprise solutions</li>
            <li><i class="fa-solid fa-check"></i> Procurement support</li>
            <li><i class="fa-solid fa-check"></i> API integrations</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ========== SECTION 4: PROBLEMS ========== -->
    <section class="about-section" style="background:#f8f6f0; padding:60px 0;">
      <div class="section-header">
        <span class="section-tag">The Challenges</span>
        <h2>The Problems We're Solving</h2>
        <p>BuildWise is tackling some of Africa's biggest construction challenges</p>
      </div>
      <div class="problems-grid">
        <div class="problem-item"><i class="fa-solid fa-circle-exclamation"></i><span>Lack of price transparency</span></div>
        <div class="problem-item"><i class="fa-solid fa-circle-exclamation"></i><span>Procurement fraud</span></div>
        <div class="problem-item"><i class="fa-solid fa-circle-exclamation"></i><span>Limited business visibility</span></div>
        <div class="problem-item"><i class="fa-solid fa-circle-exclamation"></i><span>Fragmented market information</span></div>
        <div class="problem-item"><i class="fa-solid fa-circle-exclamation"></i><span>Lack of trust and verification</span></div>
        <div class="problem-item"><i class="fa-solid fa-circle-exclamation"></i><span>Poor access to market intelligence</span></div>
        <div class="problem-item" style="grid-column: span 3; justify-content:center; border-left-color:#0d8c3c; background:#e8f5ed;">
          <i class="fa-solid fa-bullseye" style="color:#0d8c3c;"></i>
          <span style="font-weight:600;">Inefficient supplier discovery</span>
        </div>
      </div>
      <p class="problem-conclusion">Our goal is simple: Help people build with confidence and grow with certainty.</p>
    </section>

    <!-- ========== SECTION 5: CORE VALUES ========== -->
    <section class="about-section">
      <div class="section-header">
        <span class="section-tag">Our Values</span>
        <h2>The Principles That Guide Us</h2>
        <p>These core values drive everything we do at BuildWise</p>
      </div>
      <div class="values-grid">
        <div class="value-card">
          <div class="icon"><i class="fa-solid fa-handshake"></i></div>
          <h4>Trust</h4>
          <p>We believe trust is the foundation of every successful construction project.</p>
        </div>
        <div class="value-card">
          <div class="icon"><i class="fa-solid fa-eye"></i></div>
          <h4>Transparency</h4>
          <p>We are committed to making information more accessible and reliable.</p>
        </div>
        <div class="value-card">
          <div class="icon"><i class="fa-solid fa-lightbulb"></i></div>
          <h4>Innovation</h4>
          <p>We use technology and AI to solve real-world problems.</p>
        </div>
        <div class="value-card">
          <div class="icon"><i class="fa-solid fa-star"></i></div>
          <h4>Excellence</h4>
          <p>We strive to deliver exceptional experiences for every user.</p>
        </div>
        <div class="value-card">
          <div class="icon"><i class="fa-solid fa-globe"></i></div>
          <h4>Impact</h4>
          <p>We are building solutions that improve lives and strengthen economies.</p>
        </div>
      </div>
    </section>

    <!-- ========== SECTION 6: WHY MATTERS ========== -->
    <section class="about-section" style="background:#f8f6f0; padding:60px 0;">
      <div class="section-header">
        <span class="section-tag">Why It Matters</span>
        <h2>More Than a Platform</h2>
        <p>BuildWise is not just another marketplace. We're building the future.</p>
      </div>
      <div class="matters-grid">
        <div class="matter-item">
          <i class="fa-solid fa-chart-line"></i>
          <span>Africa's Construction Price Index</span>
        </div>
        <div class="matter-item">
          <i class="fa-solid fa-network-wired"></i>
          <span>Africa's Supplier Network</span>
        </div>
        <div class="matter-item">
          <i class="fa-solid fa-brain"></i>
          <span>Africa's Construction Intelligence Platform</span>
        </div>
        <div class="matter-item">
          <i class="fa-solid fa-robot"></i>
          <span>Africa's Construction AI Assistant</span>
        </div>
        <div class="matter-item" style="grid-column: span 2;">
          <i class="fa-solid fa-shield-halved"></i>
          <span>Africa's Trusted Procurement Ecosystem</span>
        </div>
      </div>
      <p style="text-align:center; font-size:18px; font-weight:700; color:#0d1b2a; margin-top:24px;">
        Our ambition is to become the operating system for Africa's construction industry.
      </p>
    </section>

    <!-- ========== SECTION 7: BY THE NUMBERS ========== -->
    <section class="about-section about-stats-section" style="background:#0d1b2a; border-radius:20px; padding:50px 40px; margin:20px 0;">
      <div class="section-header">
        <span class="section-tag" style="background:rgba(255,255,255,0.1);color:#34c759;">Our Impact</span>
        <h2 style="color:#fff;">BuildWise By The Numbers</h2>
        <p style="color:#bcc8d8;">The vision we're building towards</p>
      </div>
      <div class="numbers-grid">
        <div class="number-item">
          <span class="number">500,000+</span>
          <span class="label">Businesses (Vision)</span>
        </div>
        <div class="number-item">
          <span class="number">10+</span>
          <span class="label">African Countries</span>
        </div>
        <div class="number-item">
          <span class="number">Millions</span>
          <span class="label">Users</span>
        </div>
        <div class="number-item">
          <span class="number">Billions</span>
          <span class="label">Construction Value Enabled</span>
        </div>
      </div>
    </section>

    <!-- ========== SECTION 8: JOIN US ========== -->
    <section class="about-section">
      <div class="join-cta">
        <h2>Let's Build Africa Together</h2>
        <p>Whether you're a homeowner, supplier, contractor, engineer, architect, or developer, BuildWise is designed to help you succeed.</p>
        <p style="color:#d7d7e6; font-size:16px; margin-bottom:24px;">Together, we're creating a more transparent, efficient, and connected construction ecosystem for Africa.</p>
        <div class="cta-buttons">
          <a href="/register" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Join BuildWise</a>
          <a href="/register?type=business" class="btn-primary-outline"><i class="fa-solid fa-store"></i> Create a Business Profile</a>
          <a href="/contact" class="btn-primary-outline"><i class="fa-solid fa-envelope"></i> Contact Us</a>
        </div>
      </div>
    </section>

    <!-- ========== SECTION 9: FOOTER STATEMENT ========== -->
    <div class="about-footer-statement">
      <h3>Build<span>Wise</span> Africa</h3>
      <p>Building Africa's Digital Infrastructure for the Built Environment.</p>
    </div>
  </div>
</section>
@endsection