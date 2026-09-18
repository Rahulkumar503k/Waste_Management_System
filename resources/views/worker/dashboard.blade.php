@extends('layouts.app')

@section('content')
<style>
    /* Custom Styling for Worker Dashboard */
    .metric-card {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        border-radius: 15px;
        border: none;
    }
    .metric-card:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
    }
    .icon-box {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.7rem;
    }
    
    .card-dark-blue { background-color: #0f172a; color: white; }
    .card-yellow { background-color: #f59e0b; color: white; }
    .card-orange { background-color: #f97316; color: white; }
    .card-green { background-color: #10b981; color: white; }
    
    body.dark-mode .card.card-dark-blue { background-color: #0f172a !important; color: white !important; }
    body.dark-mode .card.card-yellow { background-color: #f59e0b !important; color: white !important; }
    body.dark-mode .card.card-orange { background-color: #f97316 !important; color: white !important; }
    body.dark-mode .card.card-green { background-color: #10b981 !important; color: white !important; }

    body.dark-mode .modal-content { background-color: #1e1e1e; color: #ffffff; border-color: #333333; }
    body.dark-mode .modal-header { border-bottom-color: #333333; }
    body.dark-mode .modal-footer { border-top-color: #333333; }
    body.dark-mode .task-card { background-color: #1e1e1e !important; border-color: #333333 !important; }
    
    .complaint-card {
        display: flex;
        gap: 16px;
        align-items: flex-start;
        padding: 16px;
        border-radius: 14px;
    }
    .complaint-card img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 12px;
        flex-shrink: 0;
    }
    .complaint-content {
        flex: 1;
    }
    .complaint-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .complaint-desc {
        font-size: 13px;
        line-height: 1.4;
        max-height: 60px;
        overflow: hidden;
    }
    .card-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .card-meta {
        font-size: 12px;
        margin-top: 8px;
    }
    .feedback-box {
        margin-top: 10px;
        padding: 10px;
        font-size: 13px;
    }

    .task-card {
        transition: all 0.2s ease-in-out;
        border-top: 4px solid transparent;
        border-bottom: 0;
        border-left: 0;
        border-right: 0;
        border-radius: 12px;
        overflow: hidden;
    }
    .task-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    .task-card.priority-high { border-top-color: #dc3545; }
    .task-card.priority-medium { border-top-color: #f59e0b; }
    .task-card.priority-low { border-top-color: #10b981; }
    
    .filter-card {
        border-radius: 12px;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
    }
    
    .sidebar-card {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    
    .worker-performance-card,
    .recent-activity-card {
        max-height: 300px;
        overflow-y: auto;
    }

    .worker-performance-card::-webkit-scrollbar,
    .recent-activity-card::-webkit-scrollbar {
        width: 6px;
    }

    .worker-performance-card::-webkit-scrollbar-thumb,
    .recent-activity-card::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <div>
        <h3 class="fw-bold mb-0">Worker Tasks Portal</h3>
        <p class="text-muted mb-0">Manage your assigned duties efficiently.</p>
    </div>
</div>

<!-- 4 Top Cards -->
<div class="row mb-5 g-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card metric-card card-dark-blue shadow-sm h-100">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-2 fw-medium">Total Assigned</h6>
                    <h2 class="fw-bold mb-0">{{ $totalCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25 shadow-sm">
                    <i class="bi bi-list-task text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card metric-card card-yellow shadow-sm h-100">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-2 fw-medium">Pending</h6>
                    <h2 class="fw-bold mb-0">{{ $pendingCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25 shadow-sm">
                    <i class="bi bi-hourglass-top text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card metric-card card-orange shadow-sm h-100">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-2 fw-medium">In Progress</h6>
                    <h2 class="fw-bold mb-0">{{ $inProgressCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25 shadow-sm">
                    <i class="bi bi-tools text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card metric-card card-green shadow-sm h-100">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-2 fw-medium">Completed</h6>
                    <h2 class="fw-bold mb-0">{{ $completedCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25 shadow-sm">
                    <i class="bi bi-check-circle text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-5">
    <div class="col-lg-8 mb-4">
        <!-- Filters -->
        <div class="card filter-card shadow-sm border-0 mb-4 pb-2">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-funnel-fill text-primary me-2 fs-5"></i>
                    <h6 class="mb-0 fw-bold text-dark">Filter Tasks</h6>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <select id="filterStatus" class="form-select border-0 shadow-sm bg-white">
                            <option value="">All Statuses</option>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="filterPriority" class="form-select border-0 shadow-sm bg-white">
                            <option value="">All Priorities</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group shadow-sm rounded">
                            <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="searchTable" class="form-control border-0" placeholder="Search location or description...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task List -->
        <div id="taskList">
            @forelse($assignedComplaints as $complaint)
                @php
                    $priority = $complaint['priority'] ?? 'Medium';
                    $priorityClass = 'priority-' . strtolower($priority);
                    $created = \Carbon\Carbon::parse($complaint['created_at']);
                    $started = isset($complaint['started_at']) ? \Carbon\Carbon::parse($complaint['started_at']) : null;
                    $resolved = isset($complaint['resolved_at']) ? \Carbon\Carbon::parse($complaint['resolved_at']) : null;
                @endphp
                <div class="card task-card mb-4 shadow-sm bg-white border-0 {{ $priorityClass }}" 
                    data-status="{{ $complaint['status'] }}" 
                    data-priority="{{ $priority }}">
                    
                    <!-- Card Header: Badges & Time -->
                    <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2 align-items-center">
                            @if($priority == 'High')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> High Priority</span>
                            @elseif($priority == 'Medium')
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50 px-2 py-1"><i class="bi bi-circle-fill text-warning me-1" style="font-size: 0.5rem"></i> Medium</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i class="bi bi-arrow-down-circle me-1"></i> Low</span>
                            @endif
                            
                            @if($complaint['type'] == 'wet')
                                <span class="badge rounded-pill" style="background-color: var(--c-medium); color: white; padding: 0.35rem 0.65rem;">Wet Waste</span>
                            @elseif($complaint['type'] == 'dry')
                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1">Dry Waste</span>
                            @elseif($complaint['type'] == 'hazardous')
                                <span class="badge bg-danger shadow-sm rounded-pill px-2 py-1">Hazardous</span>
                            @elseif($complaint['type'] == 'e-waste')
                                <span class="badge bg-secondary shadow-sm rounded-pill px-2 py-1">E-Waste</span>
                            @else
                                <span class="badge bg-dark shadow-sm text-uppercase rounded-pill px-2 py-1">{{ $complaint['type'] }}</span>
                            @endif
                        </div>
                        <div class="text-muted small d-none d-md-block">
                            @php 
                                $assignedTime = isset($complaint['assigned_at']) ? \Carbon\Carbon::parse($complaint['assigned_at']) : $created;
                            @endphp
                            <i class="bi bi-clock me-1 text-primary"></i> {{ $assignedTime->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-0 mt-2">
                        <div class="complaint-card">
                            
                            <!-- Image -->
                            <div class="flex-shrink-0">
                                    @if($complaint['image'])
                                        <a href="{{ asset('storage/' . $complaint['image']) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $complaint['image']) }}" alt="Location" class="rounded-3 shadow-sm" style="border: 1px solid #e5e7eb;">
                                        </a>
                                    @else
                                        <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm" style="width: 90px; height: 90px;">
                                            <i class="bi bi-camera text-secondary fs-3 mb-1"></i>
                                            <span style="font-size: 0.65rem">No Image</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Content -->
                                <div class="complaint-content">
                                    <h5 class="complaint-title search-target mb-1 text-dark"><a href="https://maps.google.com/?q={{ urlencode($complaint['location']) }}" target="_blank" class="text-decoration-none text-dark hover-primary"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $complaint['location'] }}</a></h5>
                                    <p class="complaint-desc text-muted mb-2 search-target">{{ strip_tags($complaint['description']) }}</p>
                                    
                                    <div class="card-meta d-flex align-items-center mt-auto text-muted">
                                        @if($resolved)
                                        <div class="mt-1 text-success fw-semibold bg-success bg-opacity-10 d-inline-block px-2 py-1 rounded">
                                            <i class="bi bi-check2-circle me-1"></i> Resolved at {{ $resolved->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            <!-- Right: Actions -->
                            <div class="card-actions">
                                
                                @if($complaint['worker'] === null)
                                    <span class="badge bg-light text-dark shadow-sm border px-3 py-2 mb-2 w-100 text-center"><i class="bi bi-person-slash text-danger me-1"></i> Unassigned</span>
                                    <form action="{{ route('worker.accept', $complaint['id']) }}" method="POST" class="w-100 m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill w-100"><i class="bi bi-plus-circle me-1"></i> Accept Task</button>
                                    </form>
                                @elseif($complaint['status'] == 'Pending')
                                    <span class="badge px-3 py-2 text-dark shadow-sm mb-2 w-100 text-center" style="background-color:#fef3c7; border: 1px solid #fcd34d;"><i class="bi bi-hourglass-top text-warning me-1"></i> Pending</span>
                                    <form action="{{ route('worker.start', $complaint['id']) }}" method="POST" class="w-100 m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill text-dark w-100"><i class="bi bi-play-fill me-1"></i> Start Task</button>
                                    </form>
                                @elseif($complaint['status'] == 'In Progress')
                                    <span class="badge px-3 py-2 text-dark shadow-sm mb-2 w-100 text-center" style="background-color:#dbeafe; border: 1px solid #bfdbfe;"><i class="bi bi-tools text-primary me-1"></i> In Progress</span>
                                    <button class="btn btn-success btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill w-100" onclick="openCompleteModal('{{ $complaint['id'] }}')"><i class="bi bi-check-circle-fill me-1"></i> Complete</button>
                                @else
                                    <span class="badge px-3 py-2 text-dark shadow-sm mb-2 w-100 text-center" style="background-color:#d1fae5; border: 1px solid #a7f3d0;"><i class="bi bi-check2-all text-success me-1"></i> Completed</span>
                                    @if(isset($complaint['proof_image']))
                                        <a href="{{ asset('storage/' . $complaint['proof_image']) }}" target="_blank" class="btn btn-outline-primary btn-sm px-4 py-2 fw-bold rounded-pill shadow-sm bg-white w-100"><i class="bi bi-image me-1"></i> View Proof</a>
                                    @endif
                                @endif
                                
                            </div>
                        </div>

                        <!-- Feedback Section embedded (Full Width Below) -->
                        @if($complaint['status'] === 'Completed' && !empty($complaint['feedback']))
                            @php
                                $r = $complaint['feedback']['rating'];
                                $colorClass = $r >= 4 ? 'text-success' : ($r == 3 ? 'text-warning' : 'text-danger');
                            @endphp
                            <div class="feedback-box mt-3 rounded bg-light border-start border-4 {{ $r >= 4 ? 'border-success' : ($r == 3 ? 'border-warning' : 'border-danger') }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-chat-quote-fill me-1 text-primary"></i> User Feedback</span>
                                    <div class="{{ $colorClass }} fw-bold fs-6">
                                        {{ $r }} <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                                <p class="text-muted small mb-0 fst-italic">"{{ $complaint['feedback']['comment'] ?: 'No comment provided' }}"</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center p-5 bg-white rounded shadow-sm border text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-3 mb-0">You have no tasks assigned at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Leaderboard -->
        <div class="card sidebar-card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom pt-3 pb-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-trophy-fill text-warning me-2 fs-5"></i>Top Performers</h6>
                <span class="badge bg-light text-muted border">This Week</span>
            </div>
            <div class="card-body p-0">
                <div class="worker-performance-card p-3">
                <ul class="list-group list-group-flush mb-0">
                    @forelse($leaderboard as $index => $worker)
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 py-3 {{ $worker['email'] === \Illuminate\Support\Facades\Auth::user()->email ? 'bg-primary bg-opacity-10' : '' }}">
                            <div class="d-flex align-items-center">
                                @if($index === 0)
                                    <div class="bg-warning text-dark me-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px;"><i class="bi bi-star-fill"></i></div>
                                @elseif($index === 1)
                                    <div class="bg-secondary text-white me-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px;"><i class="bi bi-award-fill"></i></div>
                                @elseif($index === 2)
                                    <div class="text-white me-3 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px; background-color:#cd7f32;"><i class="bi bi-award-fill"></i></div>
                                @else
                                    <div class="bg-light text-muted border me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:36px; height:36px; font-weight:600;">{{ $index + 1 }}</div>
                                @endif
                                <div>
                                    <span class="fw-bold d-block {{ $worker['email'] === \Illuminate\Support\Facades\Auth::user()->email ? 'text-primary' : 'text-dark' }}" style="font-size:0.95rem;">{{ explode('@', $worker['email'])[0] }}</span>
                                    @if($worker['email'] === \Illuminate\Support\Facades\Auth::user()->email)
                                        <span class="badge bg-primary mt-1" style="font-size:0.6rem; letter-spacing:0.5px">YOU</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-end bg-light px-3 py-1 rounded">
                                <h5 class="fw-bold text-success mb-0" style="font-size:1.1rem;">{{ $worker['completed'] }}</h5>
                                <span class="small text-muted fw-bold" style="font-size:0.6rem; text-transform:uppercase;">Tasks</span>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-5 border-0">
                            <i class="bi bi-stars fs-1 text-light mb-2 d-block"></i>
                            No active workers yet.
                        </li>
                    @endforelse
                </ul>
                </div>
            </div>
        </div>

        <!-- System Notifications -->
        <div class="card sidebar-card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom pt-3 pb-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-bell-fill text-info me-2 fs-5"></i>Recent Activity</h6>
            </div>
            <div class="card-body p-0">
                <div class="recent-activity-card p-3">
                <ul class="list-group list-group-flush list-unstyled m-0 position-relative">
                    <div class="position-absolute h-100" style="left: 6px; top: 0; width: 2px; background-color: #e2e8f0; z-index: 1;"></div>
                    @forelse($notifications as $note)
                        <li class="position-relative mb-4 ps-4 border-0">
                            <div class="position-absolute bg-primary rounded-circle border border-white border-2" style="width:14px; height:14px; left:0px; top:3px; z-index: 2; box-shadow: 0 0 0 2px #e2e8f0;"></div>
                            <div class="small fw-bold text-dark mb-1" style="line-height: 1.3;">{{ $note['message'] }}</div>
                            <div class="text-muted d-flex align-items-center" style="font-size: 0.70rem;">
                                <i class="bi bi-clock me-1"></i>
                                {{ str_contains($note['time'], 'ago') ? $note['time'] : \Carbon\Carbon::parse($note['time'])->setTimezone('Asia/Kolkata')->diffForHumans() }}
                            </div>
                        </li>
                    @empty
                        <li class="text-muted small ps-4">No recent activity.</li>
                    @endforelse
                </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Proof of Completion Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold" id="completeModalLabel"><i class="bi bi-check-circle me-2 text-success"></i> Mark Task Completed</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="completeForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 shadow-sm small">
                        Please upload a clear photo of the resolved issue as proof of completion. This will be visible to administrators.
                    </div>
                    <div class="mb-3 mt-4">
                        <label for="proof_image" class="form-label fw-bold small text-uppercase"><i class="bi bi-camera me-1"></i> Upload Image Evidence</label>
                        <input class="form-control" type="file" id="proof_image" name="proof_image" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm fw-bold px-4"><i class="bi bi-cloud-upload me-1"></i> Submit Proof</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const filterStatus = document.getElementById("filterStatus");
        const filterPriority = document.getElementById("filterPriority");
        const searchInput = document.getElementById("searchTable");
        const cards = document.querySelectorAll(".task-card");

        function filterTasks() {
            const statusVal = filterStatus.value.toLowerCase();
            const priorityVal = filterPriority.value.toLowerCase();
            const searchVal = searchInput.value.toLowerCase();

            cards.forEach(card => {
                const rowStatus = card.getAttribute("data-status").toLowerCase();
                const rowPriority = card.getAttribute("data-priority").toLowerCase();
                
                const locationText = card.querySelector('h5.search-target') ? card.querySelector('h5.search-target').textContent.toLowerCase() : '';
                const descText = card.querySelector('p.search-target') ? card.querySelector('p.search-target').textContent.toLowerCase() : '';
                const textContent = locationText + ' ' + descText;

                const matchStatus = statusVal === "" || rowStatus === statusVal;
                const matchPriority = priorityVal === "" || rowPriority === priorityVal;
                const matchSearch = searchVal === "" || textContent.includes(searchVal);

                if (matchStatus && matchPriority && matchSearch) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            });
        }

        filterStatus.addEventListener("change", filterTasks);
        filterPriority.addEventListener("change", filterTasks);
        searchInput.addEventListener("keyup", filterTasks);
    });
    
    function openCompleteModal(id) {
        const form = document.getElementById('completeForm');
        // Replace the unassigned ID with the actual id
        form.action = "{{ route('worker.complete', ':id') }}".replace(':id', id);
        var myModal = new bootstrap.Modal(document.getElementById('completeModal'));
        myModal.show();
    }
</script>
@endsection
