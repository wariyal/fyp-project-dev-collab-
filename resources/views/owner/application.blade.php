<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Applications - DevCollab</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link rel="stylesheet" href="{{ url('/assets/css/owner/projectownerapplication.css') }}">
</head>

<body class="dark-theme">
  @include('owner.layout.mobile-toggle')

  @include('owner.layout.sidebar')

  <div class="main-content">
    @include('owner.layout.topbar')

    <div class="dashboard-overview">
      <h2 class="section-title">Manage Applications</h2>

      <div class="filter-controls">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="pending">Pending</button>
        <button class="filter-btn" data-filter="approved">Approved</button>
        <button class="filter-btn" data-filter="rejected">Rejected</button>
      </div>

      <div class="search-bar">
        <input type="text" placeholder="Search applicants...">
        <button><i class="fas fa-search"></i></button>
      </div>

      <div class="applications-grid">
        @foreach ($requests as $request)
          @if($request->status != 'accepted')
            <div class="application-card" data-status="{{ strtolower($request->status) }}">
              <span class="application-status status-{{ strtolower($request->status) }}">{{ $request->status }}</span>
              <h3>{{ $request->project_name }}</h3>
              <p class="application-position">{{ $request->project->project_type }}</p>

              <div class="application-skills">
                <span class="skill-tag">{{ $request->project_skill }}</span>
                <span class="skill-tag">{{ $request->project_language }}</span>
              </div>

              <p class="application-message">{{ $request->project_porposal }}</p>

              <div class="application-actions">
                <button class="action-btn view-btn"
                  onclick="openModal(
                    '{{ $request->developer->name }}',
                    '{{ $request->developer->email }}',
                    '{{ $request->developer->bio ?? 'No bio available' }}',
                    '{{ asset('images/' . $request->developer->image) }}',
                    '{{ $request->developer->skill ?? '' }}',
                    '{{ $request->project_porposal }}',
                    '{{ $request->id }}'
                  )">
                  <i class="fas fa-eye"></i> View
                </button>
                @if($request->status == 'pending')
                  <a href="{{ url('/owner/accept-request/'.$request->id) }}" class="action-btn accept-btn">
                    <i class="fas fa-check"></i> Accept
                  </a>
                  <a href="{{ url('/owner/reject-request/'.$request->id) }}" class="action-btn reject-btn">
                    <i class="fas fa-times"></i> Reject
                  </a>
                @endif
              </div>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </div>

  <!-- Profile Modal -->
  <div id="profileModal" class="modal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeModal()">&times;</span>
      <div class="profile-details">
        <img id="modalProfilePic" src="" alt="Profile Picture" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
        <h2 id="modalName"></h2>

        <div class="detail-row">
          <span class="detail-label">Email:</span>
          <span class="detail-value" id="modalEmail"></span>
        </div>

        <div class="detail-row">
          <span class="detail-label">About:</span>
          <span class="detail-value" id="modalAbout"></span>
        </div>

        <div class="detail-row">
          <span class="detail-label">Application:</span>
          <span class="detail-value" id="modalApplication"></span>
        </div>

        <div class="modal-skills">
          <span class="detail-label">Skills:</span>
          <div class="application-skills" id="modalSkills"></div>
        </div>

        <div class="application-actions" style="margin-top: 20px;">
          <button class="action-btn accept-btn" id="modalAcceptBtn">
            <i class="fas fa-check"></i> Accept Application
          </button>
          <button class="action-btn reject-btn" id="modalRejectBtn">
            <i class="fas fa-times"></i> Reject Application
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script>
    // Mobile menu toggle
    document.querySelector('.mobile-menu-toggle').addEventListener('click', () => {
      document.querySelector('.sidebar').classList.toggle('active');
      document.querySelector('.mobile-menu-toggle').classList.toggle('active');
    });

    // Filter buttons
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(button => {
      button.addEventListener('click', function() {
        const filterValue = this.getAttribute('data-filter');
        filterButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
        filterApplications(filterValue);
      });
    });

    function filterApplications(filter) {
      const cards = document.querySelectorAll('.application-card');
      cards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        if (filter === 'all' || filter === cardStatus) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Modal Functions (updated for developer details)
    function openModal(name, email, about, image, skills, application, appId = null) {
      document.getElementById('modalName').textContent = name;
      document.getElementById('modalEmail').textContent = email;
      document.getElementById('modalAbout').textContent = about;
      document.getElementById('modalApplication').textContent = application;
      document.getElementById('modalProfilePic').src = image;

      const skillsContainer = document.getElementById('modalSkills');
      skillsContainer.innerHTML = '';
      if (skills) {
        skills.split(',').forEach(skill => {
          const skillTag = document.createElement('span');
          skillTag.className = 'skill-tag';
          skillTag.textContent = skill.trim();
          skillsContainer.appendChild(skillTag);
        });
      }

      if (appId) {
        document.getElementById('modalAcceptBtn').style.display = 'flex';
        document.getElementById('modalRejectBtn').style.display = 'flex';
        document.getElementById('modalAcceptBtn').onclick = () => window.location.href = `/owner/accept-request/${appId}`;
        document.getElementById('modalRejectBtn').onclick = () => window.location.href = `/owner/reject-request/${appId}`;
      } else {
        document.getElementById('modalAcceptBtn').style.display = 'none';
        document.getElementById('modalRejectBtn').style.display = 'none';
      }

      document.getElementById('profileModal').style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      document.getElementById('profileModal').style.display = 'none';
      document.body.style.overflow = 'auto';
    }

    window.onclick = (e) => {
      if (e.target == document.getElementById('profileModal')) {
        closeModal();
      }
    }

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeModal();
    });

    // Search Functionality
    document.querySelector('.search-bar input').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const cards = document.querySelectorAll('.application-card');

      cards.forEach(card => {
        if (card.style.display === 'none') return;
        
        const name = card.querySelector('h3').textContent.toLowerCase();
        const position = card.querySelector('.application-position').textContent.toLowerCase();
        const skills = card.querySelector('.application-skills').textContent.toLowerCase();
        const message = card.querySelector('.application-message').textContent.toLowerCase();

        if (name.includes(searchTerm) || position.includes(searchTerm) || skills.includes(searchTerm) || message.includes(searchTerm)) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  </script>
</body>
</html>
