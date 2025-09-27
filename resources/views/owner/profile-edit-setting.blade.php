<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/owner/ownersetting.css') }}">
</head>

<body>
    <!-- Flash Messages Container -->
    @if (session('success'))
        <div class="flash-message flash-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <span class="close-flash" onclick="this.parentElement.remove()">&times;</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flash-message flash-error">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
            <span class="close-flash" onclick="this.parentElement.remove()">&times;</span>
        </div>
    @endif

    <!-- Sidebar -->
    @include('owner.layout.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
            @include('owner.layout.topbar')
        <!-- Profile Settings Form -->
        <div class="settings-section">
            <h2><i class="fas fa-user-edit"></i> Profile Settings</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="settings-card">
                <form action="{{ url('/owner/update/store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="id" name="id" value="{{ $user->id }}">

                    <div class="form-grid">
                        <!-- Personal Info -->
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name"
                                value="{{ $user->name }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email"
                                value="{{ $user->email }}" required>
                        </div>

                        <!-- Skills -->
                        <div class="form-group">
                            <label for="skill">Primary Skill</label>
                            <input type="text" id="skill" name="skill"
                                placeholder="e.g. Web Development, UI/UX Design" value="{{ $user->skill }}">
                        </div>

                        <div class="form-group">
                            <label for="experience_level">Experience Level</label>
                            <select id="experience_level" name="experience_level" required>
                                <option value="">Select your experience level</option>
                                <option value="beginner" @if ($user->experience_level === 'beginner') selected @endif>Beginner
                                </option>
                                <option value="intermediate" @if ($user->experience_level === 'intermediate') selected @endif>
                                    Intermediate</option>
                                <option value="advanced" @if ($user->experience_level === 'advanced') selected @endif>Advanced
                                </option>
                                <option value="expert" @if ($user->experience_level === 'expert') selected @endif>Expert</option>
                            </select>
                        </div>

                        <!-- Social Links -->
                        <div class="form-group">
                            <label for="github_link">GitHub Profile</label>
                            <input type="url" id="github_link" name="github_link"
                                placeholder="https://github.com/yourusername" value="{{ $user->github_link }}">
                        </div>

                        <div class="form-group">
                            <label for="linkedin_link">LinkedIn Profile</label>
                            <input type="url" id="linkedin_link" name="linkedin_link"
                                placeholder="https://linkedin.com/in/yourprofile" value="{{ $user->linkedin_link }}">
                        </div>

                        <!-- Bio -->
                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea id="bio" name="bio" placeholder="Tell us about yourself, your skills, and experience">{{ $user->bio }}</textarea>
                        </div>

                        <!-- Project Type -->
                        <div class="form-group">
                            <label for="role">Project Type</label>
                            <select id="role" name="project_type" required>
                                <option value="">Select your project type</option>
                                <option value="web_dev" @if ($user->project_type === 'web_dev') selected @endif>Web
                                    Development</option>
                                <option value="frontend_dev" @if ($user->project_type === 'frontend_dev') selected @endif>Frontend
                                    Developer</option>
                                <option value="backend_dev" @if ($user->project_type === 'backend_dev') selected @endif>Backend
                                    Developer</option>
                                <option value="fullstack_dev" @if ($user->project_type === 'fullstack_dev') selected @endif>Full
                                    Stack Developer</option>
                                <option value="app_dev" @if ($user->project_type === 'app_dev') selected @endif>App
                                    Development</option>
                                <option value="game_dev" @if ($user->project_type === 'game_dev') selected @endif>Games
                                    Development</option>
                                <option value="ai" @if ($user->project_type === 'ai') selected @endif>Artificial
                                    Intelligence</option>
                                <option value="blockchain" @if ($user->project_type === 'blockchain') selected @endif>
                                    Blockchain</option>
                                <option value="designing" @if ($user->project_type === 'designing') selected @endif>Graphic
                                    Designing</option>
                            </select>
                        </div>

                        {{-- <!-- Account Type -->
                        <div class="form-group">
                            <label>Account Type</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="role" value="Contributor"
                                        @if ($user->role === 'Contributor') checked @endif>
                                    <span>Contributor</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="role" value="owner"
                                        @if ($user->role === 'owner') checked @endif>
                                    <span>Owner</span>
                                </label>
                            </div>
                        </div> --}}

                        <!-- Profile Image -->
                        <div class="profile-image-section">
                            <div class="profile-image-upload">
                                <div class="profile-image-preview">
                                    @if ($user->image)
                                        <img src="{{ url('images/' . $user->image) }}" alt="Profile Image"
                                            id="profilePreview">
                                    @else
                                        <span id="profileInitial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        <img src="" alt="Profile Image" id="profilePreview"
                                            style="display: none;">
                                    @endif
                                </div>
                                <label class="upload-btn">
                                    <input type="file" id="image" name="image" accept="image/*">
                                    <i class="fas fa-camera"></i> Change Photo
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="submit-section">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Profile image preview functionality
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('profilePreview');
            const initial = document.getElementById('profileInitial');

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (initial) initial.style.display = 'none';
                }

                reader.readAsDataURL(file);
            } else {
                if (preview) preview.style.display = 'none';
                if (initial) initial.style.display = 'flex';
            }
        });

        // Auto-close flash messages after 5 seconds
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(msg => {
                msg.style.display = 'none';
            });
        }, 5000);

        // Add animation to form elements when they come into view
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });

            document.querySelectorAll('.form-group, .profile-image-section').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.4s ease';
                observer.observe(el);
            });
        });
    </script>
</body>

</html>
