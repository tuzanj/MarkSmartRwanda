@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Admin Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in as Admin!') }}
                    
                    <div class="mt-4">
                        <h5>Quick Actions</h5>
                        <ul class="list-group">
                            <li class="list-group-item">Manage Users</li>
                            <li class="list-group-item">Manage Classes</li>
                            <li class="list-group-item">System Settings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
