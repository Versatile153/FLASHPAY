<footer class="footer" id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="logo">
                    <span class="logo-mark"><span class="stripe"></span></span>
                    <span class="logo-text">
                        <span class="build">BUILD</span><span class="wise">WISE</span>
                        <span class="africa">AFRICA</span>
                    </span>
                </a>
                <p>The digital home of Africa's construction industry. Connecting professionals, materials, and ideas across the continent.</p>
            </div>

            <div>
                <h4>Platform</h4>
                <ul>
                    <li><a href="{{ route('community') }}">Community</a></li>
                    <li><a href="{{ route('materials') }}">Materials</a></li>
                    <li><a href="{{ route('professionals') }}">Professionals</a></li>
                    <li><a href="#">Projects</a></li>
                </ul>
            </div>

            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>

            <div>
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} BuildWise Africa. All rights reserved.</span>
            <div class="footer-socials">
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>