<section id="contact" class="py-5 bg-dark text-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 mb-3">Get In Touch</h2>
            <p class="text-info fs-5">Let's work together</p>
            <div class="mx-auto mt-3" style="width:80px;height:4px;background:linear-gradient(90deg, #0dcaf0, #20c997);border-radius:2px;"></div>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="alert alert-success text-center alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row justify-content-center g-5">
            {{-- Contact Information Section --}}
            <div class="col-lg-4 col-md-6">
                <div class="contact-info-card bg-black bg-opacity-50 p-4 rounded-4 h-100 border border-secondary">
                    <div class="text-center mb-5">
                        <div class="contact-icon mx-auto mb-4">
                            <i class="fas fa-handshake display-4 text-info"></i>
                        </div>
                        <h4 class="text-light mb-3">Collaboration Ready</h4>
                        <p class="text-secondary">
                            I'm always open to discussing new projects, new opportunities, or partnerships.
                        </p>
                    </div>

                    <div class="contact-details">
                        {{-- Location --}}
                        <div class="contact-item d-flex align-items-start mb-4">
                            <div class="contact-icon-small bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="fas fa-map-marker-alt text-info"></i>
                            </div>
                            <div>
                                <h6 class="text-info fw-bold mb-1">LOCATION</h6>
                                <p class="text-light mb-0">Tunisia</p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="contact-item d-flex align-items-start mb-4">
                            <div class="contact-icon-small bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="fas fa-phone text-info"></i>
                            </div>
                            <div>
                                <h6 class="text-info fw-bold mb-1">PHONE</h6>
                                <p class="text-light mb-0">+216 50 910 564</p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="contact-item d-flex align-items-start mb-4">
                            <div class="contact-icon-small bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="fas fa-envelope text-info"></i>
                            </div>
                            <div>
                                <h6 class="text-info fw-bold mb-1">EMAIL</h6>
                                <p class="text-light mb-0">taher1.ghrab@gmail.com</p>
                            </div>
                        </div>

                        {{-- Social Links --}}
                        <div class="contact-item d-flex align-items-start">
                            <div class="contact-icon-small bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="fab fa-linkedin-in text-info"></i>
                            </div>
                            <div>
                                <h6 class="text-info fw-bold mb-1">CONNECT</h6>
                                <div class="social-links mt-2">
                                    <a href="https://www.linkedin.com/in/taher-ghrab/" class="social-link me-3">
                                        <i class="fab fa-linkedin-in fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-link me-3">
                                        <i class="fab fa-github fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-link">
                                        <i class="fab fa-twitter fa-lg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Form Section --}}
            <div class="col-lg-8 col-md-6">
                <div class="contact-form-card bg-black bg-opacity-50 p-4 p-lg-5 rounded-4 h-100 border border-secondary">
                    <form method="POST" action="{{ route('contact.store') }}" id="contactForm">
                        @csrf

                        <div class="row g-4">
                            {{-- Name --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label text-light mb-2">
                                        <i class="fas fa-user me-2 text-info"></i>Name
                                    </label>
                                    <input type="text"
                                           name="name"
                                           class="form-control bg-dark text-light border-secondary py-3"
                                           placeholder="Full name"
                                           required
                                           style="border-radius: 10px;">
                                    <div class="form-line mt-2" style="height: 2px; background: linear-gradient(90deg, #0dcaf0, transparent); width: 0; transition: width 0.3s ease;"></div>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label text-light mb-2">
                                        <i class="fas fa-envelope me-2 text-info"></i>Email
                                    </label>
                                    <input type="email"
                                           name="email"
                                           class="form-control bg-dark text-light border-secondary py-3"
                                           placeholder="example@email.com"
                                           required
                                           style="border-radius: 10px;">
                                    <div class="form-line mt-2" style="height: 2px; background: linear-gradient(90deg, #0dcaf0, transparent); width: 0; transition: width 0.3s ease;"></div>
                                </div>
                            </div>

                            {{-- Message --}}
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label text-light mb-2">
                                        <i class="fas fa-comment-dots me-2 text-info"></i>Message
                                    </label>
                                    <textarea name="message"
                                              rows="5"
                                              class="form-control bg-dark text-light border-secondary py-3"
                                              placeholder="Your message..."
                                              required
                                              style="border-radius: 10px;"></textarea>
                                    <div class="form-line mt-2" style="height: 2px; background: linear-gradient(90deg, #0dcaf0, transparent); width: 0; transition: width 0.3s ease;"></div>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="col-12">
                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-info btn-lg rounded-pill py-3 submit-btn">
                                        <i class="fas fa-paper-plane me-2"></i> Get in Touch
                                        <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Form Note --}}
                            <div class="col-12 text-center mt-3">
                                <p class="text-secondary small mb-0">
                                    <i class="fas fa-clock me-1"></i> I typically respond within 24 hours
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
.contact-info-card, .contact-form-card {
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.contact-info-card:hover, .contact-form-card:hover {
    border-color: rgba(13, 202, 240, 0.3) !important;
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(13, 202, 240, 0.1);
}

.contact-icon {
    width: 100px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, rgba(13, 202, 240, 0.1), rgba(32, 201, 151, 0.1));
    border-radius: 50%;
    margin: 0 auto;
}

.contact-icon-small {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.contact-item:hover .contact-icon-small {
    background-color: rgba(13, 202, 240, 0.2) !important;
    transform: rotate(15deg);
}

.social-link {
    color: #6c757d;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
}

.social-link:hover {
    color: #0dcaf0 !important;
    background: rgba(13, 202, 240, 0.1);
    transform: translateY(-3px);
}

.form-control {
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: rgba(13, 202, 240, 0.5) !important;
    background-color: rgba(13, 202, 240, 0.05) !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.25) !important;
    color: #fff !important;
}

.form-group:focus-within .form-line {
    width: 100% !important;
}

.submit-btn {
    background: linear-gradient(90deg, #0dcaf0, #20c997);
    border: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(13, 202, 240, 0.3);
}

.submit-btn:active {
    transform: translateY(-1px);
}

.submit-btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: all 0.6s ease;
}

.submit-btn:hover::after {
    left: 100%;
}

.contact-details {
    padding: 10px 0;
}

.alert-success {
    background: rgba(32, 201, 151, 0.1);
    border: 1px solid rgba(32, 201, 151, 0.3);
    border-left: 4px solid #20c997;
    color: #d1f7ed;
    border-radius: 10px;
    backdrop-filter: blur(10px);
}

.btn-close-white {
    filter: invert(1) grayscale(100%) brightness(200%);
}

@media (max-width: 768px) {
    .contact-info-card, .contact-form-card {
        margin-bottom: 20px;
    }
    
    .contact-icon {
        width: 80px;
        height: 80px;
    }
    
    .contact-icon-small {
        width: 45px;
        height: 45px;
        padding: 10px !important;
    }
    
    .form-control {
        padding: 12px !important;
    }
}

@media (max-width: 576px) {
    .contact-item {
        flex-direction: column;
        text-align: center;
        margin-bottom: 25px !important;
    }
    
    .contact-icon-small {
        margin: 0 auto 10px !important;
    }
    
    .social-links {
        justify-content: center !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add focus effects to form inputs
    const inputs = document.querySelectorAll('.form-control');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.form-line').style.width = '100%';
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.querySelector('.form-line').style.width = '0';
            }
        });
    });
    
    // Optional: Add form submission animation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('.submit-btn');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
                submitBtn.disabled = true;
            }
        });
    }
});
</script>

{{-- Add Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">