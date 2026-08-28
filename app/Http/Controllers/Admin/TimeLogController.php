<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimeLog;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TimeLogController extends Controller
{
    public function index()
    {
        $timeLogs = TimeLog::with(['task', 'user'])->orderBy('created_at', 'desc')->get();
        $stats = [
            'total_hours' => $timeLogs->sum('hours'),
            'total_entries' => $timeLogs->count(),
        ];
        return view('admin.time-logs.index', compact('timeLogs', 'stats'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_id' => 'required|exists:tasks,id',
            'hours' => 'required|numeric|min:0.5|max:24',
            'description' => 'nullable|string',
            'log_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['user_id'] = auth()->id();

        TimeLog::create($data);
        return redirect()->back()->with('success', 'Time logged successfully!');
    }

    public function destroy($id)
    {
        $timeLog = TimeLog::findOrFail($id);
        $timeLog->delete();
        return redirect()->back()->with('success', 'Time log deleted!');
    }
}