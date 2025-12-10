<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contributor Dashboard - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('/assets/css/developer/contributordashboard.css') }}" />
</head>

<body class="dark-theme">
    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Sidebar -->
    @include('developer.layout.sidebar')

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Bar -->
        @include('developer.layout.topbar')
        <!-- Dashboard Overview -->
        <div class="dashboard-overview">
            <!-- Projects Overview -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-project-diagram"></i></div>
                <h3>Your Projects</h3>
                <div class="card-value">{{ $activeProjectsCount }}</div>
                <p>Active projects you're contributing to</p>
                <p>Completed: {{ $completedProjectsCount }} | Pending: {{ $pendingProjectsCount }}</p>
                <a href="{{ url('/developer/myproject') }}" class="cta-btn">View My Projects <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Apply Requests -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-envelope-open"></i></div>
                <h3>Project Requests</h3>
                <div class="card-value">{{ $applyRequestsTotal }}</div>
                <p>Pending: {{ $applyRequestsPending }} | Accepted: {{ $applyRequestsAccepted }} | Rejected:
                    {{ $applyRequestsRejected }}</p>
                <a href="{{ url('/developer/apply/project/request') }}" class="cta-btn">View Requests <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Task Stats -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-tasks"></i></div>
                <h3>Your Tasks</h3>
                <div class="card-value">{{ $totalTasks }}</div>
                <p>Pending: {{ $pendingTasks }} | Completed: {{ $completedTasks }}</p>
                <a href="{{ url('/developer/mytask') }}" class="cta-btn">View Tasks <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Recommended -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-lightbulb"></i></div>
                <h3>Recommended</h3>
                <div class="card-value">{{ $recommendedProjectsCount }}</div>
                <p>Projects matching your type/skills</p>
                <a href="{{ url('/developer/projects') }}" class="cta-btn">Explore Now <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Skills Progress -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Skills Progress</h3>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress" style="width: {{ $skillProgress }}%;"></div>
                    </div>
                    <span class="progress-text">{{ $skillProgress }}% Complete</span>
                </div>
                <p>Keep going! You're improving.</p>
                <a href="{{ url('/developer/notifications') }}" class="cta-btn">View Skills <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Upcoming Deadlines -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
                <h3>Upcoming Deadlines</h3>
                <ul class="milestones">
                    @forelse($upcomingDeadlines as $task)
                        <li>
                            <span class="milestone-name">{{ $task->title }}</span>
                            <span class="contributor-tasks">
                                Deadline: {{ optional($task->deadline)->format('d M Y') ?? 'N/A' }}
                            </span>

                        </li>
                    @empty
                        <li>No upcoming deadlines</li>
                    @endforelse
                </ul>
                <a href="{{ url('/developer/mytask') }}" class="cta-btn">View All Tasks <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Feedback -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-comment-alt"></i></div>
                <h3>Latest Feedback</h3>
                <ul class="feedback-list">
                    @forelse($feedbacks as $fb)
                        <li>
                            <i class="fas fa-quote-left"></i>
                            {{ $fb->feedback_text }}
                            <br>
                            <small>- {{ $fb->owner->name ?? 'Owner' }}</small>
                            <div>
                                @for ($i = 1; $i <= $fb->rating; $i++)
                                    <i class="fas fa-star"></i>
                                @endfor
                            </div>
                        </li>
                    @empty
                        <li>No feedback yet</li>
                    @endforelse
                </ul>
                <a href="{{ url('/developer/notifications') }}" class="cta-btn">View All Feedback <i
                        class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Certificates -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-medal"></i></div>
                <h3>Certificates</h3>
                <div class="card-value">{{ $certificatesTotal }}</div>
                <p>Pending: {{ $certificatesPending }} | Approved: {{ $certificatesApproved }} | Rejected:
                    {{ $certificatesRejected }}</p>
                <a href="{{ url('/developer/certificate') }}" class="cta-btn">View Certificates <i
                        class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');

            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                menuToggle.classList.toggle('active');
            });

            // Profile dropdown functionality
            const profileDropdown = document.querySelector('.profile-dropdown');
            const dropdownContent = document.querySelector('.dropdown-content');

            profileDropdown.addEventListener('click', function() {
                dropdownContent.classList.toggle('show');
            });

            // Close dropdown when clicking outside
            window.addEventListener('click', function(event) {
                if (!event.target.matches('.profile-pic') && !event.target.matches('.profile-dropdown')) {
                    if (dropdownContent.classList.contains('show')) {
                        dropdownContent.classList.remove('show');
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
