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
        /* ===== FLASH MESSAGES ===== */
        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #27ae60;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 200px;
        }

        .flash-message.error {
            background: #e74c3c;
        }

        .flash-message button {
            background: transparent;
            border: none;
            font-size: 1.2rem;
            color: #fff;
            cursor: pointer;
        }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(18, 18, 18, 0.85);
            align-items: center;
            justify-content: center;
            z-index: 1000;
            transition: opacity 0.3s ease;
        }

        .modal.show {
            display: flex;
            animation: fadeIn 0.3s ease forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-content {
            background: #1e1e1e;
            padding: 2rem;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
            position: relative;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            background: transparent;
            border: none;
            font-size: 1.5rem;
            color: #fff;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .close-modal:hover {
            color: #2ecc71;
        }

        #modalTitle {
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            color: #2ecc71;
            text-align: center;
        }

        /* ===== FORM ===== */
        #taskForm .form-group {
            margin-bottom: 1.2rem;
        }

        #taskForm label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: #ccc;
        }

        #taskForm input,
        #taskForm select,
        #taskForm textarea {
            width: 100%;
            padding: 10px 14px;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 8px;
            color: #fff;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        #taskForm input:focus,
        #taskForm select:focus,
        #taskForm textarea:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 5px rgba(46, 204, 113, 0.5);
        }

        .form-row {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 1.5rem;
        }

        .cancel-btn,
        .submit-btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .cancel-btn {
            background: #e74c3c;
            color: #fff;
        }

        .cancel-btn:hover {
            background: #c0392b;
        }

        .submit-btn {
            background: #2ecc71;
            color: #121212;
        }

        .submit-btn:hover {
            background: #27ae60;
            color: #fff;
        }

        @media screen and (max-width: 600px) {
            .form-row {
                flex-direction: column;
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
                            <div class="task-card" data-status="{{ $task->status }}" data-project="{{ $task->project_id }}">
                                <div class="task-card-header">
                                    <h4>{{ $task->title }}</h4>
                                    <div class="task-actions">
                                        <a href="{{ url('/owner/delete-task', $task->id) }}" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this task?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                                <p class="task-description">{{ Str::limit($task->description, 100) }}</p>
                                <div class="task-footer">
                                    <div>
                                        <p>Status: <span class="status {{ str_replace('_', '-', $task->status) }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></p>
                                        <p>Deadline: <span class="deadline {{ $task->deadline && $task->deadline < now() && $task->status != 'completed' ? 'overdue' : '' }}">{{ optional($task->deadline)->format('M d, Y H:i') ?? 'No Deadline' }}</span></p>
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
                    <textarea name="description" id="description" rows="3" placeholder="Enter task description (optional)"></textarea>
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
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const sidebar = document.querySelector('.sidebar');
            if (menuToggle && sidebar) {
                menuToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                });
            }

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
