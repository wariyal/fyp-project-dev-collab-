<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Advanced Admin Dashboard - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ url('/assets/admin.css') }}" />
</head>

<body>
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">DevCollab</div>
        <ul class="nav-links">
            <li><a id="nav-dashboard" class="active"><i class="fas fa-tachometer-alt"></i><span
                        class="nav-label">Dashboard</span></a></li>
            <li><a id="nav-tasks"><i class="fas fa-tasks"></i><span class="nav-label">Tasks</span></a></li>
            <li><a id="nav-projects"><i class="fas fa-folder-open"></i><span class="nav-label">Projects</span></a></li>
            <li><a id="nav-users"><i class="fas fa-users"></i><span class="nav-label">Users</span></a></li>
            <li><a id="nav-certifications"><i class="fas fa-certificate"></i><span
                        class="nav-label">Certifications</span></a></li>
            <li><a id="nav-team"><i class="fas fa-users-cog"></i><span class="nav-label">Team</span></a></li>
            <li><a id="nav-feedback"><i class="fas fa-comments"></i><span class="nav-label">Feedback</span></a></li>
            <li><a id="nav-profile"><i class="fas fa-user-circle"></i><span class="nav-label">Profile</span></a></li>
            <li><a id="nav-tickets"><i class="fas fa-ticket-alt"></i><span class="nav-label">Apply project </span></a>
            </li>
        </ul>
        <div class="logout">
            <a href="{{ url('/user/logout') }}"><i class="fas fa-sign-out-alt"></i><span
                    class="nav-label">Logout</span></a>
        </div>
    </aside>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-bar">
            <h2 id="page-title">
                Welcome back, <strong>{{ Auth::user()->name ?? 'Guest' }}</strong>!
            </h2>
            <div class="welcome-card">
                <div class="date" id="today-date"></div>
            </div>
            <div class="profile-section">
                <div class="profile-pic">
                    {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'G' }}
                </div>
            </div>
        </div>

        <!-- Dashboard -->
        <section id="content-dashboard">
            <div class="stats-grid">
                <div class="stat-card"><i class="fas fa-user-plus"></i>
                    <div class="details">
                        <h4>Total user</h4>
                        <p>{{ $countusers }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-users"></i>
                    <div class="details">
                        <h4>Active Users</h4>
                        <p>{{ $countActiveUsers }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-users"></i>
                    <div class="details">
                        <h4>Deactive Users</h4>
                        <p>{{ $countInactiveUsers }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-folder-open"></i>
                    <div class="details">
                        <h4>Total Projects</h4>
                        <p>{{ $countprojects }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-paper-plane"></i>
                    <div class="details">
                        <h4>Complete</h4>
                        <p> {{ $countcompleteProjects }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-clock"></i>
                    <div class="details">
                        <h4>Pending</h4>
                        <p>{{ $countpendingProjects }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-certificate"></i>
                    <div class="details">
                        <h4>Certifications</h4>
                        <p>{{ $countcertificates }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-comment-dots"></i>
                    <div class="details">
                        <h4>submission</h4>
                        <p> {{ $countTaskSubmission }}</p>
                    </div>
                </div>
                <div class="stat-card"><i class="fas fa-chart-bar"></i>
                    <div class="details">
                        <h4>Applyprojects</h4>
                        <p>{{ $countapplyprojects }}</p>
                    </div>
                </div>
            </div>

            <div class="charts">
                <div class="chart-wrapper">
                    <h3>Task Submissions (Last 30 Days)</h3>
                    <canvas id="submissionsChart"></canvas>
                </div>
                <div class="chart-wrapper">
                    <h3>User Roles</h3>
                    <canvas id="rolesChart"></canvas>
                </div>
            </div>
            <div class="lower-section">
                <div class="table-section">
                    <div class="section-header">
                        <h3>Task Submissions</h3>
                        <input placeholder="Search..." onkeyup="filterTable(this.value)" />
                    </div>
                    <table id="approvalTable">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Task</th>
                                <th>Contributor</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($taskSubmission as $submission)
                                <tr>
                                    <td>{{ $submission->project ? $submission->project->title : 'N/A' }}</td>
                                    <td>{{ $submission->task ? $submission->task->title : 'N/A' }}</td>
                                    <td>{{ $submission->contributor ? $submission->contributor->name : 'N/A' }}</td>
                                    <td>{{ $submission->owner ? $submission->owner->name : 'N/A' }}</td>
                                    <td>
                                        @if ($submission->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($submission->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($submission->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @else
                                            <span
                                                class="badge badge-secondary">{{ ucfirst($submission->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $submission->created_at ? $submission->created_at->format('d M Y') : 'N/A' }}
                                    </td>
                                    <td class="actions">
                                        <button onclick="approveSubmission({{ $submission->id }})">Approve</button>
                                        <button onclick="rejectSubmission({{ $submission->id }})">Reject</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No submissions found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Tasks -->
        <section id="content-tasks" class="hidden">
            <div class="tasks-section">
                <h3>All Tasks</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Assignee</th>
                            <th>Status</th>
                            {{-- <th>Due Date</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->project->title ?? 'N/A' }}</td>
                                <td>
                                    {{-- Team ya Owner ka naam --}}
                                    {{ $task->team->name ?? ($task->owner->name ?? 'N/A') }}
                                </td>
                                <td>{{ ucfirst($task->status) }}</td>
                                {{-- <td>{{ $task->deadline ? $task->deadline->format('Y-m-d') : 'No Deadline' }}</td> --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">No tasks found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- Projects -->
        <section id="content-projects" class="hidden">
            <div class="projects-section">
                <h3>All Projects</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Type</th>
                            <th>Language</th>
                            <th>Description</th>
                            <th>Team Member</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    @foreach ($projects as $project)
                        <tbody>
                            <tr>
                                <td>{{ $project->project_name }}</td>
                                <td>{{ $project->project_type }}</td>
                                <td>{{ $project->project_language }}</td>
                                <td>{{ $project->project_description }}</td>
                                <td>{{ $project->project_team }}</td>
                                <td>{{ $project->project_duration }}</td>
                                <td>{{ $project->project_status }}</td>
                                <td><a href=""><i class="fas fa-edit"></i></a>
                                    <a href=""><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    @endforeach
                </table>
            </div>
        </section>

        <!-- Users -->
        <section id="content-users" class="hidden">
            <div class="users-section">
                <h3>All Users</h3>
                <div class="section-header"><input placeholder="Search users..." onkeyup="filterUsers(this.value)" />
                </div>
                <table id="usersTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Skill</th>
                            <th>Experience</th>
                            <th>Bio</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    @foreach ($users as $user)
                        <tbody>

                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->skill }}</td>
                                <td>{{ $user->experience_level }}</td>
                                <td>{{ $user->bio }}</td>
                                <td>{{ $user->role }}</td>
                                <td>
                                    @if ($user->status == 1)
                                        <span class="active">Active</span>
                                    @elseif ($user->status == 2)
                                        <span class="deactive">Deactive</span>
                                    @else
                                        <span class="unknown">Unknown</span>
                                    @endif
                                </td>
                                <td><a href=""><i class="fas fa-edit"></i></a>
                                    <a href=""><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    @endforeach
                </table>
            </div>
        </section>

        <!-- Certifications -->
        <section id="content-certifications" class="hidden">
            <div class="cert-section">
                <h3>Certification Requests</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Certificate</th>
                            <th>Recipient</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($certificate  as $req)
                            <tr>
                                <td>{{ $req->certificate_name }}</td>
                                <td>{{ $req->user->name ?? 'Unknown User' }}</td>
                                <td>
                                    @if ($req->status == 'pending')
                                        <span class="pending">Pending</span>
                                    @elseif ($req->status == 'approved')
                                        <span class="approved">Approved</span>
                                    @elseif ($req->status == 'rejected')
                                        <span class="rejected">Rejected</span>
                                    @endif
                                </td>
                                <td>{{ $req->remarks ?? '—' }}</td>
                                <td>{{ $req->created_at->format('d M Y') }}</td>
                                <td>
                                    @if ($req->status == 'pending')
                                        <a href="{{ url('admin/certifications/approve/' . $req->id) }}"
                                            class="btn-approve">Approve</a>
                                        <a href="{{ url('admin/certifications/reject/' . $req->id) }}"
                                            class="btn-reject">Reject</a>
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No certification requests found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- Team -->
        <section id="content-team" class="hidden">
            <div class="team-section">
                <h3>Team Members</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teams as $team)
                            <tr>
                                <td>{{ $team->developer ? $team->developer->name : 'N/A' }}</td>
                                <td>{{ ucfirst($team->role) }}</td>
                                <td>{{ $team->joining_date ? \Carbon\Carbon::parse($team->joining_date)->format('d M Y') : '—' }}
                                </td>
                                <td>
                                    @if ($team->status == 1)
                                        <span class="active">Active</span>
                                    @elseif($team->status == 0)
                                        <span class="inactive">Inactive</span>
                                    @else
                                        <span class="unknown">Unknown</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No team members found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- Feedback -->
        <section id="content-feedback" class="hidden">
            <div class="feedback-section">
                <h3>User Feedback</h3>
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Feedback</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($feedbacks as $feedback)
                            <tr>
                                <td>
                                    {{-- Agar owner ka naam hai to dikhaye warna contributor --}}
                                    {{ $feedback->owner->name ?? ($feedback->contributor->name ?? 'Unknown User') }}
                                </td>
                                <td>{{ $feedback->feedback }}</td>
                                <td>{{ $feedback->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>


        <!-- Profile -->
        <section id="content-profile" class="hidden">
            <div class="profile-section-main">
                <h3>Admin Profile</h3>

                <div class="profile-info">
                    <p><strong>Name:</strong> {{ $admin->name ?? 'Unknown User Name' }}</p>
                    <p><strong>Email:</strong> {{ $admin->email ?? 'Unknown User Email' }}</p>
                    <p><strong>Role:</strong> {{ ucfirst($admin->role ?? 'Unknown Role') }}</p>
                    <p><strong>Status:</strong>
                        @if (isset($admin) && $admin->status == 1)
                            <span class="active">Active</span>
                        @elseif(isset($admin))
                            <span class="inactive">Inactive</span>
                        @else
                            <span class="inactive">Unknown Status</span>
                        @endif
                    </p>
                    <p><strong>Joined On:</strong>
                        {{ isset($admin) && $admin->created_at ? $admin->created_at->format('d M Y') : 'Unknown Date' }}
                    </p>
                </div>

            </div>
        </section>

        <!-- Tickets -->
        <section id="content-tickets" class="hidden">
            <div class="tickets-section">
                <h3>All Project Applications</h3>
                <div class="section-header">
                    <input placeholder="Search applications..." onkeyup="filterTickets(this.value)" />
                </div>
                <table id="ticketsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Developer</th>
                            <th>Project</th>
                            <th>Skill</th>
                            <th>Status</th>
                            <th>Applied At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applyprojects as $app)
                            <tr>
                                <td>#{{ $app->id }}</td>
                                <td>{{ $app->developer ? $app->developer->name : 'N/A' }}</td>
                                <td>{{ $app->project ? $app->project->project_name : $app->project_name }}</td>
                                <td>{{ $app->project_skill }}</td>
                                <td>{{ ucfirst($app->status) }}</td>
                                <td>{{ $app->project_apply_date }} {{ $app->project_apply_time }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        // Toggle sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        }

        // Display today's date
        document.getElementById('today-date').innerText = new Date().toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Navigation routing
        ['dashboard', 'tasks', 'projects', 'users', 'certifications', 'team', 'feedback', 'profile']
        .forEach(sec => {
            document.getElementById('nav-' + sec).onclick = () => {
                document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active'));
                document.getElementById('nav-' + sec).classList.add('active');
                document.querySelectorAll('section').forEach(s => s.classList.add('hidden'));
                document.getElementById('content-' + sec).classList.remove('hidden');
                document.getElementById('page-title').innerText = sec.charAt(0).toUpperCase() + sec.slice(1);
            };
        });

        // Charts
        new Chart(document.getElementById('submissionsChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May'],
                datasets: [{
                    label: 'Submissions',
                    data: [30, 45, 28, 60, 75, 50],
                    borderColor: '#4bc0c0',
                    fill: false
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        new Chart(document.getElementById('rolesChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Contributors', 'Owners', 'Admins'],
                datasets: [{
                    data: [60, 25, 5],
                    backgroundColor: ['#4bc0c0', '#36a2eb', '#ffcd56']
                }]
            }
        });

        // Filters
        function filterTable(q) {
            q = q.toLowerCase();
            document.querySelectorAll('#approvalTable tbody tr').forEach(r =>
                r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none'
            );
        }

        function filterUsers(q) {
            q = q.toLowerCase();
            document.querySelectorAll('#usersTable tbody tr').forEach(r =>
                r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none'
            );
        };
        ['dashboard', 'tasks', 'projects', 'users', 'certifications', 'team', 'feedback', 'tickets', 'profile']
        .forEach(sec => {
            document.getElementById('nav-' + sec).onclick = () => {
                document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active'));
                document.getElementById('nav-' + sec).classList.add('active');
                document.querySelectorAll('section').forEach(s => s.classList.add('hidden'));
                document.getElementById('content-' + sec).classList.remove('hidden');
                document.getElementById('page-title').innerText = sec.charAt(0).toUpperCase() + sec.slice(1);
            }
        });

        function filterTickets(q) {
            q = q.toLowerCase();
            document.querySelectorAll('#ticketsTable tbody tr').forEach(r =>
                r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none'
            );
        }

        function resolveTicket(btn) {
            const row = btn.closest('tr');
            row.querySelector('td:nth-child(4)').innerText = 'Resolved';
            btn.disabled = true;
            btn.innerText = 'Resolved';
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ✅ Submissions Chart
        const ctx1 = document.getElementById('submissionsChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: @json($submissionDates),
                datasets: [{
                    label: 'Submissions',
                    data: @json($submissionCounts),
                    borderColor: 'blue',
                    backgroundColor: 'rgba(54,162,235,0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // ✅ User Roles Chart
        const ctx2 = document.getElementById('rolesChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: @json($roleLabels),
                datasets: [{
                    data: @json($roleCounts),
                    backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56', '#4CAF50', '#9966FF']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

</body>

</html>
