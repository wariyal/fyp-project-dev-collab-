<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Projects - DevCollab</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="{{ url('/assets/css/developer/myproject.css') }}">
</head>
<body class="dark-theme">
  <div class="mobile-menu-toggle">
    <i class="fas fa-bars"></i>
  </div>

  <!-- Sidebar -->
@include('developer.layout.sidebar')

  <!-- Main Content -->
  <main class="main-content">
    <!-- Top Bar -->
    @include('developer.layout.topbar')

    <!-- Projects Section -->
    <section class="projects-section">
      <div class="projects-header">
        <h2>My Projects</h2>
        <div class="projects-actions">
          <button class="btn btn-outline">
            <i class="fas fa-filter"></i> Filter
          </button>
          <button class="btn btn-outline">
            <i class="fas fa-plus"></i> New Project
          </button>
        </div>
      </div>
<div class="projects-grid">
  @forelse($projects as $project)
    <div class="project-card">
      <h3>{{ $project->project_name }}</h3>

      <div class="project-meta">
        <div class="meta-item">
          <i class="fas fa-calendar-alt"></i>
          <span>Applied: 
            {{ optional($project->applyprojects->first())->project_apply_date
                ? \Carbon\Carbon::parse($project->applyprojects->first()->project_apply_date)->format('M d, Y') 
                : 'N/A' }}
          </span>
        </div>

        <div class="meta-item">
          <i class="fas fa-check-circle"></i>
          <span class="status accepted">Accepted</span>
        </div>

        <div class="meta-item">
          <i class="fas fa-tag"></i>
          <span>{{ $project->project_language }}</span>
        </div>
      </div>

      <div class="project-actions">
        <a href="" class="btn btn-primary">
          <i class="fas fa-eye"></i> View Details
        </a>
      </div>
    </div>
  @empty
    <p>No projects assigned yet.</p>
  @endforelse
</div>


    </section>
  </main>
  <script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
      const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
      const sidebar = document.querySelector('.sidebar');
      
      mobileMenuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        mobileMenuToggle.classList.toggle('active');
        
        // Change icon based on state
        const icon = mobileMenuToggle.querySelector('i');
        if (sidebar.classList.contains('active')) {
          icon.classList.remove('fa-bars');
          icon.classList.add('fa-times');
        } else {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      });
      
      // Close sidebar when clicking outside on mobile
      document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
          const isClickInsideSidebar = sidebar.contains(event.target);
          const isClickOnToggle = mobileMenuToggle.contains(event.target);
          
          if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            const icon = mobileMenuToggle.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
          }
        }
      });
    });
  </script>
</body>
</html>