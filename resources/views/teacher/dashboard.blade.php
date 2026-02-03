@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Teacher Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in as Teacher!') }}
                    
                    <div class="mt-4">
                        <h5>My Actions</h5>
                        <ul class="list-group">
                            <li class="list-group-item"><a href="{{ route('teacher.assessments.create') }}">Create Assessment</a></li>
                            <li class="list-group-item"><a href="{{ route('teacher.submissions.upload') }}">Upload Scripts</a></li>
                            <li class="list-group-item"><a href="{{ route('teacher.marks.review') }}">Review Marks</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
