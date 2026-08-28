<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Settings;
use App\Models\Admin;
use App\Models\Project;
use App\Models\Task;
use App\Models\Department;
use App\Models\Faq;
use App\Models\Images;
use App\Models\Testimony;
use App\Models\Content;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show Admin Dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Project Statistics
        $total_projects = Project::count();
        $active_projects = Project::where('status', 'active')->count();
        $completed_projects = Project::where('status', 'completed')->count();
        $on_hold_projects = Project::where('status', 'on-hold')->count();

        // Task Statistics
        $total_tasks = Task::count();
        $pending_tasks = Task::where('status', 'pending')->count();
        $in_progress_tasks = Task::where('status', 'in-progress')->count();
        $completed_tasks = Task::where('status', 'completed')->count();
        $review_tasks = Task::where('status', 'review')->count();
        $blocked_tasks = Task::where('status', 'blocked')->count();
        $overdue_tasks = Task::where('status', '!=', 'completed')
            ->where('due_date', '<', now()->toDateString())
            ->count();

        // User Statistics
        $user_count = User::count();
        $active_users = User::where('status', 'active')->count();
        $blocked_users = User::where('status', 'blocked')->count();

        // Department Statistics
        $department_count = Department::count();

        // Recent Projects
        $recent_projects = Project::with(['manager', 'tasks'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Task Status Counts for Chart
        $task_status_counts = [
            'pending' => $pending_tasks,
            'in_progress' => $in_progress_tasks,
            'review' => $review_tasks,
            'completed' => $completed_tasks,
            'blocked' => $blocked_tasks,
        ];

        // Project Status Counts for Chart
        $project_status_counts = [
            'planning' => Project::where('status', 'planning')->count(),
            'active' => $active_projects,
            'on-hold' => $on_hold_projects,
            'completed' => $completed_projects,
            'cancelled' => Project::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', [
            'title' => 'Dashboard',
            'stats' => [
                'total_projects' => $total_projects,
                'active_projects' => $active_projects,
                'completed_projects' => $completed_projects,
                'on_hold_projects' => $on_hold_projects,
                'total_tasks' => $total_tasks,
                'pending_tasks' => $pending_tasks,
                'in_progress_tasks' => $in_progress_tasks,
                'completed_tasks' => $completed_tasks,
                'overdue_tasks' => $overdue_tasks,
                'user_count' => $user_count,
                'active_users' => $active_users,
                'blocked_users' => $blocked_users,
                'department_count' => $department_count,
            ],
            'recent_projects' => $recent_projects,
            'task_status_counts' => $task_status_counts,
            'project_status_counts' => $project_status_counts,
        ]);
    }

    // ========== SETTINGS ==========
    public function settings()
    {
        $settings = Settings::first();
        return view('admin.settings', [
            'title' => 'System Settings',
            'settings' => $settings,
        ]);
    }

    // ========== FRONTEND MANAGEMENT ==========
    public function frontpage()
    {
        return view('admin.frontpage', [
            'title' => 'Front Page Management',
            'faqs' => Faq::orderByDesc('id')->get(),
            'images' => Images::orderBy('id', 'desc')->get(),
            'testimonies' => Testimony::orderBy('id', 'desc')->get(),
            'contents' => Content::orderBy('id', 'desc')->get(),
        ]);
    }

    // ========== ADMIN PROFILE ==========
    public function adminprofile()
    {
        return view('admin.adminprofile', [
            'title' => 'Admin Profile',
        ]);
    }

    public function updateProfile(Request $request)
    {
        $admin = auth('admin')->user();
        
        $request->validate([
            'firstName' => 'nullable|string|max:191',
            'lastName' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:191',
        ]);

        $admin->firstName = $request->firstName;
        $admin->lastName = $request->lastName;
        $admin->phone = $request->phone;
        $admin->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $admin = auth('admin')->user();
        
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()->back()->with('success', 'Password changed successfully!');
    }

    // ========== USER MANAGEMENT ==========
    public function manageusers()
    {
        $users = User::with('department')->get();
        return view('admin.users.index', [
            'title' => 'Team Members',
            'users' => $users,
        ]);
    }

    public function viewuser($id)
    {
        $user = User::with('department')->where('id', $id)->first();
        
        if (!$user) {
            return redirect()->back()->with('error', 'User not found!');
        }
        
        $total_tasks = Task::where('assigned_to', $id)->count();
        $completed_tasks = Task::where('assigned_to', $id)->where('status', 'completed')->count();
        $pending_tasks = Task::where('assigned_to', $id)->where('status', 'pending')->count();
        $in_progress_tasks = Task::where('assigned_to', $id)->where('status', 'in-progress')->count();
        
        return view('admin.users.userdetails', [
            'user' => $user,
            'title' => "Manage {$user->name}",
            'total_tasks' => $total_tasks,
            'completed_tasks' => $completed_tasks,
            'pending_tasks' => $pending_tasks,
            'in_progress_tasks' => $in_progress_tasks,
        ]);
    }

    public function edituser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', [
            'title' => 'Edit User',
            'user' => $user,
        ]);
    }

    public function updateuser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:users,email,' . $id,
            'role' => 'nullable|in:admin,manager,member',
            'status' => 'nullable|in:active,blocked',
            'position' => 'nullable|string|max:191',
            'phone' => 'nullable|string|max:191',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = $request->only(['name', 'email', 'role', 'status', 'position', 'phone']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        
        return redirect()->route('admin.manageusers')->with('success', 'User updated successfully!');
    }

    public function delsystemuser($id)
    {
        $user = User::findOrFail($id);
        
        // Delete user's tasks assignments (set to null)
        Task::where('assigned_to', $id)->update(['assigned_to' => null]);
        
        // Delete the user
        $user->delete();
        
        return redirect()->route('admin.manageusers')->with('success', 'User deleted successfully!');
    }

    public function adduser()
    {
        return view('admin.users.create', [
            'title' => 'Add User',
        ]);
    }

    public function saveuser(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'nullable|in:admin,manager,member',
        ]);

        $user = User::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'username' => $request['username'] ?? strtolower(str_replace(' ', '_', $request['name'])),
            'password' => Hash::make($request->password),
            'role' => $request['role'] ?? 'member',
            'status' => 'active',
        ]);

        return redirect()->route('admin.manageusers')->with('success', 'User created successfully!');
    }

    public function emailverify($id)
    {
        User::where('id', $id)->update([
            'email_verified_at' => now(),
        ]);
        return redirect()->back()->with('success', 'User email verified successfully!');
    }

    public function ublock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'blocked']);
        return redirect()->back()->with('success', 'User blocked successfully!');
    }

    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        return redirect()->back()->with('success', 'User unblocked successfully!');
    }

    public function resetpswd($id)
    {
        $tempPassword = \Illuminate\Support\Str::random(12);
        $user = User::findOrFail($id);
        $user->password = Hash::make($tempPassword);
        $user->save();
        
        return redirect()->back()->with('success', "Password reset to: {$tempPassword}");
    }

    public function addmanager()
    {
        return view('admin.addmanager')->with([
            'title' => 'Add Manager',
        ]);
    }

    public function madmin()
    {
        return view('admin.madmin')->with([
            'admins' => Admin::orderBy('id', 'desc')->get(),
            'title' => 'Manage Admins',
        ]);
    }

    // ========== REPORTS ==========
    public function reports()
    {
        return view('admin.reports.index', [
            'title' => 'Reports & Analytics',
        ]);
    }
}