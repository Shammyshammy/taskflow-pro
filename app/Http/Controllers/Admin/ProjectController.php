<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['manager', 'department', 'tasks'])->get();
        $stats = [
            'total' => $projects->count(),
            'active' => $projects->where('status', 'active')->count(),
            'completed' => $projects->where('status', 'completed')->count(),
            'on_hold' => $projects->where('status', 'on-hold')->count()
        ];
        return view('admin.projects.index', compact('projects', 'stats'));
    }

    public function create()
    {
        $managers = User::where('role', 'manager')->orWhere('role', 'admin')->get();
        $departments = Department::all();
        return view('admin.projects.create', compact('managers', 'departments'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'in:planning,active,on-hold,completed,cancelled',
            'priority' => 'in:low,medium,high,critical'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Project::create($request->all());
        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function show($id)
    {
        $project = Project::with(['tasks.assignee', 'tasks.creator', 'manager', 'department', 'team'])->findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $managers = User::where('role', 'manager')->orWhere('role', 'admin')->get();
        $departments = Department::all();
        return view('admin.projects.edit', compact('project', 'managers', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'in:planning,active,on-hold,completed,cancelled',
            'priority' => 'in:low,medium,high,critical'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $project->update($request->all());
        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $project->status = $request->status;
        $project->save();
        return response()->json(['success' => true, 'message' => 'Status updated!']);
    }
}