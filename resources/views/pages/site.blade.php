@extends('layouts.app')

@section('title', 'Sitemap - BuildWise')

@section('content')
<style>
  /* ============================================
     SITEMAP PAGE STYLES
  ============================================ */
  .sitemap-page {
    padding-top: 40px;
  }

  /* ========== HERO ========== */
  .sitemap-hero {
    background: linear-gradient(rgba(7, 18, 37, 0.85), rgba(7, 18, 37, 0.75)), url('https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?auto=format&fit=crop&w=1600&q=80') !important;
    background-size: cover !important;
    background-position: center !important;
    padding: 60px 0 50px !important;
    color: #fff !important;
    text-align: center !important;
    margin-bottom: 40px !important;
    border-radius: 0 !important;
  }
  .sitemap-hero-content h1 {
    font-size: 48px !important;
    font-weight: 800 !important;
    margin-bottom: 8px !important;
    color: #fff !important;
  }
  .sitemap-hero-content h1 span {
    color: #34c759 !important;
  }
  .sitemap-hero-content p {
    font-size: 18px !important;
    color: #d7d7e6 !important;
    margin-bottom: 30px !important;
  }
  .sitemap-hero-stats {
    display: flex !important;
    justify-content: center !important;
    gap: 50px !important;
    flex-wrap: wrap !important;
  }
  .sitemap-hero-stats .stat {
    display: flex !important;
    flex-direction: column !important;
  }
  .sitemap-hero-stats .number {
    font-size: 32px !important;
    font-weight: 800 !important;
    color: #34c759 !important;
  }
  .sitemap-hero-stats .label {
    font-size: 14px !important;
    color: #bcc8d8 !important;
  }

  /* ========== SITEMAP LAYOUT ========== */
  .sitemap-layout {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 40px !important;
    margin-bottom: 40px !important;
  }

  /* ========== SITEMAP CARD ========== */
  .sitemap-card {
    background: #fff !important;
    border-radius: 20px !important;
    padding: 30px !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04) !important;
    transition: transform 0.3s ease, box-shadow 0.3s ease !important;
  }
  .sitemap-card:hover {
    transform: translateY(-4px) !important;
    box-shadow: 0 12px 40px rgba(0,0,0,0.08) !important;
  }

  .sitemap-card-header {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 20px !important;
    padding-bottom: 16px !important;
    border-bottom: 2px solid #e8eaed !important;
  }
  .sitemap-card-header .icon-wrapper {
    width: 44px !important;
    height: 44px !important;
    border-radius: 12px !important;
    background: #e8f5ed !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    color: #0d8c3c !important;
    flex-shrink: 0 !important;
  }
  .sitemap-card-header h2 {
    font-size: 22px !important;
    font-weight: 800 !important;
    color: #0d1b2a !important;
    margin: 0 !important;
  }
  .sitemap-card-header .badge-count {
    margin-left: auto !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    color: #6b7a8a !important;
    background: #f5f7fa !important;
    padding: 2px 14px !important;
    border-radius: 20px !important;
  }

  .sitemap-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  .sitemap-list li {
    margin-bottom: 2px !important;
  }
  .sitemap-list a {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 10px 14px !important;
    border-radius: 10px !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    color: #1e1e2a !important;
    transition: all 0.25s ease !important;
    text-decoration: none !important;
    position: relative !important;
  }
  .sitemap-list a::before {
    content: '' !important;
    position: absolute !important;
    left: 0 !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    width: 3px !important;
    height: 0 !important;
    background: #0d8c3c !important;
    border-radius: 0 2px 2px 0 !important;
    transition: height 0.25s ease !important;
  }
  .sitemap-list a:hover::before {
    height: 60% !important;
  }
  .sitemap-list a:hover {
    color: #0d8c3c !important;
    background: #f5f9f7 !important;
    padding-left: 20px !important;
  }
  .sitemap-list a i {
    color: #0d8c3c !important;
    font-size: 16px !important;
    width: 22px !important;
    text-align: center !important;
    flex-shrink: 0 !important;
  }
  .sitemap-list a .arrow {
    margin-left: auto !important;
    color: #d0d5dd !important;
    font-size: 12px !important;
    transition: transform 0.25s ease !important;
  }
  .sitemap-list a:hover .arrow {
    color: #0d8c3c !important;
    transform: translateX(4px) !important;
  }

  .sitemap-list .sub-list {
    list-style: none !important;
    padding-left: 34px !important;
    margin-top: 2px !important;
  }
  .sitemap-list .sub-list a {
    font-size: 14px !important;
    padding: 6px 14px !important;
    color: #5a6a7a !important;
  }
  .sitemap-list .sub-list a::before {
    display: none !important;
  }
  .sitemap-list .sub-list a i {
    font-size: 12px !important;
    width: 18px !important;
    color: #9aa8b8 !important;
  }
  .sitemap-list .sub-list a:hover {
    color: #0d8c3c !important;
    background: #f5f7fa !important;
    padding-left: 20px !important;
  }
  .sitemap-list .sub-list a:hover i {
    color: #0d8c3c !important;
  }
  .sitemap-list .sub-list a .arrow {
    display: none !important;
  }

  /* ========== FULL WIDTH CARDS ========== */
  .sitemap-card-full {
    grid-column: 1 / -1 !important;
  }

  /* ========== FEATURES GRID ========== */
  .features-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 20px !important;
  }
  .features-grid .feature-group h4 {
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #0d1b2a !important;
    margin-bottom: 12px !important;
    padding-left: 4px !important;
  }
  .features-grid .feature-group h4 i {
    color: #0d8c3c !important;
    margin-right: 8px !important;
  }
  .features-grid .feature-group .sitemap-list a {
    font-size: 14px !important;
    padding: 6px 12px !important;
  }
  .features-grid .feature-group .sitemap-list a i {
    font-size: 12px !important;
    width: 18px !important;
  }

  /* ========== TOOLS GRID ========== */
  .tools-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 16px !important;
  }
  .tool-item {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    padding: 16px 20px !important;
    background: #f8fafc !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
    border: 1px solid transparent !important;
  }
  .tool-item:hover {
    background: #e8f5ed !important;
    border-color: #0d8c3c !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(13, 140, 60, 0.1) !important;
  }
  .tool-item .tool-icon {
    width: 44px !important;
    height: 44px !important;
    border-radius: 12px !important;
    background: #e8f5ed !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    color: #0d8c3c !important;
    flex-shrink: 0 !important;
    transition: background 0.3s ease !important;
  }
  .tool-item:hover .tool-icon {
    background: #fff !important;
  }
  .tool-item .tool-info {
    flex: 1 !important;
  }
  .tool-item .tool-info .tool-name {
    font-weight: 600 !important;
    color: #0d1b2a !important;
    font-size: 14px !important;
  }
  .tool-item .tool-info .tool-desc {
    font-size: 12px !important;
    color: #6b7a8a !important;
  }
  .tool-item .tool-arrow {
    color: #d0d5dd !important;
    font-size: 14px !important;
    transition: transform 0.3s ease !important;
  }
  .tool-item:hover .tool-arrow {
    color: #0d8c3c !important;
    transform: translateX(4px) !important;
  }

  .view-all-link {
    display: inline-block !important;
    margin-top: 16px !important;
    color: #0d8c3c !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    text-decoration: none !important;
    transition: color 0.2s !important;
  }
  .view-all-link:hover {
    color: #0a6f30 !important;
  }
  .view-all-link i {
    transition: transform 0.3s ease !important;
  }
  .view-all-link:hover i {
    transform: translateX(4px) !important;
  }

  /* ========== SITEMAP FOOTER ========== */
  .sitemap-footer {
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%) !important;
    border-radius: 20px !important;
    padding: 40px !important;
    text-align: center !important;
    margin-top: 20px !important;
    color: #fff !important;
  }
  .sitemap-footer p {
    font-size: 16px !important;
    color: #bcc8d8 !important;
    line-height: 1.7 !important;
    margin-bottom: 0 !important;
  }
  .sitemap-footer p i {
    color: #34c759 !important;
    margin-right: 8px !important;
  }
  .sitemap-footer a {
    color: #34c759 !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
  }
  .sitemap-footer a:hover {
    color: #fff !important;
    text-decoration: underline !important;
  }
  .sitemap-footer .social-links {
    display: flex !important;
    justify-content: center !important;
    gap: 14px !important;
    margin-top: 20px !important;
  }
  .sitemap-footer .social-links a {
    width: 44px !important;
    height: 44px !important;
    border-radius: 12px !important;
    background: rgba(255,255,255,0.08) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #fff !important;
    font-size: 18px !important;
    transition: all 0.3s ease !important;
    text-decoration: none !important;
  }
  .sitemap-footer .social-links a:hover {
    background: #0d8c3c !important;
    transform: translateY(-4px) !important;
    box-shadow: 0 8px 25px rgba(13, 140, 60, 0.4) !important;
    text-decoration: none !important;
  }
  .sitemap-footer .footer-bottom {
    margin-top: 20px !important;
    padding-top: 16px !important;
    border-top: 1px solid rgba(255,255,255,0.06) !important;
    font-size: 13px !important;
    color: #7a8b9a !important;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1024px) {
    .sitemap-layout {
      grid-template-columns: 1fr 1fr !important;
      gap: 30px !important;
    }
    .features-grid {
      grid-template-columns: repeat(2, 1fr) !important;
    }
    .tools-grid {
      grid-template-columns: repeat(2, 1fr) !important;
    }
  }

  @media (max-width: 768px) {
    .sitemap-hero {
      padding: 40px 0 30px !important;
    }
    .sitemap-hero-content h1 {
      font-size: 32px !important;
    }
    .sitemap-hero-content p {
      font-size: 16px !important;
    }
    .sitemap-hero-stats {
      gap: 24px !important;
    }
    .sitemap-hero-stats .number {
      font-size: 24px !important;
    }

    .sitemap-layout {
      grid-template-columns: 1fr !important;
      gap: 24px !important;
    }
    .sitemap-card {
      padding: 24px !important;
    }
    .sitemap-card-header h2 {
      font-size: 20px !important;
    }
    .sitemap-list a {
      font-size: 14px !important;
      padding: 8px 12px !important;
    }
    .sitemap-list .sub-list {
      padding-left: 28px !important;
    }
    .sitemap-list .sub-list a {
      font-size: 13px !important;
      padding: 5px 12px !important;
    }

    .sitemap-footer {
      padding: 30px 24px !important;
    }
    .sitemap-footer p {
      font-size: 15px !important;
    }

    .features-grid {
      grid-template-columns: 1fr 1fr !important;
      gap: 16px !important;
    }
    .tools-grid {
      grid-template-columns: 1fr 1fr !important;
      gap: 12px !important;
    }
    .tool-item {
      padding: 14px 16px !important;
    }
    .tool-item .tool-icon {
      width: 38px !important;
      height: 38px !important;
      font-size: 16px !important;
    }
    .tool-item .tool-info .tool-name {
      font-size: 13px !important;
    }
  }

  @media (max-width: 480px) {
    .sitemap-hero-stats {
      gap: 16px !important;
    }
    .sitemap-hero-stats .number {
      font-size: 20px !important;
    }
    .sitemap-hero-stats .label {
      font-size: 12px !important;
    }
    .sitemap-card {
      padding: 18px !important;
    }
    .sitemap-card-header {
      flex-wrap: wrap !important;
    }
    .sitemap-card-header .badge-count {
      margin-left: 0 !important;
    }
    .sitemap-list a {
      font-size: 13px !important;
      padding: 7px 10px !important;
    }
    .sitemap-list .sub-list {
      padding-left: 20px !important;
    }
    .sitemap-list .sub-list a {
      font-size: 12px !important;
      padding: 4px 10px !important;
    }
    .sitemap-footer .social-links {
      gap: 10px !important;
    }
    .sitemap-footer .social-links a {
      width: 38px !important;
      height: 38px !important;
      font-size: 16px !important;
    }
    .features-grid {
      grid-template-columns: 1fr !important;
    }
    .tools-grid {
      grid-template-columns: 1fr !important;
    }
  }

  /* ========== PRINT STYLES ========== */
  @media print {
    .header,
    .footer,
    .sitemap-hero,
    .sitemap-footer .social-links {
      display: none !important;
    }
    .sitemap-page {
      padding-top: 0 !important;
    }
    .sitemap-layout {
      display: block !important;
    }
    .sitemap-card {
      box-shadow: none !important;
      padding: 20px !important;
      margin-bottom: 20px !important;
    }
    .sitemap-card:hover {
      transform: none !important;
    }
    .sitemap-list a {
      padding: 4px 0 !important;
      border-radius: 0 !important;
    }
    .sitemap-list a::before {
      display: none !important;
    }
    .sitemap-list a:hover {
      background: none !important;
      padding-left: 0 !important;
    }
    .sitemap-list a .arrow {
      display: none !important;
    }
    .sitemap-list .sub-list {
      padding-left: 16px !important;
    }
    .sitemap-footer {
      background: #f5f7fa !important;
      color: #1e1e2a !important;
    }
    .sitemap-footer p {
      color: #4a5a6a !important;
    }
    .sitemap-footer a {
      color: #0d8c3c !important;
    }
    .sitemap-footer .footer-bottom {
      border-top-color: #e8eaed !important;
    }
    .tool-item {
      border: 1px solid #e8eaed !important;
    }
    .tool-item:hover {
      transform: none !important;
    }
  }
</style>

<!-- ==========================================
     SITEMAP PAGE
========================================== -->
<section class="sitemap-page">
  <!-- Hero -->
  <div class="sitemap-hero">
    <div class="container">
      <div class="sitemap-hero-content">
        <h1>Site<span>map</span></h1>
        <p>Navigate through all pages and sections of BuildWise</p>
        <div class="sitemap-hero-stats">
          <div class="stat">
            <span class="number">8</span>
            <span class="label">Main Sections</span>
          </div>
          <div class="stat">
            <span class="number">12</span>
            <span class="label">Pages</span>
          </div>
          <div class="stat">
            <span class="number">100%</span>
            <span class="label">Coverage</span>
          </div>
          <div class="stat">
            <span class="number">Easy</span>
            <span class="label">Navigation</span>
          </div>
        </div>
      </div>
    </div>
  </div>

 

<div class="container">
    <div class="sitemap-layout">
      <!-- Left Column -->
      <div class="sitemap-column">
        <h2><i class="fa-solid fa-house"></i> Main Pages</h2>
        <ul class="sitemap-list">
          <li><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
          <li><a href="{{ route('about') }}"><i class="fa-solid fa-info-circle"></i> About Us</a></li>
          <li><a href="{{ route('community') }}"><i class="fa-solid fa-users"></i> Community</a></li>
          <li><a href="{{ route('pricing') }}"><i class="fa-solid fa-chart-line"></i> Material Prices</a></li>
          <li><a href="{{ route('calculate') }}"><i class="fa-solid fa-calculator"></i> Cost Calculator</a></li>
          <li><a href="{{ route('professionals') }}"><i class="fa-solid fa-user-tie"></i> Professionals</a></li>
          <li><a href="{{ route('materials') }}"><i class="fa-solid fa-warehouse"></i> Suppliers</a></li>
          <li><a href="{{ route('ai') }}"><i class="fa-solid fa-robot"></i> AI Assistant</a></li>
          <li><a href="{{ route('materials') }}"><i class="fa-solid fa-book"></i> Resources</a></li>
        </ul>

        <h2 style="margin-top:30px;"><i class="fa-solid fa-file-contract"></i> Legal Pages</h2>
        <ul class="sitemap-list">
          <li><a href="{{ route('terms') }}"><i class="fa-solid fa-file-signature"></i> Terms &amp; Conditions</a></li>
          <li><a href="{{ route('privacy') }}"><i class="fa-solid fa-lock"></i> Privacy Policy</a></li>
          <li><a href="{{ route('cookie') }}"><i class="fa-solid fa-cookie-bite"></i> Cookie Policy</a></li>
          <li><a href="{{ route('site') }}"><i class="fa-solid fa-sitemap"></i> Sitemap</a></li>
        </ul>
      </div>

      <!-- Right Column -->
      <div class="sitemap-column">
        <h2><i class="fa-solid fa-puzzle-piece"></i> Platform Features</h2>
        <ul class="sitemap-list">
          <li>
            <a href="#"><i class="fa-solid fa-box"></i> Materials</a>
            <ul class="sub-list">
              <li><a href="#">Cement &amp; Concrete</a></li>
              <li><a href="#">Iron &amp; Steel</a></li>
              <li><a href="#">Aggregates &amp; Sand</a></li>
              <li><a href="#">Blocks &amp; Tiles</a></li>
              <li><a href="#">Roofing Materials</a></li>
              <li><a href="#">Electrical &amp; Plumbing</a></li>
            </ul>
          </li>
          <li>
            <a href="#"><i class="fa-solid fa-store"></i> Suppliers</a>
            <ul class="sub-list">
              <li><a href="#">Verified Suppliers</a></li>
              <li><a href="#">Become a Supplier</a></li>
              <li><a href="#">Supplier Directory</a></li>
            </ul>
          </li>
          <li>
            <a href="#"><i class="fa-solid fa-user-tie"></i> Professionals</a>
            <ul class="sub-list">
              <li><a href="#">Architects</a></li>
              <li><a href="#">Civil Engineers</a></li>
              <li><a href="#">Structural Engineers</a></li>
              <li><a href="#">Quantity Surveyors</a></li>
              <li><a href="#">Project Managers</a></li>
            </ul>
          </li>
          <li>
            <a href="#"><i class="fa-solid fa-users"></i> Community</a>
            <ul class="sub-list">
              <li><a href="#">Discussion Forums</a></li>
              <li><a href="#">Project Showcase</a></li>
              <li><a href="#">Events &amp; Webinars</a></li>
              <li><a href="#">Knowledge Base</a></li>
            </ul>
          </li>
        </ul>

        <h2 style="margin-top:30px;"><i class="fa-solid fa-toolbox"></i> Tools</h2>
        <ul class="sitemap-list">
          <li><a href="#"><i class="fa-solid fa-calculator"></i> Cost Calculator</a></li>
          <li><a href="#"><i class="fa-solid fa-robot"></i> AI Assistant</a></li>
          <li><a href="#"><i class="fa-solid fa-file-export"></i> Request a Quote</a></li>
          <li><a href="#"><i class="fa-solid fa-diagram-project"></i> Project Showcase</a></li>
        </ul>
      </div>
    </div>
      <!-- Tools Section - Full Width -->
      <div class="sitemap-card sitemap-card-full">
        <div class="sitemap-card-header">
          <div class="icon-wrapper"><i class="fa-solid fa-toolbox"></i></div>
          <h2>Tools &amp; Resources</h2>
          <span class="badge-count">4 tools</span>
        </div>
        <div class="tools-grid">
          <a href="#" class="tool-item">
            <div class="tool-icon"><i class="fa-solid fa-calculator"></i></div>
            <div class="tool-info">
              <div class="tool-name">Cost Calculator</div>
              <div class="tool-desc">Estimate project costs</div>
            </div>
            <div class="tool-arrow"><i class="fa-solid fa-chevron-right"></i></div>
          </a>
          <a href="#" class="tool-item">
            <div class="tool-icon"><i class="fa-solid fa-robot"></i></div>
            <div class="tool-info">
              <div class="tool-name">AI Assistant</div>
              <div class="tool-desc">Get instant answers</div>
            </div>
            <div class="tool-arrow"><i class="fa-solid fa-chevron-right"></i></div>
          </a>
          <a href="#" class="tool-item">
            <div class="tool-icon"><i class="fa-solid fa-file-export"></i></div>
            <div class="tool-info">
              <div class="tool-name">Request a Quote</div>
              <div class="tool-desc">Get competitive quotes</div>
            </div>
            <div class="tool-arrow"><i class="fa-solid fa-chevron-right"></i></div>
          </a>
          <a href="#" class="tool-item">
            <div class="tool-icon"><i class="fa-solid fa-diagram-project"></i></div>
            <div class="tool-info">
              <div class="tool-name">Project Showcase</div>
              <div class="tool-desc">Explore real projects</div>
            </div>
            <div class="tool-arrow"><i class="fa-solid fa-chevron-right"></i></div>
          </a>
        </div>
        <div style="text-align: center; margin-top: 16px;">
          <a href="#" class="view-all-link">
            View All Tools <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Sitemap Footer -->
    <div class="sitemap-footer">
      <p><i class="fa-regular fa-circle-check"></i> Can't find what you're looking for? <a href="{{ route('contact') }}">Contact us</a> and we'll help you navigate.</p>
      <div class="social-links">
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
      </div>
      <div class="footer-bottom">
        <span>Last updated: July 19, 2026</span>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // PRELOADER - Make sure it hides properly
    // ============================================
    const preloader = document.getElementById('preloader');
    if (preloader) {
      setTimeout(function() {
        preloader.classList.add('hidden');
      }, 300);
    }
  });
</script>
@endsection