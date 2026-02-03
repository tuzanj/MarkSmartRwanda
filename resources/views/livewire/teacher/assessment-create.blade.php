<div class="container">
    <div class="card">
        <div class="card-header">Create Assessment</div>
        <div class="card-body">
            <form wire:submit.prevent="save">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" class="form-control" wire:model="title">
                    @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Subject</label>
                        <select class="form-control" wire:model="subject_id">
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Class</label>
                        <select class="form-control" wire:model="class_room_id">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <hr>
                <h5>Rubric / Questions</h5>
                
                @foreach($questions as $index => $question)
                    <div class="card mb-3 p-3 bg-light">
                        <div class="row">
                            <div class="col-md-8">
                                <label>Question {{ $index + 1 }}</label>
                                <textarea class="form-control" wire:model="questions.{{ $index }}.question" rows="2"></textarea>
                            </div>
                            <div class="col-md-2">
                                <label>Marks</label>
                                <input type="number" class="form-control" wire:model="questions.{{ $index }}.marks">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm" wire:click="removeQuestion({{ $index }})">Remove</button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label>Expected Answer (Key Points)</label>
                            <textarea class="form-control" wire:model="questions.{{ $index }}.answer" rows="2"></textarea>
                        </div>
                    </div>
                @endforeach

                <button type="button" class="btn btn-secondary mb-3" wire:click="addQuestion">+ Add Question</button>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Save Assessment</button>
                </div>
            </form>
        </div>
    </div>
</div>
