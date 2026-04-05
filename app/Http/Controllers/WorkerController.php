<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function dashboard()
    {
        $email = \Illuminate\Support\Facades\Auth::user()->email;

        // Worker can see unassigned or complaints assigned to them
        $assignedComplaints = \App\Models\Complaint::with(['feedback', 'assignedWorker', 'user'])
            ->whereNull('assigned_worker_id')
            ->orWhere('assigned_worker_id', \Illuminate\Support\Facades\Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        $myAssigned = $assignedComplaints->where('assigned_worker_id', \Illuminate\Support\Facades\Auth::id());
        
        $totalCount = $myAssigned->count();
        $pendingCount = $myAssigned->where('status', 'Pending')->count();
        $inProgressCount = $myAssigned->where('status', 'In Progress')->count();
        $completedCount = $myAssigned->where('status', 'Completed')->count();
        $completionRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;

        // Create Leaderboard
        $completedComplaints = \App\Models\Complaint::with('assignedWorker')->where('status', 'Completed')->whereNotNull('assigned_worker_id')->get();
        
        $leaderboard = $completedComplaints
            ->groupBy('worker') // using getWorkerAttribute which returns email string
            ->map(function ($complaints, $workerEmail) {
                return [
                    'email' => $workerEmail,
                    'completed' => count($complaints)
                ];
            })
            ->sortByDesc('completed')
            ->values()
            ->all();

        // Check if top performer
        $topWorker = count($leaderboard) > 0 ? $leaderboard[0]['email'] : null;
        $isTopPerformer = ($topWorker === $email && $completedCount > 0);

        // Notifications
        $notifications = \App\Models\Complaint::where('assigned_worker_id', \Illuminate\Support\Facades\Auth::id())
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($c) {
                return [
                    'message' => 'Task updated: ' . $c->location,
                    'time' => $c->updated_at->toDateTimeString()
                ];
            })->toArray();

        return view('worker.dashboard', compact(
            'assignedComplaints', 'totalCount', 'pendingCount', 'inProgressCount', 
            'completedCount', 'isTopPerformer', 'leaderboard', 'notifications', 'completionRate'
        ));
    }

    public function acceptTask($id)
    {
        $email = \Illuminate\Support\Facades\Auth::user()->email;

        $complaint = \App\Models\Complaint::find($id);
        if ($complaint && is_null($complaint->assigned_worker_id)) {
            $complaint->assigned_worker_id = \Illuminate\Support\Facades\Auth::id();
            $complaint->assigned_at = now();
            $complaint->save();
            

        }

        return redirect()->route('worker.dashboard')->with('success', 'Task successfully accepted!');
    }

    public function startTask($id)
    {
        $email = \Illuminate\Support\Facades\Auth::user()->email;

        $complaint = \App\Models\Complaint::where('id', $id)->where('assigned_worker_id', \Illuminate\Support\Facades\Auth::id())->where('status', 'Pending')->first();
        if ($complaint) {
            $complaint->status = 'In Progress';
            $complaint->started_at = now();
            $complaint->save();
            

        }

        return redirect()->route('worker.dashboard')->with('success', 'Task progress started!');
    }

    public function markCompleted(Request $request, $id)
    {
        $email = \Illuminate\Support\Facades\Auth::user()->email;

        $request->validate([
            'proof_image' => 'nullable|image|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('proofs', 'public');
        }

        $complaint = \App\Models\Complaint::where('id', $id)->where('assigned_worker_id', \Illuminate\Support\Facades\Auth::id())->first();
        if ($complaint) {
            $complaint->status = 'Completed';
            $complaint->resolved_at = now();
            
            if ($path) {
                $complaint->proof_image = $path;
            }
            $complaint->save();
            

        }

        return redirect()->route('worker.dashboard')->with('success', 'Task marked as completed!');
    }
}
