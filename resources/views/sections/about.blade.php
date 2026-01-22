<section id="about" class="py-3 bg-dark text-light">
    <div class="container">
        
        {{-- Large Title --}}
        <div class="text-center mb-4">
            <h1 class="fw-bold display-4 mb-2">About Me</h1>
            <p class="text-info fs-4">Second-Year Student in Data Science & Software Engineering
</p>
            <div class="mx-auto mt-2" style="width:100px;height:4px;background:#0dcaf0;border-radius:2px;"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card about-card bg-black text-light border-0 shadow-lg">
                    <div class="card-body p-4 p-lg-5">
                        
                        {{-- Main Content --}}
                        <div class="about-content">
                            <h3 class="text-info mb-4">Hi, I'm <span class="text-light">Taher Ghrab</span></h3>
                            
                            <div class="content-section mb-4">
                                <p class="text-light mb-3">
                                    I’m a second-year Master’s student in Data Science and a second-year Software Engineering student, with a strong interest in building data-driven and scalable software solutions. My academic journey has allowed me to combine data analytics, machine learning fundamentals, and modern software development practices.
                                </p>
                                
                                <p class="text-light mb-4">
                                    I have hands-on experience working on web and data projects, where I focus on transforming raw data into meaningful insights and implementing practical solutions using clean, well-structured code.
                                </p>
                                
                                {{-- Divider --}}
                                <div class="divider my-4" style="height:1px;background:rgba(255,255,255,0.1);"></div>
                                
                                {{-- Highlights --}}
                                <div class="highlights-section">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="highlight-item d-flex align-items-center p-3 rounded-3">
                                                <div class="highlight-icon bg-info bg-opacity-10 p-2 rounded-circle me-3">
                                                    <i class="fas fa-university text-info"></i>
                                                </div>
                                                <span class="text-light">Master’s in Data Science</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="highlight-item d-flex align-items-center p-3 rounded-3">
                                                <div class="highlight-icon bg-info bg-opacity-10 p-2 rounded-circle me-3">
                                                    <i class="fas fa-database text-info"></i>
                                                </div>
                                                <span class="text-light">Data-Driven Problem Solving</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="highlight-item d-flex align-items-center p-3 rounded-3">
                                                <div class="highlight-icon bg-info bg-opacity-10 p-2 rounded-circle me-3">
                                                    <i class="fas fa-chart-line text-info"></i>
                                                </div>
                                                <span class="text-light">Data Analytics & Machine Learning</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="highlight-item d-flex align-items-center p-3 rounded-3">
                                                <div class="highlight-icon bg-info bg-opacity-10 p-2 rounded-circle me-3">
                                                    <i class="fas fa-code text-info"></i>
                                                </div>
                                                <span class="text-light">Full-Stack Development</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Divider --}}
                                <div class="divider my-4" style="height:1px;background:rgba(255,255,255,0.1);"></div>
                                
                                {{-- Buttons --}}
                                <div class="buttons-section text-center">
                                    <a href="#contact" class="btn btn-info btn-lg rounded-pill px-4 me-3">
                                        <i class="fas fa-envelope me-2"></i> Contact Me
                                    </a>
                                    <a href="#projects" class="btn btn-outline-info btn-lg rounded-pill px-4">
                                        <i class="fas fa-code me-2"></i> View Projects
                                    </a>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
/* Reduce spacing between sections */
#about {
    padding-top: 1.5rem !important;
    padding-bottom: 1.5rem !important;
    margin-top: -2rem !important;
}

/* Match project card style */
.about-card {
    background: linear-gradient(145deg, #1a1a1a, #2d2d2d) !important;
    border: 1px solid rgba(13, 202, 240, 0.1) !important;
    border-radius: 15px !important;
    transition: all 0.3s ease;
}

.about-card:hover {
    border-color: rgba(13, 202, 240, 0.3) !important;
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(13, 202, 240, 0.1) !important;
}

/* Larger title */
h1.display-4 {
    font-size: 3.5rem;
    background: linear-gradient(90deg, #fff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Highlight items */
.highlight-item {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.highlight-item:hover {
    background: rgba(13, 202, 240, 0.1);
    border-color: rgba(13, 202, 240, 0.3);
    transform: translateY(-3px);
}

.highlight-icon {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Buttons */
.btn-info {
    background: linear-gradient(90deg, #0dcaf0, #20c997);
    border: none;
    transition: all 0.3s ease;
}

.btn-info:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(13, 202, 240, 0.3);
}

.btn-outline-info {
    border-width: 2px;
    transition: all 0.3s ease;
}

.btn-outline-info:hover {
    background-color: rgba(13, 202, 240, 0.1);
    border-color: #20c997;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(13, 202, 240, 0.2);
}

/* Content styling */
.content-section p {
    font-size: 1.1rem;
    line-height: 1.6;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    #about {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
        margin-top: -1.5rem !important;
    }
    
    h1.display-4 {
        font-size: 2.5rem;
    }
    
    .about-card {
        margin: 0 10px;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
    
    .btn-lg {
        padding: 0.75rem 1.5rem !important;
        font-size: 1rem;
    }
    
    .buttons-section .btn {
        margin-bottom: 10px;
        margin-right: 0 !important;
        display: block;
        width: 100%;
    }
    
    .buttons-section .btn:first-child {
        margin-right: 0;
    }
}

@media (max-width: 576px) {
    h1.display-4 {
        font-size: 2rem;
    }
    
    .text-info.fs-4 {
        font-size: 1.2rem !important;
    }
    
    .content-section p {
        font-size: 1rem;
    }
    
    .highlight-item {
        padding: 0.75rem !important;
    }
    
    .highlight-icon {
        width: 35px;
        height: 35px;
    }
}

/* Add this to your main CSS to reduce all section spacing */
section {
    padding-top: 2.5rem !important;
    padding-bottom: 2.5rem !important;
}
</style>

{{-- Add Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">