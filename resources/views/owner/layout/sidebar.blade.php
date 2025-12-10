@if(Auth::check() && Auth::user()->role == 'owner')
<div class="sidebar">
  <div class="logo">🚀 DevCollab</div>
    <ul class="nav-links">
      <li><a href="{{ url('/owner/dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li><a href="{{ url('/owner/projects') }}"><i class="fas fa-folder-open"></i> My Projects</a></li>
      <li><a href="{{ url('/owner/application') }}"><i class="fas fa-user-check"></i> Applications</a></li>
      <li><a href="{{ url('/owner/team') }}"><i class="fas fa-users"></i> Team</a></li>
      <li><a href="{{ url('/owner/tasks') }}"><i class="fas fa-tasks"></i> Tasks</a></li>
      <li><a href="{{ url('/owner/feedback') }}"><i class="fas fa-comments"></i> Work Progress</a></li>
      <li><a href="{{ url('/owner/certificate') }}"><i class="fas fa-certificate"></i> Certificates</a></li>
      <li><a href="{{ url('/owner/profile/create') }}"><i class="fas fa-fas fa-user"></i>Profile</a></li>
      <li><a href="{{ url('/user/logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>
@endif