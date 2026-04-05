@extends('layouts.app')

@section('content')
<style>
    /* Timeline Stepper CSS */
    .timeline-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 30px;
    }
    .timeline-steps::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        right: 0;
        height: 2px;
        background-color: var(--c-lightest);
        z-index: 1;
    }
    .timeline-step {
        position: relative;
        z-index: 2;
        text-align: center;
        width: 25%;
    }
    .timeline-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: var(--c-lightest);
        color: var(--c-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 0.9rem;
        border: 2px solid white;
    }
    .timeline-step.active .timeline-icon {
        background-color: var(--c-medium);
        color: white;
    }
    .timeline-step.active ~ .timeline-step .timeline-icon {
        background-color: var(--c-lightest);
        color: var(--c-dark);
    }
    .timeline-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--c-darkest);
    }
    .timeline-time {
        font-size: 0.65rem;
        color: #6c757d;
        display: block;
        margin-top: 3px;
    }
    
    /* Star Rating */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        color: #ddd;
        font-size: 1.5rem;
        padding: 0 2px;
        cursor: pointer;
        transition: color 0.2s;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107;
    }
    
    /* Metric Cards */
    .metric-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px;
        border: none;
    }
    .metric-card:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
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
    body.dark-mode .card { background-color: #1e1e1e; color: #ffffff; }
    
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
</style>

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--c-darkest)">My Dashboard</h3>
        <p class="text-muted small mb-0">Welcome back, {{ $user['name'] }}</p>
    </div>
    <div class="text-end">
        <div class="px-3 py-2 bg-warning rounded shadow-sm text-dark d-inline-block me-2 mb-2 mb-md-0">
            <span class="fw-bold"><i class="bi bi-star-fill me-1"></i> {{ $engagementPoints }}</span> <span class="small font-monospace">PTS</span>
        </div>
        <a href="{{ route('user.awareness') }}" class="btn btn-outline-success fw-bold shadow-sm me-2 mb-2 mb-md-0" style="border-width: 2px;"><i class="bi bi-lightbulb-fill me-1"></i> Waste Awareness</a>
        <a href="{{ route('complaints.create') }}" class="btn btn-theme fw-bold shadow-sm mb-2 mb-md-0"><i class="bi bi-plus-circle me-1"></i> New Complaint</a>
    </div>
</div>

<!-- Top Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card metric-card card-dark-blue shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                    <i class="bi bi-journal-text text-white fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-white mb-0">{{ $totalCount }}</h5>
                    <span class="small text-white text-opacity-75 text-uppercase fw-bold" style="font-size: 0.7rem;">Total Active</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card metric-card card-yellow shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                    <i class="bi bi-hourglass-split text-white fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-white mb-0">{{ $pendingCount }}</h5>
                    <span class="small text-white text-opacity-75 text-uppercase fw-bold" style="font-size: 0.7rem;">Pending</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card metric-card card-orange shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                    <i class="bi bi-tools text-white fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-white mb-0">{{ $inProgressCount }}</h5>
                    <span class="small text-white text-opacity-75 text-uppercase fw-bold" style="font-size: 0.7rem;">In Progress</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card metric-card card-green shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-white bg-opacity-25 p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                    <i class="bi bi-check2-circle text-white fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-white mb-0">{{ $completedCount }}</h5>
                    <span class="small text-white text-opacity-75 text-uppercase fw-bold" style="font-size: 0.7rem;">Completed</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Complaint List Side -->
    <div class="col-lg-8">
        <!-- Filters -->
        <div class="card shadow-sm border-0 mb-3" style="background-color: var(--c-lightest);">
            <div class="card-body p-2 d-flex flex-wrap gap-2">
                <input type="text" id="searchInput" class="form-control form-control-sm border-0 shadow-sm flex-grow-1" placeholder="Search location or description..." style="min-width: 200px;">
                <select id="statusFilter" class="form-select form-select-sm border-0 shadow-sm" style="width: auto;">
                    <option value="all">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
                <select id="typeFilter" class="form-select form-select-sm border-0 shadow-sm" style="width: auto;">
                    <option value="all">All Types</option>
                    <option value="wet">Wet Waste</option>
                    <option value="dry">Dry Waste</option>
                    <option value="hazardous">Hazardous</option>
                    <option value="e-waste">E-Waste</option>
                    <option value="medical">Medical</option>
                </select>
            </div>
        </div>

        <!-- Complaint Cards -->
        <div id="complaintsList">
            @forelse($myComplaints as $complaint)
                @php
                    $priority = $complaint['priority'] ?? 'Medium';
                    $priorityClass = 'priority-' . strtolower($priority);
                    $created = \Carbon\Carbon::parse($complaint['created_at']);
                    $started = isset($complaint['started_at']) ? \Carbon\Carbon::parse($complaint['started_at']) : null;
                    $resolved = isset($complaint['resolved_at']) ? \Carbon\Carbon::parse($complaint['resolved_at']) : null;
                @endphp
                <div class="card task-card mb-4 shadow-sm bg-white border-0 {{ $priorityClass }} complaint-card" 
                    data-status="{{ $complaint['status'] }}" 
                    data-type="{{ $complaint['type'] }}">
                    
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
                            <i class="bi bi-clock me-1 text-primary"></i> {{ $created->format('M d, Y') }}
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-column flex-lg-row gap-5 align-items-lg-center justify-content-between">
                            
                            <!-- Left: Image & Content -->
                            <div class="d-flex flex-column flex-sm-row gap-4 flex-grow-1">
                                <!-- Image -->
                                <div class="flex-shrink-0">
                                    @if($complaint['image'])
                                        <div class="position-relative d-inline-block cursor-pointer" data-bs-toggle="modal" data-bs-target="#modal-{{ $complaint['id'] }}">
                                            <img src="{{ asset('storage/' . $complaint['image']) }}" alt="Location" class="rounded-3 shadow-sm" style="width: 100px; height: 100px; object-fit: cover; border: 1px solid #e5e7eb;">
                                            <div class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle d-flex align-items-center justify-content-center border border-white" style="width: 24px; height: 24px; font-size: 0.7rem; transform: translate(25%, 25%);">
                                                <i class="bi bi-arrows-angle-expand"></i>
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm cursor-pointer" style="width: 100px; height: 100px;" data-bs-toggle="modal" data-bs-target="#modal-{{ $complaint['id'] }}">
                                            <i class="bi bi-camera text-secondary fs-3 mb-1"></i>
                                            <span style="font-size: 0.70rem">Details</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Content -->
                                <div>
                                    <h5 class="fw-bold mb-1 search-target"><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-{{ $complaint['id'] }}" class="text-decoration-none text-dark hover-primary">{{ $complaint['location'] }}</a></h5>
                                    <p class="text-muted small mb-3 search-target" style="line-height: 1.5;">{{ Str::limit($complaint['description'], 100) }}</p>
                                    
                                    <div class="d-flex align-items-center gap-2 mt-auto text-muted small">
                                        @if($complaint['status'] == 'Pending')
                                            <span class="badge text-dark" style="background-color:#fef3c7; border: 1px solid #fcd34d;"><i class="bi bi-hourglass-top text-warning me-1"></i> Pending</span>
                                        @elseif($complaint['status'] == 'In Progress')
                                            <span class="badge text-dark" style="background-color:#dbeafe; border: 1px solid #bfdbfe;"><i class="bi bi-tools text-primary me-1"></i> In Progress</span>
                                        @else
                                            <span class="badge text-dark" style="background-color:#d1fae5; border: 1px solid #a7f3d0;"><i class="bi bi-check2-all text-success me-1"></i> Completed</span>
                                            @if($resolved)
                                                <span>{{ $resolved->format('M d, H:i') }}</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right: Actions -->
                            <div class="d-flex flex-column align-items-lg-end justify-content-center gap-2 flex-shrink-0" style="min-width: 160px;">
                                @if($complaint['status'] == 'Pending')
                                    <div class="d-flex gap-2 w-100 justify-content-lg-end">
                                        <a href="{{ route('complaints.edit', $complaint['id']) }}" class="btn btn-outline-primary shadow-sm btn-sm px-3 fw-bold rounded-pill" title="Edit"><i class="bi bi-pencil me-1"></i> Edit</a>
                                        <form action="{{ route('complaints.cancel', $complaint['id']) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to cancel this complaint?');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger shadow-sm btn-sm px-3 fw-bold rounded-pill" title="Cancel"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                @elseif($complaint['status'] == 'Completed')
                                    @if(isset($complaint['proof_image']) && $complaint['proof_image'])
                                        <button class="btn btn-outline-success btn-sm px-4 py-2 fw-bold shadow-sm rounded-pill w-100" data-bs-toggle="modal" data-bs-target="#proofModal-{{ $complaint['id'] }}">
                                            <i class="bi bi-image me-1"></i> View Proof
                                        </button>
                                    @endif
                                    @if(empty($complaint['feedback']))
                                        <button class="btn btn-warning btn-sm fw-bold text-dark px-4 py-2 shadow-sm rounded-pill w-100" data-bs-toggle="modal" data-bs-target="#feedback-{{ $complaint['id'] }}">
                                            <i class="bi bi-star-fill me-1"></i> Rate Worker
                                        </button>
                                    @endif
                                @endif
                                <button class="btn btn-light btn-sm text-muted border px-4 py-2 fw-bold shadow-sm rounded-pill w-100 mt-1" data-bs-toggle="modal" data-bs-target="#modal-{{ $complaint['id'] }}">
                                    View Timeline
                                </button>
                            </div>
                        </div>

                        <!-- Feedback Section embedded -->
                        @if($complaint['status'] === 'Completed' && !empty($complaint['feedback']))
                            @php
                                $r = $complaint['feedback']['rating'];
                                $colorClass = $r >= 4 ? 'text-success' : ($r == 3 ? 'text-warning' : 'text-danger');
                            @endphp
                            <div class="mt-4 p-4 rounded bg-light border-start border-4 {{ $r >= 4 ? 'border-success' : ($r == 3 ? 'border-warning' : 'border-danger') }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-chat-quote-fill me-1 text-primary"></i> Your Feedback</span>
                                    <div class="{{ $colorClass }} fw-bold fs-6">
                                        {{ $r }} <i class="bi bi-star-fill"></i>
                                    </div>
                                </div>
                                <p class="text-muted small mb-0 fst-italic">"{{ $complaint['feedback']['comment'] ?: 'No comment provided' }}"</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Complaint Details Modal -->
                <div class="modal fade" id="modal-{{ $complaint['id'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light border-0">
                                <h5 class="modal-title fw-bold" style="color: var(--c-darkest)"><i class="bi bi-receipt me-2"></i>Complaint Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <!-- Timeline Stepper -->
                                <div class="timeline-steps mt-2 mb-5">
                                    <div class="timeline-step active">
                                        <div class="timeline-icon"><i class="bi bi-file-earmark-text"></i></div>
                                        <div class="timeline-label">Submitted</div>
                                        <div class="timeline-time">{{ \Carbon\Carbon::parse($complaint['created_at'])->format('M d, H:i') }}</div>
                                    </div>
                                    <div class="timeline-step {{ isset($complaint['assigned_at']) ? 'active' : '' }}">
                                        <div class="timeline-icon"><i class="bi bi-person-badge"></i></div>
                                        <div class="timeline-label">Assigned</div>
                                        <div class="timeline-time">{{ isset($complaint['assigned_at']) ? \Carbon\Carbon::parse($complaint['assigned_at'])->format('M d, H:i') : '--' }}</div>
                                    </div>
                                    <div class="timeline-step {{ isset($complaint['started_at']) ? 'active' : '' }}">
                                        <div class="timeline-icon"><i class="bi bi-tools"></i></div>
                                        <div class="timeline-label">In Progress</div>
                                        <div class="timeline-time">{{ isset($complaint['started_at']) ? \Carbon\Carbon::parse($complaint['started_at'])->format('M d, H:i') : '--' }}</div>
                                    </div>
                                    <div class="timeline-step {{ isset($complaint['resolved_at']) ? 'active' : '' }}">
                                        <div class="timeline-icon"><i class="bi bi-check-lg"></i></div>
                                        <div class="timeline-label">Resolved</div>
                                        <div class="timeline-time">{{ isset($complaint['resolved_at']) ? \Carbon\Carbon::parse($complaint['resolved_at'])->format('M d, H:i') : '--' }}</div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-7">
                                        <h6 class="fw-bold mb-3 text-muted border-bottom pb-2">Description</h6>
                                        <p class="mb-4" style="color: var(--c-darkest)">{{ $complaint['description'] }}</p>
                                        
                                        <h6 class="fw-bold mb-3 text-muted border-bottom pb-2">Information</h6>
                                        <ul class="list-unstyled mb-0 text-dark">
                                            <li class="mb-2"><i class="bi bi-geo-alt text-danger me-2"></i><strong>Location:</strong> {{ $complaint['location'] }}</li>
                                            <li class="mb-2"><i class="bi bi-exclamation-triangle text-warning me-2"></i><strong>Priority:</strong> {{ $complaint['priority'] }}</li>
                                            <li class="mb-2"><i class="bi bi-person text-primary me-2"></i><strong>Worker Assigned:</strong> {{ $complaint['worker'] ?? 'Pending Assignment' }}</li>
                                            @if(isset($complaint['started_at']) && isset($complaint['resolved_at']))
                                            <li class="mb-2"><i class="bi bi-stopwatch text-info me-2"></i><strong>Resolution Time:</strong> {{ \Carbon\Carbon::parse($complaint['started_at'])->diffInMinutes(\Carbon\Carbon::parse($complaint['resolved_at'])) }} mins</li>
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="col-md-5">
                                        <h6 class="fw-bold mb-3 text-muted border-bottom pb-2">Provided Image</h6>
                                        @if($complaint['image'])
                                            <a href="{{ asset('storage/' . $complaint['image']) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $complaint['image']) }}" alt="Complaint Image" class="img-fluid rounded shadow-sm border w-100">
                                            </a>
                                            <div class="text-center mt-2 small text-muted"><i class="bi bi-zoom-in me-1"></i>Click to view full size</div>
                                        @else
                                            <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-muted border py-5">
                                                <i class="bi bi-card-image" style="font-size: 3rem;"></i>
                                                <span class="mt-2">No Image Provided</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Modal -->
                @if($complaint['status'] == 'Completed' && empty($complaint['feedback']))
                <div class="modal fade" id="feedback-{{ $complaint['id'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-warning border-0">
                                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-star-fill me-2"></i>Rate Service</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('complaints.feedback', $complaint['id']) }}" method="POST">
                                @csrf
                                <div class="modal-body p-4 text-center">
                                    <p class="text-muted mb-3">How satisfied are you with the resolution at <strong>{{ $complaint['location'] }}</strong>?</p>
                                    
                                    <div class="star-rating mb-3 fs-2 d-inline-flex">
                                        <input type="radio" id="star5-{{ $complaint['id'] }}" name="rating" value="5" required />
                                        <label for="star5-{{ $complaint['id'] }}" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                        <input type="radio" id="star4-{{ $complaint['id'] }}" name="rating" value="4" />
                                        <label for="star4-{{ $complaint['id'] }}" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                        <input type="radio" id="star3-{{ $complaint['id'] }}" name="rating" value="3" />
                                        <label for="star3-{{ $complaint['id'] }}" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                        <input type="radio" id="star2-{{ $complaint['id'] }}" name="rating" value="2" />
                                        <label for="star2-{{ $complaint['id'] }}" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                        <input type="radio" id="star1-{{ $complaint['id'] }}" name="rating" value="1" />
                                        <label for="star1-{{ $complaint['id'] }}" title="1 star"><i class="bi bi-star-fill"></i></label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <textarea class="form-control bg-light border-0" name="comment" id="comment-{{ $complaint['id'] }}" style="height: 100px" placeholder="Leave a comment"></textarea>
                                        <label for="comment-{{ $complaint['id'] }}" class="text-muted">Optional comments...</label>
                                    </div>
                                    <div class="alert alert-success py-2 small mb-0"><i class="bi bi-gift-fill me-1"></i>Earn +5 points for feedback!</div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-warning fw-bold text-dark">Submit Feedback</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Proof Modal -->
                @if($complaint['status'] == 'Completed' && isset($complaint['proof_image']))
                <div class="modal fade" id="proofModal-{{ $complaint['id'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light border-0">
                                <h5 class="modal-title fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Task Completed - Proof</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 text-center">
                                <a href="{{ asset('storage/' . $complaint['proof_image']) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $complaint['proof_image']) }}" alt="Proof Image" class="img-fluid rounded shadow-sm border" style="max-height: 400px;">
                                </a>
                                <p class="text-muted small mt-3 mb-0">Click the image to view the full resolution in a new tab.</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            @empty
                <div class="text-center py-5">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-journal-x text-muted fs-1"></i>
                    </div>
                    <h5 class="fw-bold text-muted">No complaints found</h5>
                    <p class="text-muted small">You haven't submitted any complaints yet.</p>
                    <a href="{{ route('complaints.create') }}" class="btn btn-theme px-4 mt-2">Create One Now</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Notifications Panel -->
        <div class="card shadow-sm border-0 mb-4 h-100" style="max-height: 500px;">
            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-muted mb-0"><i class="bi bi-bell text-primary me-2"></i>My Timeline Activity</h6>
            </div>
            <div class="card-body p-0 overflow-auto">
                <ul class="list-group list-group-flush mb-0">
                    @forelse($notifications as $notification)
                        <li class="list-group-item border-0 py-3 border-bottom">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 mt-1" style="font-size: 0.8rem;">
                                    <i class="bi bi-info-circle"></i>
                                </div>
                                <div>
                                    <p class="mb-1 text-dark" style="font-size: 0.85rem;">{{ $notification['message'] }}</p>
                                    <span class="small text-muted" style="font-size: 0.7rem;"><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($notification['time'])->diffForHumans() }}</span>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item py-4 text-center border-0 text-muted small">
                            No recent activity.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("searchInput");
        const statusFilter = document.getElementById("statusFilter");
        const typeFilter = document.getElementById("typeFilter");
        const cards = document.querySelectorAll(".complaint-card");

        function filterCards() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusVal = statusFilter.value;
            const typeVal = typeFilter.value;

            cards.forEach(card => {
                const cardSearch = card.getAttribute("data-search");
                const cardStatus = card.getAttribute("data-status");
                const cardType = card.getAttribute("data-type");

                const matchesSearch = cardSearch.includes(searchTerm);
                const matchesStatus = statusVal === "all" || cardStatus === statusVal;
                const matchesType = typeVal === "all" || cardType === typeVal;

                if (matchesSearch && matchesStatus && matchesType) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }

        searchInput.addEventListener("input", filterCards);
        statusFilter.addEventListener("change", filterCards);
        typeFilter.addEventListener("change", filterCards);
    });
</script>
@endsection
