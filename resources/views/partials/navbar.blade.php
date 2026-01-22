<nav class="navbar navbar-expand-lg navbar-dark fixed-top"
     style="background-color:#1c1f22; height:80px; border-bottom: 1px solid #2a2e33;">
    <div class="container">

        {{-- Logo on the left --}}
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="#home" style="letter-spacing: 1px;">
            <span style="color: #00d9ff; font-weight: 800; font-size: 1.8rem;">T</span>
            <span style="color: #ffffff; margin-left: 2px;">G</span>
        </a>

        {{-- Mobile Toggle Button --}}
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Center Links --}}
        <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
            <ul class="navbar-nav gap-4 align-items-center">
                <li class="nav-item">
                    <a class="nav-link fw-medium position-relative" 
                       href="#home"
                       style="color: #00d9ff; padding: 8px 0;">
                        Home
                        <span class="position-absolute bottom-0 start-0 w-100" 
                              style="height: 2px; background-color: #00d9ff; border-radius: 2px;"></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium position-relative hover-effect" 
                       href="#about"
                       style="color: #adb5bd; padding: 8px 0;">
                        About
                        <span class="position-absolute bottom-0 start-50 translate-middle-x w-0 hover-underline" 
                              style="height: 2px; background-color: #00d9ff; border-radius: 2px; transition: width 0.3s ease;"></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium position-relative hover-effect" 
                       href="#projects"
                       style="color: #adb5bd; padding: 8px 0;">
                        Projects
                        <span class="position-absolute bottom-0 start-50 translate-middle-x w-0 hover-underline" 
                              style="height: 2px; background-color: #00d9ff; border-radius: 2px; transition: width 0.3s ease;"></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium position-relative hover-effect" 
                       href="#skills"
                       style="color: #adb5bd; padding: 8px 0;">
                        Skills
                        <span class="position-absolute bottom-0 start-50 translate-middle-x w-0 hover-underline" 
                              style="height: 2px; background-color: #00d9ff; border-radius: 2px; transition: width 0.3s ease;"></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium position-relative hover-effect" 
                       href="#resume"
                       style="color: #adb5bd; padding: 8px 0;">
                        Resume
                        <span class="position-absolute bottom-0 start-50 translate-middle-x w-0 hover-underline" 
                              style="height: 2px; background-color: #00d9ff; border-radius: 2px; transition: width 0.3s ease;"></span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Right side: Contact button --}}
        <div class="d-flex align-items-center gap-4">
            <a href="#contact"
               class="btn btn-outline-info btn-sm px-4 py-2 rounded-pill fw-medium"
               style="border-width: 2px; border-color: #00d9ff; color: #00d9ff; transition: all 0.3s ease;">
                Contact Me
            </a>
        </div>

    </div>
</nav>

<style>
    /* Custom hover effects */
    .nav-link.hover-effect:hover {
        color: #00d9ff !important;
    }
    
    .nav-link.hover-effect:hover .hover-underline {
        width: 80% !important;
    }
    
    /* Button hover effect */
    .btn-outline-info:hover {
        background-color: #00d9ff;
        color: #1c1f22 !important;
        border-color: #00d9ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 217, 255, 0.2);
    }
    
    /* Mobile menu styling */
    @media (max-width: 992px) {
        .navbar-collapse {
            background-color: #1c1f22;
            padding: 20px;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px solid #2a2e33;
        }
        
        .navbar-nav {
            gap: 15px !important;
        }
        
        .nav-link {
            text-align: center;
        }
        
        /* Remove underline animations on mobile for better UX */
        .nav-link .hover-underline {
            display: none;
        }
        
        /* Active state indicator for mobile */
        .nav-link[style*="color: #00d9ff"] span {
            display: block !important;
            width: 30px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
        }
    }
    
    /* Smooth transitions */
    .nav-link, .btn {
        transition: all 0.3s ease;
    }
    
    /* Active link styling */
    .nav-link.active {
        color: #00d9ff !important;
    }
    
    /* Logo hover effect */
    .navbar-brand:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }
</style>

<script>
    // Add active class to current page
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');
        const currentUrl = window.location.hash || '#home';
        
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentUrl) {
                link.classList.add('active');
                link.style.color = '#00d9ff';
            }
            
            // Update active class on click
            link.addEventListener('click', function() {
                navLinks.forEach(nav => {
                    nav.classList.remove('active');
                    if (nav !== this) {
                        nav.style.color = '#adb5bd';
                    }
                });
                this.classList.add('active');
                this.style.color = '#00d9ff';
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80, // Account for navbar height
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>