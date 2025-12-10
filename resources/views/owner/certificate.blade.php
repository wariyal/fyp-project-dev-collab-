<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Certificates - DevCollab</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link rel="stylesheet" href="{{ url('/assets/css/owner/ownercertificate.css')}} "/>
  <link rel="stylesheet" href="{{ url('/assets/css/owner/ownerdashboard.css')}}" />
</head>
<body class="dark-theme">
  <!-- Mobile Menu Toggle -->
  @include('owner.layout.mobile-toggle')
  <!-- Sidebar -->
  @include('owner.layout.sidebar')

<div class="main-content">
  <!-- Top Bar -->
  @include('owner.layout.topbar')

  <div class="certificates-section">
    <div class="section-header">
      <h2>📋 Developer Records</h2>
    </div>

    <!-- Developer Records Table -->
    <table class="record-table" id="recordsTable">
      <thead>
        <tr>
          <th>User Name</th>
          <th>User Email</th>
          <th>Owner ID</th>
          <th>Developer ID</th>
          <th>Project ID</th>
          <th>Developer Name</th>
          <th>Developer Email</th>
          <th>Remarks</th>
          <th>Status</th>
          <th>Action</th>
    
        </tr>
      </thead>
    <tbody>
@forelse($certificates as $cert)
<tr>
    <td>{{ $cert->developer->name ?? 'N/A' }}</td>
    <td>{{ $cert->developer->email ?? 'N/A' }}</td>
   <td>{{ $cert->owner->name ?? 'N/A' }}</td>
<td>{{ $cert->developer->name ?? 'N/A' }}</td>
<td>{{ $cert->project->project_name ?? 'N/A' }}</td>
    <td>{{ $cert->developer->name ?? 'N/A' }}</td>
    <td>{{ $cert->developer->email ?? 'N/A' }}</td>
    <td>{{ $cert->remarks ?? '-' }}</td>
    <td>{{ ucfirst($cert->status) }}</td>
    <td>
    @if($cert->status == 'pending')
        <a href="{{ url('/certificate/request/approved',$cert->id) }}" 
           class="btn-approve">Approve</a>
          <br>
        <a href="{{ url('/certificate/request/reject',$cert->id) }}" 
           class="btn-reject">Reject</a>
    @endif
</td>

</tr>
@empty
<tr>
    <td colspan="10">No certificate requests yet.</td>
</tr>
@endforelse
</tbody>

    </table>
  </div>
</div>

<!-- Update Modal -->
{{-- <div class="modal" id="updateModal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeUpdateModal()">&times;</span>
    <h2>✏️ Update Developer</h2>
    <form id="updateForm">
      <div class="form-group">
        <label>Developer Name</label>
        <input type="text" name="developername" id="updateDevName" required>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" id="updateStatus" required>
          <option value="Pending">Pending</option>
          <option value="Approved">Approved</option>
          <option value="Rejected">Rejected</option>
        </select>
      </div>
      <button type="submit" class="btn-submit">Save Changes</button>
    </form>
  </div>
</div> --}}

<style>
  .record-table {
    width: 80%;
    border-collapse: collapse;
    background: var(--card-bg);
    border-radius: var(--border-radius);
    overflow: hidden;
    margin-left: -25px
   
  }
  .record-table th, .record-table td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #333;
    font-size: 14px;
    margin-right: 10px
  }
  .record-table th {
    background: var(--sidebar-bg);
    color: var(--primary-color);
  }
  .btn-approve {
    display: inline-block;
    background-color: #4CAF50; /* green */
    color: #fff;
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    margin-right: 5px;
    margin: 5px;
    
}

.btn-approve:hover {
    background-color: #45a049;
}

.btn-reject {
    display: inline-block;
    background-color: #e74c3c; /* red */
    color: #fff;
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.btn-reject:hover {
    background-color: #c0392b;
}

.btn-download {
    display: inline-block;
    background-color: #3498db; /* blue */
    color: #fff;
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.btn-download:hover {
    background-color: #2980b9;
}

  /* ==== Modal ==== */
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
    width: 400px;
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
  }
  .btn-submit:hover {
    background: var(--primary-dark);
    color: #fff;
  }
</style>

<script>
  let currentRow = null;

  function openUpdateModal(button) {
    currentRow = button.closest("tr");
    const devName = currentRow.cells[5].textContent;
    const status = currentRow.cells[8].textContent;

    document.getElementById("updateDevName").value = devName;
    document.getElementById("updateStatus").value = status;

    document.getElementById("updateModal").style.display = "flex";
  }

  function closeUpdateModal() {
    document.getElementById("updateModal").style.display = "none";
  }

  document.getElementById("updateForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const newDevName = document.getElementById("updateDevName").value;
    const newStatus = document.getElementById("updateStatus").value;

    currentRow.cells[5].textContent = newDevName;
    currentRow.cells[8].textContent = newStatus;

    closeUpdateModal();
  });

  window.onclick = function(e) {
    const modal = document.getElementById("updateModal");
    if (e.target == modal) {
      closeUpdateModal();
    }
  }
</script>

</body>
</html>