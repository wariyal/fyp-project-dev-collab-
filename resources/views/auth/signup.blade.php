<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DevCollab - Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ url('assets/css/authentication/signup.css') }}" />
</head>

<body>
    <form class="signup-form" action="{{ url('/user/signup/store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h2>Join <a href="{{ url('/') }}" class="logo">DevCollab</a></h2>
        <p>Create your account to start collaborating with developers worldwide!</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if (session('message'))
            <div class="message">{{ session('message') }}</div>
        @endif

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" placeholder="John Doe" name="name" />
            @if ($errors->has('name'))
                <div class="error">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" placeholder="john@example.com" name="email" />
            <i class="fas fa-envelope input-icon"></i>
            @if ($errors->has('email'))
                <div class="error">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="password-group">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="••••••••" name="password" />
                <i class="fas fa-lock input-icon"></i>
                @if ($errors->has('password'))
                    <div class="error">{{ $errors->first('password') }}</div>
                @endif
                <div class="password-strength">
                    <div class="strength-meter" id="strength-meter"></div>
                </div>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" placeholder="••••••••" name="password_confirmation" />
                <i class="fas fa-lock input-icon"></i>
                @if ($errors->has('password_confirmation'))
                    <div class="error">{{ $errors->first('password_confirmation') }}</div>
                @endif

            </div>
        </div>

        <div class="form-group">
            <label for="skill">Primary Skills</label>
            <input type="text" id="skill" placeholder="React, Python, UI/UX Design" name="skill" />
            @if ($errors->has('skill'))
                <div class="error">{{ $errors->first('skill') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label for="experience_level">Experience Level</label>
            <select id="experience_level" name="experience_level">
                <option value="">Select your experience level</option>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
                <option value="expert">Expert</option>
            </select>
            @if ($errors->has('experience_level'))
                <div class="error">{{ $errors->first('experience_level') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label for="github_link">GitHub Profile</label>
            <input type="url" id="github_link" placeholder="https://github.com/username" name="github_link" />
            <i class="fab fa-github input-icon"></i>
            @if ($errors->has('github_link'))
                <div class="error">{{ $errors->first('github_link') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label for="linkedin_link">LinkedIn Profile</label>
            <input type="url" id="linkedin_link" placeholder="https://linkedin.com/in/username"
                name="linkedin_link" />
            <i class="fab fa-linkedin input-icon"></i>
            @if ($errors->has('linkedin_link'))
                <div class="error">{{ $errors->first('linkedin_link') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label for="bio">Short Bio</label>
            <textarea id="bio" placeholder="Tell us about yourself (Max 200 characters)" maxlength="200" name="bio"></textarea>
            <span class="char-counter"><span id="bio-counter">0</span>/200</span>
            @if ($errors->has('bio'))
                <div class="error">{{ $errors->first('bio') }}</div>
            @endif
        </div>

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

        <div class="role-selection">
    <label>I want to join as:</label>
    <div class="role-options">
        <div class="role-option">
            <input type="radio" id="contributor" name="role" value="contributor" />
            <label for="contributor">Contributor</label>
        </div>
        <div class="role-option">
            <input type="radio" id="owner" name="role" value="owner" />
            <label for="owner">Project Owner</label>
        </div>
    </div>
    @if ($errors->has('role'))
        <div class="error">{{ $errors->first('role') }}</div>
    @endif
</div>


        <div class="form-group">
            <label>Profile Image</label>
            <div class="file-input-wrapper">
                <div class="file-input-button">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span id="file-name">Choose an image (Max 2MB)</span>
                </div>
                <input type="file" id="image" name="image" accept="image/*" />
            </div>
            @if ($errors->has('image'))
                <div class="error">{{ $errors->first('image') }}</div>
            @endif
        </div>

        <button type="submit">Create Account</button>
        <p class="login-link">Already have an account? <a href="{{ url('/user/login') }}">Login here</a></p>
    </form>

    <script>
        // Character counter for bio
        const bioTextarea = document.getElementById('bio');
        const bioCounter = document.getElementById('bio-counter');

        if (bioTextarea && bioCounter) {
            bioTextarea.addEventListener('input', function() {
                bioCounter.textContent = this.value.length;
            });

            // Initialize counter with existing value
            bioCounter.textContent = bioTextarea.value.length;
        }

        // File input display
        const fileInput = document.getElementById('image');
        const fileNameDisplay = document.getElementById('file-name');

        if (fileInput && fileNameDisplay) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    fileNameDisplay.textContent = this.files[0].name;
                } else {
                    fileNameDisplay.textContent = 'Choose an image (Max 2MB)';
                }
            });
        }

        // Form animation
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('.signup-form');
            if (form) {
                form.style.opacity = 0;
                setTimeout(() => {
                    form.style.opacity = 1;
                }, 100);
            }
        });
    </script>
    <script>
        // Password strength indicator
        const passwordInput = document.querySelector('input[name="password"]');
        const strengthMeter = document.getElementById('strength-meter');

        if (passwordInput && strengthMeter) {
            passwordInput.addEventListener('input', function() {
                const strength = calculatePasswordStrength(this.value);
                strengthMeter.style.width = strength.percentage + '%';
                strengthMeter.style.backgroundColor = strength.color;
            });

            function calculatePasswordStrength(password) {
                const strength = {
                    0: {
                        color: '#ff5252',
                        text: 'Very Weak'
                    },
                    1: {
                        color: '#ff6b6b',
                        text: 'Weak'
                    },
                    2: {
                        color: '#ffb74d',
                        text: 'Moderate'
                    },
                    3: {
                        color: '#4caf50',
                        text: 'Strong'
                    },
                    4: {
                        color: '#00ffc8',
                        text: 'Very Strong'
                    }
                };

                let score = 0;
                if (password.length > 0) score += 1;
                if (password.length >= 8) score += 1;
                if (/[A-Z]/.test(password)) score += 1;
                if (/\d/.test(password)) score += 1;
                if (/[^A-Za-z0-9]/.test(password)) score += 1;

                score = Math.min(4, score);
                const percentage = score * 25;

                return {
                    percentage: percentage,
                    color: strength[score].color,
                    text: strength[score].text
                };
            }
        }

        // Form animation
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('.reset-form');
            if (form) {
                form.style.opacity = 0;
                setTimeout(() => {
                    form.style.opacity = 1;
                }, 100);
            }
        });
    </script>
</body>

</html>
