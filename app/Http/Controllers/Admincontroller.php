<?php

namespace App\Http\Controllers;
use App\Models\Certificate;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\Team;
use App\Models\Addproject;
use App\Models\User;
use App\Models\ApplyProject;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Pest\Configuration\Project;

class Admincontroller extends Controller
{

    public function admin_register()
    {
        return view('admin.admin-register');
    }

    public function admin_register_store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed', // confirm field ke liye "confirmed" use hoga
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',  // fixed admin role
            'status' => true,     // default active
        ]);

        return redirect()->back()->with('success', 'Admin registered successfully!');
    }



    public function adminindex()
    {
        // show all data on admin dashboard
        $users = User::all();
        $projects = Addproject::all();
        $teams = Team::with('developer')->get();
        $tasks = Task::with(['project', 'owner', 'team'])->get();
        $applyprojects = ApplyProject::with(['developer', 'project'])->get();
        $certificate = Certificate::with(['project', 'developer', 'owner'])->get();
       $taskSubmission = TaskSubmission::with(['task','project','owner','contributor'])->get();

      $feedbacks = Feedback::with('owner','contributor')->latest()->get();

       $admin = auth()->user(); // jo admin login hai usi ka data

        //Count all the data on admin dashbaord
        $countusers = User::count();
        $countprojects = Addproject::count();
        $countteams = Team::count();
        $counttasks = Task::count();
        $countapplyprojects = ApplyProject::count();
        $countcertificates = Certificate::count();
        $countTaskSubmission = TaskSubmission::count();
        $countfeedback = Feedback::count();
        $countActiveUsers = User::where('status', 1)->count();
        $countInactiveUsers = User::where('status', 0)->count();
        $countcompleteProjects = Addproject::where('project_status', 'complete')->count();
        $countpendingProjects = Addproject::where('project_status', 'pending')->count();
        // ✅ Rozana submissions count (last 30 days)
    $submissions = TaskSubmission::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->take(30)
        ->get();

    $submissionDates = $submissions->pluck('date');
    $submissionCounts = $submissions->pluck('total');

    // ✅ User roles count
    $roles = User::select('role', DB::raw('count(*) as total'))
        ->groupBy('role')
        ->get();

    $roleLabels = $roles->pluck('role');
    $roleCounts = $roles->pluck('total');

        return view('admin.dashboard', compact('users','admin', 'submissionDates', 'submissionCounts', 'roleLabels', 'roleCounts','projects', 'teams', 'tasks', 'applyprojects', 'certificate', 'feedbacks', 'taskSubmission', 'countusers', 'countprojects', 'countteams', 'counttasks', 'countapplyprojects', 'countcertificates', 'countTaskSubmission', 'countfeedback', 'countActiveUsers', 'countInactiveUsers', 'countcompleteProjects', 'countpendingProjects'));
    }

    public function Dev_about()
    {
        return view('about');
    }

 public function Dev_index()
{
    // ✅ Developer count
    $DeveloperCount = User::where('role', 'developer')->count();

    // ✅ Completed projects count
    $ProjectCount = AddProject::where('project_status', 'complete')->count();

    // ✅ Approved certificates count
    $CertificateCount = Certificate::where('status', 'approved')->count();

    return view('index', compact('DeveloperCount', 'ProjectCount', 'CertificateCount'));
}

}
