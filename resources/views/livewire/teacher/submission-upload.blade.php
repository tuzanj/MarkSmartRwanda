<div class="container">
    <div class="card">
        <div class="card-header">Upload Scripts for Marking</div>
        <div class="card-body">
            <form wire:submit.prevent="save">
                
                <div class="mb-3">
                    <label>Select Assessment</label>
                    <select class="form-control" wire:model="assessment_id">
                        <option value="">Choose Assessment...</option>
                        @foreach($assessments as $assessment)
                            <option value="{{ $assessment->id }}">{{ $assessment->title }} ({{ $assessment->classRoom->name ?? 'Class' }})</option>
                        @endforeach
                    </select>
                    @error('assessment_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label>Student Name / ID</label>
                    <input type="text" class="form-control" wire:model="student_name" placeholder="Enter student name or ID">
                    @error('student_name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label>Upload Answer Scripts (PDF/Images)</label>
                    <input type="file" class="form-control" wire:model="files" multiple>
                    @error('files.*') <span class="text-danger">{{ $message }}</span> @enderror
                    
                    <div wire:loading wire:target="files" class="text-info mt-2">
                        Uploading files...
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Upload & Auto-Mark</span>
                        <span wire:loading>Processing...</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
