<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    public function dashboard()
    {

        // Get complaints for this user
        $myComplaints = \App\Models\Complaint::with(['feedback', 'assignedWorker'])->where('user_id', \Illuminate\Support\Facades\Auth::id())->orderBy('created_at', 'desc')->get();

        $totalCount = $myComplaints->count();
        $pendingCount = $myComplaints->where('status', 'Pending')->count();
        $inProgressCount = $myComplaints->where('status', 'In Progress')->count();
        $completedCount = $myComplaints->where('status', 'Completed')->count();
        
        // Calculate points
        $feedbackCount = $myComplaints->filter(function($c) { return $c->feedback !== null; })->count();
        $engagementPoints = ($totalCount * 10) + ($feedbackCount * 5);

        // Generate dynamic notifications
        $notifications = [];
        foreach ($myComplaints as $c) {
            $notifications[] = [
                'message' => "Complaint submitted: " . $c->location,
                'time' => $c->created_at->toDateTimeString()
            ];
            if ($c->assigned_at) {
                $notifications[] = [
                    'message' => "Complaint assigned to worker: " . $c->location,
                    'time' => $c->assigned_at->toDateTimeString()
                ];
            }
            if ($c->started_at) {
                $notifications[] = [
                    'message' => "Worker started resolving: " . $c->location,
                    'time' => $c->started_at->toDateTimeString()
                ];
            }
            if ($c->resolved_at) {
                $notifications[] = [
                    'message' => "Complaint resolved: " . $c->location,
                    'time' => $c->resolved_at->toDateTimeString()
                ];
            }
        }
        
        usort($notifications, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        $notifications = array_slice($notifications, 0, 7);

        $user = ['email' => \Illuminate\Support\Facades\Auth::user()->email, 'name' => \Illuminate\Support\Facades\Auth::user()->name, 'role' => 'user'];
        
        return view('user.dashboard', compact(
            'myComplaints', 'user', 'totalCount', 'pendingCount', 
            'inProgressCount', 'completedCount', 'engagementPoints', 'notifications'
        ));
    }

    public function awareness()
    {
        return view('user.awareness');
    }

    public function create()
    {

        return view('user.create_complaint');
    }

    public function store(Request $request)
    {

        $request->validate([
            'location' => 'required|string',
            'type' => 'required|in:dry,wet,hazardous,e-waste,medical',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'video' => 'nullable|mimes:mp4,mov|max:10240',
            'time_slot' => 'nullable|string',
            'phone' => 'nullable|numeric|digits:10'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('complaints', 'public');
        }
        
        $videoPath = null;
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('complaints_video', 'public');
        }

        $priority = 'Medium';
        $keywords = ['urgent', 'smell', 'overflow', 'emergency', 'hazardous', 'medical'];
        foreach ($keywords as $word) {
            if (stripos($request->description, $word) !== false) {
                $priority = 'High';
                break;
            }
        }

        $isAnonymous = $request->has('anonymous');
        $uuid = Str::uuid()->toString();
        $shortId = strtoupper(substr($uuid, 0, 8));

        \App\Models\Complaint::create([
            'short_id' => $shortId,
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'anonymous' => $isAnonymous,
            'location' => $request->location,
            'type' => $request->type,
            'description' => $request->description,
            'image' => $path,
            'video' => $videoPath,
            'status' => 'Pending',
            'priority' => $priority,
            'time_slot' => $request->time_slot,
            'phone' => $request->phone,
        ]);



        return redirect()->route('user.dashboard')->with('success', "Complaint #{$shortId} submitted successfully! You earned +10 points.");
    }
    
    public function edit($id)
    {

        $complaint = \App\Models\Complaint::where('id', $id)->where('user_id', \Illuminate\Support\Facades\Auth::id())->first();
        
        if (!$complaint || $complaint->status !== 'Pending') {
            return redirect()->route('user.dashboard')->with('error', 'Cannot edit this complaint.');
        }

        return view('user.edit_complaint', compact('complaint'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'location' => 'required|string',
            'type' => 'required|in:dry,wet,hazardous,e-waste,medical',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $complaint = \App\Models\Complaint::where('id', $id)->where('user_id', \Illuminate\Support\Facades\Auth::id())->where('status', 'Pending')->first();
        if ($complaint) {
            $complaint->location = $request->location;
            $complaint->type = $request->type;
            $complaint->description = $request->description;
            
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('complaints', 'public');
                $complaint->image = $path;
            }
            $complaint->save();
        }

        return redirect()->route('user.dashboard')->with('success', 'Complaint updated successfully!');
    }

    public function cancel($id)
    {

        \App\Models\Complaint::where('id', $id)->where('user_id', \Illuminate\Support\Facades\Auth::id())->where('status', 'Pending')->delete();

        return redirect()->route('user.dashboard')->with('success', 'Complaint cancelled successfully.');
    }

    public function submitFeedback(Request $request, $id)
    {

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $complaint = \App\Models\Complaint::where('id', $id)->where('user_id', \Illuminate\Support\Facades\Auth::id())->where('status', 'Completed')->first();
        if ($complaint && !$complaint->feedback) {
            \App\Models\Feedback::create([
                'complaint_id' => $complaint->id,
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
        }

        return redirect()->route('user.dashboard')->with('success', 'Feedback submitted! You earned +5 points.');
    }
}
