<section id="skills" class="py-5 bg-dark text-light">
    <div class="container">

        {{-- Section Title --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 mb-3">Skills & Expertise</h2>
            <p class="text-info mb-0 fs-5">What I can do</p>
            <div class="mx-auto mt-3" style="width:80px;height:4px;background:linear-gradient(90deg, #0dcaf0, #20c997);border-radius:2px;"></div>
        </div>

        <div class="row g-4">

            @forelse($skills as $category => $items)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 skill-card border-0 shadow-lg">
                        <div class="card-body p-4">
                            
                            {{-- Category Header with Icon --}}
                            <div class="d-flex align-items-center mb-4">
                                <div class="skill-icon bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                    @if($category == 'Certifications')
                                        <i class="fas fa-certificate text-info fs-5"></i>
                                    @elseif($category == 'Data Analysis & BI')
                                        <i class="fas fa-chart-bar text-info fs-5"></i>
                                    @elseif($category == 'Programming & Development')
                                        <i class="fas fa-code text-info fs-5"></i>
                                    @else
                                        <i class="fas fa-cogs text-info fs-5"></i>
                                    @endif
                                </div>
                                <h5 class="card-title text-info mb-0 fw-bold">
                                    {{ $category }}
                                </h5>
                            </div>

                            {{-- Skills as Badges/Tags --}}
                            <div class="skills-tags-container">
                                @foreach($items as $skill)
                                    <span class="skill-badge d-inline-block mb-3 me-2">
                                        {{ $skill->name }}
                                        <i class="fas fa-check-circle ms-2 text-success"></i>
                                    </span>
                                @endforeach
                            </div>

                        </div>
                        
                        {{-- Card Footer --}}
                        <div class="card-footer bg-transparent border-top border-secondary pt-3 pb-3">
                            <small class="text-secondary">
                                <i class="fas fa-star text-warning me-1"></i>
                                {{ count($items) }} skills
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-code-branch text-secondary display-1 mb-3"></i>
                        <h4 class="text-secondary mb-2">No skills available</h4>
                        <p class="text-muted">Skills will be displayed here once added</p>
                    </div>
                </div>
            @endforelse

        </div>
        
        {{-- Optional: Summary Stats --}}
        

    </div>
</section>

<style>
.skill-card {
    background: linear-gradient(145deg, #1a1a1a, #2d2d2d);
    border: 1px solid rgba(13, 202, 240, 0.1) !important;
    transition: all 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
}

.skill-card:hover {
    transform: translateY(-5px);
    border-color: rgba(13, 202, 240, 0.3) !important;
    box-shadow: 0 10px 25px rgba(13, 202, 240, 0.1) !important;
}

.skill-icon {
    transition: all 0.3s ease;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.skill-card:hover .skill-icon {
    background-color: rgba(13, 202, 240, 0.2) !important;
    transform: rotate(15deg);
}

.skill-badge {
    background: rgba(13, 202, 240, 0.1);
    border: 1px solid rgba(13, 202, 240, 0.3);
    border-radius: 20px;
    padding: 8px 16px;
    font-size: 0.9rem;
    color: #f8f9fa;
    transition: all 0.3s ease;
}

.skill-badge:hover {
    background: rgba(13, 202, 240, 0.2);
    border-color: #0dcaf0;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(13, 202, 240, 0.2);
}

.skills-tags-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.stats-card {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(13, 202, 240, 0.1) !important;
}

.stat-number {
    font-size: 2.5rem;
    line-height: 1;
}

.empty-state {
    opacity: 0.7;
}

@media (max-width: 768px) {
    .skill-card {
        margin-bottom: 20px;
    }
    
    .skill-badge {
        padding: 6px 12px;
        font-size: 0.85rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
}
</style>

{{-- Add Font Awesome for icons --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">