<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Notifications - DevCollab</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link rel="stylesheet" href="{{ url('/assets/css/developer/notification.css') }}"/>
</head>
<body class="dark-theme">

  <!-- Sidebar -->
  @include('developer.layout.sidebar')

  <!-- Main Content -->
  <div class="main-content">
    <!-- Top Bar -->
    @include('developer.layout.topbar')

<div class="notification-list">
    @forelse($feedbacks as $fb)
    <div class="notification-card">
        <div class="notification-icon"><i class="fas fa-comment-dots"></i></div>
        <div class="notification-content">
            <div class="notification-title">
                <span>{{ $fb->task->title ?? 'N/A' }} - {{ $fb->project->project_name ?? 'N/A' }}</span>
                <span class="notification-time">{{ $fb->created_at->diffForHumans() }}</span>
            </div>
            <div class="notification-message">
                "{{ $fb->feedback }}"
            </div>
            <div class="notification-meta">
                <strong>Owner:</strong> {{ $fb->owner->name ?? 'N/A' }} <br>
                <strong>Developer:</strong> {{ $fb->contributor->name ?? 'N/A' }}
            </div>
            <div class="notification-actions">
                <span>⭐ Rating: {{ $fb->rating }}/5</span>
            </div>
        </div>
    </div>
    @empty
    <p>No feedback available yet.</p>
    @endforelse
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