<nav class="navbar" id="navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-mark"><span class="stripe"></span></span>
            <span class="logo-text">
                <span class="build">BUILD</span><span class="wise">WISE</span>
                <span class="africa">AFRICA</span>
            </span>
        </a>

        <ul class="nav-links-desktop">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <div class="dropdown-desktop">
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-home"></i></span>
                        <span class="text">
                            <span class="title">Dashboard</span>
                            <span class="desc">Your personalized feed</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-newspaper"></i></span>
                        <span class="text">
                            <span class="title">News Feed</span>
                            <span class="desc">Latest industry updates</span>
                        </span>
                    </a>
                </div>
            </li>
            <li>
                <a href="{{ route('community') }}" class="{{ request()->routeIs('community*') ? 'active' : '' }}">
                    Community
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <div class="dropdown-desktop">
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-comments"></i></span>
                        <span class="text">
                            <span class="title">Discussions</span>
                            <span class="desc">Trending conversations</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-question-circle"></i></span>
                        <span class="text">
                            <span class="title">Q&A</span>
                            <span class="desc">Ask and answer</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-project-diagram"></i></span>
                        <span class="text">
                            <span class="title">Projects</span>
                            <span class="desc">Showcase your work</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-trophy"></i></span>
                        <span class="text">
                            <span class="title">Leaderboard</span>
                            <span class="desc">Top contributors</span>
                        </span>
                    </a>
                </div>
            </li>
            <li>
                <a href="{{ route('materials') }}" class="{{ request()->routeIs('materials*') ? 'active' : '' }}">
                    Materials
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <div class="dropdown-desktop">
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-chart-line"></i></span>
                        <span class="text">
                            <span class="title">Price Index</span>
                            <span class="desc">Real-time market prices</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-book"></i></span>
                        <span class="text">
                            <span class="title">Catalog</span>
                            <span class="desc">Browse all materials</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-balance-scale"></i></span>
                        <span class="text">
                            <span class="title">Compare</span>
                            <span class="desc">Find the best deals</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-bell"></i></span>
                        <span class="text">
                            <span class="title">Alerts</span>
                            <span class="desc">Price notifications</span>
                        </span>
                    </a>
                </div>
            </li>
            <li>
                <a href="{{ route('professionals') }}" class="{{ request()->routeIs('professionals*') ? 'active' : '' }}">
                    Professionals
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <div class="dropdown-desktop">
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-user-tie"></i></span>
                        <span class="text">
                            <span class="title">Find Experts</span>
                            <span class="desc">Connect with pros</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-building"></i></span>
                        <span class="text">
                            <span class="title">Companies</span>
                            <span class="desc">Construction firms</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-tools"></i></span>
                        <span class="text">
                            <span class="title">Suppliers</span>
                            <span class="desc">Materials &amp; equipment</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-badge-check"></i></span>
                        <span class="text">
                            <span class="title">Verified</span>
                            <span class="desc">Trusted professionals</span>
                        </span>
                    </a>
                </div>
            </li>
            <li>
                <a href="#">
                    More
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <div class="dropdown-desktop">
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-robot"></i></span>
                        <span class="text">
                            <span class="title">AI Assistant</span>
                            <span class="desc">Get instant answers</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-file-invoice"></i></span>
                        <span class="text">
                            <span class="title">Procurement</span>
                            <span class="desc">RFQ &amp; quote builder</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-crown"></i></span>
                        <span class="text">
                            <span class="title">Pricing</span>
                            <span class="desc">Plans &amp; subscriptions</span>
                        </span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="icon"><i class="fas fa-info-circle"></i></span>
                        <span class="text">
                            <span class="title">About</span>
                            <span class="desc">Our mission &amp; team</span>
                        </span>
                    </a>
                </div>
            </li>
        </ul>

        <div class="nav-cta">
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="#" class="btn btn-outline btn-sm">Sign In</a>
            <a href="#" class="btn btn-primary btn-sm">Join Free</a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
        </div>
    </div>
</nav>