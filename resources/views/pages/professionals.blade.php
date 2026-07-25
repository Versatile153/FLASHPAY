@extends('layouts.app')

@section('title', 'Professionals - BuildWise')

@section('content')
<!-- ==========================================
     PROFESSIONALS PAGE
========================================== -->
<section class="professionals-page">
  <!-- Hero -->
  <div class="professionals-hero">
    <div class="container">
      <div class="professionals-hero-content">
        <h1>Find Trusted Professionals</h1>
        <p>Connect with verified architects, engineers, contractors, and construction experts across Africa</p>
        <div class="professionals-hero-search">
          <div class="search-wrapper">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search by name, specialty, or location..." />
          </div>
          <select>
            <option>All Specialties</option>
            <option>Architects</option>
            <option>Civil Engineers</option>
            <option>Structural Engineers</option>
            <option>Quantity Surveyors</option>
            <option>Project Managers</option>
            <option>Contractors</option>
            <option>Interior Designers</option>
            <option>Electrical Engineers</option>
            <option>Mechanical Engineers</option>
          </select>
          <select>
            <option>All Cities</option>
            <option>Abuja</option>
            <option>Lagos</option>
            <option>Port Harcourt</option>
            <option>Kano</option>
            <option>Enugu</option>
            <option>Ibadan</option>
            <option>Benin City</option>
          </select>
          <button><i class="fa-solid fa-search"></i> Search</button>
        </div>
        <div class="professionals-hero-stats">
          <div class="stat">
            <span class="number">500+</span>
            <span class="label">Verified Professionals</span>
          </div>
          <div class="stat">
            <span class="number">50+</span>
            <span class="label">Specialties</span>
          </div>
          <div class="stat">
            <span class="number">4.8</span>
            <span class="label">Average Rating</span>
          </div>
          <div class="stat">
            <span class="number">2,000+</span>
            <span class="label">Projects Completed</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <!-- Filter Bar -->
    <div class="filter-bar">
      <div class="filter-group">
        <span class="filter-label">Filter by:</span>
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="architect">Architects</button>
        <button class="filter-btn" data-filter="engineer">Engineers</button>
        <button class="filter-btn" data-filter="surveyor">Quantity Surveyors</button>
        <button class="filter-btn" data-filter="manager">Project Managers</button>
        <button class="filter-btn" data-filter="contractor">Contractors</button>
        <button class="filter-btn" data-filter="designer">Designers</button>
      </div>
      <div class="filter-sort">
        <select>
          <option>Sort by: Rating</option>
          <option>Sort by: Experience</option>
          <option>Sort by: Name</option>
          <option>Sort by: Location</option>
        </select>
      </div>
    </div>

    <!-- Professionals Grid -->
    <div class="professionals-grid">
      <!-- Professional Card 1 -->
      <div class="professional-card" data-type="architect">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>Arc. David Nwosu</h3>
          <span class="pro-specialty">Architect</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Abuja, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.9</span>
            <span class="rating-count">(27 reviews)</span>
          </div>
          <p class="pro-bio">Award-winning architect with 15+ years of experience in residential and commercial projects across Nigeria.</p>
          <div class="pro-tags">
            <span>Residential</span>
            <span>Commercial</span>
            <span>Luxury</span>
            <span>Sustainable</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 15 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 2 -->
      <div class="professional-card" data-type="engineer">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>Engr. Grace Obi</h3>
          <span class="pro-specialty">Civil Engineer</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Lagos, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.8</span>
            <span class="rating-count">(31 reviews)</span>
          </div>
          <p class="pro-bio">Experienced civil engineer specializing in infrastructure and large-scale construction projects across West Africa.</p>
          <div class="pro-tags">
            <span>Infrastructure</span>
            <span>Roads</span>
            <span>Bridges</span>
            <span>Consulting</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 12 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 3 -->
      <div class="professional-card" data-type="surveyor">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>QS John Okafo</h3>
          <span class="pro-specialty">Quantity Surveyor</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Port Harcourt, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.9</span>
            <span class="rating-count">(18 reviews)</span>
          </div>
          <p class="pro-bio">Certified quantity surveyor with expertise in cost estimation, project budgeting, and contract management.</p>
          <div class="pro-tags">
            <span>Cost Estimation</span>
            <span>Budgeting</span>
            <span>Contracts</span>
            <span>Advisory</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 10 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 4 -->
      <div class="professional-card" data-type="engineer">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>Engr. Michael Adi</h3>
          <span class="pro-specialty">Structural Engineer</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Abuja, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.8</span>
            <span class="rating-count">(22 reviews)</span>
          </div>
          <p class="pro-bio">Specialized in structural design and analysis for high-rise buildings, bridges, and complex structures.</p>
          <div class="pro-tags">
            <span>High-Rise</span>
            <span>Structural Design</span>
            <span>Analysis</span>
            <span>Safety</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 8 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 5 -->
      <div class="professional-card" data-type="architect">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>Arc. Chidi Eze</h3>
          <span class="pro-specialty">Architect</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Enugu, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.7</span>
            <span class="rating-count">(15 reviews)</span>
          </div>
          <p class="pro-bio">Creative architect known for innovative residential designs and sustainable building practices in the Southeast.</p>
          <div class="pro-tags">
            <span>Residential</span>
            <span>Sustainable</span>
            <span>Modern</span>
            <span>Eco-Friendly</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 7 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 6 -->
      <div class="professional-card" data-type="manager">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>Engr. Ngozi Okonkwo</h3>
          <span class="pro-specialty">Project Manager</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Lagos, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.9</span>
            <span class="rating-count">(24 reviews)</span>
          </div>
          <p class="pro-bio">PMP-certified project manager with track record of delivering large-scale construction projects on time and within budget.</p>
          <div class="pro-tags">
            <span>Project Management</span>
            <span>Leadership</span>
            <span>Strategic</span>
            <span>Consulting</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 11 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 7 -->
      <div class="professional-card" data-type="contractor">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>Bldr. Emeka Okafor</h3>
          <span class="pro-specialty">General Contractor</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Abuja, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.6</span>
            <span class="rating-count">(19 reviews)</span>
          </div>
          <p class="pro-bio">Licensed general contractor with over 20 years of hands-on experience in residential and commercial construction.</p>
          <div class="pro-tags">
            <span>Residential</span>
            <span>Commercial</span>
            <span>Renovation</span>
            <span>Building</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 20 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>

      <!-- Professional Card 8 -->
      <div class="professional-card" data-type="designer">
        <div class="pro-card-header">
          <div class="pro-avatar">
            <i class="fa-solid fa-user"></i>
          </div>
          <div class="pro-verified">
            <i class="fa-solid fa-check-circle"></i> Verified
          </div>
        </div>
        <div class="pro-card-body">
          <h3>ID Chioma Nwosu</h3>
          <span class="pro-specialty">Interior Designer</span>
          <div class="pro-location"><i class="fa-solid fa-location-dot"></i> Lagos, Nigeria</div>
          <div class="pro-rating">
            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
            <span class="rating-number">4.9</span>
            <span class="rating-count">(34 reviews)</span>
          </div>
          <p class="pro-bio">Award-winning interior designer specializing in luxury residential and commercial spaces with a contemporary African touch.</p>
          <div class="pro-tags">
            <span>Luxury</span>
            <span>Contemporary</span>
            <span>Residential</span>
            <span>Commercial</span>
          </div>
        </div>
        <div class="pro-card-footer">
          <span class="pro-experience"><i class="fa-regular fa-clock"></i> 8 years experience</span>
          <div class="pro-actions">
            <button class="btn-outline btn-sm"><i class="fa-regular fa-heart"></i></button>
            <a href="#" class="btn-primary btn-sm">View Profile</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Load More -->
    <div class="load-more">
      <a href="#" class="btn-outline">Load More Professionals</a>
    </div>

    <!-- Become a Professional CTA -->
    <div class="become-pro-cta">
      <div class="become-pro-content">
        <h2><i class="fa-solid fa-user-plus"></i> Are You a Professional?</h2>
        <p>Join our platform and connect with thousands of clients looking for trusted construction experts.</p>
        <div class="become-pro-buttons">
          <a href="#" class="btn-primary"><i class="fa-solid fa-plus"></i> Register as Professional</a>
          <a href="#" class="btn-outline"><i class="fa-solid fa-arrow-right"></i> Learn More</a>
        </div>
      </div>
    </div>

    <!-- Why Choose Our Professionals -->
    <div class="why-section">
      <div class="section-header">
        <h2>Why Choose BuildWise Professionals</h2>
        <p>All our professionals are thoroughly vetted to ensure quality and trust</p>
      </div>
      <div class="why-grid">
        <div class="why-item">
          <div class="icon"><i class="fa-solid fa-check-circle"></i></div>
          <h3>Verified & Vetted</h3>
          <p>Every professional is verified through our rigorous screening process.</p>
        </div>
        <div class="why-item">
          <div class="icon"><i class="fa-solid fa-star"></i></div>
          <h3>Ratings & Reviews</h3>
          <p>Read real reviews from previous clients to make informed decisions.</p>
        </div>
        <div class="why-item">
          <div class="icon"><i class="fa-solid fa-shield-alt"></i></div>
          <h3>Trusted & Reliable</h3>
          <p>All professionals maintain high standards of quality and professionalism.</p>
        </div>
        <div class="why-item">
          <div class="icon"><i class="fa-solid fa-handshake"></i></div>
          <h3>Quick Response</h3>
          <p>Get responses from professionals within 24 hours of your request.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection


<style>
  /* ============================================
     PROFESSIONALS PAGE STYLES
  ============================================ */
  .professionals-page {
    padding-top: 40px;
  }

  /* ========== HERO ========== */
  .professionals-hero {
    background: linear-gradient(rgba(7, 18, 37, 0.85), rgba(7, 18, 37, 0.75)), url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    padding: 60px 0 50px;
    color: #fff;
    text-align: center;
    margin-bottom: 40px;
    border-radius: 0;
  }
  .professionals-hero-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 12px;
  }
  .professionals-hero-content p {
    font-size: 18px;
    color: #d7d7e6;
    max-width: 600px;
    margin: 0 auto 30px;
  }

  .professionals-hero-search {
    display: flex;
    gap: 12px;
    max-width: 800px;
    margin: 0 auto 30px;
    flex-wrap: wrap;
  }
  .professionals-hero-search .search-wrapper {
    flex: 2;
    position: relative;
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.15);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
  }
  .professionals-hero-search .search-wrapper:focus-within {
    background: rgba(255,255,255,0.25);
    border-color: rgba(255,255,255,0.4);
  }
  .professionals-hero-search .search-wrapper i {
    position: absolute;
    left: 16px;
    color: rgba(255,255,255,0.6);
    font-size: 16px;
  }
  .professionals-hero-search .search-wrapper input {
    width: 100%;
    padding: 14px 16px 14px 46px;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 15px;
    outline: none;
  }
  .professionals-hero-search .search-wrapper input::placeholder {
    color: rgba(255,255,255,0.6);
  }
  .professionals-hero-search select {
    padding: 14px 18px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    background: rgba(255,255,255,0.15);
    color: #fff;
    font-size: 14px;
    cursor: pointer;
    outline: none;
    min-width: 150px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23fff' stroke-width='2' fill='none'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
  }
  .professionals-hero-search select option {
    background: #0d1b2a;
    color: #fff;
  }
  .professionals-hero-search button {
    padding: 14px 32px;
    background: #158b39;
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .professionals-hero-search button:hover {
    background: #0f722e;
    transform: translateY(-2px);
  }

  .professionals-hero-stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
  }
  .professionals-hero-stats .stat {
    display: flex;
    flex-direction: column;
  }
  .professionals-hero-stats .number {
    font-size: 32px;
    font-weight: 800;
    color: #34c759;
  }
  .professionals-hero-stats .label {
    font-size: 14px;
    color: #bcc8d8;
  }

  /* ========== FILTER BAR ========== */
  .filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 16px;
    background: #fff;
    padding: 16px 20px;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
  }
  .filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .filter-label {
    font-weight: 600;
    font-size: 14px;
    color: #6b7a8a;
  }
  .filter-btn {
    padding: 6px 16px;
    border: 2px solid transparent;
    border-radius: 20px;
    font-weight: 600;
    font-size: 13px;
    color: #6b7a8a;
    background: transparent;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  .filter-btn:hover {
    color: #0d8c3c;
  }
  .filter-btn.active {
    color: #fff;
    background: #0d8c3c;
    border-color: #0d8c3c;
  }
  .filter-sort select {
    padding: 8px 16px;
    border: 2px solid #e8eaed;
    border-radius: 10px;
    font-size: 13px;
    background: #fafbfc;
    cursor: pointer;
    outline: none;
    color: #1e1e2a;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23999' stroke-width='2' fill='none'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
  }
  .filter-sort select:focus {
    border-color: #0d8c3c;
  }

  /* ========== PROFESSIONALS GRID ========== */
  .professionals-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-bottom: 30px;
  }

  .professional-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    border: 1px solid transparent;
  }
  .professional-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
    border-color: #e8f5ed;
  }

  .pro-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 14px;
  }
  .pro-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #e8f5ed;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #0d8c3c;
  }
  .pro-verified {
    font-size: 12px;
    color: #0d8c3c;
    background: #e8f5ed;
    padding: 3px 12px;
    border-radius: 20px;
    font-weight: 600;
  }
  .pro-verified i {
    margin-right: 4px;
  }

  .pro-card-body h3 {
    font-size: 18px;
    font-weight: 700;
    color: #0d1b2a;
    margin-bottom: 2px;
  }
  .pro-specialty {
    font-size: 14px;
    color: #0d8c3c;
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
  }
  .pro-location {
    font-size: 13px;
    color: #6b7a8a;
    margin-bottom: 8px;
  }
  .pro-location i {
    margin-right: 4px;
  }
  .pro-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
  }
  .pro-rating .stars {
    color: #f5b342;
    font-size: 13px;
  }
  .pro-rating .rating-number {
    font-weight: 700;
    color: #1e1e2a;
    font-size: 15px;
  }
  .pro-rating .rating-count {
    font-size: 13px;
    color: #6b7a8a;
  }
  .pro-bio {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.6;
    margin-bottom: 12px;
  }
  .pro-tags {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }
  .pro-tags span {
    font-size: 11px;
    font-weight: 600;
    color: #0d8c3c;
    background: #e8f5ed;
    padding: 3px 12px;
    border-radius: 20px;
  }

  .pro-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid #f0f0f5;
    flex-wrap: wrap;
    gap: 8px;
  }
  .pro-experience {
    font-size: 13px;
    color: #6b7a8a;
  }
  .pro-experience i {
    margin-right: 4px;
  }
  .pro-actions {
    display: flex;
    gap: 8px;
  }
  .pro-actions .btn-outline {
    padding: 6px 12px;
    font-size: 13px;
  }
  .pro-actions .btn-primary {
    padding: 6px 16px;
    font-size: 13px;
  }

  .btn-sm {
    padding: 6px 16px;
    font-size: 13px;
  }

  /* ========== LOAD MORE ========== */
  .load-more {
    text-align: center;
    margin: 10px 0 40px;
  }

  /* ========== BECOME PRO CTA ========== */
  .become-pro-cta {
    background: linear-gradient(135deg, #0d1b2a 0%, #1a3a2a 100%);
    border-radius: 20px;
    padding: 40px;
    margin: 40px 0;
    color: #fff;
  }
  .become-pro-content {
    text-align: center;
  }
  .become-pro-content h2 {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 8px;
  }
  .become-pro-content h2 i {
    color: #34c759;
  }
  .become-pro-content p {
    font-size: 16px;
    color: #bcc8d8;
    margin-bottom: 24px;
  }
  .become-pro-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .become-pro-buttons .btn-outline {
    border-color: #fff;
    color: #fff;
  }
  .become-pro-buttons .btn-outline:hover {
    background: #fff;
    color: #0d1b2a;
  }

  /* ========== WHY SECTION ========== */
  .why-section {
    margin: 40px 0 60px;
  }
  .why-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }
  .why-item {
    background: #fff;
    border-radius: 16px;
    padding: 30px 24px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .why-item:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
  }
  .why-item .icon {
    font-size: 36px;
    color: #0d8c3c;
    margin-bottom: 12px;
  }
  .why-item h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
  }
  .why-item p {
    font-size: 14px;
    color: #5a6a7a;
    line-height: 1.6;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1200px) {
    .professionals-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  @media (max-width: 1024px) {
    .professionals-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .professionals-hero-search {
      flex-direction: column;
      max-width: 500px;
    }
    .professionals-hero-search .search-wrapper {
      flex: unset;
    }
    .professionals-hero-search select {
      width: 100%;
    }
    .professionals-hero-search button {
      width: 100%;
      justify-content: center;
    }
    .why-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 768px) {
    .professionals-hero {
      padding: 40px 0 30px;
    }
    .professionals-hero-content h1 {
      font-size: 32px;
    }
    .professionals-hero-content p {
      font-size: 16px;
    }
    .professionals-hero-stats {
      gap: 24px;
    }
    .professionals-hero-stats .number {
      font-size: 24px;
    }

    .filter-bar {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
    }
    .filter-group {
      overflow-x: auto;
      flex-wrap: nowrap;
      padding-bottom: 4px;
    }
    .filter-group .filter-btn {
      white-space: nowrap;
    }

    .professionals-grid {
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .become-pro-cta {
      padding: 24px 20px;
    }
    .become-pro-content h2 {
      font-size: 24px;
    }
    .become-pro-buttons {
      flex-direction: column;
      align-items: center;
    }
    .become-pro-buttons a {
      width: 100%;
      max-width: 280px;
      justify-content: center;
    }

    .why-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 480px) {
    .professionals-grid {
      grid-template-columns: 1fr;
    }
    .professionals-hero-stats {
      gap: 16px;
    }
    .professionals-hero-stats .number {
      font-size: 20px;
    }
    .professionals-hero-stats .label {
      font-size: 12px;
    }
    .pro-card-header {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .pro-avatar {
      width: 56px;
      height: 56px;
      font-size: 22px;
    }
    .pro-card-body {
      text-align: center;
    }
    .pro-rating {
      justify-content: center;
    }
    .pro-tags {
      justify-content: center;
    }
    .pro-card-footer {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
    .pro-actions {
      width: 100%;
      justify-content: center;
    }
    .why-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<script>
  // ============================================
  // FILTER PROFESSIONALS
  // ============================================
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      // Update active button
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const filter = this.dataset.filter;

      // Show/hide cards
      document.querySelectorAll('.professional-card').forEach(card => {
        if (filter === 'all') {
          card.style.display = 'block';
        } else if (card.dataset.type === filter) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  });

  // ============================================
  // SORT PROFESSIONALS
  // ============================================
  document.querySelector('.filter-sort select')?.addEventListener('change', function() {
    const sortBy = this.value;
    const grid = document.querySelector('.professionals-grid');
    const cards = Array.from(document.querySelectorAll('.professional-card'));

    cards.sort((a, b) => {
      if (sortBy.includes('Rating')) {
        const ratingA = parseFloat(a.querySelector('.rating-number')?.textContent || 0);
        const ratingB = parseFloat(b.querySelector('.rating-number')?.textContent || 0);
        return ratingB - ratingA;
      } else if (sortBy.includes('Experience')) {
        const expA = parseInt(a.querySelector('.pro-experience')?.textContent.replace(/[^0-9]/g, '') || 0);
        const expB = parseInt(b.querySelector('.pro-experience')?.textContent.replace(/[^0-9]/g, '') || 0);
        return expB - expA;
      } else if (sortBy.includes('Name')) {
        const nameA = a.querySelector('h3')?.textContent || '';
        const nameB = b.querySelector('h3')?.textContent || '';
        return nameA.localeCompare(nameB);
      }
      return 0;
    });

    cards.forEach(card => grid.appendChild(card));
  });

  // ============================================
  // FAVORITE BUTTON
  // ============================================
  document.querySelectorAll('.pro-actions .btn-outline').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const icon = this.querySelector('i');
      if (icon.classList.contains('fa-regular')) {
        icon.classList.remove('fa-regular');
        icon.classList.add('fa-solid');
        icon.style.color = '#d14545';
        // Show a temporary notification
        const originalText = this.innerHTML;
        this.innerHTML = '<i class="fa-solid fa-check"></i> Added';
        setTimeout(() => {
          this.innerHTML = originalText;
          icon.classList.remove('fa-solid');
          icon.classList.add('fa-regular');
          icon.style.color = '';
        }, 2000);
      }
    });
  });

  // ============================================
  // SEARCH FUNCTIONALITY
  // ============================================
  const searchInput = document.querySelector('.professionals-hero-search .search-wrapper input');
  if (searchInput) {
    searchInput.addEventListener('keyup', function() {
      const query = this.value.toLowerCase().trim();
      document.querySelectorAll('.professional-card').forEach(card => {
        const name = card.querySelector('h3')?.textContent.toLowerCase() || '';
        const specialty = card.querySelector('.pro-specialty')?.textContent.toLowerCase() || '';
        const location = card.querySelector('.pro-location')?.textContent.toLowerCase() || '';
        const bio = card.querySelector('.pro-bio')?.textContent.toLowerCase() || '';

        if (name.includes(query) || specialty.includes(query) || location.includes(query) || bio.includes(query)) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  }
</script>
