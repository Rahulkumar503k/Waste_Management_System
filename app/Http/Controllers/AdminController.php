<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {

        $complaints = \App\Models\Complaint::with(['feedback', 'assignedWorker', 'user'])->orderBy('created_at', 'desc')->get();

        $pendingCount = $complaints->where('status', 'Pending')->count();
        $inProgressCount = $complaints->where('status', 'In Progress')->count();
        $completedCount = $complaints->where('status', 'Completed')->count();
        $totalCount = $complaints->count();

        // Chart Data: Status
        $statusData = [$pendingCount, $inProgressCount, $completedCount];

        // Chart Data: Complaints by Date
        $dates = $complaints->map(function ($c) {
            return $c->created_at ? $c->created_at->format('M d') : 'Unknown';
        })->countBy();
        
        $chartDates = $dates->keys()->all();
        $chartCounts = $dates->values()->all();

        // Top Worker
        $workers = $complaints->where('status', 'Completed')->groupBy('worker')->map(function($group) { return $group->count(); });
        $topWorker = $workers->sortDesc()->keys()->first() ?? null;
        $topWorkerCount = $workers->sortDesc()->first() ?? 0;
        
        $workerPerformance = $complaints->filter(function($c) { return $c->worker !== null; })->groupBy('worker')->map(function ($workerComplaints) {
            return [
                'completed' => $workerComplaints->where('status', 'Completed')->count(),
                'pending' => $workerComplaints->where('status', '!=', 'Completed')->count()
            ];
        });

        // Admin Insights: Ratings
        $feedbackComplaints = $complaints->filter(function($c) { return $c->feedback !== null; });
        $totalFeedbackCount = $feedbackComplaints->count();
        $averageRating = $totalFeedbackCount > 0 ? $feedbackComplaints->pluck('feedback.rating')->avg() : 0;

        // Generate dynamic notifications for Recent Activity
        $recentComplaints = \App\Models\Complaint::orderBy('updated_at', 'desc')->take(15)->get();
        $notifications = [];
        foreach ($recentComplaints as $c) {
            if ($c->created_at) {
                $notifications[] = [
                    'message' => 'New complaint submitted at ' . $c->location,
                    'time' => $c->created_at->toDateTimeString()
                ];
            }
            if ($c->assigned_at) {
                $notifications[] = [
                    'message' => 'Worker assigned to complaint at ' . $c->location,
                    'time' => $c->assigned_at->toDateTimeString()
                ];
            }
            if ($c->started_at) {
                $notifications[] = [
                    'message' => 'Worker started working at ' . $c->location,
                    'time' => $c->started_at->toDateTimeString()
                ];
            }
            if ($c->resolved_at) {
                $notifications[] = [
                    'message' => 'Task completed by worker at ' . $c->location,
                    'time' => $c->resolved_at->toDateTimeString()
                ];
            }
        }
        usort($notifications, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        $notifications = array_slice($notifications, 0, 7);

        return view('admin.dashboard', compact(
            'complaints', 'pendingCount', 'inProgressCount', 'completedCount', 'totalCount',
            'statusData', 'chartDates', 'chartCounts', 'topWorker', 'topWorkerCount', 'workerPerformance', 
            'totalFeedbackCount', 'averageRating', 'notifications'
        ));
    }

    public function assignWorker(Request $request, $id)
    {

        $request->validate([
            'worker_email' => 'required|email'
        ]);

        $worker = \App\Models\User::where('email', $request->worker_email)->where('role', 'worker')->first();

        if ($worker) {
            $complaint = \App\Models\Complaint::find($id);
            if ($complaint) {
                $complaint->assigned_worker_id = $worker->id;
                $complaint->assigned_at = now();
                $complaint->save();


            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Worker assigned successfully!');
    }

    public function deleteComplaint($id)
    {
        $complaint = \App\Models\Complaint::findOrFail($id);
        $complaint->delete();

        return redirect()->back()->with('success', 'Complaint deleted successfully');
    }

    public function createWorker()
    {
        return view('admin.create-worker');
    }

    public function storeWorker(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'worker'
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Worker created successfully');
    }
}
