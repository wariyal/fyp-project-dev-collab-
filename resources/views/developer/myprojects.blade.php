<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('/assets/css/developer/myproject.css') }}">
</head>

<body class="dark-theme">

    <!-- Mobile Toggle -->
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Sidebar -->
    @include('developer.layout.sidebar')

    <!-- Main Content -->
    <main class="main-content">

        <!-- Top Bar -->
        @include('developer.layout.topbar')

        <!-- Project Section -->
        <section class="projects-section">

            <div class="projects-header">
                <h2>My Projects</h2>
            </div>

           <div class="projects-grid">

    @forelse($projects as $project)
        <div class="project-card">

            <!-- Title -->
            <h3>{{ $project->project_name }}</h3>

            <!-- Meta Info -->
            <div class="project-meta">

                <!-- Apply Date -->
                <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>
                        Applied:
                        {{ optional($project->applyprojects->first())->project_apply_date
                            ? \Carbon\Carbon::parse($project->applyprojects->first()->project_apply_date)->format('M d, Y')
                            : 'N/A' }}
                    </span>
                </div>

                <!-- Status -->
                <div class="meta-item">
                    <i class="fas fa-check-circle"></i>
                    <span class="status accepted">Accepted</span>
                </div>

                <!-- Language -->
                <div class="meta-item">
                    <i class="fas fa-code"></i>
                    <span>Language: {{ $project->project_language }}</span>
                </div>

                <!-- Description -->
                <div class="meta-item">
                    <i class="fas fa-align-left"></i>
                    <span>Description: {{ $project->project_description }}</span>
                </div>

                <!-- Timing -->
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span>Timing: {{ $project->project_duration }}</span>
                </div>

            </div>

        </div>
    @empty
        <p>No projects assigned yet.</p>
    @endforelse

</div>


        </section>

    </main>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');

            toggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                toggle.classList.toggle('active');

                const icon = toggle.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });
        });
    </script>

    <script>
        // Profile dropdown
        document.addEventListener('DOMContentLoaded', function() {
            const pic = document.querySelector('.profile-pic');
            const dropdown = document.querySelector('.dropdown-content');

            pic.addEventListener('click', function(e) {
                dropdown.classList.toggle('show');
                e.stopPropagation();
            });

            document.addEventListener('click', function(e) {
                if (!pic.contains(e.target)) dropdown.classList.remove('show');
            });
        });
    </script>

</body>

</html>
