<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Feedback - DevCollab</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <link rel="stylesheet" href="{{ url('/assets/css/owner/feedback.css')}}" />
  <style>
    /* Basic table & modal styles */
    .task-table { width: 100%; border-collapse: collapse; margin-top: 30px; margin-left: -20px }
    .task-table th, .task-table td { padding: 10px; text-align: center; border: 1px solid #333; }
    .status.complete { color: green; font-weight: bold; }
    .status.in-progress { color: orange; font-weight: bold; }
    .feedback-btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; background: #3498db; color: #fff; }
    .feedback-btn:hover { background: #2980b9; }

    .modal { display: none; position: fixed; inset:0; background: rgba(0,0,0,0.7); justify-content: center; align-items: center; z-index: 2000; }
    .modal-content { background: #2c3e50; padding: 20px; border-radius: 8px; width: 400px; color: #fff; position: relative; }
    .modal-content h3 { margin-bottom: 15px; }
    .modal-content textarea { width: 100%; padding: 8px; border-radius: 5px; border: none; margin-bottom: 10px; }
    .modal-content input[type="hidden"] {}
    .submit-btn { padding: 8px 14px; border: none; border-radius: 5px; background: #27ae60; color: #fff; cursor: pointer; }
    .submit-btn:hover { background: #2ecc71; }
    .close { position: absolute; top:10px; right:15px; font-size: 20px; cursor: pointer; }
  </style>
</head>
<body class="dark-theme">

  @include('owner.layout.mobile-toggle')
  @include('owner.layout.sidebar')

  <div class="main-content">
    @include('owner.layout.topbar')

    <div class="task-section">
      <h2 style="margin-top: 40px">Submitted Tasks</h2>
      <table class="task-table">
        <thead>
          <tr>
            <th>Task Name</th>
            <th>Project</th>
            <th>Owner</th>
            <th>Developer</th>
            <th>Status</th>
            <th>Submission</th>
            <th>Feedback</th>
          </tr>
        </thead>
        <tbody>
          @forelse($submissions as $submission)
          <tr>
            <td>{{ $submission->task->title ?? 'N/A' }}</td>
            <td>{{ $submission->project->project_name ?? 'N/A' }}</td>
            <td>{{ $submission->owner->name ?? 'N/A' }}</td>
            <td>{{ $submission->contributor->name ?? 'N/A' }}</td>
            <td><span class="status {{ $submission->status == 'reviewed' ? 'complete' : 'in-progress' }}">{{ ucfirst($submission->status) }}</span></td>
            <td>
              @if($submission->zip_file)
                <a href="{{ Storage::disk('public')->url($submission->zip_file) }}" download>Download ZIP</a>
              @else
                No file
              @endif
            </td>
            <td>
              <button class="feedback-btn" onclick="openFeedbackForm({{ $submission->task->id }}, {{ $submission->project->id }}, {{ $submission->contributor->id }})">
                Give Feedback
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8">No submitted tasks yet.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Feedback Modal -->
  <div id="feedbackModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeFeedbackForm()">&times;</span>
      <h3>Submit Feedback</h3>

      <form id="feedbackForm" action="{{ url('/feedback/submit/store') }}" method="POST">
        @csrf
        <input type="hidden" name="task_id" id="task_id">
        <input type="hidden" name="project_id" id="project_id">
        <input type="hidden" name="contributor_id" id="contributor_id">
        <input type="hidden" name="owner_id" value="{{ auth()->id() }}">

        <textarea name="feedback" placeholder="Write your feedback here..." required></textarea>

        <div class="rating-section">
          <p>Rate Developer:</p>
          <div class="star-rating">
            @for($i=1; $i<=5; $i++)
              <label>
                <input type="radio" name="rating" value="{{ $i }}"> 
                @for($j=1; $j<=$i; $j++) ⭐ @endfor
              </label><br>
            @endfor
          </div>
        </div>

        <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit</button>
      </form>
    </div>
  </div>

  <script>
    function openFeedbackForm(taskId, projectId, contributorId){
      document.getElementById('task_id').value = taskId;
      document.getElementById('project_id').value = projectId;
      document.getElementById('contributor_id').value = contributorId;
      document.getElementById('feedbackModal').style.display = 'flex';
    }

    function closeFeedbackForm() {
      document.getElementById('feedbackModal').style.display = 'none';
    }
  </script>

</body>
</html>
