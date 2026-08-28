<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['project', 'assignee', 'creator'])->get();
        $stats = [
            'total' => $tasks->count(),
            'pending' => $tasks->where('status', 'pending')->count(),
            'in_progress' => $tasks->where('status', 'in-progress')->count(),
            'completed' => $tasks->where('status', 'completed')->count(),
            'overdue' => $tasks->filter(function($task) { return $task->isOverdue; })->count()
        ];
        return view('admin.tasks.index', compact('tasks', 'stats'));
    }

    public function create()
    {
        $projects = Project::where('status', 'active')->get();
        $users = User::whereIn('role', ['admin', 'manager', 'member'])->get();
        return view('admin.tasks.create', compact('projects', 'users'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'in:pending,in-progress,review,completed,blocked',
            'priority' => 'in:low,medium,high,critical',
            'due_date' => 'nullable|date|after:today',
            'estimated_hours' => 'nullable|numeric|min:0|max:999.99'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['created_by'] = auth()->id();
        Task::create($data);

        return redirect()->route('admin.tasks.index')->with('success', 'Task created successfully!');
    }

    public function show($id)
    {
        $task = Task::with(['project', 'assignee', 'creator', 'timeLogs', 'comments.user'])->findOrFail($id);
        return view('admin.tasks.show', compact('task'));
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $projects = Project::where('status', 'active')->get();
        $users = User::whereIn('role', ['admin', 'manager', 'member'])->get();
        return view('admin.tasks.edit', compact('task', 'projects', 'users'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'in:pending,in-progress,review,completed,blocked',
            'priority' => 'in:low,medium,high,critical',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0|max:999.99',
            'actual_hours' => 'nullable|numeric|min:0|max:999.99'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $task->update($request->all());
        return redirect()->route('admin.tasks.index')->with('success', 'Task updated successfully!');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
        return redirect()->route('admin.tasks.index')->with('success', 'Task deleted successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->status = $request->status;
        $task->save();
        return response()->json(['success' => true, 'message' => 'Status updated!']);
    }

    public function assign(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->assigned_to = $request->user_id;
        $task->save();
        return response()->json(['success' => true, 'message' => 'Task assigned successfully!']);
    }
}