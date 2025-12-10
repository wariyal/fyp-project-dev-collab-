<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificates - DevCollab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/developer/ceretificates.css') }}">
    <style>
        /* ==== BUTTON ==== */
        .btn-add {
            background: var(--primary-color);
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            color: #000;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            margin-bottom: 15px;
            margin-top: 25px;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        /* ==== MODAL ==== */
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
            background: var(--card-bg);
            padding: 20px;
            border-radius: var(--border-radius);
            width: 450px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-content h2 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 22px;
            cursor: pointer;
            color: var(--danger, #e74c3c);
        }

        /* ==== FORM ==== */
        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: none;
            border-radius: 6px;
            background: var(--sidebar-bg);
            color: var(--text-color);
            font-size: 14px;
        }

        .btn-submit {
            background: var(--primary-color);
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            color: #000;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        /* ==== TABLE ==== */
        .record-table {
          
            width: 100%;
            border-collapse: collapse;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .record-table th,
        .record-table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #333;
            font-size: 14px;
        }

        .record-table th {
            background: var(--sidebar-bg);
            color: var(--primary-color);
        }

        .btn-delete {
            background: var(--danger, #e74c3c);
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: #c0392b;
        }
    </style>

</head>

<body class="dark-theme">
    <!-- Sidebar -->
    @include('developer.layout.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        @include('developer.layout.topbar')

        <!-- Add Record Button -->
        <button style="margin-left: 5px"  class="btn-add" onclick="openModal()">+ Add Certificate Request</button>

        <!-- Records Table -->
        <h2 >📋 Your Certificate Requests</h2>
        <table class="record-table">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Owner ID</th>
                    <th>Developer ID</th>
                    <th>Project ID</th>
                    <th>Skills</th>
                    <th>Remarks</th>
                    <th>Status</th>
                    <th>Ceretificate</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($certificates as $cert)
                    <tr>
                        <td>{{ $cert->full_name }}</td>
                        <td>{{ $cert->email }}</td>
                        <td>{{ $cert->owner->name ?? $cert->owner_id }}</td>
                        <td>{{ $cert->developer->name ?? $cert->developer_id }}</td>
                        <td>{{ $cert->project->project_name ?? $cert->project_id }}</td>
                        <td>{{ $cert->skills }}</td>
                        <td>{{ $cert->remarks }}</td>
                        <td>
                            @if ($cert->status == 'pending')
                                <span style="color: orange;">Pending</span>
                            @elseif($cert->status == 'approved')
                                <span style="color: green;">Approved</span>
                            @else
                                <span style="color: red;">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if ($cert->status === 'approved')
                                <a href="{{ url('/developer/certificate/download', $cert->id) }}" class="btn-download">
                                    <i class="fas fa-download"></i> Download Certificate
                                </a>
                            @else
                                <span class="text-yellow-500">⏳ Waiting for Approval</span>
                            @endif

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal" id="formModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>📌 Submit Certificate Request</h2>
            <form method="POST" action="{{ url('/developer/certificate/request') }}">
                @csrf
                <div class="form-group">
                    <label>Select Project</label>
                    <select name="project_id" id="projectSelect" required>
                        <option value="">-- Select Project --</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->project->id }}"
                                data-owner-name="{{ $project->project->owner->name }}"
                                data-owner-id="{{ $project->project->owner->id }}">
                                {{ $project->project->project_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Owner</label>
                    <input type="text" id="ownerSelect" readonly placeholder="Owner will be auto-selected">
                    <input type="hidden" name="owner_id" id="ownerIdInput">
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="{{ Auth::user()->name }}" required>
                </div>

                <div class="form-group">
                    <label>Email (for certificate delivery)</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required>
                </div>

                <div class="form-group">
                    <label>Skills</label>
                    <input type="text" name="skills" placeholder="web dev,app dev,etc" required>
                </div>

                <div class="form-group">
                    <label>Remarks </label>
                    <textarea name="remarks" rows="3"></textarea>
                </div>

                <!-- Hidden fields -->

                <input type="hidden" name="developer_id" value="{{ Auth::id() }}">
                <input type="hidden" name="status" value="pending">

                <button type="submit" class="btn-submit">Submit Request</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("formModal");

        function openModal() {
            modal.style.display = "flex";
        }

        function closeModal() {
            modal.style.display = "none";
        }
        window.onclick = function(e) {
            if (e.target == modal) {
                closeModal();
            }
        }
    </script>


    <script>
        const projectSelect = document.getElementById('projectSelect');
        const ownerSelect = document.getElementById('ownerSelect');
        const ownerIdInput = document.getElementById('ownerIdInput');

        projectSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const ownerName = selectedOption.getAttribute('data-owner-name') || '';
            const ownerId = selectedOption.getAttribute('data-owner-id') || '';

            ownerSelect.value = ownerName; // Show owner's name
            ownerIdInput.value = ownerId; // Submit owner's ID
        });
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
