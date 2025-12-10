<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('/assets/css/developer/tasks.css') }}">
    <style>
        /* ===== Table Styles ===== */
        .task-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--dark-light);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .task-table th,
        .task-table td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #333;
            font-size: 14px;
        }

        .task-table th {
            background: var(--dark-lighter);
            color: var(--primary);
        }

        .status-complete {
            color: var(--success);
            font-weight: bold;
        }

        .status-pending {
            color: var(--warning);
            font-weight: bold;
        }

        .btn-submit {
            background: var(--primary);
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            color: #fff;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
        }

        /* ===== Modal Styles ===== */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        .modal-content {
            background: var(--dark-light);
            padding: 25px;
            border-radius: 12px;
            width: 420px;
            max-width: 90%;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            position: relative;
        }

        .modal-content h2 {
            margin-bottom: 15px;
            color: var(--primary);
            text-align: center;
        }

        .modal-content label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: var(--text-color);
        }

        .modal-content input,
        .modal-content textarea {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background: var(--dark-lighter);
            color: #fff;
            font-size: 14px;
        }

        .modal-content input[readonly] {
            opacity: 0.8;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 22px;
            cursor: pointer;
            color: var(--danger);
        }

        .btn-upload {
            margin-top: 20px;
            background: var(--primary);
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-upload:hover {
            background: var(--primary-dark);
        }

        /* Responsive */
        @media(max-width:768px){
            .task-table th, .task-table td{
                font-size:12px;
                padding:8px 5px;
            }
        }
    </style>
</head>

<body class="dark-theme">
    <!-- Sidebar -->
    @include('developer.layout.sidebar')

    <main class="main-content">
        <!-- Top Bar -->
      @include('developer.layout.topbar')

        <!-- Tasks Table -->
        <h2>📋 My Tasks</h2>
        <table class="task-table">
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Task</th>
                    <th>Description</th>
                    <th>Owner</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Submit</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->project->project_name ?? 'N/A' }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->owner->name ?? 'N/A' }}</td>
                    <td>{{ optional($task->deadline)->format('d M Y') ?? 'No Deadline' }}</td>
                    <td class="{{ $task->status == 'completed' ? 'status-complete' : 'status-pending' }}">
                        {{ ucfirst($task->status) }}
                    </td>
                    <td>
                        @if ($task->status != 'completed')
                        <button class="btn-submit"
                            onclick="openModal({{ $task->id }}, {{ $task->project_id }}, '{{ addslashes($task->title) }}')">
                            Submit
                        </button>
                        @else
                        <span>Submitted</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">No tasks assigned to you yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Submit Task Modal -->
        <div id="taskModal" class="modal">
            <div class="modal-content">
                <span class="close-btn" onclick="closeModal()">&times;</span>
                <h2>Submit Task</h2>
                <form id="taskForm" action="{{ url('/developer/mytask/store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="task_id" id="modal_task_id">
                    <input type="hidden" name="project_id" id="modal_project_id">

                    <label>Task Name</label>
                    <input type="text" id="modal_task_name" name="title" readonly>

                    <label>Task Details</label>
                    <textarea name="task_details" rows="4" placeholder="Write details here..." required></textarea>

                    <label>Upload ZIP File</label>
                    <input type="file" name="zip_file" accept=".zip" required>

                    <button type="submit" class="btn-upload">Submit Task</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openModal(taskId, projectId, taskTitle) {
            document.getElementById("modal_task_id").value = taskId;
            document.getElementById("modal_project_id").value = projectId;
            document.getElementById("modal_task_name").value = taskTitle;

            document.getElementById("taskModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("taskModal").style.display = "none";
        }

        // Close modal on click outside
        window.onclick = function(event) {
            const modal = document.getElementById("taskModal");
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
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
