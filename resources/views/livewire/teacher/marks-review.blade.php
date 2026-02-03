<div class="container-fluid">
    <div class="row">
        <!-- Left Sidebar: List -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-header">Select Assessment</div>
                <div class="card-body">
                    <select class="form-control" wire:model.live="assessment_id">
                        <option value="">Choose...</option>
                        @foreach($assessments as $assessment)
                            <option value="{{ $assessment->id }}">{{ $assessment->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($assessment_id)
                <div class="list-group">
                    @forelse($submissions as $sub)
                        <button type="button" 
                            class="list-group-item list-group-item-action {{ $selected_submission_id == $sub->id ? 'active' : '' }}"
                            wire:click="selectSubmission({{ $sub->id }})">
                            Student #{{ $sub->id }} 
                            <span class="badge bg-secondary float-end">{{ $sub->obtained_marks }} / {{ $sub->assessment->total_marks }}</span>
                        </button>
                    @empty
                        <div class="list-group-item">No submissions found.</div>
                    @endforelse
                </div>
            @endif
        </div>

        <!-- Right Content: Review -->
        <div class="col-md-9">
            @if($selectedSubmission)
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Reviewing Submission #{{ $selectedSubmission->id }}</span>
                        <span class="badge bg-primary fs-5">Total: {{ $selectedSubmission->obtained_marks }}</span>
                    </div>
                    <div class="card-body">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Extracted Text / Answer Script</h6>
                                <div class="border p-3 bg-light" style="max-height: 500px; overflow-y: auto;">
                                    @foreach($selectedSubmission->files as $file)
                                        <div class="mb-3">
                                            <strong>File: {{ basename($file->file_path) }}</strong>
                                            <pre class="mt-2" style="white-space: pre-wrap;">{{ $file->extracted_text }}</pre>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6>AI Grading & Correction</h6>
                                <form wire:submit.prevent="saveCorrection">
                                    @foreach($selectedSubmission->questionScores as $score)
                                        <div class="card mb-2">
                                            <div class="card-body p-2">
                                                <div class="d-flex justify-content-between">
                                                    <strong>Q{{ $score->question_number }}</strong>
                                                    <span class="badge bg-info">{{ $score->confidence_level }} Confidence</span>
                                                </div>
                                                <p class="small text-muted mb-1">{{ $score->ai_explanation }}</p>
                                                
                                                <div class="row g-2 align-items-center">
                                                    <div class="col-auto">
                                                        <label class="col-form-label col-form-label-sm">Marks:</label>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="number" step="0.5" class="form-control form-control-sm" 
                                                            wire:model="scores.{{ $score->id }}.marks_awarded" style="width: 80px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-success">Save Corrections</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @else
                <div class="alert alert-info">Select a submission to review.</div>
            @endif
        </div>
    </div>
</div>
