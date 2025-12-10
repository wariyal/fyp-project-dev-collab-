<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Project Request - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
                <h2>Appiled Projects Request</h2>
            </div>

            <div class="projects-grid">
                @forelse ($tasks as $task)
           @if($task->status != 'accepted')
                    <div class="project-card">
                        <h3>{{ $task->project->title }}</h3>
                        <div class="project-meta">
                            <div class="meta-item">
                                <i class="fas fa-spinner"></i>
                                @if ($task->status === 'pending')
                                    <span class="status in-progress">Pending</span>
                                @elseif($task->status === 'accepted')
                                    <span class="status submitted">Accepted</span>
                                @elseif($task->status === 'completed')
                                    <span class="status completed">Completed</span>
                                @endif
                            </div>
                             <div class="meta-item">
                                <i class="fas fa-name"></i>
                                <span>Name Project:
                                    {{ $task->project_name }}
                                    </span>
                            </div>
                             <div class="meta-item">
                                <i class="fas fa-name"></i>
                                <span>Description Project:
                                    {{ $task->project_porposal }}
                                    </span>
                            <div class="meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Deadline:
                                    {{ \Carbon\Carbon::parse($task->deadline)->format('M d, Y h:i A') }}</span>
                            </div>
                        </div>
                        <div class="project-actions">
                            @if ($task->status === 'pending')
                                <button class="btn btn-primary">Awaiting Acceptance</button>
                            @elseif($task->status === 'accepted')
                                <button class="btn btn-primary"  type="submit" ><a href="">Work In Progress</a></button>
                          
                            @elseif($task->status === 'completed')
                                <button class="btn btn-primary">View Report</button>
                            @endif
                        </div>
                    </div>
            @endif
                @empty
                    <p>No tasks assigned to you yet.</p>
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
