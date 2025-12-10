<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - DevCollab</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/developer/profile-edit-setting.css') }}">
</head>

<body>

    <!-- Flash Messages -->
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

    <div class="main-content">

        <!-- Top Bar -->
        @include('developer.layout.topbar')

        <!-- Profile Settings -->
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
                <form action="{{ url('/user/update/store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" id="id" name="id" value="{{ $user->id }}">

                    <div class="form-grid">

                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ $user->name }}"
                                placeholder="Enter your full name" required>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ $user->email }}"
                                placeholder="Enter your email" required>
                        </div>

                        <!-- Skill -->
                        <div class="form-group">
                            <label for="skill">Primary Skill</label>
                            <input type="text" id="skill" name="skill" value="{{ $user->skill }}"
                                placeholder="e.g. Web Development, UI/UX Design">
                        </div>

                        <!-- Experience Level -->
                        <div class="form-group">
                            <label for="experience_level">Experience Level</label>
                            <select id="experience_level" name="experience_level" required>
                                <option value="">Select your experience level</option>
                                <option value="beginner" {{ $user->experience_level === 'beginner' ? 'selected' : '' }}>Beginner</option>
                                <option value="intermediate" {{ $user->experience_level === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                <option value="advanced" {{ $user->experience_level === 'advanced' ? 'selected' : '' }}>Advanced</option>
                                <option value="expert" {{ $user->experience_level === 'expert' ? 'selected' : '' }}>Expert</option>
                            </select>
                        </div>

                        <!-- GitHub -->
                        <div class="form-group">
                            <label for="github_link">GitHub Profile</label>
                            <input type="url" id="github_link" name="github_link"
                                value="{{ $user->github_link }}"
                                placeholder="https://github.com/yourusername">
                        </div>

                        <!-- LinkedIn -->
                        <div class="form-group">
                            <label for="linkedin_link">LinkedIn Profile</label>
                            <input type="url" id="linkedin_link" name="linkedin_link"
                                value="{{ $user->linkedin_link }}"
                                placeholder="https://linkedin.com/in/yourprofile">
                        </div>

                        <!-- Bio -->
                        <div class="form-group bio-group">
                            <label for="bio">Bio</label>
                            <textarea id="bio" name="bio" placeholder="Tell us about yourself, your skills, and experience">{{ $user->bio }}</textarea>
                        </div>

                        <!-- Project Type -->
                        <div class="form-group">
                            <label for="role">Project Type</label>
                            <select id="role" name="project_type" required>
                                <option value="">Select your project type</option>

                                @php
                                    $types = [
                                        'web_dev' => 'Web Development',
                                        'frontend_dev' => 'Frontend Developer',
                                        'backend_dev' => 'Backend Developer',
                                        'fullstack_dev' => 'Full Stack Developer',
                                        'app_dev' => 'App Development',
                                        'game_dev' => 'Games Development',
                                        'ai' => 'Artificial Intelligence',
                                        'blockchain' => 'Blockchain',
                                        'designing' => 'Graphic Designing',
                                    ];
                                @endphp

                                @foreach ($types as $key => $value)
                                    <option value="{{ $key }}" {{ $user->project_type === $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Account Type -->
                        <div class="form-group">
                            <label>Account Type</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="role" value="Contributor"
                                        {{ $user->role === 'Contributor' ? 'checked' : '' }}>
                                    <span>Contributor</span>
                                </label>

                                <label class="radio-option">
                                    <input type="radio" name="role" value="owner"
                                        {{ $user->role === 'owner' ? 'checked' : '' }}>
                                    <span>Owner</span>
                                </label>
                            </div>
                        </div>

                        <!-- Profile Image -->
                        <div class="profile-image-section">
                            <div class="profile-image-upload">
                                <div class="profile-image-preview">
                                    @if ($user->image)
                                        <img src="{{ url('images/' . $user->image) }}" id="profilePreview"
                                            alt="Profile Image">
                                    @else
                                        <span id="profileInitial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        <img id="profilePreview" style="display: none;">
                                    @endif
                                </div>

                                <label class="upload-btn">
                                    <input type="file" id="image" name="image" accept="image/*">
                                    <i class="fas fa-camera"></i> Change Photo
                                </label>
                            </div>
                        </div>

                        <!-- Submit -->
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

    <!-- Scripts -->
    <script>
        // Image Preview
        document.querySelector('input[type="file"]').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('profilePreview');
            const initial = document.getElementById('profileInitial');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (initial) initial.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });

        // Flash Auto Hide
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(msg => msg.style.display = 'none');
        }, 5000);

        // Smooth Fade Animation
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.form-group, .profile-image-section').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all .4s ease';
                observer.observe(el);
            });
        });

        // Profile Dropdown
        document.addEventListener('DOMContentLoaded', function () {
            const profilePic = document.querySelector('.profile-pic');
            const dropdown = document.querySelector('.dropdown-content');

            profilePic.addEventListener('click', function (e) {
                dropdown.classList.toggle('show');
                e.stopPropagation();
            });

            document.addEventListener('click', function (e) {
                if (!profilePic.contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });
        });
    </script>

</body>

</html>
