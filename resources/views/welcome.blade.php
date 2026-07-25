@extends('layouts.app')
@section('title', 'BuildWise - Building Africa\'s Construction Future')
@section('content')
  <!-- MAIN -->
  <main class="main">

    <!-- ==========================================
    SECTION 1: HERO SECTION
    ========================================== -->
    <section class="page-section" id="home">
      <div class="hero">
        <div class="container hero-wrapper">
          <div>
            <h1>Building Africa's<br><span>Construction Future</span></h1>
            <p>Discover trusted suppliers, compare prices, manage projects, connect with professionals, and build smarter with Africa's first AI-powered construction platform.</p>
            <div class="hero-buttons">
              <a href="/register" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Get Started Free</a>
              <a href="/market/place" class="btn-primary-outline"><i class="fa-solid fa-store"></i> Explore Marketplace</a>
            </div>
            
            <!-- Trust Indicators -->
            <div class="hero-stats">
              <div class="stat-item"><span class="stat-number">1,000+</span><span class="stat-label">Suppliers</span></div>
              <div class="stat-item"><span class="stat-number">100+</span><span class="stat-label">Professionals</span></div>
              <div class="stat-item"><span class="stat-number">10,000+</span><span class="stat-label">Products</span></div>
              <div class="stat-item"><span class="stat-number">AI</span><span class="stat-label">Powered</span></div>
            </div>

            <div class="search-box">
              <div class="tabs">
                <div class="tab active"><i class="fa-solid fa-box"></i> Materials</div>
                <div class="tab"><i class="fa-solid fa-store"></i> Suppliers</div>
                <div class="tab"><i class="fa-solid fa-user"></i> Professionals</div>
                <div class="tab"><i class="fa-solid fa-comments"></i> Discussions</div>
                <div class="tab"><i class="fa-solid fa-diagram-project"></i> Projects</div>
              </div>
              <div class="search-fields">
                <div class="input-wrapper">
                  <i class="fa-solid fa-search"></i>
                  <input type="text" placeholder="Search materials, brands, suppliers..." />
                </div>
                <select>
                  <option>All Cities</option>
                  <option>Abuja</option>
                  <option>Lagos</option>
                  <option>Enugu</option>
                  <option>Port Harcourt</option>
                  <option>Kano</option>
                </select>
                <button><i class="fa-solid fa-search"></i> Search</button>
              </div>
            </div>
            <div class="tags">
              <span>Cement price</span><span>12mm Iron Rod</span><span>Roofing Sheets</span>
              <span>Granite Tiles</span><span>Blocks</span><span>Architect in Abuja</span>
            </div>
            
            <!-- STATS SECTION - STRICTLY 2 COLUMNS ON MOBILE -->
            <div class="stats-section" id="statsSection">
              <div class="stat-item">
                <span class="stat-number">10,000+</span>
                <span class="stat-label">Monthly Users</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">1,000+</span>
                <span class="stat-label">Daily Searches</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">100+</span>
                <span class="stat-label">Verified Suppliers</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">100+</span>
                <span class="stat-label">Professionals</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Quote Requests</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">AI Support</span>
              </div>
            </div>
          </div>
          <div class="ai-card">
            <h3>Ask BuildWise AI <span class="beta">BETA</span></h3>
            <p>Your AI assistant for all things construction in Africa.</p>
            <input type="text" placeholder="Ask anything..." />
            <div class="question"><span>Price of 12mm iron rod in Abuja?</span><i class="fa-solid fa-arrow-right"></i></div>
            <div class="question"><span>Best cement for high-rise?</span><i class="fa-solid fa-arrow-right"></i></div>
            <div class="question"><span>Cost of 4 bedroom duplex?</span><i class="fa-solid fa-arrow-right"></i></div>
            <div class="question"><span>Best living room tiles?</span><i class="fa-solid fa-arrow-right"></i></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 2: SOCIAL PROOF
    ========================================== -->
    <section class="page-section" id="social-proof">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Trusted Partners</span>
          <h2>Trusted By Africa's Construction Community</h2>
          <p>Leading companies and professionals rely on BuildWise for their construction needs</p>
        </div>
        <div class="trusted-logos">
          <div class="logo-item">Dangote Cement</div>
          <div class="logo-item">BUA Cement</div>
          <div class="logo-item">Lafarge</div>
          <div class="logo-item">Julius Berger</div>
          <div class="logo-item">Estate Developers</div>
          <div class="logo-item">Construction Firms</div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 3: THE PROBLEM
    ========================================== -->
    <section class="page-section problem-section" id="problem">
      <div class="container">
        <div class="problem-content">
          <span class="section-tag">The Challenge</span>
          <h2>Construction In Africa Is Broken</h2>
          <p>Every day, homeowners, contractors, and developers face the same challenges that slow down progress and increase costs.</p>
          <div class="problem-grid">
            <div class="problem-item">
              <div class="problem-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <strong>Inflated Material Prices</strong>
                <span>No transparency in pricing across markets</span>
              </div>
            </div>
            <div class="problem-item">
              <div class="problem-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <strong>Unverified Suppliers</strong>
                <span>Risk of fraud and poor quality materials</span>
              </div>
            </div>
            <div class="problem-item">
              <div class="problem-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <strong>Procurement Delays</strong>
                <span>Slow sourcing and lengthy delivery times</span>
              </div>
            </div>
            <div class="problem-item">
              <div class="problem-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <strong>Poor Project Visibility</strong>
                <span>Lack of real-time project tracking tools</span>
              </div>
            </div>
            <div class="problem-item">
              <div class="problem-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <strong>Lack of Market Intelligence</strong>
                <span>No access to data-driven insights</span>
              </div>
            </div>
            <div class="problem-item">
              <div class="problem-icon"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <strong>Difficulty Finding Professionals</strong>
                <span>No trusted network of verified experts</span>
              </div>
            </div>
          </div>
          <p class="problem-conclusion">Construction should not be a guessing game.</p>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 4: OUR SOLUTION
    ========================================== -->
    <section class="page-section" id="solution">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Our Solution</span>
          <h2>Meet BuildWise Africa</h2>
          <p>BuildWise Africa brings the entire construction ecosystem together in one platform. Whether you're building a home, managing a project, or supplying materials, BuildWise helps you make better decisions faster.</p>
        </div>
        <div class="solution-grid">
          <div class="solution-card">
            <div class="solution-icon"><i class="fa-solid fa-store"></i></div>
            <h3>Marketplace</h3>
            <p>Browse thousands of building materials from verified suppliers across Africa.</p>
            <a href="#" class="solution-link">Learn More →</a>
          </div>
          <div class="solution-card">
            <div class="solution-icon"><i class="fa-solid fa-address-book"></i></div>
            <h3>Supplier Directory</h3>
            <p>Connect with verified suppliers and get competitive quotes for your projects.</p>
            <a href="#" class="solution-link">Learn More →</a>
          </div>
          <div class="solution-card">
            <div class="solution-icon"><i class="fa-solid fa-robot"></i></div>
            <h3>BuildWise AI</h3>
            <p>Get instant cost estimates, BOQs, and smart recommendations from our AI assistant.</p>
            <a href="#" class="solution-link">Learn More →</a>
          </div>
          <div class="solution-card">
            <div class="solution-icon"><i class="fa-solid fa-diagram-project"></i></div>
            <h3>Project Management</h3>
            <p>Track your construction projects from foundation to completion in one place.</p>
            <a href="#" class="solution-link">Learn More →</a>
          </div>
          <div class="solution-card">
            <div class="solution-icon"><i class="fa-solid fa-user-tie"></i></div>
            <h3>Professional Network</h3>
            <p>Find and connect with trusted architects, engineers, and quantity surveyors.</p>
            <a href="#" class="solution-link">Learn More →</a>
          </div>
          <div class="solution-card">
            <div class="solution-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <h3>Quote Management</h3>
            <p>Receive, compare, and manage supplier quotations instantly.</p>
            <a href="#" class="solution-link">Learn More →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 5: HOW IT WORKS
    ========================================== -->
    <section class="page-section" id="how-it-works">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Simple Process</span>
          <h2>Build Smarter In Four Simple Steps</h2>
          <p>Get started with BuildWise and transform your construction experience</p>
        </div>
        <div class="steps-grid">
          <div class="step-card">
            <div class="step-number">1</div>
            <div class="step-icon"><i class="fa-solid fa-user-plus"></i></div>
            <h3>Create Your Account</h3>
            <p>Join BuildWise in less than 60 seconds. It's free and easy.</p>
          </div>
          <div class="step-card">
            <div class="step-number">2</div>
            <div class="step-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h3>Find What You Need</h3>
            <p>Search thousands of suppliers, professionals, and products.</p>
          </div>
          <div class="step-card">
            <div class="step-number">3</div>
            <div class="step-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <h3>Request Quotes</h3>
            <p>Receive competitive quotations from trusted businesses.</p>
          </div>
          <div class="step-card">
            <div class="step-number">4</div>
            <div class="step-icon"><i class="fa-solid fa-building"></i></div>
            <h3>Build With Confidence</h3>
            <p>Manage your project from anywhere with real-time tracking.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 6: BUILDWISE AI
    ========================================== -->
    <section class="page-section ai-section" id="ai-feature">
      <div class="container">
        <div class="ai-feature-wrapper">
          <div class="ai-feature-text">
            <span class="section-tag" style="background:rgba(255,255,255,0.1);color:#34c759;">AI Powered</span>
            <h2>Meet Your Construction Copilot</h2>
            <p>Ask BuildWise AI anything about your construction project:</p>
            <ul>
              <li>How much will a duplex cost in Abuja?</li>
              <li>Find the best suppliers near me.</li>
              <li>Generate a detailed BOQ.</li>
              <li>Compare supplier quotations.</li>
              <li>Recommend trusted professionals.</li>
            </ul>
            <div class="ai-example">
              <p class="example-question">"How much will it cost to build a 4-bedroom duplex in Guzape?"</p>
              <div class="example-response">
                <p><strong>Estimated Cost:</strong> ₦120M – ₦180M</p>
                <small>Based on current market prices in Abuja.</small>
              </div>
            </div>
            <a href="/ai/buildwise" class="btn-primary"><i class="fa-solid fa-robot"></i> Try BuildWise AI</a>
          </div>
          <div class="ai-feature-visual">
            <div class="ai-card-large">
              <div class="ai-header">
                <i class="fa-solid fa-robot"></i>
                <span>BuildWise AI</span>
                <span class="ai-status">● Online</span>
              </div>
              <div class="ai-chat-preview">
                <div class="chat-message user">Cost of 4 bedroom duplex in Lagos?</div>
                <div class="chat-message ai">
                  <p><strong>Estimated Cost:</strong> ₦18.5M – ₦22M</p>
                  <p>Based on current market prices in Lagos.</p>
                </div>
                <div class="chat-message user">Best cement for high-rise?</div>
                <div class="chat-message ai">
                  <p>Dangote 42.5R is recommended for high-rise buildings in Nigeria.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 7: MARKETPLACE
    ========================================== -->
    <section class="page-section" id="marketplace">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Shop By Category</span>
          <h2>Explore Africa's Construction Marketplace</h2>
          <p>Find quality building materials from verified suppliers across the continent</p>
        </div>
        <div class="categories-grid">
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <span>Security Doors</span>
            <small>200+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-border-all"></i></div>
            <span>Tiles</span>
            <small>500+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-gem"></i></div>
            <span>Marble</span>
            <small>150+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-house"></i></div>
            <span>Roofing</span>
            <small>300+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-toilet"></i></div>
            <span>Sanitary Wares</span>
            <small>250+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-bolt"></i></div>
            <span>Electricals</span>
            <small>400+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-paint-roller"></i></div>
            <span>POP & Finishes</span>
            <small>180+ products</small>
          </div>
          <div class="category-card">
            <div class="category-icon"><i class="fa-solid fa-cube"></i></div>
            <span>Cement</span>
            <small>120+ products</small>
          </div>
        </div>
        <div class="section-actions">
          <a href="/marketplace" class="btn-outline"><i class="fa-solid fa-arrow-right"></i> Browse All Categories</a>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 8: PROFESSIONAL DIRECTORY
    ========================================== -->
    <section class="page-section" id="professionals-directory">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Expert Network</span>
          <h2>Find Trusted Professionals</h2>
          <p>Connect with verified construction experts across Africa</p>
        </div>
        <div class="pro-directory-grid">
          <div class="pro-type-card"><i class="fa-solid fa-building-columns"></i><span>Architects</span></div>
          <div class="pro-type-card"><i class="fa-solid fa-helmet-safety"></i><span>Engineers</span></div>
          <div class="pro-type-card"><i class="fa-solid fa-calculator"></i><span>Quantity Surveyors</span></div>
          <div class="pro-type-card"><i class="fa-solid fa-hard-hat"></i><span>Contractors</span></div>
          <div class="pro-type-card"><i class="fa-solid fa-palette"></i><span>Interior Designers</span></div>
          <div class="pro-type-card"><i class="fa-solid fa-people-group"></i><span>Project Managers</span></div>
        </div>
        <div class="section-actions">
          <a href="/professionals" class="btn-outline"><i class="fa-solid fa-arrow-right"></i> Find Professionals</a>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 9: PROJECT MANAGEMENT (2 COLUMNS ON MOBILE)
    ========================================== -->
    <section class="page-section" id="project-management">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Project Management</span>
          <h2>Manage Projects From Anywhere</h2>
          <p>Track everything in one place</p>
        </div>
        <div class="pm-wrapper">
          <div class="pm-text">
            <ul>
              <li><i class="fa-solid fa-check-circle"></i> Progress</li>
              <li><i class="fa-solid fa-check-circle"></i> Budgets</li>
              <li><i class="fa-solid fa-check-circle"></i> Procurement</li>
              <li><i class="fa-solid fa-check-circle"></i> Deliveries</li>
              <li><i class="fa-solid fa-check-circle"></i> Team Members</li>
              <li><i class="fa-solid fa-check-circle"></i> Documents</li>
            </ul>
            <p class="pm-conclusion">All in one place.</p>
            <a href="/projects" class="btn-primary"><i class="fa-solid fa-plus"></i> Create Project</a>
          </div>
          <div class="pm-visual">
            <div class="pm-dashboard-preview">
              <div class="pm-header">
                <span>My Projects</span>
                <span class="pm-badge">3 Active</span>
              </div>
              <div class="pm-project-item">
                <span>Eko Tower Residences</span>
                <div class="pm-progress"><div style="width:75%"></div></div>
              </div>
              <div class="pm-project-item">
                <span>Abuja Civic Center</span>
                <div class="pm-progress"><div style="width:45%"></div></div>
              </div>
              <div class="pm-project-item">
                <span>Port Harcourt Estates</span>
                <div class="pm-progress"><div style="width:90%"></div></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 10: CALCULATOR
    ========================================== -->
    <section class="page-section" id="calculator-section">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Estimate Costs</span>
          <h2>Construction Cost Calculator</h2>
          <p>Estimate your project cost in minutes with our smart calculator</p>
        </div>
        <div class="calculator-container">
          <div class="form-row">
            <div class="form-group">
              <label>Project Type</label>
              <select>
                <option>Residential Building</option>
                <option>Commercial Building</option>
                <option>Renovation</option>
              </select>
            </div>
            <div class="form-group">
              <label>Location</label>
              <select>
                <option>Abuja</option>
                <option>Lagos</option>
                <option>Port Harcourt</option>
                <option>Kano</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Total Square Meters</label>
              <input type="number" placeholder="e.g., 200" value="200" />
            </div>
            <div class="form-group">
              <label>Number of Bedrooms</label>
              <input type="number" placeholder="e.g., 4" value="4" />
            </div>
          </div>
          <button class="btn-primary" style="width:100%; justify-content:center;">
            <i class="fa-solid fa-calculator"></i> Calculate Estimate
          </button>
          <div class="calc-result">
            <h3>₦18,500,000</h3>
            <p>Estimated total cost for your project</p>
            <small style="color:#5a6a7a;">Includes materials, labor, and professional fees</small>
          </div>
        </div>
        <div class="section-actions">
          <a href="/calculate" class="btn-outline"><i class="fa-solid fa-arrow-right"></i> View Full Calculator</a>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 11: WHY BUILDWISE
    ========================================== -->
    <section class="page-section" id="why-buildwise">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Why Choose Us</span>
          <h2>Why Thousands Will Choose BuildWise</h2>
          <p>See how BuildWise compares to traditional construction approaches</p>
        </div>
        <div class="compare-table-wrapper">
          <table class="compare-table">
            <thead>
              <tr>
                <th>Feature</th>
                <th>BuildWise</th>
                <th>Traditional Approach</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Price Transparency</td>
                <td><i class="fa-solid fa-check-circle"></i> Yes</td>
                <td><i class="fa-solid fa-xmark-circle"></i> No</td>
              </tr>
              <tr>
                <td>AI Assistant</td>
                <td><i class="fa-solid fa-check-circle"></i> Yes</td>
                <td><i class="fa-solid fa-xmark-circle"></i> No</td>
              </tr>
              <tr>
                <td>Verified Suppliers</td>
                <td><i class="fa-solid fa-check-circle"></i> Yes</td>
                <td><i class="fa-solid fa-xmark-circle"></i> No</td>
              </tr>
              <tr>
                <td>Project Tracking</td>
                <td><i class="fa-solid fa-check-circle"></i> Yes</td>
                <td><i class="fa-solid fa-xmark-circle"></i> No</td>
              </tr>
              <tr>
                <td>Quote Comparison</td>
                <td><i class="fa-solid fa-check-circle"></i> Yes</td>
                <td><i class="fa-solid fa-xmark-circle"></i> No</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 12: TESTIMONIALS
    ========================================== -->
    <section class="page-section" id="testimonials">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Testimonials</span>
          <h2>What Our Users Say</h2>
          <p>Real stories from real people using BuildWise</p>
        </div>
        <div class="testimonial-grid">
          <div class="testimonial-card">
            <div class="testimonial-icon"><i class="fa-solid fa-quote-left"></i></div>
            <p>"BuildWise helped me save over ₦1.2M on my building project."</p>
            <div class="testimonial-author">
              <span class="name">Homeowner</span>
              <span class="role">Lagos</span>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="testimonial-icon"><i class="fa-solid fa-quote-left"></i></div>
            <p>"I found three new suppliers in one day."</p>
            <div class="testimonial-author">
              <span class="name">Contractor</span>
              <span class="role">Abuja</span>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="testimonial-icon"><i class="fa-solid fa-quote-left"></i></div>
            <p>"We've generated more leads through BuildWise than social media."</p>
            <div class="testimonial-author">
              <span class="name">Supplier</span>
              <span class="role">Port Harcourt</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 13: NUMBERS
    ========================================== -->
    <section class="page-section numbers-section" id="numbers">
      <div class="container">
        <div class="section-header">
          <span class="section-tag" style="background:rgba(255,255,255,0.1);color:#34c759;">Our Impact</span>
          <h2 style="color:#fff;">BuildWise By The Numbers</h2>
          <p style="color:#bcc8d8;">The impact we're making across Africa's construction industry</p>
        </div>
        <div class="numbers-grid">
          <div class="number-item">
            <span class="number">₦500M+</span>
            <span class="label">Procurement Facilitated</span>
          </div>
          <div class="number-item">
            <span class="number">1,000+</span>
            <span class="label">Suppliers</span>
          </div>
          <div class="number-item">
            <span class="number">100+</span>
            <span class="label">Professionals</span>
          </div>
          <div class="number-item">
            <span class="number">50+</span>
            <span class="label">Cities (Future)</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 14: PRICING
    ========================================== -->
    <section class="page-section" id="pricing-section">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Pricing</span>
          <h2>Simple Pricing For Everyone</h2>
          <p>Choose the plan that works best for you</p>
        </div>
        <div class="pricing-grid">
          <div class="pricing-card">
            <h3>Free</h3>
            <div class="price">₦0</div>
            <p>Limited Access</p>
            <a href="/register" class="btn-outline">Get Started</a>
          </div>
          <div class="pricing-card featured">
            <span class="popular-badge">Most Popular</span>
            <h3>Professional</h3>
            <div class="price">₦25,000<span>/month</span></div>
            <p>Full Access</p>
            <a href="/register" class="btn-primary">Get Started</a>
          </div>
          <div class="pricing-card">
            <h3>Business</h3>
            <div class="price">₦50,000<span>/month</span></div>
            <p>Team Access</p>
            <a href="/register" class="btn-outline">Get Started</a>
          </div>
          <div class="pricing-card">
            <h3>Enterprise</h3>
            <div class="price">Custom</div>
            <p>Custom Solutions</p>
            <a href="/contact" class="btn-outline">Contact Us</a>
          </div>
        </div>
        <div class="section-actions">
          <a href="/pricing" class="btn-outline"><i class="fa-solid fa-arrow-right"></i> View Full Pricing</a>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 15: FAQS
    ========================================== -->
    <section class="page-section" id="faqs">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">FAQs</span>
          <h2>Frequently Asked Questions</h2>
          <p>Quick answers to common questions about BuildWise</p>
        </div>
        <div class="faq-grid">
          <div class="faq-item">
            <div class="faq-question">
              <h4>Is BuildWise free?</h4>
              <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
            </div>
            <div class="faq-answer">
              <p>Yes. We offer a free plan with limited access to get you started.</p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h4>Can I find suppliers?</h4>
              <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
            </div>
            <div class="faq-answer">
              <p>Absolutely. BuildWise connects you with verified suppliers across Africa.</p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h4>Is BuildWise AI available?</h4>
              <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
            </div>
            <div class="faq-answer">
              <p>Yes. BuildWise AI is available 24/7 to answer your construction questions.</p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h4>Can I manage projects?</h4>
              <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
            </div>
            <div class="faq-answer">
              <p>Yes. BuildWise provides full project management tools for your construction projects.</p>
            </div>
          </div>
          <div class="faq-item">
            <div class="faq-question">
              <h4>Is BuildWise available outside Nigeria?</h4>
              <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
            </div>
            <div class="faq-answer">
              <p>Coming soon. We're expanding to other African countries.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================================
    SECTION 16: FINAL CTA
    ========================================== -->
    <section class="page-section final-cta-section" id="final-cta">
      <div class="container">
        <div class="final-cta-wrapper">
          <h2>Build Smarter. Build Faster. Build With Confidence.</h2>
          <p>Join thousands of homeowners, suppliers, and professionals building the future of construction in Africa.</p>
          <div class="cta-buttons">
            <a href="/register" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Get Started Free</a>
            <a href="/contact" class="btn-primary-outline"><i class="fa-solid fa-phone"></i> Talk To Sales</a>
          </div>
        </div>
      </div>
    </section>

  </main>
@endsection

<style>
  /* ============================================
     ALL STYLES - COMPLETE
  ============================================ */

  /* Hero Stats */
  .hero-stats {
    display: flex;
    gap: 30px;
    margin-top: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
  }
  .hero-stats .stat-item {
    text-align: center;
    background: rgba(255,255,255,0.06);
    padding: 10px 20px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.06);
  }
  .hero-stats .stat-number {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    display: block;
  }
  .hero-stats .stat-label {
    font-size: 13px;
    color: rgba(255,255,255,0.7);
  }

  /* Section Tag */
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

  /* Social Proof */
  .trusted-logos {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    flex-wrap: wrap;
    padding: 30px 0;
  }
  .logo-item {
    font-size: 16px;
    font-weight: 700;
    color: #5a6a7a;
    padding: 12px 28px;
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e8eaed;
    transition: all 0.3s ease;
    cursor: default;
  }
  .logo-item:hover {
    border-color: #0d8c3c;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  }

  /* Problem Section */
  .problem-section {
    background: #f8f6f0;
    padding: 60px 0;
  }
  .problem-content {
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
  }
  .problem-content h2 {
    font-size: 36px;
    font-weight: 800;
    color: #0d1b2a;
    margin-bottom: 16px;
  }
  .problem-content > p {
    font-size: 18px;
    color: #5a6a7a;
    margin-bottom: 30px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
  }
  .problem-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin: 20px 0 30px;
    text-align: left;
  }
  .problem-item {
    padding: 16px 20px;
    background: #fff;
    border-radius: 12px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    font-size: 15px;
    color: #1e1e2a;
    border-left: 4px solid #d14545;
    transition: all 0.3s ease;
  }
  .problem-item:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  }
  .problem-item .problem-icon {
    color: #d14545;
    font-size: 20px;
    margin-top: 2px;
    flex-shrink: 0;
  }
  .problem-item strong {
    display: block;
    font-size: 15px;
    color: #0d1b2a;
  }
  .problem-item span {
    font-size: 13px;
    color: #5a6a7a;
  }
  .problem-conclusion {
    font-size: 22px;
    font-weight: 700;
    color: #0d8c3c;
    margin-top: 10px;
  }

  /* Solution Grid */
  .solution-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 30px;
  }
  .solution-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px 24px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    border: 1px solid transparent;
  }
  .solution-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.08);
    border-color: #e8f5ed;
  }
  .solution-card .solution-icon {
    font-size: 40px;
    color: #0d8c3c;
    margin-bottom: 16px;
    display: inline-block;
    background: #e8f5ed;
    padding: 16px;
    border-radius: 16px;
  }
  .solution-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
  }
  .solution-card p {
    font-size: 14px;
    color: #5a6a7a;
    line-height: 1.6;
    margin-bottom: 12px;
  }
  .solution-link {
    color: #0d8c3c;
    font-weight: 600;
    font-size: 14px;
    transition: color 0.2s;
  }
  .solution-link:hover {
    color: #0a6f30;
  }

  /* Steps / How It Works */
  .steps-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-top: 30px;
  }
  .step-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    position: relative;
    transition: all 0.3s ease;
  }
  .step-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.08);
  }
  .step-number {
    position: absolute;
    top: -14px;
    left: 50%;
    transform: translateX(-50%);
    width: 32px;
    height: 32px;
    background: #0d8c3c;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
  }
  .step-icon {
    font-size: 36px;
    color: #0d8c3c;
    margin-bottom: 12px;
  }
  .step-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
  }
  .step-card p {
    font-size: 14px;
    color: #5a6a7a;
    line-height: 1.6;
  }

  /* AI Section */
  .ai-section {
    background: #0d1b2a;
    color: #fff;
    padding: 60px 0;
  }
  .ai-feature-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
  }
  .ai-feature-text h2 {
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 16px;
  }
  .ai-feature-text ul {
    list-style: none;
    padding: 0;
    margin: 16px 0;
  }
  .ai-feature-text ul li {
    padding: 8px 0;
    font-size: 16px;
    color: #bcc8d8;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ai-feature-text ul li::before {
    content: '✓';
    color: #34c759;
    font-weight: 700;
  }
  .ai-example {
    background: rgba(255,255,255,0.06);
    border-radius: 12px;
    padding: 20px;
    margin: 20px 0;
    border: 1px solid rgba(255,255,255,0.06);
  }
  .ai-example .example-question {
    font-weight: 600;
    color: #34c759;
    font-size: 16px;
  }
  .ai-example .example-response {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,0.06);
  }
  .ai-example .example-response strong {
    font-size: 18px;
    color: #fff;
  }
  .ai-example .example-response small {
    color: #7a8b9a;
  }

  .ai-card-large {
    background: #081829;
    border-radius: 20px;
    padding: 24px;
    border: 1px solid rgba(255,255,255,0.06);
  }
  .ai-card-large .ai-header {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
  }
  .ai-card-large .ai-header i {
    color: #34c759;
  }
  .ai-card-large .ai-status {
    margin-left: auto;
    font-size: 12px;
    font-weight: 400;
    color: #34c759;
  }
  .chat-message {
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 8px;
    max-width: 90%;
  }
  .chat-message.user {
    background: #0d8c3c;
    color: #fff;
    margin-left: auto;
    border-bottom-right-radius: 4px;
  }
  .chat-message.ai {
    background: #0f1f30;
    color: #cdd5e0;
    border-bottom-left-radius: 4px;
  }
  .chat-message.ai p {
    margin-bottom: 4px;
  }
  .chat-message.ai p:last-child {
    margin-bottom: 0;
  }

  /* Categories / Marketplace */
  .categories-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin: 30px 0;
  }
  .category-card {
    background: #fff;
    border-radius: 14px;
    padding: 28px 20px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid transparent;
  }
  .category-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.08);
    border-color: #e8f5ed;
  }
  .category-card .category-icon {
    font-size: 32px;
    color: #0d8c3c;
    display: block;
    margin-bottom: 10px;
    background: #e8f5ed;
    padding: 14px;
    border-radius: 14px;
    width: 64px;
    height: 64px;
    margin-left: auto;
    margin-right: auto;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .category-card span {
    font-size: 16px;
    font-weight: 700;
    display: block;
    margin-bottom: 4px;
  }
  .category-card small {
    font-size: 13px;
    color: #5a6a7a;
  }

  /* Professional Directory */
  .pro-directory-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin: 20px 0 30px;
  }
  .pro-type-card {
    background: #fff;
    border-radius: 12px;
    padding: 24px 20px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    border: 1px solid transparent;
  }
  .pro-type-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    border-color: #e8f5ed;
  }
  .pro-type-card i {
    font-size: 28px;
    color: #0d8c3c;
    display: block;
    margin-bottom: 8px;
  }
  .pro-type-card span {
    font-size: 15px;
    font-weight: 600;
  }

  /* ==========================================
     PROJECT MANAGEMENT - 2 COLUMNS ON MOBILE
  ========================================== */
  .pm-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
  }
  .pm-text ul {
    list-style: none;
    padding: 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin: 16px 0;
  }
  .pm-text ul li {
    padding: 6px 0;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .pm-text ul li i {
    color: #0d8c3c;
  }
  .pm-conclusion {
    font-size: 20px;
    font-weight: 700;
    margin: 16px 0 24px;
  }

  .pm-dashboard-preview {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  }
  .pm-dashboard-preview .pm-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    font-weight: 700;
    font-size: 18px;
  }
  .pm-dashboard-preview .pm-badge {
    font-size: 12px;
    background: #e8f5ed;
    color: #0d8c3c;
    padding: 4px 12px;
    border-radius: 20px;
  }
  .pm-project-item {
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f5;
  }
  .pm-project-item:last-child {
    border-bottom: none;
  }
  .pm-project-item span {
    display: block;
    font-weight: 500;
    margin-bottom: 4px;
    font-size: 14px;
  }
  .pm-project-item .pm-progress {
    height: 4px;
    background: #f0f0f5;
    border-radius: 4px;
    overflow: hidden;
  }
  .pm-project-item .pm-progress div {
    height: 100%;
    background: linear-gradient(90deg, #0d8c3c, #34c759);
    border-radius: 4px;
  }

  /* ==========================================
     CALCULATOR SECTION
  ========================================== */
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

  /* Compare Table */
  .compare-table-wrapper {
    overflow-x: auto;
    margin: 30px 0;
  }
  .compare-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
  }
  .compare-table th,
  .compare-table td {
    padding: 16px 24px;
    text-align: left;
    border-bottom: 1px solid #f0f0f5;
  }
  .compare-table th {
    background: #0d1b2a;
    color: #fff;
    font-weight: 700;
    font-size: 15px;
  }
  .compare-table td:first-child {
    font-weight: 600;
  }
  .compare-table .fa-check-circle {
    color: #0d8c3c;
    font-size: 18px;
  }
  .compare-table .fa-xmark-circle {
    color: #d14545;
    font-size: 18px;
  }

  /* Testimonials */
  .testimonial-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .testimonial-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
  }
  .testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
  }
  .testimonial-card .testimonial-icon {
    color: #0d8c3c;
    font-size: 28px;
    opacity: 0.3;
    margin-bottom: 12px;
  }
  .testimonial-card p {
    font-size: 16px;
    line-height: 1.7;
    font-style: italic;
    color: #1e1e2a;
  }
  .testimonial-card .testimonial-author {
    margin-top: 16px;
    border-top: 1px solid #f0f0f5;
    padding-top: 16px;
  }
  .testimonial-card .testimonial-author .name {
    display: block;
    font-weight: 700;
    font-size: 15px;
  }
  .testimonial-card .testimonial-author .role {
    font-size: 13px;
    color: #5a6a7a;
  }

  /* Numbers Section */
  .numbers-section {
    background: #0d1b2a;
    color: #fff;
    padding: 60px 0;
  }
  .numbers-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    text-align: center;
  }
  .number-item .number {
    font-size: 36px;
    font-weight: 800;
    color: #34c759;
    display: block;
  }
  .number-item .label {
    font-size: 16px;
    color: #bcc8d8;
  }

  /* Pricing */
  .pricing-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin: 30px 0;
  }
  .pricing-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px 24px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    position: relative;
  }
  .pricing-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
  }
  .pricing-card.featured {
    border: 2px solid #0d8c3c;
    transform: scale(1.02);
  }
  .pricing-card.featured:hover {
    transform: scale(1.02) translateY(-4px);
  }
  .popular-badge {
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: #0d8c3c;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 16px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .pricing-card h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
  }
  .pricing-card .price {
    font-size: 32px;
    font-weight: 800;
    color: #0d1b2a;
    margin-bottom: 4px;
  }
  .pricing-card .price span {
    font-size: 14px;
    font-weight: 400;
    color: #5a6a7a;
  }
  .pricing-card p {
    font-size: 14px;
    color: #5a6a7a;
    margin-bottom: 20px;
  }
  .pricing-card .btn-outline,
  .pricing-card .btn-primary {
    width: 100%;
    justify-content: center;
  }

  /* FAQ */
  .faq-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    max-width: 900px;
    margin: 0 auto;
  }
  .faq-item {
    background: #fff;
    border-radius: 12px;
    padding: 20px 24px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    cursor: pointer;
  }
  .faq-item:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
  }
  .faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
  }
  .faq-question h4 {
    font-size: 16px;
    font-weight: 600;
    color: #0d1b2a;
  }
  .faq-toggle {
    color: #6b7a8a;
    transition: transform 0.3s ease;
    flex-shrink: 0;
  }
  .faq-item.active .faq-toggle {
    transform: rotate(180deg);
  }
  .faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, padding 0.3s ease;
  }
  .faq-item.active .faq-answer {
    max-height: 200px;
    padding-top: 12px;
  }
  .faq-answer p {
    font-size: 14px;
    color: #4a5a6a;
    line-height: 1.7;
  }

  /* Final CTA */
  .final-cta-wrapper {
    background: linear-gradient(135deg, #0d1b2a, #1a3a2a);
    border-radius: 28px;
    padding: 60px 50px;
    text-align: center;
    color: #fff;
  }
  .final-cta-wrapper h2 {
    font-size: 38px;
    font-weight: 800;
    margin-bottom: 16px;
  }
  .final-cta-wrapper p {
    font-size: 18px;
    color: #bcc8d8;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }
  .final-cta-wrapper .cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .final-cta-wrapper .btn-primary-outline {
    border-color: #fff;
    color: #fff;
  }
  .final-cta-wrapper .btn-primary-outline:hover {
    background: #fff;
    color: #0d1b2a;
  }

  /* ============================================
     RESPONSIVE
  ============================================ */
  @media (max-width: 1024px) {
    .solution-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .steps-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .categories-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .pro-directory-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .pricing-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .numbers-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .faq-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 768px) {
    .hero-stats {
      gap: 12px;
      justify-content: center;
    }
    .hero-stats .stat-item {
      padding: 8px 14px;
    }
    .hero-stats .stat-number {
      font-size: 16px;
    }
    .hero-stats .stat-label {
      font-size: 11px;
    }

    .problem-grid {
      grid-template-columns: 1fr;
    }

    .solution-grid {
      grid-template-columns: 1fr;
    }
    .steps-grid {
      grid-template-columns: 1fr;
    }

    .ai-feature-wrapper {
      grid-template-columns: 1fr;
    }

    .pm-wrapper {
      grid-template-columns: 1fr;
    }

    .categories-grid {
      grid-template-columns: 1fr 1fr;
    }
    .pro-directory-grid {
      grid-template-columns: 1fr 1fr;
    }

    .testimonial-grid {
      grid-template-columns: 1fr;
    }

    .numbers-grid {
      grid-template-columns: 1fr 1fr;
    }
    .pricing-grid {
      grid-template-columns: 1fr;
    }
    .pricing-card.featured {
      transform: scale(1);
    }
    .pricing-card.featured:hover {
      transform: scale(1) translateY(-4px);
    }

    .compare-table th,
    .compare-table td {
      padding: 12px 16px;
      font-size: 13px;
    }

    .final-cta-wrapper {
      padding: 40px 24px;
    }
    .final-cta-wrapper h2 {
      font-size: 28px;
    }

    .pm-text ul {
      grid-template-columns: 1fr;
    }

    .trusted-logos {
      gap: 12px;
    }
    .logo-item {
      font-size: 13px;
      padding: 8px 16px;
    }

    .problem-content h2 {
      font-size: 28px;
    }
    .ai-feature-text h2 {
      font-size: 28px;
    }
    .problem-content > p {
      font-size: 16px;
    }

    .calculator-container {
      padding: 20px;
    }
    .calculator-container .form-row {
      grid-template-columns: 1fr;
      gap: 0;
    }
  }

  @media (max-width: 480px) {
    .categories-grid {
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .category-card {
      padding: 16px 12px;
    }
    .category-card .category-icon {
      font-size: 24px;
      padding: 10px;
      width: 50px;
      height: 50px;
    }
    .category-card span {
      font-size: 13px;
    }

    .pro-directory-grid {
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }
    .pro-type-card {
      padding: 16px 12px;
    }
    .pro-type-card i {
      font-size: 22px;
    }
    .pro-type-card span {
      font-size: 13px;
    }

    .numbers-grid {
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .number-item .number {
      font-size: 28px;
    }

    .problem-content h2 {
      font-size: 24px;
    }
    .ai-feature-text h2 {
      font-size: 24px;
    }
    .ai-example .example-response strong {
      font-size: 16px;
    }
    .logo-item {
      font-size: 12px;
      padding: 6px 12px;
    }
    .final-cta-wrapper h2 {
      font-size: 24px;
    }
    .final-cta-wrapper p {
      font-size: 16px;
    }

    .faq-item {
      padding: 16px;
    }
    .faq-question h4 {
      font-size: 14px;
    }

    .calculator-container {
      padding: 16px;
    }
  }

  /* ============================================
     STATS SECTION - STRICTLY 2 COLUMNS ON MOBILE
  ============================================ */
  @media (max-width: 768px) {
    .stats-section {
      display: grid !important;
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 12px !important;
      padding: 16px !important;
      background: #ffffff !important;
      border-radius: 16px !important;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06) !important;
    }
    .stats-section .stat-item {
      text-align: center !important;
      padding: 12px 8px !important;
      background: #f8fafc !important;
      border-radius: 10px !important;
    }
    .stats-section .stat-item .stat-number {
      font-size: 20px !important;
      font-weight: 700 !important;
      display: block !important;
    }
    .stats-section .stat-item .stat-label {
      font-size: 12px !important;
      display: block !important;
    }
  }

  @media (max-width: 480px) {
    .stats-section {
      gap: 8px !important;
      padding: 12px !important;
    }
    .stats-section .stat-item {
      padding: 10px 4px !important;
    }
    .stats-section .stat-item .stat-number {
      font-size: 17px !important;
    }
    .stats-section .stat-item .stat-label {
      font-size: 10px !important;
    }
  }

  /* ============================================
     EXISTING RESPONSIVE STYLES (KEPT INTACT)
  ============================================ */
  @media (max-width: 768px) {
    .community-grid {
      display: grid !important;
      grid-template-columns: 1fr 1fr !important;
      gap: 12px !important;
    }
    .community-card {
      padding: 16px 12px !important;
    }
    .community-card .icon {
      width: 44px !important;
      height: 44px !important;
      font-size: 18px !important;
      margin: 0 auto 10px !important;
    }
    .community-card h3 {
      font-size: 15px !important;
    }
    .community-card p {
      font-size: 13px !important;
    }
    .community-card .badge {
      font-size: 10px !important;
    }

    .supplier-grid {
      display: grid !important;
      grid-template-columns: 1fr 1fr !important;
      gap: 10px !important;
    }
    .supplier-card {
      padding: 12px 10px !important;
      flex-direction: column !important;
      text-align: center !important;
      gap: 6px !important;
    }
    .supplier-card .icon {
      width: 38px !important;
      height: 38px !important;
      font-size: 16px !important;
      margin: 0 auto !important;
    }
    .supplier-card .info h4 {
      font-size: 13px !important;
    }
    .supplier-card .info p {
      font-size: 12px !important;
    }
    .supplier-card .verified {
      font-size: 11px !important;
    }

    .pro-grid {
      display: grid !important;
      grid-template-columns: 1fr 1fr !important;
      gap: 12px !important;
    }
    .pro-card-full {
      padding: 14px 10px !important;
    }
    .pro-card-full .avatar {
      width: 52px !important;
      height: 52px !important;
      font-size: 20px !important;
      margin: 0 auto 10px !important;
    }
    .pro-card-full h4 {
      font-size: 14px !important;
    }
    .pro-card-full .role {
      font-size: 12px !important;
    }
    .pro-card-full .rating {
      font-size: 12px !important;
    }

    .resource-grid {
      display: grid !important;
      grid-template-columns: 1fr 1fr !important;
      gap: 12px !important;
    }
    .resource-card {
      padding: 14px 12px !important;
    }
    .resource-card .icon {
      font-size: 20px !important;
      margin-bottom: 8px !important;
    }
    .resource-card h4 {
      font-size: 14px !important;
    }
    .resource-card p {
      font-size: 12px !important;
    }
    .resource-card .link {
      font-size: 12px !important;
    }

    .price-grid {
      display: grid !important;
      grid-template-columns: 1fr 1fr !important;
      gap: 12px !important;
    }
    .price-card-full {
      padding: 12px !important;
    }
    .price-card-full .price-header h4 {
      font-size: 13px !important;
    }
    .price-item-full .name {
      font-size: 12px !important;
    }
    .price-item-full .amount {
      font-size: 13px !important;
    }
    .price-item-full .market {
      font-size: 10px !important;
    }
    .price-item-full .change {
      font-size: 10px !important;
    }
  }

  @media (max-width: 480px) {
    .community-grid {
      gap: 8px !important;
    }
    .community-card {
      padding: 12px 8px !important;
    }
    .community-card .icon {
      width: 36px !important;
      height: 36px !important;
      font-size: 16px !important;
    }
    .community-card h3 {
      font-size: 13px !important;
    }
    .community-card p {
      font-size: 12px !important;
    }

    .supplier-grid {
      gap: 8px !important;
    }
    .supplier-card {
      padding: 10px 6px !important;
    }
    .supplier-card .icon {
      width: 32px !important;
      height: 32px !important;
      font-size: 14px !important;
    }
    .supplier-card .info h4 {
      font-size: 12px !important;
    }

    .pro-grid {
      gap: 8px !important;
    }
    .pro-card-full {
      padding: 10px 6px !important;
    }
    .pro-card-full .avatar {
      width: 42px !important;
      height: 42px !important;
      font-size: 16px !important;
    }
    .pro-card-full h4 {
      font-size: 12px !important;
    }
    .pro-card-full .role {
      font-size: 11px !important;
    }

    .resource-grid {
      gap: 8px !important;
    }
    .resource-card {
      padding: 10px 8px !important;
    }
    .resource-card .icon {
      font-size: 18px !important;
    }
    .resource-card h4 {
      font-size: 13px !important;
    }
    .resource-card p {
      font-size: 11px !important;
    }

    .price-grid {
      gap: 8px !important;
    }
    .price-card-full {
      padding: 10px !important;
    }
    .price-card-full .price-header h4 {
      font-size: 12px !important;
    }
    .price-item-full .name {
      font-size: 11px !important;
    }
    .price-item-full .amount {
      font-size: 12px !important;
    }
  }
</style>