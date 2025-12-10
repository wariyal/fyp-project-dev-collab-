<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Profile - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/developer/profile.css') }}">
</head>
<body>
    <!-- Sidebar -->
    @include('developer.layout.sidebar')
    <!-- Top Bar -->
      

    <!-- Main Content -->
    <div class="main-content">
        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header">
                <h1>User Profile</h1>
            </div>

            @if (Auth::check())
                <div class="profile-content">
                    <div class="profile-image">
                        <img src="{{ url('images/' . $user->image) }}" alt="Profile Image" class="profile-img">
                        <div class="social-links mt-3">
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>

                    <div class="profile-info">
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value">{{ $user->name }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Email Address</span>
                            <span class="info-value">{{ $user->email }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Primary Skill</span>
                            <span class="info-value">{{ $user->skill }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Experience Level</span>
                            <span class="info-value">{{ $user->experience_level }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Project Type</span>
                            <span class="info-value">{{ $user->project_type }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">User Role</span>
                            <span class="info-value">{{ $user->role }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Account Status</span>
                            <span class="info-value">
                                @if ($user->status)
                                    <p class="status-active">Active</p>
                                @else
                                    <p class="status-inactive">Inactive</p>
                                @endif
                            </span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Bio</span>
                            <span class="info-value">{{ $user->bio ?: 'No bio available' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Profile Link</span>
                            <span class="info-value">
                                @if ($user->linkedin_link)
                                    <a href="{{ $user->linkedin_link }}" target="_blank"
                                        style="color: var(--primary-color); text-decoration: none;">
                                        {{ $user->linkedin_link }}
                                    </a>
                                @else
                                    Not provided
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="button-container">
                    <a href="{{ url('/developer/profile/edit', $user->id) }}" class="action-btn update-btn">
                        <i class="fas fa-user-edit"></i> Update Profile
                    </a>
                    <a href="{{ url('/developer/dashboard') }}" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            @else
                <div class="no-profile-message">
                    <h3>Profile Access Required</h3>
                    <p>Please login to view your profile details</p>
                    <a href="{{ url('/') }}" class="action-btn login-btn">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Simple animation for notification bell
        document.querySelector('.notification').addEventListener('click', function() {
            this.style.transform = 'rotate(15deg)';
            setTimeout(() => {
                this.style.transform = 'rotate(-15deg)';
                setTimeout(() => {
                    this.style.transform = 'rotate(0)';
                }, 200);
            }, 200);
        });

        // Responsive adjustments
        function handleResize() {
            const sidebar = document.querySelector('.sidebar');
            const topBar = document.querySelector('.top-bar');
            const mainContent = document.querySelector('.main-content');

            if (window.innerWidth <= 768) {
                sidebar.classList.add('collapsed');
                topBar.classList.add('collapsed');
                mainContent.classList.add('collapsed');
            } else {
                sidebar.classList.remove('collapsed');
                topBar.classList.remove('collapsed');
                mainContent.classList.remove('collapsed');
            }
        }

        window.addEventListener('resize', handleResize);
        document.addEventListener('DOMContentLoaded', handleResize);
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
