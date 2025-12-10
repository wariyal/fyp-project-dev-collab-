<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apply to Projects - DevCollab</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ url('/assets/css/developer/apply-project.css') }}">
</head>
<body class="dark-theme">

  <!-- Mobile Menu Toggle -->
  <div class="mobile-menu-toggle">
    <i class="fas fa-bars"></i>
  </div>

  <!-- Sidebar -->
  @include('developer.layout.sidebar')

  <!-- Main Content -->
  <div class="main-content">
    <!-- Top Bar -->
  @include('developer.layout.topbar')

    <!-- Projects Grid -->
    <div class="dashboard-overview">
      <!-- Dynamic Project Cards -->
      @forelse ($projects as $projectitem)
      <div class="card">
        <h3>{{ $projectitem->project_name }}</h3>
        <div class="project-meta">
           <span><i class="fas fa-laptop"></i> {{ $projectitem->project_type }}</span>
           <span><i class="fas fa-code"></i> {{ $projectitem->project_language }}</span>
           <span><i class="fas fa-clock"></i> {{ $projectitem->project_duration }}</span>
           <span><i class="fas fa-users"></i> {{ $projectitem->project_team }}</span>
        </div>
        <p>{{ $projectitem->project_description }}</p>
        <a href="{{ url('/developer/applyproject', $projectitem->id) }}" class="cta-btn">
          <i class="fas fa-paper-plane"></i> Apply Now
        </a>
      </div>
      @empty
      <p>No projects available for your selected type ({{ auth()->user()->project_type ?? 'Not selected' }}).</p>
      @endforelse
    </div>
  </div>

  <script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
      const menuToggle = document.querySelector('.mobile-menu-toggle');
      const sidebar = document.querySelector('.sidebar');
      
      menuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
      });

      document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768 && 
            !sidebar.contains(event.target) && 
            !menuToggle.contains(event.target)) {
          sidebar.classList.remove('active');
        }
      });

      function checkScreenSize() {
        if (window.innerWidth <= 768) {
          menuToggle.style.display = 'flex';
        } else {
          menuToggle.style.display = 'none';
          sidebar.classList.remove('active');
        }
      }

      checkScreenSize();
      window.addEventListener('resize', checkScreenSize);
    });
  </script>
  <script>
document.addEventListener('DOMContentLoaded', function () {
    const profilePic = document.querySelector('.profile-pic');
    const dropdown = document.querySelector('.dropdown-content');

    profilePic.addEventListener('click', function (e) {
        dropdown.classList.toggle('show');
        e.stopPropagation();
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!profilePic.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });
});
</script>

</body>
</html>
