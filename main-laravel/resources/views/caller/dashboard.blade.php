@extends('caller.layouts.main')

@section('main-content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Welcome to Dashboard</h5>
                    </div>
                    <div class="card-body">
                        <h6>Hello, {{ Auth::user()->name }}!</h6>
                        <p class="mb-2"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        <p class="mb-2"><strong>Status:</strong> 
                            @if(Auth::user()->caller_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-warning">Inactive</span>
                            @endif
                        </p>
                        <p class="mb-0"><strong>DSP:</strong> {{ Auth::user()->dsp }}</p>
                        
                        <div class="alert alert-info mt-4">
                            <strong>Info:</strong> You are successfully logged in. Use the menu on the left to navigate, or click the logout button in the header/menu.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->
</div>
@endsection
