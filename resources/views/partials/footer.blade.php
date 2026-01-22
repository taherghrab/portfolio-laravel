<footer class="py-4" style="background-color: #1c1f22; border-top: 1px solid #2a2e33;">
    <div class="container">
        <div class="row align-items-center">

            {{-- Left - Copyright --}}
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="text-light mb-1">
                    <i class="fas fa-copyright text-info me-1"></i>
                    {{ date('Y') }} All rights reserved.
                </p>
                <p class="text-secondary small mb-0">
                    Created by <span class="text-info">Taher Ghrab</span>
                </p>
            </div>

            {{-- Right - Social Links --}}
            <div class="col-md-6 text-center text-md-end">
                <div class="social-icons">
                    {{-- LinkedIn --}}
                    <a href="https://www.linkedin.com/in/taher-ghrab/" class="social-link me-3" title="LinkedIn">
                        <i class="fab fa-linkedin-in text-light fs-5"></i>
                    </a>
                    
                    {{-- GitHub --}}
                    <a href="#" class="social-link me-3" title="GitHub">
                        <i class="fab fa-github text-light fs-5"></i>
                    </a>
                    
                    {{-- Twitter --}}
                    <a href="#" class="social-link me-3" title="Twitter">
                        <i class="fab fa-twitter text-light fs-5"></i>
                    </a>
                    
                    {{-- Email --}}
                    <a href="#contact" class="social-link" title="Email">
                        <i class="fas fa-envelope text-light fs-5"></i>
                    </a>
                </div>
                
                {{-- Back to Top --}}
                <div class="mt-3">
                    <a href="#home" class="back-to-top text-decoration-none">
                        <span class="text-secondary small">
                            <i class="fas fa-arrow-up me-1"></i>Back to top
                        </span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</footer>

<style>
/* Match navbar background */
footer {
    background-color: #1c1f22 !important;
}

/* Social links styling */
.social-link {
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.social-link:hover {
    transform: translateY(-3px);
}

.social-link:hover .fa-linkedin-in {
    color: #0077b5 !important;
}

.social-link:hover .fa-github {
    color: #f0f6fc !important;
}

.social-link:hover .fa-twitter {
    color: #1da1f2 !important;
}

.social-link:hover .fa-envelope {
    color: #ea4335 !important;
}

/* Back to top */
.back-to-top {
    transition: all 0.3s ease;
}

.back-to-top:hover {
    color: #00d9ff !important;
}

.back-to-top:hover span {
    color: #00d9ff !important;
}

/* Responsive */
@media (max-width: 768px) {
    footer {
        padding: 2rem 0 !important;
    }
    
    .col-md-6 {
        text-align: center !important;
        margin-bottom: 1rem;
    }
    
    .social-link {
        margin: 0 0.75rem;
    }
    
    .social-icons {
        margin-bottom: 1rem;
    }
}

/* Smooth scroll for back to top */
html {
    scroll-behavior: smooth;
}
</style>

{{-- Add Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
// Back to top functionality
document.addEventListener('DOMContentLoaded', function() {
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
</script>