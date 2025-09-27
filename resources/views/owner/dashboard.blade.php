<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Project Owner Dashboard - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('/assets/css/owner/projectownerdashboard.css') }}" />
</head>

<body class="dark-theme">
    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
    <!-- Sidebar -->
    @include('owner.layout.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
          @include('owner.layout.topbar')
        <!-- Dashboard Overview -->
        <!-- Projects -->
        <div class="dashboard-overview">
            <div class="card">
                <div class="card-icon"><i class="fas fa-project-diagram"></i></div>
                <h3>Total Projects</h3>
                <p class="card-value">{{ $countprojects }}</p>
                <p>✅ {{ $countcompleteProjects }} Completed | ⏳ {{ $countpendingProjects }} Pending</p>
                <a href="{{ url('/owner/projects') }}" class="cta-btn">View Projects</a>
            </div>

            <!-- Pending Applications -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-file-alt"></i></div>
                <h3>Pending Applications</h3>
                <p class="card-value">{{ $pendingApplications }}</p>
                <a href="{{ url('/owner/application') }}" class="cta-btn">Application Review</a>
            </div>

            <!-- Team Members -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <h3>Active Team Members</h3>
                <p class="card-value">{{ $activeTeamMembers }}</p>
                <a href="{{ url('/owner/team') }}" class="cta-btn">View Team</a>
            </div>

            <!-- Tasks -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-tasks"></i></div>
                <h3>Tasks Overview</h3>
                <p class="card-value">{{ $totalTasks }} Tasks | {{ $completedTasks }} Completed</p>
                <div class="progress-container">
                    <div class="pogress-bar">
                        <div class="progress" style="width: {{ $taskProgress }}%;"></div>
                    </div>
                    <span class="progress-text">{{ $taskProgress }}% Complete</span>
                    <a href="{{ url('/owner/tasks') }}" class="cta-btn">View Task</a>

                </div>
            </div>

            <!-- Certificates -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-certificate"></i></div>
                <h3>Certificates</h3>
                <p>Pending: {{ $pendingCertificates }}</p>
                <p>Approved: {{ $approvedCertificates }}</p>
                <p>Rejected: {{ $rejectedCertificates }}</p>
                <a href="{{ url('/owner/certificate') }}" class="cta-btn">Manage Certificates</a>
            </div>

            <!-- Feedback -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-comment-dots"></i></div>
                <h3>Feedback Summary</h3>
                <ul class="feedback-list">
                    @forelse($latestFeedbacks as $feedback)
                        <li>
                            <i class="fas fa-quote-left"></i> {{ $feedback->feedback }}
                            (⭐ {{ $feedback->rating }})
                            <i class="fas fa-quote-right"></i>
                        </li>
                    @empty
                        <li>No feedback yet.</li>
                    @endforelse
                </ul>
                <a href="{{ url('/owner/feedback') }}" class="cta-btn">Read More</a>
            </div>

            <!-- Latest Tasks -->
            <div class="card">
                <div class="card-icon"><i class="fas fa-clock"></i></div>
                <h3>Latest Assigned Tasks</h3>
                <ul class="contributors">
                    @foreach ($latestTasks as $task)
                        <li>
                            <span class="contributor-name">{{ $task->title }}</span>
                            <span class="contributor-tasks">
                                Deadline: {{ optional($task->deadline)->format('d M Y') ?? 'N/A' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ url('/owner/tasks') }}" class="cta-btn">See All Tasks</a>
            </div>
        </div>
    </div>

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
    </script>
</body>

</html>
