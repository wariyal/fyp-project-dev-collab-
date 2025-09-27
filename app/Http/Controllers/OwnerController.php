<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Addproject;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ApplyProject;
use App\Models\TaskSubmission;
use App\Models\Feedback;
use App\Models\Certificate;
use App\Mail\CertificateApprovedMail;
use Illuminate\Support\Facades\Mail;


use Illuminate\Support\Facades\Storage;


class OwnerController extends Controller
{
 public function owner_index()
{
    $ownerId = auth()->id();

    // ✅ Projects Count
    $countprojects = AddProject::where('owner_id', $ownerId)->count();
    $countcompleteProjects = AddProject::where('owner_id', $ownerId)
        ->where('project_status', 'complete')->count();
    $countpendingProjects = AddProject::where('owner_id', $ownerId)
        ->where('project_status', 'pending')->count();

    // ✅ Pending Applications (ApplyProject requests)
    $pendingApplications = ApplyProject::whereHas('project', function ($q) use ($ownerId) {
        $q->where('owner_id', $ownerId);
    })->where('status', 'pending')->count();

    // ✅ Active Team Members
    $activeTeamMembers = Team::whereHas('project', function ($q) use ($ownerId) {
        $q->where('owner_id', $ownerId);
    })->count();

    // ✅ Tasks Count
    $totalTasks = Task::where('owner_id', $ownerId)->count();
    $completedTasks = Task::where('owner_id', $ownerId)
        ->where('status', 'completed')->count();
    $taskProgress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

    // ✅ Certificates Count
    $pendingCertificates = Certificate::where('owner_id', $ownerId)
        ->where('status', 'pending')->count();
    $approvedCertificates = Certificate::where('owner_id', $ownerId)
        ->where('status', 'approved')->count();
    $rejectedCertificates = Certificate::where('owner_id', $ownerId)
        ->where('status', 'rejected')->count();

    // ✅ Latest Feedbacks
    $latestFeedbacks = Feedback::where('owner_id', $ownerId)
        ->latest()
        ->take(5)
        ->get();

    // ✅ Latest Tasks
    $latestTasks = Task::where('owner_id', $ownerId)
        ->latest()
        ->take(5)
        ->get();

    return view('owner.dashboard', compact(
        'countprojects',
        'countcompleteProjects',
        'countpendingProjects',
        'pendingApplications',
        'activeTeamMembers',
        'totalTasks',
        'completedTasks',
        'taskProgress',
        'pendingCertificates',
        'approvedCertificates',
        'rejectedCertificates',
        'latestFeedbacks',
        'latestTasks'
    ));
}

    public function owner_profile()
    {
        $user = auth()->user();
        return view('owner.profile', compact('user'));
    }
    public function owner_edit_settings($id)
    {
        $user = User::find($id);
        return view('owner.profile-edit-setting', compact('user'));
    }
    public function owner_notifications()
    {
        return view('owner.notification');
    }
  public function owner_certificate()
{
    $ownerId = auth()->id(); // Current logged-in owner

    // Fetch only certificate requests sent to this owner
    $certificates = Certificate::with(['project', 'developer', 'owner'])
        ->where('owner_id', $ownerId)
        ->latest()
        ->get();

    return view('owner.certificate', compact('certificates'));
}


    // Approve certificate

public function approve($id)
{
    $certificate = Certificate::findOrFail($id);

    // Update status to approved
    $certificate->update(['status' => 'approved']);

    // Send simple approval email
    Mail::send('owner.mail.ceretificate-mail', ['data' => $certificate], function ($message) use ($certificate) {
        $message->to($certificate->email)
                ->subject('Your Certificate Request Approved!');
    });

    return back()->with('success', 'Certificate Approved & Email Sent!');
}


// Reject certificate
public function reject($id)
{
    $certificate = Certificate::findOrFail($id);
    $certificate->update(['status' => 'rejected']);

    return back()->with('error', 'Certificate request rejected!');
}
    public function owner_myproject()
    {
        $ownerId = auth()->user()->id;

        $projects = Addproject::where('owner_id', $ownerId)->get();

        return view('owner.myprojects', compact('projects', 'ownerId'));
    }

   public function owner_addproject(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'project_name' => 'required|string|max:255',
        'project_type' => 'required|string|max:255',
        'project_language' => 'nullable|string|max:255',
        'project_description' => 'required|string|max:1000',
        'project_team' => 'required|string|max:255',
        'project_duration' => 'required|string|max:255',
    ]);

    // Create project
    Addproject::create([
        'owner_id' => auth()->id(),
        'project_name' => $validated['project_name'],
        'project_type' => $validated['project_type'],
        'project_language' => $validated['project_language'] ?? null,
        'project_description' => $validated['project_description'],
        'project_team' => $validated['project_team'],
        'project_duration' => $validated['project_duration'],
    ]);

    return redirect()->back()->with('success', 'Project added successfully!');
}

public function owner_tasks()
{
    $ownerId = auth()->id();

    // Owner ke projects ke IDs
    $projects = AddProject::where('owner_id', $ownerId)->get();
    $projectIds = $projects->pluck('id');

    // Owner ke projects ke liye accepted team members
    $teams = Team::whereIn('project_id', $projectIds)
                 ->where('status', 'active')
                 ->with('developer', 'project')
                 ->get();

    // Owner ke projects ke tasks
    $tasks = Task::whereIn('project_id', $projectIds)
                 ->with(['team.developer', 'project'])
                 ->get();

    return view('owner.tasks', compact('teams', 'projects', 'tasks'));
}

public function owner_add_tasks(Request $request)
{
    $request->validate([
        'project_id'  => 'required|exists:add_projects,id',
        'team_id'     => 'required|exists:add_teams,id',
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'deadline'    => 'nullable|date|after:today',
    ]);

    // Verify the team belongs to the selected project
    $team = Team::where('id', $request->team_id)
                ->where('project_id', $request->project_id)
                ->firstOrFail();

    Task::create([
        'project_id'  => $request->project_id,
        'team_id'     => $request->team_id,
        'owner_id'    => auth()->id(),
        'title'       => $request->title,
        'description' => $request->description,
        'assigned_at' => now(),
        'deadline'    => $request->deadline ?? now()->addDay(),
        'status'      => 'pending',
    ]);

    return back()->with('success', 'Task assigned to your team successfully.');
}


public function submitTask(Request $request, $id)
{
    // 1️⃣ Validate file input
    $request->validate([
        'file' => 'required|mimes:pdf,doc,docx,png,jpg,jpeg|max:2048', // max 2MB
    ]);

    // 2️⃣ Find the task
    $task = Task::findOrFail($id);

    // 3️⃣ Store the uploaded file
    $filePath = $request->file('file')->store('tasks', 'public');

    // 4️⃣ Update task status and save file path
    $task->update([
        'status' => 'completed',
        'submitted_file' => $filePath, // Make sure this column exists in migration
    ]);

    // 6️⃣ Redirect with success message
    return back()->with('success', 'Task submitted successfully and marked as completed.');
}

public function destroy($id)
{
    $task = Task::findOrFail($id);

    $task->delete();

    return redirect()->back()->with(['success' => true, 'message' => 'Task deleted successfully']);
}
    // Show all applications for owner's projects
    public function owner_application()
    {
        $ownerId = Auth::id();
        $projectIds = Addproject::where('owner_id', $ownerId)->pluck('id');
        $requests = ApplyProject::whereIn('add_project_id', $projectIds)->get();
        return view('owner.application', compact('requests'));
    }

    // Accept request and add to team automatically
    public function owner_accept_request($id)
    {
        $request = ApplyProject::findOrFail($id);

        // Add to Team
        Team::create([
            'owner_id' => Auth::id(),
            'project_id' => $request->add_project_id,
            'developer_id' => $request->developer_id,
            'role' => 'contributor',  // default role
            'joining_date' => now(),
            'status' => 'active',
        ]);

        // Update ApplyProject status
        $request->status = 'accepted';
        $request->save();

        return redirect()->back()->with('success', 'Request accepted and member added to team!');
    }

    // Reject request and delete
    public function owner_reject_request($id)
    {
        $request = ApplyProject::findOrFail($id);
        $request->delete();
        return redirect()->back()->with('error', 'Request rejected and deleted!');
    }

    // Show all team members
    public function owner_team()
    {
        $ownerId = Auth::id();
        // Get all project IDs of owner
        $projectIds = Addproject::where('owner_id', $ownerId)->pluck('id');
        $teams = Team::whereIn('project_id', $projectIds)->get();
        return view('owner.team', compact('teams'));
    }

    

public function owner_feedback()
{
    $ownerId = auth()->id(); // current logged in owner

    // Fetch all submitted tasks for this owner
    $submissions = TaskSubmission::with(['task', 'project', 'contributor', 'owner'])
        ->where('owner_id', $ownerId)
        ->latest()
        ->get();

    return view('owner.feedback', compact('submissions'));
}
public function downloadSubmission($id)
{
    $submission = TaskSubmission::findOrFail($id);

    // File path in public disk
    $filePath = $submission->zip_file; // e.g. task_submissions/abc123.zip

    // Direct public URL
    $publicUrl = Storage::disk('public')->url($filePath);

    return redirect($publicUrl); // Browser me direct download/open hoga
}


public function feebackstore(Request $request)
{
    $request->validate([
        'task_id'       => 'required|exists:add_tasks,id',
        'project_id'    => 'required|exists:add_projects,id',
        'contributor_id'=> 'required|exists:users,id',
        'owner_id'      => 'required|exists:users,id',
        'feedback'      => 'required|string',
        'rating'        => 'required|integer|min:1|max:5',
    ]);  

    // 1️⃣ Feedback save karo
    Feedback::create($request->all());

    // 2️⃣ TaskSubmission ka status update karo
    TaskSubmission::where('task_id', $request->task_id)
        ->where('contributor_id', $request->contributor_id)
        ->update(['status' => 'reviewed']);

    return back()->with('success', 'Feedback submitted successfully!');
}



    public function owner_update_store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $request->id,
        ]);
        $updateimage = null;
        if ($request->hasFile('image')) {
            $updateimage = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $updateimage);
        } else {
            $updateimage = $request->old_image;
        }
        User::find($request->id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'bio' => $request->bio,
            'skill' => $request->skill,
            'experience_level' => $request->experience_level,
            'github_link' => $request->github_link,
            'linkedin_link' => $request->linkedin_link,
            'project_type' => $request->project_type,
            'image' => $updateimage,
        ]);
        return redirect('/owner/profile/create')->with('success', 'Profile updated successfully');
    }
}