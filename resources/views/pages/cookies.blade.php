@extends('layouts.app')

@section('title', 'Cookie Policy - BuildWise')

@section('content')
<style>
  /* ============================================
     COOKIE PAGE STYLES
  ============================================ */
  .cookie-page {
    padding-top: 40px;
  }

  /* ========== HERO ========== */
  .cookie-hero {
    background: linear-gradient(rgba(7, 18, 37, 0.85), rgba(7, 18, 37, 0.75)), url('https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?auto=format&fit=crop&w=1600&q=80') !important;
    background-size: cover !important;
    background-position: center !important;
    padding: 60px 0 50px !important;
    color: #fff !important;
    text-align: center !important;
    margin-bottom: 40px !important;
    border-radius: 0 !important;
  }
  .cookie-hero-content h1 {
    font-size: 48px !important;
    font-weight: 800 !important;
    margin-bottom: 8px !important;
    color: #fff !important;
  }
  .cookie-hero-content p {
    font-size: 18px !important;
    color: #d7d7e6 !important;
    margin-bottom: 30px !important;
  }
  .cookie-hero-stats {
    display: flex !important;
    justify-content: center !important;
    gap: 50px !important;
    flex-wrap: wrap !important;
  }
  .cookie-hero-stats .stat {
    display: flex !important;
    flex-direction: column !important;
  }
  .cookie-hero-stats .number {
    font-size: 32px !important;
    font-weight: 800 !important;
    color: #34c759 !important;
  }
  .cookie-hero-stats .label {
    font-size: 14px !important;
    color: #bcc8d8 !important;
  }

  /* ========== COOKIE LAYOUT ========== */
  .cookie-layout {
    display: grid !important;
    grid-template-columns: 280px 1fr !important;
    gap: 40px !important;
    margin-bottom: 60px !important;
  }

  /* ========== SIDEBAR ========== */
  .cookie-sidebar-sticky {
    position: sticky !important;
    top: 100px !important;
  }
  .cookie-sidebar h3 {
    font-size: 16px !important;
    font-weight: 700 !important;
    color: #0d1b2a !important;
    margin-bottom: 16px !important;
    padding-bottom: 12px !important;
    border-bottom: 2px solid #e8eaed !important;
  }
  .cookie-nav {
    list-style: none !important;
    padding: 0 !important;
  }
  .cookie-nav li {
    margin-bottom: 6px !important;
  }
  .cookie-nav a {
    display: block !important;
    padding: 8px 14px !important;
    border-radius: 8px !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    color: #6b7a8a !important;
    transition: all 0.2s ease !important;
    border-left: 3px solid transparent !important;
    text-decoration: none !important;
  }
  .cookie-nav a:hover {
    color: #0d8c3c !important;
    background: #f5f7fa !important;
  }
  .cookie-nav a.active {
    color: #0d8c3c !important;
    background: #e8f5ed !important;
    border-left-color: #0d8c3c !important;
  }

  /* ========== CONTENT ========== */
  .cookie-content {
    background: #fff !important;
    border-radius: 20px !important;
    padding: 40px !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04) !important;
  }
  .cookie-intro {
    background: #f8fafc !important;
    border-radius: 12px !important;
    padding: 20px 24px !important;
    margin-bottom: 30px !important;
    border-left: 4px solid #0d8c3c !important;
  }
  .cookie-intro p {
    font-size: 15px !important;
    color: #4a5a6a !important;
    line-height: 1.7 !important;
    margin: 0 !important;
  }

  .cookie-section {
    margin-bottom: 32px !important;
    padding-bottom: 32px !important;
    border-bottom: 1px solid #f0f0f5 !important;
  }
  .cookie-section:last-of-type {
    border-bottom: none !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
  }
  .cookie-section h2 {
    font-size: 24px !important;
    font-weight: 800 !important;
    color: #0d1b2a !important;
    margin-bottom: 12px !important;
  }
  .cookie-section h3 {
    font-size: 17px !important;
    font-weight: 700 !important;
    color: #1e1e2a !important;
    margin-top: 16px !important;
    margin-bottom: 8px !important;
  }
  .cookie-section p {
    font-size: 15px !important;
    color: #4a5a6a !important;
    line-height: 1.8 !important;
    margin-bottom: 12px !important;
  }
  .cookie-section ul {
    padding-left: 20px !important;
    margin-bottom: 12px !important;
  }
  .cookie-section ul li {
    font-size: 15px !important;
    color: #4a5a6a !important;
    line-height: 1.8 !important;
    margin-bottom: 4px !important;
  }
  .cookie-section ul li strong {
    color: #1e1e2a !important;
  }

  /* ========== COOKIE PREFERENCES ========== */
  .cookie-preferences {
    background: #f8fafc !important;
    border-radius: 12px !important;
    padding: 16px 20px !important;
    margin: 16px 0 !important;
  }
  .preference-item {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    padding: 12px 0 !important;
    border-bottom: 1px solid #e8eaed !important;
  }
  .preference-item:last-child {
    border-bottom: none !important;
  }
  .preference-info h4 {
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #0d1b2a !important;
  }
  .preference-info p {
    font-size: 13px !important;
    color: #6b7a8a !important;
    margin: 0 !important;
  }
  .preference-status {
    font-size: 12px !important;
    font-weight: 600 !important;
    padding: 4px 12px !important;
    border-radius: 20px !important;
  }
  .preference-status.always-on {
    background: #e8f5ed !important;
    color: #0d8c3c !important;
  }

  /* Toggle Switch */
  .toggle-switch {
    position: relative !important;
    display: inline-block !important;
    width: 44px !important;
    height: 24px !important;
    flex-shrink: 0 !important;
  }
  .toggle-switch input {
    opacity: 0 !important;
    width: 0 !important;
    height: 0 !important;
  }
  .toggle-slider {
    position: absolute !important;
    cursor: pointer !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    background: #d0d5dd !important;
    border-radius: 24px !important;
    transition: 0.3s ease !important;
  }
  .toggle-slider::before {
    content: '' !important;
    position: absolute !important;
    height: 18px !important;
    width: 18px !important;
    left: 3px !important;
    bottom: 3px !important;
    background: #fff !important;
    border-radius: 50% !important;
    transition: 0.3s ease !important;
  }
  .toggle-switch input:checked + .toggle-slider {
    background: #0d8c3c !important;
  }
  .toggle-switch input:checked + .toggle-slider::before {
    transform: translateX(20px) !important;
  }

  .preference-actions {
    display: flex !important;
    gap: 12px !important;
    flex-wrap: wrap !important;
    margin-top: 16px !important;
  }
  .preference-actions .btn-outline {
    padding: 8px 20px !important;
    font-size: 14px !important;
  }

  .contact-details {
    background: #f8fafc !important;
    border-radius: 12px !important;
    padding: 16px 20px !important;
    margin-top: 8px !important;
  }
  .contact-details p {
    margin-bottom: 4px !important;
  }
  .contact-details a {
    color: #0d8c3c !important;
    font-weight: 500 !important;
    text-decoration: none !important;
  }
  .contact-details a:hover {
    text-decoration: underline !important;
  }

  /* ========== COOKIE ACTIONS ========== */
  .cookie-actions {
    display: flex !important;
    gap: 12px !important;
    flex-wrap: wrap !important;
    margin-top: 32px !important;
    padding-top: 24px !important;
    border-top: 1px solid #f0f0f5 !important;
  }
  .cookie-actions .btn-outline {
    padding: 10px 24px !important;
    font-size: 14px !important;
  }

  /* ========== ACCEPTANCE ========== */
  .cookie-acceptance {
    margin-top: 24px !important;
    padding: 20px !important;
    background: #e8f5ed !important;
    border-radius: 12px !important;
    text-align: center !important;
  }
  .cookie-acceptance p {
    font-size: 15px !important;
    color: #0d1b2a !important;
    margin-bottom: 4px !important;
  }
  .cookie-acceptance p:last-child {
    margin-bottom: 0 !important;
  }
  .cookie-acceptance i {
    color: #0d8c3c !important;
    margin-right: 8px !important;
  }
  .cookie-date {
    font-size: 13px !important;
    color: #6b7a8a !important;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1024px) {
    .cookie-layout {
      grid-template-columns: 1fr !important;
      gap: 30px !important;
    }
    .cookie-sidebar-sticky {
      position: static !important;
    }
    .cookie-sidebar {
      display: none !important;
    }
    .cookie-content {
      padding: 30px !important;
    }
  }

  @media (max-width: 768px) {
    .cookie-hero {
      padding: 40px 0 30px !important;
    }
    .cookie-hero-content h1 {
      font-size: 32px !important;
    }
    .cookie-hero-content p {
      font-size: 16px !important;
    }
    .cookie-hero-stats {
      gap: 24px !important;
    }
    .cookie-hero-stats .number {
      font-size: 24px !important;
    }

    .cookie-content {
      padding: 20px !important;
    }
    .cookie-section h2 {
      font-size: 20px !important;
    }
    .cookie-section h3 {
      font-size: 16px !important;
    }
    .cookie-section p,
    .cookie-section ul li {
      font-size: 14px !important;
    }

    .cookie-actions {
      flex-direction: column !important;
    }
    .cookie-actions .btn-outline {
      width: 100% !important;
      justify-content: center !important;
    }

    .cookie-intro {
      padding: 16px !important;
    }

    .preference-item {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 8px !important;
    }
    .preference-actions {
      flex-direction: column !important;
    }
    .preference-actions .btn-outline {
      width: 100% !important;
      justify-content: center !important;
    }
  }

  @media (max-width: 480px) {
    .cookie-hero-stats {
      gap: 16px !important;
    }
    .cookie-hero-stats .number {
      font-size: 20px !important;
    }
    .cookie-hero-stats .label {
      font-size: 12px !important;
    }
    .cookie-content {
      padding: 16px !important;
    }
    .cookie-section {
      margin-bottom: 24px !important;
      padding-bottom: 24px !important;
    }
    .cookie-section h2 {
      font-size: 18px !important;
    }
    .contact-details {
      padding: 12px 16px !important;
    }
    .toggle-switch {
      width: 40px !important;
      height: 22px !important;
    }
    .toggle-slider::before {
      height: 16px !important;
      width: 16px !important;
    }
    .toggle-switch input:checked + .toggle-slider::before {
      transform: translateX(18px) !important;
    }
  }

  /* ========== PRINT STYLES ========== */
  @media print {
    .header,
    .footer,
    .cookie-sidebar,
    .cookie-hero,
    .cookie-actions,
    .preference-actions {
      display: none !important;
    }
    .cookie-page {
      padding-top: 0 !important;
    }
    .cookie-content {
      box-shadow: none !important;
      padding: 20px !important;
    }
    .cookie-hero-content h1 {
      color: #0d1b2a !important;
    }
    .cookie-hero-content p {
      color: #5a6a7a !important;
    }
    .cookie-section {
      page-break-inside: avoid !important;
    }
    .cookie-acceptance {
      border: 1px solid #e8eaed !important;
    }
  }
</style>

<!-- ==========================================
     COOKIE POLICY PAGE
========================================== -->
<section class="cookie-page">
  <!-- Hero -->
  <div class="cookie-hero">
    <div class="container">
      <div class="cookie-hero-content">
        <h1>Cookie Policy</h1>
        <p>Last updated: July 19, 2026</p>
        <div class="cookie-hero-stats">
          <div class="stat">
            <span class="number">4</span>
            <span class="label">Cookie Types</span>
          </div>
          <div class="stat">
            <span class="number">100%</span>
            <span class="label">Transparency</span>
          </div>
          <div class="stat">
            <span class="number">30</span>
            <span class="label">Days Retention</span>
          </div>
          <div class="stat">
            <span class="number">GDPR</span>
            <span class="label">Compliant</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="cookie-layout">
      <!-- Sidebar Navigation -->
      <div class="cookie-sidebar">
        <div class="cookie-sidebar-sticky">
          <h3>Contents</h3>
          <ul class="cookie-nav">
            <li><a href="#section-1" class="active">1. What Are Cookies</a></li>
            <li><a href="#section-2">2. Types of Cookies We Use</a></li>
            <li><a href="#section-3">3. How We Use Cookies</a></li>
            <li><a href="#section-4">4. Third-Party Cookies</a></li>
            <li><a href="#section-5">5. Managing Cookies</a></li>
            <li><a href="#section-6">6. Cookie Preferences</a></li>
            <li><a href="#section-7">7. Updates to This Policy</a></li>
            <li><a href="#section-8">8. Contact Us</a></li>
          </ul>
        </div>
      </div>

      <!-- Main Content -->
      <div class="cookie-content">
        <div class="cookie-intro">
          <p>This Cookie Policy explains how BuildWise uses cookies and similar technologies on our platform. We are committed to being transparent about our use of cookies and giving you control over your preferences.</p>
        </div>

        <!-- Section 1 -->
        <div class="cookie-section" id="section-1">
          <h2>1. What Are Cookies</h2>
          <p>Cookies are small text files that are placed on your device (computer, smartphone, tablet) when you visit a website. They are widely used to make websites work more efficiently, enhance user experience, and provide information to website owners.</p>
          <p>Cookies enable us to:</p>
          <ul>
            <li>Remember your preferences and settings</li>
            <li>Keep you logged in during your session</li>
            <li>Analyze how you use our platform</li>
            <li>Deliver relevant content and advertisements</li>
            <li>Improve our services and user experience</li>
          </ul>
        </div>

        <!-- Section 2 -->
        <div class="cookie-section" id="section-2">
          <h2>2. Types of Cookies We Use</h2>
          
          <h3>2.1 Essential Cookies</h3>
          <p>These cookies are necessary for the platform to function properly. They enable core functionality such as:</p>
          <ul>
            <li>Session management and authentication</li>
            <li>Security and fraud prevention</li>
            <li>Network management</li>
            <li>Technical stability</li>
          </ul>
          <p><strong>Expiry:</strong> Session or up to 30 days</p>

          <h3>2.2 Preference Cookies</h3>
          <p>These cookies store your preferences and settings to enhance your experience:</p>
          <ul>
            <li>Language preferences</li>
            <li>Location settings</li>
            <li>Display preferences</li>
            <li>Customized content</li>
          </ul>
          <p><strong>Expiry:</strong> Up to 1 year</p>

          <h3>2.3 Analytics Cookies</h3>
          <p>These cookies help us understand how users interact with our platform:</p>
          <ul>
            <li>Page visits and navigation patterns</li>
            <li>Time spent on pages</li>
            <li>User behavior and actions</li>
            <li>Performance metrics</li>
          </ul>
          <p><strong>Expiry:</strong> Up to 2 years</p>

          <h3>2.4 Marketing Cookies</h3>
          <p>These cookies are used to deliver relevant advertisements and marketing content:</p>
          <ul>
            <li>Targeted advertising</li>
            <li>Ad performance tracking</li>
            <li>Campaign effectiveness</li>
            <li>Social media integration</li>
          </ul>
          <p><strong>Expiry:</strong> Up to 90 days</p>
        </div>

        <!-- Section 3 -->
        <div class="cookie-section" id="section-3">
          <h2>3. How We Use Cookies</h2>
          <p>We use cookies for the following purposes:</p>
          
          <h3>3.1 Authentication and Security</h3>
          <ul>
            <li>Keep you logged in to your account</li>
            <li>Protect your account from unauthorized access</li>
            <li>Ensure secure transactions</li>
          </ul>

          <h3>3.2 Personalization</h3>
          <ul>
            <li>Remember your language and location preferences</li>
            <li>Customize content based on your interests</li>
            <li>Save your search history and preferences</li>
          </ul>

          <h3>3.3 Performance and Analytics</h3>
          <ul>
            <li>Monitor platform performance and loading times</li>
            <li>Track user behavior to improve our services</li>
            <li>Identify and fix technical issues</li>
          </ul>

          <h3>3.4 Marketing and Advertising</h3>
          <ul>
            <li>Deliver relevant ads on our platform and third-party sites</li>
            <li>Measure ad campaign effectiveness</li>
            <li>Retargeting and remarketing</li>
          </ul>
        </div>

        <!-- Section 4 -->
        <div class="cookie-section" id="section-4">
          <h2>4. Third-Party Cookies</h2>
          <p>We may also use cookies from third-party services that help us deliver and improve our platform:</p>
          
          <h3>4.1 Analytics Providers</h3>
          <ul>
            <li><strong>Google Analytics:</strong> Tracks website traffic and user behavior</li>
            <li><strong>Hotjar:</strong> Heatmaps and user session recordings</li>
          </ul>

          <h3>4.2 Advertising Partners</h3>
          <ul>
            <li><strong>Google Ads:</strong> Delivers targeted advertisements</li>
            <li><strong>Facebook Pixel:</strong> Tracks conversions and retargeting</li>
          </ul>

          <h3>4.3 Social Media Platforms</h3>
          <ul>
            <li><strong>Facebook:</strong> Social sharing and login</li>
            <li><strong>Twitter:</strong> Social sharing</li>
            <li><strong>LinkedIn:</strong> Professional networking and sharing</li>
          </ul>

          <h3>4.4 Payment Processors</h3>
          <ul>
            <li><strong>Paystack:</strong> Payment processing</li>
            <li><strong>Flutterwave:</strong> Payment processing</li>
          </ul>

          <p>These third-party services have their own privacy and cookie policies. We encourage you to review their policies for more information.</p>
        </div>

        <!-- Section 5 -->
        <div class="cookie-section" id="section-5">
          <h2>5. Managing Cookies</h2>
          <p>You have the right to control your cookie preferences. You can manage cookies in several ways:</p>

          <h3>5.1 Browser Settings</h3>
          <p>Most web browsers allow you to control cookies through their settings. You can:</p>
          <ul>
            <li>View and delete individual cookies</li>
            <li>Block all or specific cookies</li>
            <li>Delete all cookies on browser exit</li>
            <li>Set preferences for different websites</li>
          </ul>

          <h3>5.2 Cookie Consent Banner</h3>
          <p>When you first visit BuildWise, you will see a cookie consent banner that allows you to:</p>
          <ul>
            <li>Accept all cookies</li>
            <li>Manage preferences</li>
            <li>Decline non-essential cookies</li>
          </ul>

          <h3>5.3 Browser-Specific Instructions</h3>
          <ul>
            <li><strong>Chrome:</strong> Settings → Privacy and Security → Cookies</li>
            <li><strong>Firefox:</strong> Options → Privacy & Security → Cookies</li>
            <li><strong>Safari:</strong> Preferences → Privacy → Cookies</li>
            <li><strong>Edge:</strong> Settings → Privacy → Cookies</li>
          </ul>

          <p>Please note that disabling certain cookies may affect the functionality of BuildWise and your user experience.</p>
        </div>

        <!-- Section 6 -->
        <div class="cookie-section" id="section-6">
          <h2>6. Cookie Preferences</h2>
          <p>You can update your cookie preferences at any time by clicking the cookie settings link at the bottom of our website.</p>
          
          <div class="cookie-preferences">
            <div class="preference-item">
              <div class="preference-info">
                <h4>Essential Cookies</h4>
                <p>Required for basic functionality. Cannot be disabled.</p>
              </div>
              <span class="preference-status always-on">Always On</span>
            </div>
            <div class="preference-item">
              <div class="preference-info">
                <h4>Preference Cookies</h4>
                <p>Remember your settings and preferences.</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
              </label>
            </div>
            <div class="preference-item">
              <div class="preference-info">
                <h4>Analytics Cookies</h4>
                <p>Help us understand how you use our platform.</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
              </label>
            </div>
            <div class="preference-item">
              <div class="preference-info">
                <h4>Marketing Cookies</h4>
                <p>Deliver relevant advertisements and content.</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" checked>
                <span class="toggle-slider"></span>
              </label>
            </div>
          </div>
          <div class="preference-actions">
            <button class="btn-outline" id="savePreferences">Save Preferences</button>
            <button class="btn-outline" id="acceptAll">Accept All</button>
            <button class="btn-outline" id="rejectAll">Reject All</button>
          </div>
        </div>

        <!-- Section 7 -->
        <div class="cookie-section" id="section-7">
          <h2>7. Updates to This Policy</h2>
          <p>We may update this Cookie Policy from time to time to reflect changes in our practices or for regulatory reasons. We will notify you of any changes by posting the new policy on this page and updating the "Last updated" date.</p>
          <p>We encourage you to review this policy periodically to stay informed about how we use cookies. Your continued use of BuildWise after any changes constitutes your acceptance of the updated policy.</p>
        </div>

        <!-- Section 8 -->
        <div class="cookie-section" id="section-8">
          <h2>8. Contact Us</h2>
          <p>If you have any questions or concerns about our Cookie Policy, please contact us:</p>
          <div class="contact-details">
            <p><strong>Email:</strong> <a href="mailto:privacy@buildwise.africa">privacy@buildwise.africa</a></p>
            <p><strong>Address:</strong> 123 Construction Avenue, Lagos, Nigeria</p>
            <p><strong>Phone:</strong> <a href="tel:+2348001234567">+234 800 123 4567</a></p>
          </div>
        </div>

        <!-- Print/Download -->
        <div class="cookie-actions">
          <button class="btn-outline" onclick="window.print()"><i class="fa-solid fa-print"></i> Print Policy</button>
          <button class="btn-outline" id="downloadCookie"><i class="fa-solid fa-download"></i> Download PDF</button>
          <a href="{{ route('privacy') }}" class="btn-outline"><i class="fa-solid fa-lock"></i> Privacy Policy</a>
          <a href="{{ route('terms') }}" class="btn-outline"><i class="fa-solid fa-file-contract"></i> Terms & Conditions</a>
        </div>

        <!-- Acceptance Footer -->
        <div class="cookie-acceptance">
          <p><i class="fa-regular fa-circle-check"></i> By using BuildWise, you agree to our use of cookies as described in this policy.</p>
          <p class="cookie-date">Last reviewed: July 19, 2026</p>
        </div>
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

    // ============================================
    // SIDEBAR NAVIGATION - ACTIVE SECTION
    // ============================================
    document.querySelectorAll('.cookie-nav a').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        const target = document.querySelector(targetId);
        if (target) {
          document.querySelectorAll('.cookie-nav a').forEach(l => l.classList.remove('active'));
          this.classList.add('active');

          const headerHeight = document.querySelector('.header')?.offsetHeight || 80;
          const targetPosition = target.offsetTop - headerHeight - 20;
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      });
    });

    // ============================================
    // UPDATE ACTIVE NAV ON SCROLL
    // ============================================
    const sections = document.querySelectorAll('.cookie-section');
    const navLinks = document.querySelectorAll('.cookie-nav a');

    function updateActiveNav() {
      const scrollPos = window.scrollY + 150;
      const headerHeight = document.querySelector('.header')?.offsetHeight || 80;

      sections.forEach(section => {
        const top = section.offsetTop - headerHeight - 20;
        const bottom = top + section.offsetHeight;
        if (scrollPos >= top && scrollPos < bottom) {
          const id = section.getAttribute('id');
          navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + id) {
              link.classList.add('active');
            }
          });
        }
      });
    }

    let scrollTimeout;
    window.addEventListener('scroll', function() {
      if (!scrollTimeout) {
        scrollTimeout = setTimeout(() => {
          updateActiveNav();
          scrollTimeout = null;
        }, 100);
      }
    });

    // ============================================
    // COOKIE PREFERENCES
    // ============================================
    document.getElementById('savePreferences')?.addEventListener('click', function() {
      const toggles = document.querySelectorAll('.toggle-switch input');
      let message = 'Preferences saved:\n\n';
      toggles.forEach(toggle => {
        const label = toggle.closest('.preference-item').querySelector('.preference-info h4').textContent;
        message += `${label}: ${toggle.checked ? 'Enabled' : 'Disabled'}\n`;
      });
      alert(message);
    });

    document.getElementById('acceptAll')?.addEventListener('click', function() {
      document.querySelectorAll('.toggle-switch input').forEach(toggle => {
        toggle.checked = true;
      });
      alert('All cookies enabled.');
    });

    document.getElementById('rejectAll')?.addEventListener('click', function() {
      document.querySelectorAll('.toggle-switch input').forEach(toggle => {
        toggle.checked = false;
      });
      alert('Non-essential cookies disabled.');
    });

    // ============================================
    // DOWNLOAD COOKIE POLICY (PDF Simulation)
    // ============================================
    document.getElementById('downloadCookie')?.addEventListener('click', function() {
      alert('PDF download will be available soon. You can use "Print" and select "Save as PDF" to download a PDF version.');
    });

    // ============================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
          e.preventDefault();
          const target = document.querySelector(href);
          if (target) {
            const headerHeight = document.querySelector('.header')?.offsetHeight || 80;
            const targetPosition = target.offsetTop - headerHeight - 20;
            window.scrollTo({
              top: targetPosition,
              behavior: 'smooth'
            });
          }
        }
      });
    });

    // ============================================
    // INITIAL ACTIVE STATE
    // ============================================
    setTimeout(updateActiveNav, 500);
  });
</script>
@endsection