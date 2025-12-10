@if(Auth::check() && Auth::user()->role == 'owner')
  <div class="top-bar">
            <div class="greeting">Welcome , <strong>{{ Auth::user()->name }}</strong></div>
            <div class="profile-section">
                <div class="profile-dropdown">
                    <span class="profile-pic">
                        <img src="{{ url('images/' . Auth::user()->image) }}" alt="Profile Image" class="profile-img"
                            style="width:40px; height:40px; border-radius:50%;">
                    </span>
                    <div class="dropdown-content">
                        <a href="{{ url('/owner/profile/create') }}"><i class="fas fa-user"></i> Profile</a>
                        <a href="{{ url('/user/logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
        @endif