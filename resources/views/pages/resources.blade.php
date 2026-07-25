@extends('layouts.app')

@section('title', 'Resources - BuildWise')

@section('content')
<!-- ==========================================
     RESOURCES PAGE
========================================== -->
<section class="resources-page">
  <!-- Hero -->
  <div class="resources-hero">
    <div class="container">
      <div class="resources-hero-content">
        <h1>Resources</h1>
        <p>Guides, tools, and insights to help you build better</p>
        <div class="resources-hero-stats">
          <div class="stat">
            <span class="number">200+</span>
            <span class="label">Articles & Guides</span>
          </div>
          <div class="stat">
            <span class="number">50+</span>
            <span class="label">Video Tutorials</span>
          </div>
          <div class="stat">
            <span class="number">30+</span>
            <span class="label">Market Reports</span>
          </div>
          <div class="stat">
            <span class="number">100+</span>
            <span class="label">Downloadable Templates</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <!-- Resource Categories -->
    <div class="resource-categories">
      <button class="cat-btn active" data-category="all">All Resources</button>
      <button class="cat-btn" data-category="guides">Guides</button>
      <button class="cat-btn" data-category="videos">Videos</button>
      <button class="cat-btn" data-category="reports">Reports</button>
      <button class="cat-btn" data-category="templates">Templates</button>
      <button class="cat-btn" data-category="checklists">Checklists</button>
      <button class="cat-btn" data-category="webinars">Webinars</button>
    </div>

    <!-- Featured Resources -->
    <div class="featured-resources">
      <div class="section-header">
        <h2>Featured Resources</h2>
        <p>Handpicked resources to help you get started</p>
      </div>
      <div class="featured-grid">
        <div class="featured-card featured-large">
          <div class="featured-badge">Featured</div>
          <div class="featured-icon"><i class="fa-solid fa-file-pdf"></i></div>
          <div class="featured-info">
            <span class="featured-category">Guide</span>
            <h3>Complete Construction Guide</h3>
            <p>Everything you need to know about building your dream home in Africa, from planning to completion.</p>
            <div class="featured-meta">
              <span><i class="fa-regular fa-user"></i> By BuildWise Team</span>
              <span><i class="fa-regular fa-clock"></i> Updated 2 weeks ago</span>
            </div>
            <a href="#" class="btn-primary btn-sm"><i class="fa-solid fa-download"></i> Download PDF</a>
          </div>
        </div>
        <div class="featured-card">
          <div class="featured-icon"><i class="fa-solid fa-video"></i></div>
          <div class="featured-info">
            <span class="featured-category">Video</span>
            <h4>Foundation Building Techniques</h4>
            <p>Step-by-step video guide on building strong foundations.</p>
            <div class="featured-meta">
              <span><i class="fa-regular fa-clock"></i> 25 min</span>
            </div>
            <a href="#" class="btn-outline btn-sm">Watch Now</a>
          </div>
        </div>
        <div class="featured-card">
          <div class="featured-icon"><i class="fa-solid fa-chart-simple"></i></div>
          <div class="featured-info">
            <span class="featured-category">Report</span>
            <h4>Q3 2026 Market Report</h4>
            <p>Comprehensive analysis of construction trends and prices.</p>
            <div class="featured-meta">
              <span><i class="fa-regular fa-clock"></i> 45 pages</span>
            </div>
            <a href="#" class="btn-outline btn-sm">View Report</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Resource Grid -->
    <div class="resources-grid" id="resourcesGrid">
      <!-- Guide 1 -->
      <div class="resource-card" data-category="guides">
        <div class="resource-icon"><i class="fa-solid fa-file-pdf"></i></div>
        <div class="resource-content">
          <span class="resource-category">Guide</span>
          <h4>Building Permits in Nigeria</h4>
          <p>Complete guide to navigating the building permit process across Nigerian states.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> BuildWise Team</span>
            <span><i class="fa-regular fa-clock"></i> 2 weeks ago</span>
          </div>
          <a href="#" class="resource-link">Download PDF →</a>
        </div>
      </div>

      <!-- Video 1 -->
      <div class="resource-card" data-category="videos">
        <div class="resource-icon"><i class="fa-solid fa-video"></i></div>
        <div class="resource-content">
          <span class="resource-category">Video</span>
          <h4>Roofing Installation Guide</h4>
          <p>Step-by-step video tutorial on professional roofing installation techniques.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-clock"></i> 35 min</span>
            <span><i class="fa-regular fa-eye"></i> 2.5k views</span>
          </div>
          <a href="#" class="resource-link">Watch Now →</a>
        </div>
      </div>

      <!-- Template 1 -->
      <div class="resource-card" data-category="templates">
        <div class="resource-icon"><i class="fa-solid fa-file-word"></i></div>
        <div class="resource-content">
          <span class="resource-category">Template</span>
          <h4>Construction Contract Template</h4>
          <p>Professional contract template for residential construction projects.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> Legal Team</span>
            <span><i class="fa-regular fa-clock"></i> 1 month ago</span>
          </div>
          <a href="#" class="resource-link">Download →</a>
        </div>
      </div>

      <!-- Checklist 1 -->
      <div class="resource-card" data-category="checklists">
        <div class="resource-icon"><i class="fa-solid fa-list-check"></i></div>
        <div class="resource-content">
          <span class="resource-category">Checklist</span>
          <h4>Pre-Construction Checklist</h4>
          <p>Essential checklist for before breaking ground on your project.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> BuildWise Team</span>
            <span><i class="fa-regular fa-clock"></i> 3 weeks ago</span>
          </div>
          <a href="#" class="resource-link">Get Checklist →</a>
        </div>
      </div>

      <!-- Report 1 -->
      <div class="resource-card" data-category="reports">
        <div class="resource-icon"><i class="fa-solid fa-chart-simple"></i></div>
        <div class="resource-content">
          <span class="resource-category">Report</span>
          <h4>Cement Price Analysis 2026</h4>
          <p>In-depth analysis of cement price trends across major Nigerian markets.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> Market Research</span>
            <span><i class="fa-regular fa-clock"></i> 1 month ago</span>
          </div>
          <a href="#" class="resource-link">View Report →</a>
        </div>
      </div>

      <!-- Video 2 -->
      <div class="resource-card" data-category="videos">
        <div class="resource-icon"><i class="fa-solid fa-video"></i></div>
        <div class="resource-content">
          <span class="resource-category">Video</span>
          <h4>Electrical Wiring Installation</h4>
          <p>Complete guide to safe and professional electrical wiring installation.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-clock"></i> 42 min</span>
            <span><i class="fa-regular fa-eye"></i> 1.8k views</span>
          </div>
          <a href="#" class="resource-link">Watch Now →</a>
        </div>
      </div>

      <!-- Guide 2 -->
      <div class="resource-card" data-category="guides">
        <div class="resource-icon"><i class="fa-solid fa-file-pdf"></i></div>
        <div class="resource-content">
          <span class="resource-category">Guide</span>
          <h4>Sustainable Building Practices</h4>
          <p>Guide to implementing sustainable and eco-friendly building practices.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> BuildWise Team</span>
            <span><i class="fa-regular fa-clock"></i> 2 months ago</span>
          </div>
          <a href="#" class="resource-link">Download PDF →</a>
        </div>
      </div>

      <!-- Template 2 -->
      <div class="resource-card" data-category="templates">
        <div class="resource-icon"><i class="fa-solid fa-file-excel"></i></div>
        <div class="resource-content">
          <span class="resource-category">Template</span>
          <h4>Cost Estimation Spreadsheet</h4>
          <p>Excel spreadsheet for accurate construction cost estimation.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> BuildWise Team</span>
            <span><i class="fa-regular fa-clock"></i> 3 weeks ago</span>
          </div>
          <a href="#" class="resource-link">Download →</a>
        </div>
      </div>

      <!-- Checklist 2 -->
      <div class="resource-card" data-category="checklists">
        <div class="resource-icon"><i class="fa-solid fa-list-check"></i></div>
        <div class="resource-content">
          <span class="resource-category">Checklist</span>
          <h4>Project Handover Checklist</h4>
          <p>Everything to check before final project handover to client.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> BuildWise Team</span>
            <span><i class="fa-regular fa-clock"></i> 1 month ago</span>
          </div>
          <a href="#" class="resource-link">Get Checklist →</a>
        </div>
      </div>

      <!-- Webinar 1 -->
      <div class="resource-card" data-category="webinars">
        <div class="resource-icon"><i class="fa-solid fa-presentation-screen"></i></div>
        <div class="resource-content">
          <span class="resource-category">Webinar</span>
          <h4>Construction Project Management</h4>
          <p>Recorded webinar on effective construction project management.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-clock"></i> 60 min</span>
            <span><i class="fa-regular fa-eye"></i> 1.2k views</span>
          </div>
          <a href="#" class="resource-link">Watch Recording →</a>
        </div>
      </div>

      <!-- Report 2 -->
      <div class="resource-card" data-category="reports">
        <div class="resource-icon"><i class="fa-solid fa-chart-simple"></i></div>
        <div class="resource-content">
          <span class="resource-category">Report</span>
          <h4>Iron Rod Market Trends</h4>
          <p>Analysis of iron rod price fluctuations and market predictions.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> Market Research</span>
            <span><i class="fa-regular fa-clock"></i> 2 months ago</span>
          </div>
          <a href="#" class="resource-link">View Report →</a>
        </div>
      </div>

      <!-- Guide 3 -->
      <div class="resource-card" data-category="guides">
        <div class="resource-icon"><i class="fa-solid fa-file-pdf"></i></div>
        <div class="resource-content">
          <span class="resource-category">Guide</span>
          <h4>Plumbing Installation Guide</h4>
          <p>Complete guide to residential and commercial plumbing installation.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-user"></i> BuildWise Team</span>
            <span><i class="fa-regular fa-clock"></i> 3 months ago</span>
          </div>
          <a href="#" class="resource-link">Download PDF →</a>
        </div>
      </div>

      <!-- Video 3 -->
      <div class="resource-card" data-category="videos">
        <div class="resource-icon"><i class="fa-solid fa-video"></i></div>
        <div class="resource-content">
          <span class="resource-category">Video</span>
          <h4>Tile Laying Techniques</h4>
          <p>Professional tips and techniques for perfect tile installation.</p>
          <div class="resource-meta">
            <span><i class="fa-regular fa-clock"></i> 28 min</span>
            <span><i class="fa-regular fa-eye"></i> 3.1k views</span>
          </div>
          <a href="#" class="resource-link">Watch Now →</a>
        </div>
      </div>
    </div>

    <!-- Load More -->
    <div class="load-more">
      <a href="#" class="btn-outline">Load More Resources</a>
    </div>

    <!-- Resource Request CTA -->
    <div class="resource-request-cta">
      <div class="request-content">
        <h2><i class="fa-solid fa-lightbulb"></i> Need a Specific Resource?</h2>
        <p>Let us know what you're looking for and we'll create it for you</p>
        <div class="request-form">
          <input type="text" placeholder="Tell us what resource you need..." />
          <button class="btn-primary"><i class="fa-solid fa-paper-plane"></i> Request</button>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection


<style>
  /* ============================================
     RESOURCES PAGE STYLES
  ============================================ */
  .resources-page {
    padding-top: 40px;
  }

  /* ========== HERO ========== */
  .resources-hero {
    background: linear-gradient(rgba(7, 18, 37, 0.85), rgba(7, 18, 37, 0.75)), url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    padding: 60px 0 50px;
    color: #fff;
    text-align: center;
    margin-bottom: 40px;
    border-radius: 0;
  }
  .resources-hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 12px;
  }
  .resources-hero-content p {
    font-size: 18px;
    color: #d7d7e6;
    max-width: 600px;
    margin: 0 auto 30px;
  }
  .resources-hero-stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
  }
  .resources-hero-stats .stat {
    display: flex;
    flex-direction: column;
  }
  .resources-hero-stats .number {
    font-size: 32px;
    font-weight: 800;
    color: #34c759;
  }
  .resources-hero-stats .label {
    font-size: 14px;
    color: #bcc8d8;
  }

  /* ========== CATEGORIES ========== */
  .resource-categories {
    display: flex;
    gap: 8px;
    margin-bottom: 30px;
    flex-wrap: wrap;
    border-bottom: 2px solid #e8eaed;
    padding-bottom: 0;
  }
  .resource-categories .cat-btn {
    padding: 10px 20px;
    background: transparent;
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 600;
    font-size: 14px;
    color: #6b7a8a;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
  }
  .resource-categories .cat-btn:hover {
    color: #0d8c3c;
  }
  .resource-categories .cat-btn.active {
    color: #0d8c3c;
    border-bottom-color: #0d8c3c;
  }

  /* ========== SECTION HEADER ========== */
  .section-header {
    text-align: center;
    margin-bottom: 32px;
  }
  .section-header h2 {
    font-size: 32px;
    font-weight: 800;
    color: #0d1b2a;
  }
  .section-header p {
    font-size: 16px;
    color: #5a6a7a;
    margin-top: 4px;
  }

  /* ========== FEATURED RESOURCES ========== */
  .featured-resources {
    margin-bottom: 50px;
  }
  .featured-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 20px;
  }
  .featured-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    position: relative;
  }
  .featured-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
  }
  .featured-card.featured-large {
    grid-row: span 2;
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%);
    color: #fff;
  }
  .featured-card.featured-large .featured-category {
    color: #34c759;
  }
  .featured-card.featured-large .featured-meta {
    color: #bcc8d8;
  }
  .featured-card.featured-large .btn-outline {
    border-color: #fff;
    color: #fff;
  }
  .featured-card.featured-large .btn-outline:hover {
    background: #fff;
    color: #0d1b2a;
  }
  .featured-badge {
    position: absolute;
    top: 12px;
    right: 16px;
    background: #f5a623;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .featured-icon {
    font-size: 32px;
    color: #0d8c3c;
    margin-bottom: 12px;
  }
  .featured-card.featured-large .featured-icon {
    color: #34c759;
  }
  .featured-category {
    font-size: 12px;
    font-weight: 600;
    color: #0d8c3c;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .featured-card h3 {
    font-size: 22px;
    font-weight: 700;
    margin: 6px 0 8px;
  }
  .featured-card h4 {
    font-size: 17px;
    font-weight: 700;
    margin: 6px 0 8px;
  }
  .featured-card p {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.6;
    margin-bottom: 12px;
  }
  .featured-card.featured-large p {
    color: #d7d7e6;
  }
  .featured-meta {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: #6b7a8a;
    margin-bottom: 12px;
  }
  .featured-card .btn-sm {
    padding: 6px 16px;
    font-size: 13px;
  }

  /* ========== RESOURCES GRID ========== */
  .resources-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
  }

  .resource-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    display: flex;
    gap: 16px;
    border: 1px solid transparent;
  }
  .resource-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
    border-color: #e8f5ed;
  }
  .resource-icon {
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
  .resource-content {
    flex: 1;
  }
  .resource-category {
    font-size: 11px;
    font-weight: 600;
    color: #0d8c3c;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .resource-content h4 {
    font-size: 16px;
    font-weight: 700;
    margin: 4px 0 6px;
    color: #0d1b2a;
  }
  .resource-content p {
    font-size: 14px;
    color: #5a6a7a;
    line-height: 1.5;
    margin-bottom: 8px;
  }
  .resource-meta {
    display: flex;
    gap: 12px;
    font-size: 12px;
    color: #6b7a8a;
    margin-bottom: 8px;
  }
  .resource-link {
    font-size: 13px;
    font-weight: 600;
    color: #0d8c3c;
    transition: color 0.2s;
  }
  .resource-link:hover {
    color: #0a6f30;
  }

  /* ========== LOAD MORE ========== */
  .load-more {
    text-align: center;
    margin: 10px 0 40px;
  }

  /* ========== RESOURCE REQUEST CTA ========== */
  .resource-request-cta {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    margin: 40px 0 60px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
  }
  .request-content {
    text-align: center;
  }
  .request-content h2 {
    font-size: 28px;
    font-weight: 800;
    color: #0d1b2a;
    margin-bottom: 8px;
  }
  .request-content h2 i {
    color: #0d8c3c;
  }
  .request-content p {
    font-size: 16px;
    color: #5a6a7a;
    margin-bottom: 24px;
  }
  .request-form {
    display: flex;
    gap: 12px;
    max-width: 600px;
    margin: 0 auto;
  }
  .request-form input {
    flex: 1;
    padding: 14px 18px;
    border: 2px solid #e8eaed;
    border-radius: 12px;
    font-size: 15px;
    transition: border-color 0.2s;
    outline: none;
  }
  .request-form input:focus {
    border-color: #0d8c3c;
  }
  .request-form button {
    padding: 14px 32px;
    white-space: nowrap;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1200px) {
    .featured-grid {
      grid-template-columns: 1fr 1fr;
    }
    .featured-card.featured-large {
      grid-row: span 1;
      grid-column: span 2;
    }
  }

  @media (max-width: 1024px) {
    .resources-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 768px) {
    .resources-hero {
      padding: 40px 0 30px;
    }
    .resources-hero-content h1 {
      font-size: 32px;
    }
    .resources-hero-content p {
      font-size: 16px;
    }
    .resources-hero-stats {
      gap: 24px;
    }
    .resources-hero-stats .number {
      font-size: 24px;
    }

    .resource-categories {
      gap: 4px;
      overflow-x: auto;
      flex-wrap: nowrap;
      padding-bottom: 0;
    }
    .resource-categories .cat-btn {
      padding: 8px 14px;
      font-size: 13px;
      white-space: nowrap;
    }

    .featured-grid {
      grid-template-columns: 1fr;
    }
    .featured-card.featured-large {
      grid-column: span 1;
    }

    .resources-grid {
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }
    .resource-card {
      padding: 16px;
      flex-direction: column;
      align-items: flex-start;
    }
    .resource-icon {
      width: 40px;
      height: 40px;
      font-size: 16px;
    }

    .request-form {
      flex-direction: column;
      max-width: 100%;
    }
    .request-form button {
      width: 100%;
      justify-content: center;
    }

    .resource-request-cta {
      padding: 24px 20px;
    }
    .request-content h2 {
      font-size: 24px;
    }

    .section-header h2 {
      font-size: 26px;
    }
  }

  @media (max-width: 480px) {
    .resources-hero-stats {
      gap: 16px;
    }
    .resources-hero-stats .number {
      font-size: 20px;
    }
    .resources-hero-stats .label {
      font-size: 12px;
    }
    .resources-grid {
      grid-template-columns: 1fr;
    }
    .featured-card {
      padding: 18px;
    }
    .featured-card h3 {
      font-size: 18px;
    }
    .featured-meta {
      flex-wrap: wrap;
      gap: 8px;
    }
    .resource-content h4 {
      font-size: 15px;
    }
  }
</style>

<script>
  // ============================================
  // FILTER RESOURCES
  // ============================================
  document.querySelectorAll('.resource-categories .cat-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      // Update active button
      document.querySelectorAll('.resource-categories .cat-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const category = this.dataset.category;

      // Show/hide cards
      document.querySelectorAll('.resource-card').forEach(card => {
        if (category === 'all') {
          card.style.display = 'flex';
        } else if (card.dataset.category === category) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });

  // ============================================
  // SEARCH FUNCTIONALITY
  // ============================================
  const searchInput = document.querySelector('.request-form input');
  if (searchInput) {
    // We'll use the request form as a search box too
    searchInput.addEventListener('keyup', function(e) {
      const query = this.value.toLowerCase().trim();
      
      // If Enter is pressed, show search results
      if (e.key === 'Enter') {
        e.preventDefault();
        performSearch(query);
      }
    });
  }

  // Also allow the request button to act as search
  document.querySelector('.request-form button')?.addEventListener('click', function(e) {
    e.preventDefault();
    const input = document.querySelector('.request-form input');
    if (input) {
      performSearch(input.value.toLowerCase().trim());
    }
  });

  function performSearch(query) {
    if (!query) {
      // Reset to show all
      document.querySelectorAll('.resource-card').forEach(card => card.style.display = 'flex');
      return;
    }

    let found = 0;
    document.querySelectorAll('.resource-card').forEach(card => {
      const title = card.querySelector('h4')?.textContent.toLowerCase() || '';
      const desc = card.querySelector('p')?.textContent.toLowerCase() || '';
      const category = card.querySelector('.resource-category')?.textContent.toLowerCase() || '';

      if (title.includes(query) || desc.includes(query) || category.includes(query)) {
        card.style.display = 'flex';
        found++;
      } else {
        card.style.display = 'none';
      }
    });

    // Show feedback if nothing found
    const existingMsg = document.getElementById('searchFeedback');
    if (found === 0) {
      if (!existingMsg) {
        const msg = document.createElement('p');
        msg.id = 'searchFeedback';
        msg.style.textAlign = 'center';
        msg.style.padding = '40px 0';
        msg.style.color = '#6b7a8a';
        msg.innerHTML = '<i class="fa-solid fa-search" style="font-size:24px;display:block;margin-bottom:12px;"></i> No resources found. Try a different search term.';
        document.querySelector('.resources-grid').after(msg);
      }
    } else {
      if (existingMsg) existingMsg.remove();
    }
  }
</script>
