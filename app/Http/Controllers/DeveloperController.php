<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Applyproject;
use App\Models\Certificate;
use App\Models\Task;
use App\Models\Team;
use App\Models\TaskSubmission;
use App\Models\Feedback;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Addproject;
class DeveloperController extends Controller
{
public function dev_index()
{
    $developerId = auth()->id();
    $user = auth()->user();

    // === PROJECTS ===
    $activeProjectsCount = AddProject::whereHas('teamMembers', function ($q) use ($developerId) {
        $q->where('developer_id', $developerId);
    })->where('project_status', 'active')->count();

    $completedProjectsCount = AddProject::whereHas('teamMembers', function ($q) use ($developerId) {
        $q->where('developer_id', $developerId);
    })->where('project_status', 'complete')->count();

    $pendingProjectsCount = AddProject::whereHas('teamMembers', function ($q) use ($developerId) {
        $q->where('developer_id', $developerId);
    })->where('project_status', 'pending')->count();

    // === APPLY PROJECT REQUESTS ===
    $applyRequestsTotal = ApplyProject::where('developer_id', $developerId)->count();
    $applyRequestsPending = ApplyProject::where('developer_id', $developerId)->where('status', 'pending')->count();
    $applyRequestsAccepted = ApplyProject::where('developer_id', $developerId)->where('status', 'accepted')->count();
    $applyRequestsRejected = ApplyProject::where('developer_id', $developerId)->where('status', 'rejected')->count();

    // === TASKS ===
    $totalTasks = Task::whereHas('submissions', function ($q) use ($developerId) {
        $q->where('contributor_id', $developerId);
    })->count();

    $pendingTasks = Task::whereHas('submissions', function ($q) use ($developerId) {
        $q->where('contributor_id', $developerId)->where('status', 'pending');
    })->count();

    $completedTasks = Task::whereHas('submissions', function ($q) use ($developerId) {
        $q->where('contributor_id', $developerId)->where('status', 'reviewed');
    })->count();

    // === SKILL PROGRESS ===
    $skillProgress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

    // === UPCOMING DEADLINES ===
    $upcomingDeadlines = Task::whereHas('submissions', function ($q) use ($developerId) {
        $q->where('contributor_id', $developerId);
    })->where('status', 'pending')
      ->whereNotNull('deadline')
      ->orderBy('deadline', 'asc')
      ->take(5)
      ->get();

    // === RECOMMENDED PROJECTS (based on skills + project_type) ===
    $skills = explode(',', $user->skills ?? '');
    $recommendedProjectsCount = AddProject::where(function ($q) use ($skills, $user) {
        foreach ($skills as $skill) {
            $q->orWhere('project_language', 'LIKE', "%$skill%");
        }
        if ($user->project_type) {
            $q->orWhere('project_type', 'LIKE', "%{$user->project_type}%");
        }
    })->where('project_status', 'active')->count();

    // === FEEDBACKS ===
    $feedbacks = Feedback::where('contributor_id', $developerId)->latest()->take(5)->get();

    // === CERTIFICATES ===
    $certificatesTotal = Certificate::where('developer_id', $developerId)->count();
    $certificatesPending = Certificate::where('developer_id', $developerId)->where('status', 'pending')->count();
    $certificatesApproved = Certificate::where('developer_id', $developerId)->where('status', 'approved')->count();
    $certificatesRejected = Certificate::where('developer_id', $developerId)->where('status', 'rejected')->count();

    return view('developer.dashboard', compact(
        'activeProjectsCount',
        'completedProjectsCount',
        'pendingProjectsCount',
        'applyRequestsTotal',
        'applyRequestsPending',
        'applyRequestsAccepted',
        'applyRequestsRejected',
        'totalTasks',
        'pendingTasks',
        'completedTasks',
        'skillProgress',
        'upcomingDeadlines',
        'recommendedProjectsCount',
        'feedbacks',
        'certificatesTotal',
        'certificatesPending',
        'certificatesApproved',
        'certificatesRejected'
    ));
}


    public function dev_profile()
    {
        $user = auth()->user();
        return view('developer.profile', compact('user'));
    }

    // Edit Profile Settings (only own profile)
    public function dev_edit_settings($id)
    {
        $user = User::find($id);
        return view('developer.profile-edit-setting', compact('user'));
    }
    public function dev_update_store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $request->id,
        ]);
        $updatedevimage = null;
        if ($request->hasFile('image')) {
            $updatedevimage = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $updatedevimage);
        } else {
            $updatedevimage = $request->old_image;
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
            'image' => $updatedevimage,
        ]);

        return redirect('/developer/profile')->with('success', 'Profile updated successfully');
    }
    public function dev_projects_request()
    {
        $tasks = Applyproject::where('developer_id', auth()->id())->where('status', '!=', 'accepted')->get();

        return view('developer.applyproject-request', compact('tasks'));
    }
    public function dev_projects()
    {
        $user = auth()->user();

        if ($user->project_type) {
            $projects = Addproject::where('project_type', $user->project_type)->get();
        } else {
            // Agar project_type select nahi kiya, to saare projects dikhao
            $projects = Addproject::all();
        }

        return view('developer.applytoproject', compact('projects'));
    }

    public function dev_notifications()
    {
        $developerId = auth()->id();

        // Feedbacks fetch jo current developer ke liye hain
        $feedbacks = Feedback::with(['owner', 'project', 'task'])
            ->where('contributor_id', $developerId)
            ->latest()
            ->get();

        return view('developer.notification', compact('feedbacks'));
    }


    public function dev_myproject()
    {
        $developerId = Auth::id();

        $projects = AddProject::whereHas('applyprojects', function ($query) use ($developerId) {
            $query->where('developer_id', $developerId)
                ->where('status', 'accepted');
        })
            ->with([
                'applyprojects' => function ($query) use ($developerId) {
                    $query->where('developer_id', $developerId)
                        ->where('status', 'accepted');
                }
            ])
            ->get();

        // Debugging (remove after testing)
        // dd($projects->toArray());

        return view('developer.myprojects', compact('projects'));
    }

    public function dev_applyproject($id)
    {
        $projects = Addproject::findOrFail($id);
        $addProjectId = $projects->id;
        $projectName = $projects->project_name;

        return view('developer.applyprojects', compact('addProjectId', 'projectName'));
    }

    public function dev_applyproject_store(Request $request)
    {
        $request->validate([
            'add_project_id' => 'required|exists:add_projects,id',
            'project_name' => 'required|string|max:255',
            'project_porposal' => 'required|string|max:255',
            'project_language' => 'required|string|max:255',
            'project_skill' => 'required|string|max:255',
            'project_duration' => 'required|string|max:255',
            'profile_link' => 'required|url',
        ]);

        // Prevent duplicate application
        $exists = ApplyProject::where('add_project_id', $request->add_project_id)
            ->where('developer_id', auth()->id())
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'You have already applied for this project.');
        }

        // Store application
        ApplyProject::create([
            'add_project_id' => $request->add_project_id,
            'developer_id' => auth()->id(),
            'project_name' => $request->project_name,
            'project_porposal' => $request->project_porposal,
            'project_language' => $request->project_language,
            'project_skill' => $request->project_skill,
            'project_duration' => $request->project_duration,
            'profile_link' => $request->profile_link,
            'project_apply_date' => now(),
            'project_apply_time' => now(),
        ]);

        return redirect('/developer/projects')->with('success', 'Project request sent successfully!');
    }


    public function Show_task()
    {
        $developerId = auth()->id();

        // Developer ki active teams ke IDs
        $teamIds = Team::where('developer_id', $developerId)
            ->where('status', 'active')
            ->pluck('id');

        // Tasks fetch jo developer ke teams me hain
        $tasks = Task::whereIn('team_id', $teamIds)
            ->with(['project', 'owner', 'team.developer'])
            ->orderBy('deadline', 'asc')
            ->get();
        return view('developer.tasks', compact('tasks'));
    }

    public function submit_task(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:add_tasks,id',
            'project_id' => 'required|exists:add_projects,id',
            'task_details' => 'nullable|string',
            'zip_file' => 'required|file|mimes:zip',
        ]);

        $task = Task::findOrFail($request->task_id);

        // Upload ZIP file
        $zipPath = $request->file('zip_file')->store('task_submissions', 'public');


        // Create task submission
        TaskSubmission::create([
            'task_id' => $task->id,
            'project_id' => $request->project_id,
            'owner_id' => $task->owner_id,
            'contributor_id' => auth()->id(),
            'task_details' => $request->task_details,
            'zip_file' => $zipPath,
            'status' => 'pending',
        ]);
        return back()->with('success', 'Task submitted and marked as completed!');
    }

    // Show certificate request form for a project
    // Show certificate request form for a project
    public function dev_certificate()
    {
        $developerId = auth()->id();

        // Sirf wo projects jahan developer apply kar chuka aur accepted ho
        $projects = ApplyProject::where('developer_id', $developerId)
            ->where('status', 'accepted')
            ->with('project') // project relation
            ->get();

        // Sirf wo certificates jahan developer ne request ki aur jo accept ho gayi
        $certificates = Certificate::where('developer_id', $developerId)
            ->with(['project', 'owner'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('developer.certificate', compact('projects', 'certificates'));
    }
    // Store contributor's certificate request
    public function ceretificate_store(Request $request)
    {
        $request->validate([
            'project_id' => 'required',
            'owner_id' => 'required',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'skills' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        Certificate::create([
            'project_id' => $request->project_id,
            'developer_id' => Auth::id(),
            'owner_id' => $request->owner_id,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'skills' => $request->skills,
            'remarks' => $request->remarks,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Your certificate request has been submitted!');
    }


    public function download_certificate($id)
    {
        $certificate = Certificate::findOrFail($id);

        // Only allow download if approved
        if ($certificate->status !== 'approved') {
            return redirect()->back()->with('error', '❌ Certificate is not approved yet!');
        }

        // Load your blade file (correct path)
        $pdf = Pdf::loadView('owner.mail.ceretificate', ['data' => $certificate]);

        return $pdf->download('certificate_' . $certificate->id . '.pdf');
    }
}