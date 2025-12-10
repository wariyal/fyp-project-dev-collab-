
@if(Auth::check() && Auth::user()->role == 'contributor')
<div class="sidebar">
    <div class="logo">🚀 DevCollab</div>
    <ul class="nav-links">
        <li><a href="{{ url('/developer/dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
        <li><a href="{{ url('/developer/myproject') }}"><i class="fas fa-folder-open"></i>My Projects</a></li>
        <li><a href="{{ url('/developer/projects') }}"><i class="fas fa-paper-plane"></i>Apply to Projects</a></li>
        <li><a href="{{ url('/developer/apply/project/request') }}"><i class="fas fa-comments"></i>Request</a></li>
        <li><a href="{{ url('/developer/notifications') }}"><i class="fas fa-bell"></i>Feedback</a></li>
        <li><a href="{{ url('/developer/profile') }}"><i class="fas fa-user"></i>Profile</a></li>
        <li><a href="{{ url('/developer/mytask') }}"><i class="fas fa-tasks"></i>Mytasks</a></li>
        <li><a href="{{ url('/developer/certificate') }}"><i class="fas fa-certificate"></i>Certificates</a></li>
        <li><a href="{{ url('/user/logout') }}"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
    </ul>

</div>
@endif
