<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Team - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/owner/team.css') }}">
    <style>
        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 1000;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease;
        }

        .flash-message.error {
            background: #e74c3c;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="dark-theme">
    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
    <!-- Sidebar -->
    @include('owner.layout.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        @include('owner.layout.topbar')
        <!-- Flash Messages -->
        <div class="team-section">
            <div class="page-header">
                <h2>👥 My Team</h2>
                <div class="page-actions">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search team members...">
                    </div>
                </div>
            </div>

            <div class="team-grid">
                @foreach ($teams as $team)
                    <div class="team-card">
                        <div class="team-card-header">
                            <div class="avatar">
                                @if ($team->developer && $team->developer->image)
                                    <img src="{{ url('images/' . $team->developer->image) }}" class="avatar-img"
                                        alt="{{ $team->developer->name }}">
                                @else
                                    <div class="avatar-initial">{{ substr($team->developer->name ?? 'U', 0, 1) }}</div>
                                @endif
                            </div>
                            <div class="team-info">
                                <h4>{{ $team->developer->name ?? 'Unknown' }}</h4>
                                <span class="role-badge">{{ $team->role ?? 'Role not set' }}</span>
                            </div>
                        </div>

                        <div class="team-details">
                            <div class="detail-item">
                                <i class="fas fa-envelope"></i>
                                <span>{{ $team->developer->email ?? 'Email not provided' }}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-phone"></i>
                                <span>{{ $team->developer->phone ?? 'Phone not provided' }}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-code"></i>
                                <span>{{ $team->project->project_language ?? 'Language not specified' }}</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>{{ \Carbon\Carbon::parse($team->joining_date)->format('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="team-actions">
                            <button class="action-btn delete-btn" data-id="{{ $team->id }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
    <!-- Modal -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('addMemberModal');
            const openModalBtn = document.getElementById('openModalBtn');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const closeModalBtn2 = document.getElementById('closeModalBtn2');
            const memberForm = document.getElementById('memberForm');
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const sidebar = document.querySelector('.sidebar');

            // Modal functionality
            const openModal = () => {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            const closeModal = () => {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            };

            openModalBtn.addEventListener('click', openModal);
            closeModalBtn.addEventListener('click', closeModal);
            closeModalBtn2.addEventListener('click', closeModal);

            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
            });

            // Mobile menu toggle
            mobileMenuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });

            // Form submission and team member addition
            memberForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                try {
                    const formData = new FormData(memberForm);
                    const response = await fetch(memberForm.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        addTeamMember(data.member);
                        closeModal();
                        showFlashMessage('Team member added successfully!', 'success');
                        memberForm.reset();
                    } else {
                        throw new Error(data.message || 'Failed to add team member');
                    }
                } catch (error) {
                    showFlashMessage(error.message, 'error');
                }
            });

            const addTeamMember = (member) => {
                const teamGrid = document.getElementById('teamGrid');
                const teamCard = document.createElement('div');
                teamCard.className = 'team-card';

                teamCard.innerHTML = `
        <div class="team-card-header">
          <div class="avatar">
            ${member.image ? 
              `<img src="/storage/${member.image}" class="avatar-img" alt="${member.name}">` : 
              `<div class="avatar-initial">${member.name.charAt(0).toUpperCase()}</div>`
            }
          </div>
          <div>
            <h4>${member.name}</h4>
            <p><strong>Role:</strong> ${member.role}</p>
          </div>
        </div>
        <p><strong>Email:</strong> ${member.email}</p>
        <p><strong>Phone:</strong> ${member.phone}</p>
        <p><strong>Project Language:</strong> ${member.project_language}</p>
        <p><strong>Joining Date:</strong> ${new Date(member.joining_date).toLocaleDateString()}</p>
        <p><strong>Join Developer:</strong> ${member.join_developer}</p>
        <div class="team-card-actions">
          <button class="action-btn"><i class="fas fa-edit"></i></button>
          <button class="action-btn"><i class="fas fa-trash"></i></button>
        </div>
      `;

                teamGrid.prepend(teamCard);
            };

            const showFlashMessage = (message, type) => {
                const flash = document.createElement('div');
                flash.className = `flash-message flash-${type}`;
                flash.innerHTML = `
        ${message}
        <span class="flash-close">&times;</span>
      `;

                document.body.appendChild(flash);

                flash.querySelector('.flash-close').addEventListener('click', () => {
                    flash.remove();
                });

                setTimeout(() => flash.remove(), 5000);
            };

            // Load initial team members
            const loadTeamMembers = async () => {
                try {
                    const response = await fetch('/owner/team-members');
                    const data = await response.json();

                    if (response.ok) {
                        data.forEach(member => addTeamMember(member));
                    } else {
                        throw new Error(data.message || 'Failed to load team members');
                    }
                } catch (error) {
                    showFlashMessage(error.message, 'error');
                }
            };

            loadTeamMembers();
        });
    </script>
    <script>
        const addTeamMember = (member) => {
            const teamSection = document.querySelector('.team-section');

            const card = document.createElement('div');
            card.className = 'dashboard-overview';

            card.innerHTML = `
    <div class="card">
      <div class="team-image">
        <img src="/images/${member.image}" alt="${member.name}" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary-color);">
      </div>
      <div class="team-details">
        <h3>${member.name}</h3>
        <div class="project-meta">
          <span><i class="fas fa-user"></i> ${member.role || 'Role not set'}</span>
          <span><i class="fas fa-code"></i> ${member.skills || 'Skills not listed'}</span>
          <span><i class="fas fa-clock"></i> ${member.experience || 'Experience not specified'}</span>
          <span><i class="fas fa-users"></i> ${member.team_size || 'N/A'}</span>
        </div>
        <p>${member.description || 'No description available.'}</p>
      </div>
    </div>
  `;

            teamSection.appendChild(card);
        };
    </script>
    <script>
        const showFlashMessage = (message, type = 'success') => {
            const flashMessage = document.createElement('div');
            flashMessage.className = `flash-message ${type}`;
            flashMessage.innerText = message;

            document.body.appendChild(flashMessage);

            setTimeout(() => {
                flashMessage.remove();
            }, 3000);
        };
    </script>
</body>

</html>
