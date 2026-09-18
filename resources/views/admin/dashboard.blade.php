@extends('layouts.app')

@section('content')
@push('navbar-icons')
<div class="dropdown me-3">
    <button class="btn btn-link nav-link position-relative text-c-lightest p-0" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 1.3rem;">
        <i class="bi bi-bell-fill"></i>
        @if(count($notifications) > 0)
        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="width: 10px; height: 10px; margin-top: 5px;">
            <span class="visually-hidden">New alerts</span>
        </span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="notificationDropdown" style="width: 350px; max-height: 400px; overflow-y: auto; border-radius: 12px; z-index: 1050;">
        <div class="dropdown-header bg-light border-bottom fw-bold py-2" style="color: var(--c-darkest);">
            <i class="bi bi-bell text-primary me-2"></i>Recent Activity
        </div>
        <div class="p-3">
            <ul class="list-group list-group-flush list-unstyled m-0 ps-2" style="border-left: 2px solid #e2e8f0;">
                @forelse($notifications as $note)
                    <li class="position-relative mb-3 ps-3">
                        <span class="position-absolute bg-primary rounded-circle" style="width:10px; height:10px; left:-6px; top:4px;"></span>
                        <div class="small fw-semibold text-wrap dropdown-name-text" style="white-space: normal;">{{ $note['message'] }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            {{ str_contains($note['time'], 'ago') ? $note['time'] : \Carbon\Carbon::parse($note['time'])->setTimezone('Asia/Kolkata')->diffForHumans() }}
                        </div>
                    </li>
                @empty
                    <li class="text-muted small">No recent activity.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endpush

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Custom Styling for Admin Dashboard */
    .metric-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 15px;
        border: none;
    }
    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .icon-box {
        width: 48px; height: 48px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
    }
    .table-priority-high {
        background-color: rgba(220, 53, 69, 0.05) !important;
    }
    
    /* Strict color matching */
    .card-dark-blue { background-color: #0f172a; color: white; }
    .card-yellow { background-color: #f59e0b; color: white; }
    .card-orange { background-color: #f97316; color: white; }
    .card-green { background-color: #10b981; color: white; }

    /* Dark mode overrides for cards and modals */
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
        <h3 class="fw-bold mb-0">Analytics Overview</h3>
        <p class="text-muted mb-0">Professional Dashboard Overview</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-light shadow-sm text-dark fw-bold border" data-bs-toggle="modal" data-bs-target="#workerPerformanceModal">
            <i class="bi bi-trophy text-warning me-1"></i> Worker Performance
        </button>
        <a href="{{ route('admin.worker.create') }}" class="btn text-white fw-bold shadow-sm" style="background-color: var(--c-dark);">
            <i class="bi bi-person-plus-fill me-1"></i> Add Worker
        </a>
    </div>
</div>

<!-- 4 Top Cards -->
<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card metric-card card-dark-blue shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-1">Total Complaints</h6>
                    <h2 class="fw-bold mb-0">{{ $totalCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25"><i class="bi bi-collection"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card card-yellow shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-1">Pending</h6>
                    <h2 class="fw-bold mb-0">{{ $pendingCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card card-orange shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-1">In Progress</h6>
                    <h2 class="fw-bold mb-0">{{ $inProgressCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25"><i class="bi bi-tools"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card card-green shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title text-opacity-75 text-white mb-1">Completed</h6>
                    <h2 class="fw-bold mb-0">{{ $completedCount }}</h2>
                </div>
                <div class="icon-box bg-white bg-opacity-25"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced System Records List -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-center border-bottom">
        <h5 class="mb-3 mb-md-0 fw-bold">System Record Details</h5>
        
        <!-- Live Filters -->
        <div class="d-flex gap-2">
            <select id="filterStatus" class="form-select form-select-sm" style="width: 140px;">
                <option value="">All Statuses</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>
            <select id="filterType" class="form-select form-select-sm" style="width: 130px;">
                <option value="">All Types</option>
                <option value="dry">Dry</option>
                <option value="wet">Wet</option>
                <option value="hazardous">Hazardous</option>
                <option value="e-waste">E-Waste</option>
                <option value="medical">Medical</option>
            </select>
            <input type="text" id="searchTable" class="form-control form-control-sm" placeholder="Search Location / Desc..." style="width: 200px;">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="px-2" id="complaintsTable">
            @forelse($complaints as $complaint)
                @php
                    $priority = $complaint['priority'] ?? 'Medium';
                    $priorityClass = 'priority-' . strtolower($priority);
                    $created = \Carbon\Carbon::parse($complaint['created_at']);
                    $resolved = isset($complaint['resolved_at']) ? \Carbon\Carbon::parse($complaint['resolved_at']) : null;
                @endphp
                <div class="card task-card mb-4 shadow-sm bg-white border-0 {{ $priorityClass }} complaint-row" 
                    data-status="{{ $complaint['status'] }}" 
                    data-type="{{ $complaint['type'] }}">
                    
                    <!-- Card Header: Badges & Time -->
                    <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            @if($priority == 'High')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> High Priority</span>
                            @elseif($priority == 'Medium')
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50 px-2 py-1"><i class="bi bi-circle-fill text-warning me-1" style="font-size: 0.5rem"></i> Medium</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i class="bi bi-arrow-down-circle me-1"></i> Low</span>
                            @endif
                            
                            @if($complaint['status'] == 'Pending')
                                <span class="badge" style="background-color:#fef3c7; color:#b45309; border: 1px solid #f59e0b;"><i class="bi bi-hourglass-top me-1"></i>Pending</span>
                            @elseif($complaint['status'] == 'In Progress')
                                <span class="badge" style="background-color:#dbeafe; color:#1d4ed8; border: 1px solid #3b82f6;"><i class="bi bi-tools me-1"></i>In Progress</span>
                            @else
                                <span class="badge" style="background-color:#d1fae5; color:#047857; border: 1px solid #10b981;"><i class="bi bi-check2-all me-1"></i>Completed</span>
                            @endif
                        </div>
                        <div class="text-muted small">
                            User: <span class="text-dark fw-bold me-2">{{ optional($complaint->user)->name }} ({{ optional($complaint->user)->email }})</span>
                            <i class="bi bi-clock me-1 text-primary"></i> {{ $created->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-column flex-lg-row gap-5 align-items-lg-center justify-content-between">
                            
                            <!-- Left: Content Container -->
                            <div class="d-flex flex-column flex-sm-row gap-4 flex-grow-1 w-100">
                                <!-- Info Image -->
                                <div class="flex-shrink-0">
                                    <div class="text-center mb-2">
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
                                    <a href="javascript:void(0)" class="text-decoration-none read-more-btn"
                                            data-location="{{ $complaint['location'] }}"
                                            data-description="{{ $complaint['description'] }}"
                                            data-image="{{ $complaint['image'] ? asset('storage/' . $complaint['image']) : '' }}"
                                            data-bs-toggle="modal" data-bs-target="#descModal">
                                        @if($complaint['image'])
                                            <div class="position-relative d-inline-block">
                                                <img src="{{ asset('storage/' . $complaint['image']) }}" alt="Location" class="rounded-3 shadow-sm border" style="width: 120px; height: 120px; object-fit: cover;">
                                                <div class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle d-flex align-items-center justify-content-center border border-white" style="width: 24px; height: 24px; font-size: 0.7rem; transform: translate(25%, 25%);">
                                                    <i class="bi bi-arrows-angle-expand"></i>
                                                </div>
                                            </div>
                                        @else
                                            <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center text-muted border shadow-sm" style="width: 120px; height: 120px;">
                                                <i class="bi bi-camera text-secondary fs-3 mb-1"></i>
                                                <span style="font-size: 0.70rem">Details</span>
                                            </div>
                                        @endif
                                    </a>
                                </div>
                                
                                <!-- Text Data -->
                                <div class="w-100">
                                    <h5 class="fw-bold mb-1 search-target" style="color:var(--c-darkest)">{{ $complaint['location'] }}</h5>
                                    <p class="text-muted small mb-3 search-target" style="line-height: 1.5;">{{ Str::limit($complaint['description'], 150) }}</p>
                                    
                                    @if($complaint['status'] === 'Completed' && !empty($complaint['feedback']))
                                        @php
                                            $r = $complaint['feedback']['rating'];
                                            $colorClass = $r >= 4 ? 'text-success' : ($r == 3 ? 'text-warning' : 'text-danger');
                                        @endphp
                                        <div class="bg-light p-3 border rounded shadow-sm d-inline-block w-100 mb-2">
                                            <div class="small fw-bold {{ $colorClass }} mb-1 d-flex align-items-center justify-content-between">
                                                <span><i class="bi bi-star-fill me-1"></i>Feedback Received ({{ $r }}/5)</span>
                                            </div>
                                            <p class="text-muted small fst-italic mb-0 pb-0">"{{ $complaint['feedback']['comment'] ?: 'No additional comment provided.' }}"</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Right: Assignment & Actions -->
                            <div class="d-flex flex-column align-items-lg-end justify-content-center gap-3 flex-shrink-0" style="min-width: 200px; max-width: 280px; width:100%">
                                <div class="text-start text-lg-end w-100 border p-3 rounded bg-light">
                                    <div class="text-muted small mb-1 fw-bold text-uppercase">Assigned Worker</div>
                                    @if($complaint['worker'])
                                        <div class="fw-bold fs-6 mb-2 text-dark">{{ $complaint['worker'] }}</div>
                                    @else
                                        <div class="text-danger fw-bold mb-2"><i class="bi bi-exclamation-circle"></i> Unassigned</div>
                                    @endif

                                    @if($complaint['status'] !== 'Completed')
                                        <form action="{{ route('admin.assign', $complaint['id']) }}" method="POST" class="d-flex flex-column gap-2 mt-2">
                                            @csrf
                                            <div class="d-flex gap-2 w-100">
                                                <input type="email" name="worker_email" class="form-control form-control-sm border shadow-sm w-100" required placeholder="worker@email.com" value="{{ $complaint['worker'] ?? '' }}">
                                                <button type="submit" class="btn btn-sm text-white fw-bold shadow-sm px-3 flex-shrink-0" style="background-color: var(--c-dark);">Set</button>
                                            </div>
                                        </form>
                                    @else
                                        <div class="text-success small fw-bold mt-2 pt-2 border-top">
                                            @php 
                                                if($resolved) {
                                                    $diffInMinutes = $created->diffInMinutes($resolved);
                                                    $hours = floor($diffInMinutes / 60);
                                                    $mins = $diffInMinutes % 60;
                                                    $timeString = $hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m";
                                                    echo "<i class='bi bi-stopwatch'></i> Resolved in {$timeString}";
                                                } else {
                                                    echo "<i class='bi bi-check-all'></i> Verified Completed";
                                                }
                                            @endphp
                                        </div>
                                        <!-- Proof Button -->
                                        @if(isset($complaint['proof_image']) && $complaint['proof_image'])
                                            <button class="btn btn-outline-success btn-sm w-100 mt-2 admin-view-proof-btn" data-image="{{ asset('storage/' . $complaint['proof_image']) }}" data-bs-toggle="modal" data-bs-target="#adminProofModal">
                                                <i class="bi bi-image me-1"></i> View Worker Proof
                                            </button>
                                        @endif
                                    @endif
                                </div>
                                
                                <form action="{{ route('admin.delete', $complaint['id']) }}" method="POST" class="w-100 m-0" onsubmit="return confirm('Ensure you want to permanently delete this system record?');">
                                    @csrf
                                    <button type="submit" class="btn btn-light btn-sm text-danger border shadow-sm fw-bold w-100"><i class="bi bi-trash"></i> Delete Record</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-folder-x fs-1 opacity-50 d-block mb-3"></i>
                    System has no records currently.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Scripts for Filtering & Charts -->
<script>
    // Live Search & Filter Logic
    document.addEventListener("DOMContentLoaded", function () {
        const filterStatus = document.getElementById("filterStatus");
        const filterType = document.getElementById("filterType");
        const searchInput = document.getElementById("searchTable");
        const rows = document.querySelectorAll(".complaint-row");

        function filterTable() {
            const statusVal = filterStatus.value.toLowerCase();
            const typeVal = filterType.value.toLowerCase();
            const searchVal = searchInput.value.toLowerCase();

            rows.forEach(row => {
                const rowStatus = row.getAttribute("data-status").toLowerCase();
                const rowType = row.getAttribute("data-type").toLowerCase();
                
                // Collect target text fields for search (Location + Desc + Email)
                const locationText = row.querySelector('h5.search-target') ? row.querySelector('h5.search-target').textContent.toLowerCase() : '';
                const descText = row.querySelector('p.search-target') ? row.querySelector('p.search-target').textContent.toLowerCase() : '';
                const textContent = locationText + ' ' + descText;

                const matchStatus = statusVal === "" || rowStatus === statusVal;
                const matchType = typeVal === "" || rowType === typeVal;
                const matchSearch = searchVal === "" || textContent.includes(searchVal);

                if (matchStatus && matchType && matchSearch) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }

        filterStatus.addEventListener("change", filterTable);
        filterType.addEventListener("change", filterTable);
        searchInput.addEventListener("keyup", filterTable);
        
        // Modal logic
        document.querySelectorAll('.read-more-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('modalLocation').innerText = this.getAttribute('data-location');
                document.getElementById('modalDescription').innerText = this.getAttribute('data-description');
                
                const imgSrc = this.getAttribute('data-image');
                const imgContainer = document.getElementById('modalImageContainer');
                const imgElement = document.getElementById('modalImage');
                
                if (imgSrc) {
                    imgElement.src = imgSrc;
                    imgContainer.classList.remove('d-none');
                } else {
                    imgElement.src = '';
                    imgContainer.classList.add('d-none');
                }
            });
        });

        // Admin proof modal logic
        document.querySelectorAll('.admin-view-proof-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const proofImgSrc = this.getAttribute('data-image');
                document.getElementById('adminProofModalImage').src = proofImgSrc;
                document.getElementById('adminProofModalLink').href = proofImgSrc;
            });
        });
    });
</script>

<!-- Description Modal -->
<div class="modal fade" id="descModal" tabindex="-1" aria-labelledby="descModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold" id="descModalLabel"><i class="bi bi-file-text me-2 text-primary"></i> Complaint Details</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <span class="text-muted small text-uppercase fw-bold">Location</span>
                    <div id="modalLocation" class="fw-bold fs-5 mt-1"></div>
                </div>
                <div class="mb-3">
                    <span class="text-muted small text-uppercase fw-bold">Description</span>
                    <p id="modalDescription" class="mb-0 mt-2 p-3 bg-light rounded" style="font-size: 0.95rem;"></p>
                </div>
                <div id="modalImageContainer" class="d-none mt-3 text-center">
                    <span class="text-muted small text-uppercase fw-bold d-block text-start mb-2">Attached Image</span>
                    <img id="modalImage" src="" alt="Complaint Image" class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Worker Performance Modal -->
<div class="modal fade" id="workerPerformanceModal" tabindex="-1" aria-labelledby="workerPerformanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold text-muted" id="workerPerformanceModalLabel"><i class="bi bi-trophy text-warning me-2"></i>Worker Performance</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="worker-performance-card p-4">
                    @if($topWorker)
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded border border-warning h-100">
                                    <div class="me-3 fs-2">🥇</div>
                                    <div>
                                        <span class="d-block text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Top Performer</span>
                                        <span class="fw-bold fs-5">{{ explode('@',$topWorker)[0] }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded border h-100 text-center justify-content-center">
                                    <div class="me-3 fs-3 text-warning"><i class="bi bi-star-fill"></i></div>
                                    <div class="text-start">
                                        <span class="d-block text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Global Avg Rating</span>
                                        <span class="fw-bold fs-5">{{ number_format($averageRating, 1) }} / 5 <span class="fs-6 text-muted">({{ $totalFeedbackCount }} views)</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <ul class="list-group list-group-flush fs-6">
                        @forelse($workerPerformance as $worker => $stats)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-2 py-3 border-bottom">
                                <span class="fw-semibold">{{ $worker }}</span>
                                <div>
                                    <span class="text-success fw-bold p-1 px-2 bg-success bg-opacity-10 shadow-sm border border-success border-opacity-25 rounded me-2">{{ $stats['completed'] }} ✓<span class="d-none d-sm-inline"> Completed</span></span>
                                    <span class="text-warning fw-bold p-1 px-2 bg-warning bg-opacity-10 text-dark shadow-sm border border-warning border-opacity-50 rounded">{{ $stats['pending'] }} ⏳<span class="d-none d-sm-inline"> Pending</span></span>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted px-2 py-3">No assigned workers.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Admin Proof Image Modal -->
<div class="modal fade" id="adminProofModal" tabindex="-1" aria-labelledby="adminProofModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold text-success" id="adminProofModalLabel"><i class="bi bi-card-image me-2"></i> Worker Proof Image</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <a href="#" id="adminProofModalLink" target="_blank">
                    <img id="adminProofModalImage" src="" alt="Proof Image" class="img-fluid rounded shadow-sm border" style="max-height: 400px;">
                </a>
                <p class="small text-muted mt-3 mb-0">Click the image to expand and view in a new tab.</p>
            </div>
        </div>
    </div>
</div>
@endsection
