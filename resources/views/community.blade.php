@extends('layouts.app')

@section('title', 'Community - BuildWise')

@section('content')
<style>
  /* ============================================
     COMMUNITY PAGE STYLES
  ============================================ */
  .community-page {
    padding-top: 40px;
  }

  /* ========== HERO ========== */
  .community-hero {
    background: linear-gradient(rgba(7, 18, 37, 0.85), rgba(7, 18, 37, 0.75)), url('https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    padding: 60px 0 50px;
    color: #fff;
    text-align: center;
    margin-bottom: 40px;
    border-radius: 0;
  }
  .community-hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 12px;
  }
  .community-hero-content p {
    font-size: 18px;
    color: #d7d7e6;
    max-width: 600px;
    margin: 0 auto 30px;
  }
  .community-hero-stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
  }
  .community-hero-stats .stat {
    display: flex;
    flex-direction: column;
  }
  .community-hero-stats .number {
    font-size: 32px;
    font-weight: 800;
    color: #34c759;
  }
  .community-hero-stats .label {
    font-size: 14px;
    color: #bcc8d8;
  }

  /* ========== TABS ========== */
  .community-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 30px;
    flex-wrap: wrap;
    border-bottom: 2px solid #e8eaed;
    padding-bottom: 0;
  }
  .community-tabs .tab-btn {
    padding: 12px 24px;
    background: transparent;
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 600;
    font-size: 15px;
    color: #6b7a8a;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .community-tabs .tab-btn:hover {
    color: #0d8c3c;
  }
  .community-tabs .tab-btn.active {
    color: #0d8c3c;
    border-bottom-color: #0d8c3c;
  }
  .community-tabs .tab-btn i {
    font-size: 16px;
  }

  .tab-content {
    display: none;
    animation: fadeIn 0.4s ease;
  }
  .tab-content.active {
    display: block;
  }
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* ========== DISCUSSIONS ========== */
  .discussions-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
  }
  .discussions-header h2 {
    font-size: 24px;
    font-weight: 700;
    color: #0d1b2a;
  }

  .discussion-item {
    display: flex;
    gap: 16px;
    padding: 20px;
    background: #fff;
    border-radius: 16px;
    margin-bottom: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .discussion-item:hover {
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
    transform: translateY(-2px);
  }
  .discussion-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e8f5ed;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #0d8c3c;
    flex-shrink: 0;
  }
  .discussion-info {
    flex: 1;
  }
  .discussion-info h4 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 4px;
    cursor: pointer;
    transition: color 0.2s;
  }
  .discussion-info h4:hover {
    color: #0d8c3c;
  }
  .discussion-meta {
    font-size: 13px;
    color: #6b7a8a;
    margin-bottom: 8px;
  }
  .discussion-meta strong {
    color: #1e1e2a;
  }
  .discussion-meta .category {
    background: #e8f5ed;
    color: #0d8c3c;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }
  .discussion-excerpt {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.6;
    margin-bottom: 8px;
  }
  .discussion-stats {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: #6b7a8a;
  }
  .discussion-stats i {
    margin-right: 4px;
  }

  /* ========== PROJECTS ========== */
  .projects-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
  }
  .project-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .project-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    transform: translateY(-4px);
  }
  .project-image {
    position: relative;
    height: 200px;
    overflow: hidden;
  }
  .project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }
  .project-card:hover .project-image img {
    transform: scale(1.05);
  }
  .project-status {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    background: #0d8c3c;
    color: #fff;
  }
  .project-status:contains("In Progress") {
    background: #f5a623;
  }
  .project-info {
    padding: 16px 20px 20px;
  }
  .project-info h4 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 4px;
  }
  .project-location {
    font-size: 13px;
    color: #6b7a8a;
    margin-bottom: 8px;
  }
  .project-desc {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.6;
    margin-bottom: 12px;
  }
  .project-meta {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: #6b7a8a;
    padding-top: 12px;
    border-top: 1px solid #f0f0f5;
  }

  /* ========== EVENTS ========== */
  .events-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }
  .event-card {
    display: flex;
    gap: 16px;
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    position: relative;
  }
  .event-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-2px);
  }
  .event-card.featured {
    grid-column: 1 / -1;
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%);
    color: #fff;
  }
  .event-card.featured .event-meta {
    color: #bcc8d8;
  }
  .event-card.featured .event-attendees span {
    color: #bcc8d8;
  }
  .event-card.featured .btn-primary {
    background: #158b39;
  }
  .event-badge {
    position: absolute;
    top: -8px;
    right: 16px;
    background: #f5a623;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .event-date {
    text-align: center;
    min-width: 60px;
    padding: 8px 12px;
    background: #e8f5ed;
    border-radius: 12px;
    flex-shrink: 0;
    height: fit-content;
  }
  .event-card.featured .event-date {
    background: rgba(255,255,255,0.15);
    color: #fff;
  }
  .event-date .day {
    display: block;
    font-size: 28px;
    font-weight: 800;
    line-height: 1;
  }
  .event-date .month {
    display: block;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    margin-top: 4px;
  }
  .event-info {
    flex: 1;
  }
  .event-info h4 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 4px;
  }
  .event-meta {
    font-size: 13px;
    color: #6b7a8a;
    margin-bottom: 8px;
  }
  .event-meta i {
    margin-right: 4px;
  }
  .event-info p {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.6;
    margin-bottom: 12px;
  }
  .event-card.featured .event-info p {
    color: #d7d7e6;
  }
  .event-attendees {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: #6b7a8a;
  }

  /* ========== KNOWLEDGE ========== */
  .knowledge-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  .knowledge-card {
    display: flex;
    gap: 16px;
    background: #fff;
    border-radius: 16px;
    padding: 18px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .knowledge-card:hover {
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
    transform: translateY(-2px);
  }
  .knowledge-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #e8f5ed;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #0d8c3c;
    flex-shrink: 0;
  }
  .knowledge-info {
    flex: 1;
  }
  .knowledge-info h4 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
  }
  .knowledge-info p {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.5;
    margin-bottom: 8px;
  }
  .knowledge-meta {
    display: flex;
    gap: 12px;
    font-size: 12px;
    color: #6b7a8a;
    align-items: center;
    flex-wrap: wrap;
  }
  .knowledge-meta .tag {
    background: #e8f5ed;
    color: #0d8c3c;
    padding: 2px 10px;
    border-radius: 20px;
    font-weight: 600;
  }

  /* ========== MEMBERS ========== */
  .member-search {
    display: flex;
    gap: 8px;
  }
  .member-search input {
    padding: 10px 16px;
    border: 2px solid #e8eaed;
    border-radius: 10px;
    font-size: 14px;
    width: 240px;
    transition: border-color 0.2s;
  }
  .member-search input:focus {
    outline: none;
    border-color: #0d8c3c;
  }
  .member-search button {
    padding: 10px 16px;
    background: #0d8c3c;
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.2s;
  }
  .member-search button:hover {
    background: #0a6f30;
  }

  .members-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 20px;
  }
  .member-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .member-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
  }
  .member-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #e8f5ed;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    font-size: 28px;
    color: #0d8c3c;
  }
  .member-card h4 {
    font-size: 17px;
    font-weight: 700;
  }
  .member-role {
    font-size: 13px;
    color: #6b7a8a;
    display: block;
    margin-bottom: 8px;
  }
  .member-stats {
    display: flex;
    justify-content: center;
    gap: 16px;
    font-size: 13px;
    color: #6b7a8a;
    margin-bottom: 12px;
  }
  .member-stats i {
    margin-right: 4px;
  }
  .btn-sm {
    padding: 6px 16px;
    font-size: 12px;
  }

  /* ========== LOAD MORE ========== */
  .load-more {
    text-align: center;
    margin-top: 30px;
  }

  /* ========== COMMUNITY CTA ========== */
  .community-cta {
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%);
    padding: 50px 0;
    margin-top: 40px;
  }
  .community-cta-content {
    text-align: center;
    color: #fff;
  }
  .community-cta-content h2 {
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .community-cta-content p {
    font-size: 18px;
    color: #bcc8d8;
    margin-bottom: 24px;
  }
  .community-cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .community-cta-buttons .btn-outline {
    border-color: #fff;
    color: #fff;
  }
  .community-cta-buttons .btn-outline:hover {
    background: #fff;
    color: #0d1b2a;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1024px) {
    .projects-grid {
      grid-template-columns: 1fr 1fr;
    }
    .events-grid {
      grid-template-columns: 1fr;
    }
    .members-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .knowledge-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 768px) {
    .community-hero {
      padding: 40px 0 30px;
    }
    .community-hero-content h1 {
      font-size: 32px;
    }
    .community-hero-content p {
      font-size: 16px;
    }
    .community-hero-stats {
      gap: 24px;
    }
    .community-hero-stats .number {
      font-size: 24px;
    }

    .community-tabs {
      gap: 4px;
      overflow-x: auto;
      flex-wrap: nowrap;
      padding-bottom: 0;
    }
    .community-tabs .tab-btn {
      padding: 10px 16px;
      font-size: 13px;
      white-space: nowrap;
    }
    .community-tabs .tab-btn i {
      font-size: 14px;
    }

    .discussions-header {
      flex-direction: column;
      align-items: flex-start;
    }
    .discussion-item {
      flex-direction: column;
      gap: 12px;
    }
    .discussion-avatar {
      width: 40px;
      height: 40px;
      font-size: 16px;
    }
    .discussion-stats {
      flex-wrap: wrap;
    }

    .projects-grid {
      grid-template-columns: 1fr;
    }
    .events-grid {
      grid-template-columns: 1fr;
    }
    .members-grid {
      grid-template-columns: 1fr 1fr;
    }
    .member-search input {
      width: 100%;
    }

    .community-cta-content h2 {
      font-size: 26px;
    }
    .community-cta-buttons {
      flex-direction: column;
      align-items: center;
    }
    .community-cta-buttons a {
      width: 100%;
      max-width: 280px;
      justify-content: center;
    }
  }

  @media (max-width: 480px) {
    .community-hero-content h1 {
      font-size: 26px;
    }
    .community-hero-stats {
      gap: 16px;
      flex-wrap: wrap;
    }
    .community-hero-stats .number {
      font-size: 20px;
    }
    .community-hero-stats .label {
      font-size: 12px;
    }

    .members-grid {
      grid-template-columns: 1fr;
    }
    .event-card {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .event-date {
      display: flex;
      gap: 8px;
      align-items: center;
      width: 100%;
      justify-content: center;
    }
    .event-date .day {
      font-size: 20px;
    }
    .event-attendees {
      flex-direction: column;
      gap: 8px;
    }
    .knowledge-card {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .knowledge-meta {
      justify-content: center;
    }
  }
</style>
<!-- ==========================================
     COMMUNITY PAGE
========================================== -->
<section class="community-page">
  <!-- Hero -->
  <div class="community-hero">
    <div class="container">
      <div class="community-hero-content">
        <h1>Community</h1>
        <p>Connect, share, and grow with thousands of construction professionals across Africa</p>
        <div class="community-hero-stats">
          <div class="stat">
            <span class="number">10,000+</span>
            <span class="label">Active Members</span>
          </div>
          <div class="stat">
            <span class="number">2,500+</span>
            <span class="label">Discussions</span>
          </div>
          <div class="stat">
            <span class="number">500+</span>
            <span class="label">Projects Shared</span>
          </div>
          <div class="stat">
            <span class="number">200+</span>
            <span class="label">Expert Articles</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <!-- Community Tabs -->
    <div class="community-tabs">
      <button class="tab-btn active" data-tab="discussions"><i class="fa-solid fa-comments"></i> Discussions</button>
      <button class="tab-btn" data-tab="projects"><i class="fa-solid fa-diagram-project"></i> Projects</button>
      <button class="tab-btn" data-tab="events"><i class="fa-solid fa-calendar-check"></i> Events</button>
      <button class="tab-btn" data-tab="knowledge"><i class="fa-solid fa-lightbulb"></i> Knowledge Base</button>
      <button class="tab-btn" data-tab="members"><i class="fa-solid fa-users"></i> Members</button>
    </div>

    <!-- ==========================================
         DISCUSSIONS TAB
    ========================================== -->
    <div class="tab-content active" id="discussions">
      <div class="discussions-header">
        <h2>Latest Discussions</h2>
        <a href="#" class="btn-primary"><i class="fa-solid fa-plus"></i> New Discussion</a>
      </div>

      <div class="discussions-list">
        <div class="discussion-item">
          <div class="discussion-avatar"><i class="fa-solid fa-user"></i></div>
          <div class="discussion-info">
            <h4>Best foundation types for high-rise buildings in Lagos</h4>
            <p class="discussion-meta">Posted by <strong>Engr. Michael Adi</strong> · 2 hours ago · <span class="category">Engineering</span></p>
            <p class="discussion-excerpt">I'm working on a 15-story building in Victoria Island and would like to hear from experienced engineers about the most suitable foundation types for Lagos soil conditions...</p>
            <div class="discussion-stats">
              <span><i class="fa-regular fa-message"></i> 24 replies</span>
              <span><i class="fa-regular fa-eye"></i> 156 views</span>
              <span><i class="fa-regular fa-heart"></i> 12 likes</span>
            </div>
          </div>
        </div>

        <div class="discussion-item">
          <div class="discussion-avatar"><i class="fa-solid fa-user"></i></div>
          <div class="discussion-info">
            <h4>Comparing Dangote, BUA and Lafarge cement quality</h4>
            <p class="discussion-meta">Posted by <strong>QS John Okafo</strong> · 5 hours ago · <span class="category">Materials</span></p>
            <p class="discussion-excerpt">I've been working on multiple projects and noticed varying performance between cement brands. Has anyone done a comprehensive comparison of Dangote, BUA, and Lafarge cement...</p>
            <div class="discussion-stats">
              <span><i class="fa-regular fa-message"></i> 18 replies</span>
              <span><i class="fa-regular fa-eye"></i> 98 views</span>
              <span><i class="fa-regular fa-heart"></i> 8 likes</span>
            </div>
          </div>
        </div>

        <div class="discussion-item">
          <div class="discussion-avatar"><i class="fa-solid fa-user"></i></div>
          <div class="discussion-info">
            <h4>Cost-effective roofing solutions for residential buildings</h4>
            <p class="discussion-meta">Posted by <strong>Arc. David Nwosu</strong> · 1 day ago · <span class="category">Architecture</span></p>
            <p class="discussion-excerpt">I'm designing a 4-bedroom bungalow and want to recommend the most cost-effective roofing solution for my client. What are the pros and cons of different roofing materials like stone-coated steel, aluminum, and clay tiles...</p>
            <div class="discussion-stats">
              <span><i class="fa-regular fa-message"></i> 31 replies</span>
              <span><i class="fa-regular fa-eye"></i> 203 views</span>
              <span><i class="fa-regular fa-heart"></i> 15 likes</span>
            </div>
          </div>
        </div>

        <div class="discussion-item">
          <div class="discussion-avatar"><i class="fa-solid fa-user"></i></div>
          <div class="discussion-info">
            <h4>Navigating building permits in Abuja - A guide</h4>
            <p class="discussion-meta">Posted by <strong>Engr. Grace Obi</strong> · 2 days ago · <span class="category">Regulation</span></p>
            <p class="discussion-excerpt">I've successfully obtained building permits for multiple projects in Abuja and want to share my experience to help others. The process can be challenging if you're not familiar with the requirements. Here's what you need to know...</p>
            <div class="discussion-stats">
              <span><i class="fa-regular fa-message"></i> 42 replies</span>
              <span><i class="fa-regular fa-eye"></i> 312 views</span>
              <span><i class="fa-regular fa-heart"></i> 27 likes</span>
            </div>
          </div>
        </div>

        <div class="discussion-item">
          <div class="discussion-avatar"><i class="fa-solid fa-user"></i></div>
          <div class="discussion-info">
            <h4>Best practices for sustainable construction in Nigeria</h4>
            <p class="discussion-meta">Posted by <strong>Arc. Chidi Eze</strong> · 3 days ago · <span class="category">Sustainability</span></p>
            <p class="discussion-excerpt">With increasing focus on environmental impact, I'm interested in learning about sustainable construction practices that are practical in the Nigerian context. What materials and techniques have worked well...</p>
            <div class="discussion-stats">
              <span><i class="fa-regular fa-message"></i> 19 replies</span>
              <span><i class="fa-regular fa-eye"></i> 167 views</span>
              <span><i class="fa-regular fa-heart"></i> 11 likes</span>
            </div>
          </div>
        </div>
      </div>

      <div class="load-more">
        <a href="#" class="btn-outline">Load More Discussions</a>
      </div>
    </div>

    <!-- ==========================================
         PROJECTS TAB
    ========================================== -->
    <div class="tab-content" id="projects">
      <div class="discussions-header">
        <h2>Project Showcase</h2>
        <a href="#" class="btn-primary"><i class="fa-solid fa-plus"></i> Share Your Project</a>
      </div>

      <div class="projects-grid">
        <div class="project-card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=600&h=300&q=80" alt="Luxury Villa" />
            <span class="project-status">Completed</span>
          </div>
          <div class="project-info">
            <h4>Luxury Villa in Lekki Phase 1</h4>
            <p class="project-location"><i class="fa-solid fa-location-dot"></i> Lagos, Nigeria</p>
            <p class="project-desc">5-bedroom luxury villa with swimming pool, smart home features, and panoramic ocean views.</p>
            <div class="project-meta">
              <span><i class="fa-regular fa-user"></i> Arc. David Nwosu</span>
              <span><i class="fa-regular fa-heart"></i> 34 likes</span>
              <span><i class="fa-regular fa-message"></i> 12 comments</span>
            </div>
          </div>
        </div>

        <div class="project-card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=600&h=300&q=80" alt="Commercial Complex" />
            <span class="project-status">In Progress</span>
          </div>
          <div class="project-info">
            <h4>Commercial Complex in Abuja CBD</h4>
            <p class="project-location"><i class="fa-solid fa-location-dot"></i> Abuja, Nigeria</p>
            <p class="project-desc">10-story commercial building with office spaces, retail outlets, and underground parking.</p>
            <div class="project-meta">
              <span><i class="fa-regular fa-user"></i> Engr. Michael Adi</span>
              <span><i class="fa-regular fa-heart"></i> 28 likes</span>
              <span><i class="fa-regular fa-message"></i> 9 comments</span>
            </div>
          </div>
        </div>

        <div class="project-card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=600&h=300&q=80" alt="Residential Estate" />
            <span class="project-status">Completed</span>
          </div>
          <div class="project-info">
            <h4>Residential Estate in Enugu</h4>
            <p class="project-location"><i class="fa-solid fa-location-dot"></i> Enugu, Nigeria</p>
            <p class="project-desc">Gated community with 50 units of 3 and 4-bedroom homes with modern amenities.</p>
            <div class="project-meta">
              <span><i class="fa-regular fa-user"></i> Engr. Grace Obi</span>
              <span><i class="fa-regular fa-heart"></i> 42 likes</span>
              <span><i class="fa-regular fa-message"></i> 18 comments</span>
            </div>
          </div>
        </div>

        <div class="project-card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1574362848149-11496d93a7c7?auto=format&fit=crop&w=600&h=300&q=80" alt="Hospital Project" />
            <span class="project-status">In Progress</span>
          </div>
          <div class="project-info">
            <h4>Specialist Hospital in Port Harcourt</h4>
            <p class="project-location"><i class="fa-solid fa-location-dot"></i> Port Harcourt, Nigeria</p>
            <p class="project-desc">150-bed specialist hospital with advanced medical facilities and state-of-the-art equipment.</p>
            <div class="project-meta">
              <span><i class="fa-regular fa-user"></i> QS John Okafo</span>
              <span><i class="fa-regular fa-heart"></i> 19 likes</span>
              <span><i class="fa-regular fa-message"></i> 7 comments</span>
            </div>
          </div>
        </div>
      </div>

      <div class="load-more">
        <a href="#" class="btn-outline">View More Projects</a>
      </div>
    </div>

    <!-- ==========================================
         EVENTS TAB
    ========================================== -->
    <div class="tab-content" id="events">
      <div class="discussions-header">
        <h2>Upcoming Events & Webinars</h2>
        <a href="#" class="btn-primary"><i class="fa-solid fa-plus"></i> Host Event</a>
      </div>

      <div class="events-grid">
        <div class="event-card featured">
          <div class="event-badge">Featured</div>
          <div class="event-date">
            <span class="day">25</span>
            <span class="month">July</span>
          </div>
          <div class="event-info">
            <h4>Construction Innovation Summit 2026</h4>
            <p class="event-meta"><i class="fa-solid fa-location-dot"></i> Lagos, Nigeria · <i class="fa-regular fa-clock"></i> 10:00 AM</p>
            <p>Join industry leaders to explore the latest innovations in African construction technology.</p>
            <div class="event-attendees">
              <span><i class="fa-regular fa-user"></i> 156 attending</span>
              <a href="#" class="btn-primary btn-sm">Register Now</a>
            </div>
          </div>
        </div>

        <div class="event-card">
          <div class="event-date">
            <span class="day">30</span>
            <span class="month">July</span>
          </div>
          <div class="event-info">
            <h4>Webinar: Sustainable Building Materials</h4>
            <p class="event-meta"><i class="fa-solid fa-location-dot"></i> Online · <i class="fa-regular fa-clock"></i> 2:00 PM</p>
            <p>Learn about eco-friendly materials and sustainable construction practices.</p>
            <div class="event-attendees">
              <span><i class="fa-regular fa-user"></i> 89 attending</span>
              <a href="#" class="btn-primary btn-sm">Register</a>
            </div>
          </div>
        </div>

        <div class="event-card">
          <div class="event-date">
            <span class="day">5</span>
            <span class="month">Aug</span>
          </div>
          <div class="event-info">
            <h4>Project Management Masterclass</h4>
            <p class="event-meta"><i class="fa-solid fa-location-dot"></i> Abuja, Nigeria · <i class="fa-regular fa-clock"></i> 9:00 AM</p>
            <p>Intensive workshop on construction project management best practices.</p>
            <div class="event-attendees">
              <span><i class="fa-regular fa-user"></i> 67 attending</span>
              <a href="#" class="btn-primary btn-sm">Register</a>
            </div>
          </div>
        </div>

        <div class="event-card">
          <div class="event-date">
            <span class="day">12</span>
            <span class="month">Aug</span>
          </div>
          <div class="event-info">
            <h4>Webinar: Cost Estimation Techniques</h4>
            <p class="event-meta"><i class="fa-solid fa-location-dot"></i> Online · <i class="fa-regular fa-clock"></i> 3:00 PM</p>
            <p>Master the art of accurate cost estimation for construction projects.</p>
            <div class="event-attendees">
              <span><i class="fa-regular fa-user"></i> 45 attending</span>
              <a href="#" class="btn-primary btn-sm">Register</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ==========================================
         KNOWLEDGE BASE TAB
    ========================================== -->
    <div class="tab-content" id="knowledge">
      <div class="discussions-header">
        <h2>Knowledge Base</h2>
        <a href="#" class="btn-primary"><i class="fa-solid fa-plus"></i> Submit Article</a>
      </div>

      <div class="knowledge-grid">
        <div class="knowledge-card">
          <div class="knowledge-icon"><i class="fa-solid fa-file-pdf"></i></div>
          <div class="knowledge-info">
            <h4>Complete Guide to Building Permits in Nigeria</h4>
            <p>A comprehensive guide to navigating the building permit process across Nigerian states.</p>
            <div class="knowledge-meta">
              <span><i class="fa-regular fa-user"></i> Engr. Grace Obi</span>
              <span><i class="fa-regular fa-clock"></i> 2 weeks ago</span>
              <span class="tag">Regulation</span>
            </div>
          </div>
        </div>

        <div class="knowledge-card">
          <div class="knowledge-icon"><i class="fa-solid fa-file-pdf"></i></div>
          <div class="knowledge-info">
            <h4>Foundation Design for Nigerian Soil Conditions</h4>
            <p>Technical guide on choosing the right foundation type based on soil conditions in Nigeria.</p>
            <div class="knowledge-meta">
              <span><i class="fa-regular fa-user"></i> Engr. Michael Adi</span>
              <span><i class="fa-regular fa-clock"></i> 3 weeks ago</span>
              <span class="tag">Engineering</span>
            </div>
          </div>
        </div>

        <div class="knowledge-card">
          <div class="knowledge-icon"><i class="fa-solid fa-file-pdf"></i></div>
          <div class="knowledge-info">
            <h4>Cost Estimation Template for Residential Buildings</h4>
            <p>Downloadable template for estimating costs of residential construction projects.</p>
            <div class="knowledge-meta">
              <span><i class="fa-regular fa-user"></i> QS John Okafo</span>
              <span><i class="fa-regular fa-clock"></i> 1 month ago</span>
              <span class="tag">Costing</span>
            </div>
          </div>
        </div>

        <div class="knowledge-card">
          <div class="knowledge-icon"><i class="fa-solid fa-file-pdf"></i></div>
          <div class="knowledge-info">
            <h4>Sustainable Construction Practices Guide</h4>
            <p>Best practices for implementing sustainable construction methods in African projects.</p>
            <div class="knowledge-meta">
              <span><i class="fa-regular fa-user"></i> Arc. Chidi Eze</span>
              <span><i class="fa-regular fa-clock"></i> 2 months ago</span>
              <span class="tag">Sustainability</span>
            </div>
          </div>
        </div>
      </div>

      <div class="load-more">
        <a href="#" class="btn-outline">Browse All Articles</a>
      </div>
    </div>

    <!-- ==========================================
         MEMBERS TAB
    ========================================== -->
    <div class="tab-content" id="members">
      <div class="discussions-header">
        <h2>Community Members</h2>
        <div class="member-search">
          <input type="text" placeholder="Search members..." />
          <button><i class="fa-solid fa-search"></i></button>
        </div>
      </div>

      <div class="members-grid">
        <div class="member-card">
          <div class="member-avatar"><i class="fa-solid fa-user"></i></div>
          <h4>Engr. Grace Obi</h4>
          <span class="member-role">Civil Engineer</span>
          <div class="member-stats">
            <span><i class="fa-regular fa-message"></i> 45 posts</span>
            <span><i class="fa-regular fa-star"></i> 4.8</span>
          </div>
          <a href="#" class="btn-outline btn-sm">View Profile</a>
        </div>

        <div class="member-card">
          <div class="member-avatar"><i class="fa-solid fa-user"></i></div>
          <h4>Arc. David Nwosu</h4>
          <span class="member-role">Architect</span>
          <div class="member-stats">
            <span><i class="fa-regular fa-message"></i> 38 posts</span>
            <span><i class="fa-regular fa-star"></i> 4.9</span>
          </div>
          <a href="#" class="btn-outline btn-sm">View Profile</a>
        </div>

        <div class="member-card">
          <div class="member-avatar"><i class="fa-solid fa-user"></i></div>
          <h4>QS John Okafo</h4>
          <span class="member-role">Quantity Surveyor</span>
          <div class="member-stats">
            <span><i class="fa-regular fa-message"></i> 52 posts</span>
            <span><i class="fa-regular fa-star"></i> 4.9</span>
          </div>
          <a href="#" class="btn-outline btn-sm">View Profile</a>
        </div>

        <div class="member-card">
          <div class="member-avatar"><i class="fa-solid fa-user"></i></div>
          <h4>Engr. Michael Adi</h4>
          <span class="member-role">Structural Engineer</span>
          <div class="member-stats">
            <span><i class="fa-regular fa-message"></i> 31 posts</span>
            <span><i class="fa-regular fa-star"></i> 4.8</span>
          </div>
          <a href="#" class="btn-outline btn-sm">View Profile</a>
        </div>

        <div class="member-card">
          <div class="member-avatar"><i class="fa-solid fa-user"></i></div>
          <h4>Arc. Chidi Eze</h4>
          <span class="member-role">Architect</span>
          <div class="member-stats">
            <span><i class="fa-regular fa-message"></i> 27 posts</span>
            <span><i class="fa-regular fa-star"></i> 4.7</span>
          </div>
          <a href="#" class="btn-outline btn-sm">View Profile</a>
        </div>

        <div class="member-card">
          <div class="member-avatar"><i class="fa-solid fa-user"></i></div>
          <h4>Engr. Ngozi Okonkwo</h4>
          <span class="member-role">Project Manager</span>
          <div class="member-stats">
            <span><i class="fa-regular fa-message"></i> 43 posts</span>
            <span><i class="fa-regular fa-star"></i> 4.9</span>
          </div>
          <a href="#" class="btn-outline btn-sm">View Profile</a>
        </div>
      </div>

      <div class="load-more">
        <a href="#" class="btn-outline">View All Members</a>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================
     COMMUNITY CTA
========================================== -->
<section class="community-cta">
  <div class="container">
    <div class="community-cta-content">
      <h2>Join the BuildWise Community</h2>
      <p>Connect with thousands of construction professionals, share knowledge, and grow your network</p>
      <div class="community-cta-buttons">
        <a href="#" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Join Now - It's Free</a>
        <a href="#" class="btn-outline"><i class="fa-solid fa-arrow-right"></i> Explore Discussions</a>
      </div>
    </div>
  </div>
</section>
@endsection



@push('scripts')
<script>
  // ============================================
  // COMMUNITY TABS
  // ============================================
  document.querySelectorAll('.community-tabs .tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      // Remove active from all tabs
      document.querySelectorAll('.community-tabs .tab-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      // Hide all tab content
      document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

      // Show selected tab content
      const tabId = this.dataset.tab;
      const targetContent = document.getElementById(tabId);
      if (targetContent) {
        targetContent.classList.add('active');
      }
    });
  });
</script>
@endpush