       @if(Auth::check() && Auth::user()->role == 'contributor')
       <div class="top-bar">
             <span>Welcome,<strong>{{ Auth::user()->name }}</strong>!</span>
             <div class="profile-section">
                 <div class="profile-dropdown">
                     <div class="profile-pic"><img src="{{ url('images/' . Auth::user()->image) }}" alt="Profile Image"
                             class="profile-img" style="width:40px; height:40px; border-radius:50%;"></div>
                     <div class="dropdown-content">
                         <a href="{{ url('/developer/profile') }}"><i class="fas fa-user"></i> Profile</a>
                         <a href="{{ url('/user/logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
                     </div>
                 </div>
             </div>
         </div>
 
         @endif