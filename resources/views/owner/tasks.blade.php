<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tasks - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('/assets/css/owner/tasks.css') }}" />
    <script defer src="{{ url('/assets/js/tasks.js') }}"></script>
    <style>
        .modal {
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #27ae60;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 1000;
        }

        .flash-message.error {
            background: #e74c3c;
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
        @if (session('success'))
            <div class="flash-message success">
                <span>{{ session('success') }}</span>
                <button class="close-flash">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="flash-message error">
                <span>{{ session('error') }}</span>
                <button class="close-flash">&times;</button>
            </div>
        @endif

        <!-- Task Section -->
        <div class="tasks-section">
            <div class="tasks-header">
                <h2>Manage Your Tasks</h2>
                <button class="cta-btn" onclick="toggleModal()">
                    <i class="fas fa-plus"></i> Add Task
                </button>
            </div>

            <div class="container">
                @if ($tasks->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-tasks"></i>
                        <h3>No Tasks Found</h3>
                        <p>Create your first task by clicking the "Add Task" button</p>
                    </div>
                @else
                    <div class="task-list">
                        @foreach ($tasks as $task)
                            <div class="task-card" data-status="{{ $task->status }}"
                                data-project="{{ $task->project_id }}">
                                <div class="task-card-header">
                                    <h4>{{ $task->title }}</h4>
                                    <div class="task-actions">
                                        <a href="{{ url('/owner/delete-task', $task->id) }}" class="action-btn delete"
                                            onclick="return confirm('Are you sure you want to delete this task?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                                <p class="task-description">{{ Str::limit($task->description, 100) }}</p>
                                <div class="task-footer">
                                    <div>
                                        <p>Status:
                                            <span class="status {{ str_replace('_', '-', $task->status) }}">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                        </p>
                                        <p>Deadline:
                                            <span
                                                class="deadline {{ $task->deadline && $task->deadline < now() && $task->status != 'completed' ? 'overdue' : '' }}">
                                                {{ optional($task->deadline)->format('M d, Y H:i') ?? 'No Deadline' }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="task-team">
                                        <i class="fas fa-users"></i> {{ $task->team->developer->name ?? 'Unknown' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Task Modal -->
    <div class="modal" id="taskModal">
        <div class="modal-content">
            <button class="close-modal" onclick="toggleModal()">&times;</button>
            <h3 id="modalTitle">Add New Task</h3>

            <form id="taskForm" action="{{ url('/owner/tasks/add') }}" method="POST">
                @csrf
                <input type="hidden" name="owner_id" value="{{ Auth::user()->id }}" />

                <div class="form-row">
                    <div class="form-group">
                        <label for="team_id">Team Member</label>
                        <select name="team_id" id="team_id" required>
                            <option value="">Select Team Member</option>
                            @foreach ($teams as $team)
                                @if($team->status == 'active')
                                    <option value="{{ $team->id }}">
                                        {{ $team->developer->name ?? 'Unknown Developer' }} ({{ $team->role }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="project_id">Project</label>
                        <select name="project_id" id="project_id" required>
                            <option value="">Select Project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">
                                    {{ $project->project_name }} ({{ $project->project_type ?? 'Type Not Set' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="title">Task Title</label>
                    <input type="text" name="title" id="title" placeholder="Enter task title" required />
                </div>

                <div class="form-group">
                    <label for="description">Task Description</label>
                    <textarea name="description" id="description" rows="3"
                        placeholder="Enter task description (optional)"></textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="cancel-btn" onclick="toggleModal()">Cancel</button>
                    <button type="submit" class="submit-btn">Save Task</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle sidebar on mobile
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');
            if (menuToggle && sidebar) {
                menuToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                });
            }

            // Close flash messages
            document.querySelectorAll('.close-flash').forEach(btn => {
                btn.addEventListener('click', () => btn.parentElement.style.display = 'none');
            });
        });

        function toggleModal() {
            const modal = document.getElementById('taskModal');
            modal.classList.toggle('show');
            if (modal.classList.contains('show')) {
                document.getElementById('taskForm').reset();
                document.getElementById('modalTitle').textContent = 'Add New Task';
            }
        }
    </script>
</body>

</html>
