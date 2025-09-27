<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Projects - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('/assets/css/owner/ownermyprojects.css') }}" />
<style>
    .dashboard-overview {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    .card {
        padding: 20px;
        background: #121212;
        border-radius: 10px;
        box-shadow: 0 2px 5px #2ecc71rti;
        width: 300px;
        cursor: pointer;
    }
    .card h3 { margin-top: 0; }
    .cta-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 12px;
        background: #2ecc71;
        color: #fff;
        border-radius: 5px;
        text-decoration: none;
    }
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        justify-content: center;
        align-items: center;
        z-index: 999;
    }
    .modal-content {
        background: #121212;
        padding: 30px;
        border-radius: 10px;
        width: 400px;
    }
    .close-btn {
        float: right;
        font-size: 24px;
        cursor: pointer;
    }
</style>
</head>
<body class="dark-theme">
     <!-- Mobile Menu Toggle -->
  @include('owner.layout.mobile-toggle')

    <!-- Sidebar -->
   @include('owner.layout.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
           @include('owner.layout.topbar')

        <!-- Button to Open Create Project Form -->
        <button id="createProjectBtn" class="cta-btn" style="margin: 20px;">
            <i class="fas fa-plus"></i> Create a New Project
        </button>

        <!-- Create Project Form (Initially Hidden) -->
        <div class="create-project-section" id="createProjectForm">
            <h3>Create a New Project</h3>
            <form action="{{ url('/owner/addproject') }}" method="POST" class="create-project-form">
                @csrf
                <!-- Project Name -->
                <label for="project-name">Project Name</label>
                <input type="text" id="project-name" name="project_name" required placeholder="Enter project name" />

                <!-- Project Type -->
                    <div class="form-group">
            <label for="project_type">Project Type</label>
            <select id="project_type" name="project_type">
                <option value="">What type of projects interest you?</option>
                <option value="web_dev">Web Development</option>
                <option value="frontend_dev">Frontend Developer</option>
                <option value="backend_dev">Backend Developer</option>
                <option value="fullstack_dev">Full Stack Developer</option>
                <option value="app_dev">App Development</option>
                <option value="game_dev">Games Development</option>
                <option value="ai">Artificial Intelligence</option>
                <option value="blockchain">Blockchain</option>
                <option value="designing">Graphic Designing</option>
            </select>
            @if ($errors->has('project_type'))
                <div class="error">{{ $errors->first('project_type') }}</div>
            @endif
        </div>
                <!-- Project Language -->
                <label for="project-language">Project Language (Optional)</label>
                <input type="text" id="project-language" name="project_language" placeholder="Enter project language" />

                <!-- Project Description -->
                <label for="project-description">Project Description</label>
                <textarea id="project-description" name="project_description" required placeholder="Describe the project..."></textarea>

                <!-- Project Team Members -->
                <label for="project-team">Team Members</label>
                <input type="text" id="project-team" name="project_team" required placeholder="Enter team members (comma separated)" />

                <!-- Project Duration -->
                <label for="project-duration">Project Duration</label>
                <input type="text" id="project-duration" name="project_duration" required placeholder="e.g. 3 months, 6 weeks" />

                <!-- Submit Button -->
                <button type="submit" class="cta-btn">
                    <i class="fas fa-check"></i> Create Project
                </button>
            </form>
        </div>

        <!-- My Projects Section -->
     <div class="dashboard-overview">

        {{-- Modal Overlay --}}
        <div class="modal-overlay" id="projectModal">
            <div class="modal-content">
                <span class="close-btn" onclick="closeModal()">&times;</span>
                <h2>Project Details</h2>
                <div class="modal-body">
                    <div class="detail-row">
                        <span class="detail-label">Project Name:</span>
                        <span class="detail-value" id="modalProjectName"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" id="modalProjectStatus"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Team Members:</span>
                        <span class="detail-value" id="modalProjectTeam"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Description:</span>
                        <span class="detail-value" id="modalProjectDescription"></span>
                    </div>
                </div>
                <div class="modal-actions">
                    <button class="cta-btn" onclick="closeModal()">
                        <i class="fas fa-times"></i> Close
                    </button>
                </div>
            </div>
        </div>

        {{-- Dynamic Project Cards --}}
 @foreach($projects as $project)
<div class="card">
    <h3>{{ $project->project_name }}</h3>
    <p>Status: {{ $project->project_status }}</p>
    <p>Members: {{ $project->project_team }}</p>

    {{-- Manage Project button --}}
    <a href="javascript:void(0);" 
       class="cta-btn"
       onclick="openModal(
         '{{ $project->project_name }}', 
         '{{ $project->project_status }}', 
         '{{ $project->project_team }}', 
         '{{ $project->project_description }}'
       )">
        <i class="fas fa-cog"></i> View Project
    </a>
</div>
@endforeach
        @if($projects->isEmpty())
        <p>No projects found!</p>
        @endif

    </div>
</div>

{{-- Modal Functions --}}

    </div>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.mobile-menu-toggle').classList.toggle('active');
        });

        // Profile dropdown
        document.querySelector('.profile-pic').addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelector('.dropdown-content').classList.toggle('show');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function() {
            const dropdowns = document.querySelectorAll('.dropdown-content');
            dropdowns.forEach(dropdown => {
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            });
        });

        // Create project form toggle
        const createProjectBtn = document.getElementById("createProjectBtn");
        const createProjectForm = document.getElementById("createProjectForm");

        createProjectBtn.addEventListener("click", function() {
            createProjectForm.classList.toggle("active");
        });

        // Modal functions
        function openModal(name, status, team, description) {
            document.getElementById('modalProjectName').textContent = name;
            document.getElementById('modalProjectStatus').textContent = status;
            document.getElementById('modalProjectTeam').textContent = team;
            document.getElementById('modalProjectDescription').textContent = description;
            document.getElementById('projectModal').style.display = 'flex';
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('projectModal').style.display = 'none';
            document.body.classList.remove('modal-open');
            document.body.style.overflow = 'auto';
        }

        // Close modal on outside click
        document.getElementById('projectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
    <script>
    function openModal(name, status, team, description) {
        document.getElementById('modalProjectName').textContent = name;
        document.getElementById('modalProjectStatus').textContent = status;
        document.getElementById('modalProjectTeam').textContent = team;
        document.getElementById('modalProjectDescription').textContent = description;
        document.getElementById('projectModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('projectModal').style.display = 'none';
    }
</script>
</body>
</html>