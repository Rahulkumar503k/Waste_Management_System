@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 mt-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3">
                <h5 class="mb-0 fw-bold" style="color: var(--c-darkest)"><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Complaint</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('complaints.update', $complaint['id']) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="type" class="form-label fw-bold" style="color: var(--c-dark)">Type of Waste <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select" style="background-color: var(--c-lightest); border-color: var(--c-light);" required>
                            <option value="">-- Select Type --</option>
                            <option value="dry" {{ $complaint['type'] === 'dry' ? 'selected' : '' }}>Dry Waste</option>
                            <option value="wet" {{ $complaint['type'] === 'wet' ? 'selected' : '' }}>Wet Waste</option>
                            <option value="hazardous" {{ $complaint['type'] === 'hazardous' ? 'selected' : '' }}>Hazardous Waste</option>
                            <option value="e-waste" {{ $complaint['type'] === 'e-waste' ? 'selected' : '' }}>E-Waste</option>
                            <option value="medical" {{ $complaint['type'] === 'medical' ? 'selected' : '' }}>Medical Waste</option>
                        </select>
                        @error('type')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label fw-bold" style="color: var(--c-dark)">Location <span class="text-danger">*</span></label>
                        <input type="text" name="location" id="location" class="form-control" style="background-color: var(--c-lightest); border-color: var(--c-light);" required placeholder="E.g., Block A, Near Main Gate" value="{{ $complaint['location'] }}">
                        @error('location')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold" style="color: var(--c-dark)">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="3" class="form-control" style="background-color: var(--c-lightest); border-color: var(--c-light);" required placeholder="Describe the issue...">{{ $complaint['description'] }}</textarea>
                        <div id="waste-suggestion" class="mt-2 small fw-bold text-success d-none"><i class="bi bi-lightbulb me-1"></i> Suggested Type: <span id="suggestion-text"></span></div>
                        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold" style="color: var(--c-dark)">Update Image (Optional)</label>
                        @if($complaint['image'])
                            <div class="mb-2">
                                <span class="small text-muted d-block mb-1">Current Image:</span>
                                <img src="{{ asset($complaint['image']) }}" alt="Current Image" class="rounded border shadow-sm" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" class="form-control" style="background-color: var(--c-lightest); border-color: var(--c-light);" accept="image/*">
                        @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('user.dashboard') }}" class="text-muted text-decoration-none fw-bold">Cancel</a>
                        <button type="submit" class="btn btn-theme fw-bold px-4 py-2">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const descInput = document.getElementById("description");
        const typeSelect = document.getElementById("type");
        const suggestionBox = document.getElementById("waste-suggestion");
        const suggestionText = document.getElementById("suggestion-text");
        
        const wetKeywords = ['food', 'wet', 'organic', 'vegetable', 'fruit', 'peel', 'meat', 'spilled'];
        const dryKeywords = ['plastic', 'paper', 'glass', 'metal', 'box', 'cardboard', 'wrapper', 'dry', 'bottle'];

        descInput.addEventListener("input", function() {
            const text = this.value.toLowerCase();
            let isWet = wetKeywords.some(keyword => text.includes(keyword));
            let isDry = dryKeywords.some(keyword => text.includes(keyword));
            
            if (isWet && !isDry) {
                suggestionBox.classList.remove('d-none');
                suggestionText.innerText = "Wet Waste";
            } else if (isDry && !isWet) {
                suggestionBox.classList.remove('d-none');
                suggestionText.innerText = "Dry Waste";
            } else {
                suggestionBox.classList.add('d-none');
            }
        });
    });
</script>
@endsection
