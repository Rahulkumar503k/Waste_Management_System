@extends('layouts.app')

@section('content')
<style>
    .form-floating > label {
        color: #6c757d;
        padding-left: 2.5rem;
    }
    .form-floating > .form-control, 
    .form-floating > .form-select {
        padding-left: 2.5rem;
    }
    .form-floating > .input-icon {
        position: absolute;
        top: 50%;
        left: 1rem;
        transform: translateY(-50%);
        color: #6c757d;
        z-index: 10;
        font-size: 1.1rem;
    }
    .modern-card {
        border-radius: 1rem;
        border: none;
        transition: all 0.3s ease;
    }
    .section-title {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--c-dark);
        letter-spacing: 1px;
    }
    body.dark-mode .form-control, body.dark-mode .form-select {
        background-color: #2a2a2a !important;
        border-color: #444 !important;
        color: #fff !important;
    }
    body.dark-mode .form-control:focus, body.dark-mode .form-select:focus {
        background-color: #333 !important;
        color: #fff !important;
    }
    body.dark-mode .form-floating > label {
        color: #aaa;
    }
    body.dark-mode .modern-card {
        background-color: #1e1e1e;
    }
    body.dark-mode .section-title {
        color: #ddd;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7 mt-4 mb-5">
        
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-light border me-3 rounded-circle shadow-sm" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h4 class="mb-0 fw-bold" style="color: var(--c-darkest)">New Complaint</h4>
                <p class="text-muted small mb-0">Fill out the details below to report an issue.</p>
            </div>
        </div>

        <form id="complaintForm" action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            
            <!-- Basic Info Section -->
            <div class="card modern-card shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h6 class="section-title border-bottom pb-2 mb-4"><i class="bi bi-info-circle-fill me-2 text-primary"></i>1. Basic Information</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating position-relative">
                                <i class="bi bi-tag-fill input-icon"></i>
                                <select name="type" id="type" class="form-select shadow-sm" required>
                                    <option value="" disabled selected>Select Category</option>
                                    <option value="dry">Dry Waste</option>
                                    <option value="wet">Wet Waste</option>
                                    <option value="hazardous">Hazardous Waste</option>
                                    <option value="e-waste">E-Waste</option>
                                    <option value="medical">Medical Waste</option>
                                </select>
                                <label for="type">Waste Category <span class="text-danger">*</span></label>
                                <div class="invalid-feedback">Please select a waste category.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating position-relative">
                                <i class="bi bi-geo-alt-fill input-icon"></i>
                                <input type="text" name="location" id="location" class="form-control shadow-sm" required placeholder="E.g., Block A, Near Main Gate">
                                <label for="location">Exact Location <span class="text-danger">*</span></label>
                                <div class="invalid-feedback">Please provide an exact location.</div>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-floating position-relative">
                                <i class="bi bi-card-text input-icon" style="top: 1.5rem;"></i>
                                <textarea name="description" id="description" class="form-control shadow-sm" style="height: 120px" required placeholder="Describe the issue clearly..."></textarea>
                                <label for="description">Issue Description <span class="text-danger">*</span></label>
                                <div class="invalid-feedback">Please describe the issue.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Media Upload Section -->
            <div class="card modern-card shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h6 class="section-title border-bottom pb-2 mb-4"><i class="bi bi-cloud-arrow-up-fill me-2 text-success"></i>2. Media Upload (Optional)</h6>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-bold small text-muted"><i class="bi bi-camera me-1"></i> Upload Image</label>
                            <input type="file" name="image" id="image" class="form-control form-control-lg shadow-sm" accept="image/*">
                            <div class="form-text small">Accepted: JPG, PNG, GIF (Max 2MB)</div>
                            <div id="imagePreviewContainer" class="mt-2 d-none">
                                <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail border-0 shadow-sm" style="max-height: 100px; border-radius: 8px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="video" class="form-label fw-bold small text-muted"><i class="bi bi-camera-video me-1"></i> Upload Video</label>
                            <input type="file" name="video" id="video" class="form-control form-control-lg shadow-sm" accept="video/mp4,video/quicktime">
                            <div class="form-text small">Accepted: MP4, MOV (Max 10MB)</div>
                            <div id="videoNameDisplay" class="mt-2 small text-primary fw-bold"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info Section -->
            <div class="card modern-card shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h6 class="section-title border-bottom pb-2 mb-4"><i class="bi bi-sliders me-2 text-warning"></i>3. Additional Information</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating position-relative">
                                <i class="bi bi-clock-fill input-icon"></i>
                                <select name="time_slot" id="time_slot" class="form-select shadow-sm">
                                    <option value="" selected>Anytime</option>
                                    <option value="Morning">Morning (8 AM - 12 PM)</option>
                                    <option value="Afternoon">Afternoon (12 PM - 4 PM)</option>
                                    <option value="Evening">Evening (4 PM - 8 PM)</option>
                                </select>
                                <label for="time_slot">Preferred Time Slot</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating position-relative">
                                <i class="bi bi-telephone-fill input-icon"></i>
                                <input type="tel" name="phone" id="phone" class="form-control shadow-sm" placeholder="10-digit number" pattern="[0-9]{10}">
                                <label for="phone">Contact Number (Optional)</label>
                                <div class="invalid-feedback">Please enter a valid 10-digit number.</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="anonymous" name="anonymous" value="1">
                        <label class="form-check-label fw-bold text-muted" for="anonymous"><i class="bi bi-incognito me-1"></i> Submit Anonymously</label>
                        <div class="form-text small">Your identity will be completely hidden from workers and admins.</div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex justify-content-between align-items-center mt-3 mb-5">
                <a href="{{ route('user.dashboard') }}" class="btn btn-light border px-4 fw-bold shadow-sm">Cancel</a>
                <button type="button" class="btn btn-theme px-5 fw-bold shadow-sm btn-lg rounded-pill" id="previewBtn">Review & Submit <i class="bi bi-arrow-right ms-2"></i></button>
            </div>

            <!-- Preview Modal -->
            <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content modern-card shadow-lg border-0">
                        <div class="modal-header bg-light border-0">
                            <h5 class="modal-title fw-bold" style="color: var(--c-darkest)"><i class="bi bi-check2-circle text-success me-2"></i> Confirm Your Complaint</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="bg-light p-3 rounded mb-3 border">
                                <div class="row mb-2">
                                    <div class="col-5 text-muted small fw-bold text-uppercase">Waste Type</div>
                                    <div class="col-7 fw-bold" id="prevType"></div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-5 text-muted small fw-bold text-uppercase">Location</div>
                                    <div class="col-7 fw-bold" id="prevLocation"></div>
                                </div>
                                <div class="row">
                                    <div class="col-5 text-muted small fw-bold text-uppercase">Description</div>
                                    <div class="col-7" id="prevDesc" style="font-size: 0.9rem;"></div>
                                </div>
                                <hr class="text-muted">
                                <div class="row mb-2">
                                    <div class="col-5 text-muted small fw-bold text-uppercase">Time Slot</div>
                                    <div class="col-7" id="prevTime"></div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-5 text-muted small fw-bold text-uppercase">Phone</div>
                                    <div class="col-7" id="prevPhone"></div>
                                </div>
                                <div class="row">
                                    <div class="col-5 text-muted small fw-bold text-uppercase">Anonymous</div>
                                    <div class="col-7" id="prevAnon"></div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <div id="prevImageBadge" class="badge bg-primary d-none"><i class="bi bi-image me-1"></i> Image Attached</div>
                                <div id="prevVideoBadge" class="badge bg-danger d-none"><i class="bi bi-camera-video me-1"></i> Video Attached</div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Edit Details</button>
                            <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm" id="confirmSubmitBtn">Confirm & Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById("complaintForm");
        const previewBtn = document.getElementById("previewBtn");
        
        // Image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const container = document.getElementById('imagePreviewContainer');
            const preview = document.getElementById('imagePreview');
            const file = this.files[0];
            
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert("Image too large. Max 2MB allowed.");
                    this.value = '';
                    container.classList.add('d-none');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                container.classList.add('d-none');
            }
        });

        // Video format & size validation
        document.getElementById('video').addEventListener('change', function(e) {
            const display = document.getElementById('videoNameDisplay');
            const file = this.files[0];
            
            if (file) {
                if (file.size > 10 * 1024 * 1024) {
                    alert("Video too large. Max 10MB allowed.");
                    this.value = '';
                    display.innerText = '';
                    return;
                }
                display.innerHTML = '<i class="bi bi-check-circle-fill text-success me-1"></i> ' + file.name + ' (' + (file.size / (1024*1024)).toFixed(1) + ' MB)';
            } else {
                display.innerText = '';
            }
        });

        // Validation & Preview Modal popup
        previewBtn.addEventListener("click", function() {
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                const firstError = form.querySelector(':invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }
            
            const typeSelect = document.getElementById('type');
            if(typeSelect.selectedIndex > 0) {
                document.getElementById('prevType').innerText = typeSelect.options[typeSelect.selectedIndex].text;
            }
            document.getElementById('prevLocation').innerText = document.getElementById('location').value;
            document.getElementById('prevDesc').innerText = document.getElementById('description').value;
            
            const timeSlot = document.getElementById('time_slot').value;
            document.getElementById('prevTime').innerText = timeSlot ? timeSlot : 'Anytime';
            
            const phone = document.getElementById('phone').value;
            document.getElementById('prevPhone').innerText = phone ? phone : 'Not provided';
            
            const anon = document.getElementById('anonymous').checked;
            document.getElementById('prevAnon').innerHTML = anon ? '<span class="text-success fw-bold">Yes</span>' : '<span class="text-danger fw-bold">No</span>';
            
            document.getElementById('prevImageBadge').classList.toggle('d-none', !document.getElementById('image').files.length);
            document.getElementById('prevVideoBadge').classList.toggle('d-none', !document.getElementById('video').files.length);

            new bootstrap.Modal(document.getElementById('previewModal')).show();
        });
    });
</script>
@endsection
