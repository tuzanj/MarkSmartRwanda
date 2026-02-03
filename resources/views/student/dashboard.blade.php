@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Student Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5>Welcome, {{ Auth::user()->name }}!</h5>
                        <span class="badge bg-primary">Student Account</span>
                    </div>
                    
                    <h6 class="mb-3">My Assessment Results</h6>
                    
                    @if($submissions->count() > 0)
                        <div class="list-group">
                            @foreach($submissions as $submission)
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $submission->assessment->title }}</h6>
                                        <p class="mb-1 text-muted small">{{ $submission->assessment->subject->name }} | {{ $submission->assessment->term }}</p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-{{ $submission->status == 'graded' ? 'success' : 'warning' }} mb-2">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                        <br>
                                        @if($submission->status == 'graded')
                                            <a href="{{ route('student.report.show', $submission->id) }}" class="btn btn-sm btn-outline-primary">
                                                View Report
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            No assessment results found yet.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
