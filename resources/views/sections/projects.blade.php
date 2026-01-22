@php
    use Illuminate\Support\Str;
    $projectCount = count($projects);
@endphp

<section id="projects" class="py-5 bg-dark text-light">
    <div class="container">

        {{-- Title --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 mb-3">Projects</h2>
            <p class="text-info mb-0 fs-5">Some of my work</p>
            <div class="mx-auto mt-3"
                 style="width:80px;height:4px;background:linear-gradient(90deg,#0dcaf0,#20c997);border-radius:2px;">
            </div>
        </div>

        {{-- Projects Grid --}}
        <div class="row g-4">

            @foreach($projects as $index => $project)
                <div class="col-lg-4 col-md-6 project-item {{ $index >= 3 ? 'd-none extra-project' : '' }}">

                    <div class="card project-card h-100 border-0 shadow-lg overflow-hidden">

                        {{-- Image --}}
                        <div class="project-image-container">
                            <img src="{{ asset('storage/' . $project->image) }}"
                                 class="project-img"
                                 alt="{{ $project->title }}">
                        </div>

                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-2 text-light">
                                {{ $project->title }}
                            </h5>

                            {{-- Short Description --}}
                            <p class="text-light small mb-2">
                                {{ Str::limit($project->description, 100) }}
                            </p>

                            {{-- View More --}}
                            @if(strlen($project->description) > 100)
                                <button class="btn btn-sm btn-link text-info p-0"
                                        data-bs-toggle="modal"
                                        data-bs-target="#projectModal{{ $project->id }}">
                                    View more
                                </button>
                            @endif

                            {{-- Technologies --}}
                            <div class="mt-3">
                                <span class="text-info fw-medium">Technologies:</span>
                                <div class="technologies-list mt-1">
                                    {{ $project->technologies }}
                                </div>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="card-footer bg-transparent border-top border-secondary text-secondary small">
                            <i class="far fa-calendar me-1"></i>
                            {{ \Carbon\Carbon::parse($project->created_at)->format('M Y') }}
                        </div>
                    </div>
                </div>

                {{-- MODAL --}}
                <div class="modal fade" id="projectModal{{ $project->id }}" tabindex="-1">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content bg-dark text-light">

                            <div class="modal-header border-secondary">
                                <h5 class="modal-title fw-bold">
                                    {{ $project->title }}
                                </h5>
                                <button type="button"
                                        class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     class="img-fluid rounded mb-4"
                                     alt="{{ $project->title }}">

                                <h6 class="text-info mb-2">Description</h6>
                                <p style="white-space: pre-line;">
                                    {{ $project->description }}
                                </p>

                                <h6 class="text-info mt-4 mb-2">Technologies</h6>
                                <div class="technologies-list">
                                    {{ $project->technologies }}
                                </div>

                                <p class="text-secondary small mt-3">
                                    <i class="far fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($project->created_at)->format('M Y') }}
                                </p>
                            </div>

                            <div class="modal-footer border-secondary">
                                <button class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- View All / Show Less --}}
        @if($projectCount > 3)
        <div class="text-center mt-5">
            <button id="viewAllProjects"
                    class="btn btn-outline-info btn-lg rounded-pill px-5">
                <i class="fas fa-eye me-2"></i> View All Projects
            </button>

            <button id="showLessProjects"
                    class="btn btn-outline-secondary btn-lg rounded-pill px-5 d-none mt-3">
                <i class="fas fa-eye-slash me-2"></i> Show Less
            </button>
        </div>
        @endif

    </div>
</section>

{{-- STYLE --}}
<style>
.project-card {
    background: linear-gradient(145deg,#1a1a1a,#2c2c2c);
    border-radius: 16px;
    transition: all .3s ease;
}
.project-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 30px rgba(13,202,240,.15);
}
.project-image-container {
    height: 200px;
    overflow: hidden;
}
.project-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.technologies-list {
    background: rgba(255,255,255,.05);
    padding: 8px 12px;
    border-radius: 8px;
    border-left: 3px solid #0dcaf0;
    font-size: .9rem;
    color: #f8f9fa;
}
</style>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const viewAllBtn = document.getElementById('viewAllProjects');
    const showLessBtn = document.getElementById('showLessProjects');
    const extraProjects = document.querySelectorAll('.extra-project');

    if (viewAllBtn) {
        viewAllBtn.addEventListener('click', function () {
            extraProjects.forEach(project => {
                project.classList.remove('d-none');
            });
            viewAllBtn.classList.add('d-none');
            showLessBtn.classList.remove('d-none');
        });
    }

    if (showLessBtn) {
        showLessBtn.addEventListener('click', function () {
            extraProjects.forEach(project => {
                project.classList.add('d-none');
            });
            showLessBtn.classList.add('d-none');
            viewAllBtn.classList.remove('d-none');

            document.getElementById('projects')
                .scrollIntoView({ behavior: 'smooth' });
        });
    }

});
</script>

{{-- ICONS & BOOTSTRAP --}}
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
