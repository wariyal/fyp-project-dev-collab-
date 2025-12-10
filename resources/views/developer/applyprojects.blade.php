<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply to Project - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/developer/applyproject.css') }}">
</head>
<body class="dark-theme">

<div class="main-content">
    <div class="form-container">
        <h2><i class="fas fa-paper-plane"></i> Apply to Project</h2>

        <form action="{{ url('/developer/applyproject/store') }}" method="POST">
            @csrf
            <!-- Hidden Project ID -->
            <input type="hidden" name="add_project_id" value="{{ $addProjectId }}">

            <!-- Project Name -->
            <div class="form-group">
                <label><i class="fas fa-project-diagram"></i> Project Name</label>
                <input type="text" name="project_name" value="{{ $projectName }}" readonly>
            </div>

            <!-- Proposal -->
            <div class="form-group">
                <label><i class="fas fa-edit"></i> Your Proposal</label>
                <textarea name="project_porposal" rows="5" required>{{ old('project_porposal') }}</textarea>
            </div>

            <!-- Programming Language -->
            <div class="form-group">
                <label><i class="fas fa-code"></i> Programming Language</label>
                <input type="text" name="project_language" value="{{ old('project_language') }}" required>
            </div>

            <!-- Skills -->
            <div class="form-group">
                <label><i class="fas fa-tools"></i> Relevant Skills</label>
                <input type="text" name="project_skill" value="{{ old('project_skill') }}" required>
            </div>

            <!-- Timeline -->
            <div class="form-group">
                <label><i class="fas fa-clock"></i> Estimated Timeline</label>
                <input type="text" name="project_duration" value="{{ old('project_duration') }}" required>
            </div>

            <!-- Portfolio -->
            <div class="form-group">
                <label><i class="fas fa-link"></i> Portfolio / GitHub Link</label>
                <input type="url" name="profile_link" value="{{ old('profile_link') }}" required>
            </div>

            <!-- Buttons -->
            <div class="form-actions">
                <button type="button" class="btn-back" onclick="history.back()">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button type="submit" class="cta-btn">
                    <i class="fas fa-paper-plane"></i> Submit Application
                </button>
            </div>
        </form>
    </div>
</div>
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
