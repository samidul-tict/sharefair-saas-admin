@extends('backend.layout.inner-app')
@section('title', 'Tenant | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Tenant Details - {{ $tenant->ein }} </h1>
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.tenants.index') }}">Tenant</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Details</li>
                </ol>
            </nav>
        </div>

        {{-- Buttons --}}
        <div class="d-flex align-items-center gap-2">
            <!--<a href="{{ route('admin.tenants.index') }}" class="btn btn-primary">-->
            <!--    <i class="fas fa-plus mr-1"></i> Back-->
            <!--</a>-->
        </div>
    </div>
    <div class="section-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card">
            <div class="card-header"></div>
            <div class="card-body">
                {{-- Tenant Info --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Tenant Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            {{-- <div class="col-md-3 text-center">
                                @if($tenant->company_logo_url)
                                    <img src="{{ asset('storage/'.$tenant->company_logo_url) }}" alt="Logo" class="img-fluid rounded mb-3" style="max-width:150px;">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" alt="No Logo" class="img-fluid rounded mb-3" style="max-width:150px;">
                                @endif
                            </div> --}}
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <tr><th>Company Name</th><td>{{ $tenant->name }}</td></tr>
                                    <tr><th>Email</th><td>{{ $tenant->email }}</td></tr>
                                    <tr><th>Phone</th><td>{{ $tenant->phone_number }}</td></tr>
                                    <tr><th>EIN</th><td>{{ $tenant->ein }}</td></tr>
                                    <tr><th>Address</th><td>{{ $tenant->address_line_1 }}, {{ $tenant->address_line_2 }}, {{ $tenant->city }}</td></tr>
                                    <tr><th>State</th><td>{{ $tenant->stateRef->name ?? $tenant->state_code ?? 'N/A' }}</td></tr>
                                    <tr><th>Country</th><td>{{ $tenant->countryRef->name ?? $tenant->country_code ?? 'N/A' }}</td></tr>
                                    <tr><th>Domain URL Alias</th><td>{{ $tenant->domain_url_alias }}</td></tr>
                                    <tr><th>Schema Name</th><td>{{ $tenant->schema_name }}</td></tr>
                                    <tr><th>Status</th><td>
                                        @if($tenant->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td></tr>
                                    <tr><th>Created At</th><td>{{ $tenant->created_date }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contact Person Info --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Contact Person</h4>
                    </div>
                    <div class="card-body">
                        @if($contactUser)
                            <table class="table table-bordered">
                                <tr><th>Name</th><td>{{ $contactUser->name }}</td></tr>
                                <tr><th>Email</th><td>{{ $contactUser->email }}</td></tr>
                                <tr><th>Phone</th><td>{{ $contactUser->phone_number ?? 'N/A' }}</td></tr>
                                <tr><th>Status</th>
                                    <td>
                                        @if($contactUser->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr><th>Created Date</th><td>{{ $contactUser->created_date }}</td></tr>
                            </table>
                        @else
                            <p class="text-muted">No contact person found for this tenant.</p>
                        @endif
                    </div>
                </div>

                {{-- Subscription Info --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Subscription Details</h4>
                    </div>
                    <div class="card-body">
                        @if($subscription)
                            <table class="table table-bordered">
                                <tr><th>Plan Name</th><td>{{ $subscription->plan->name ?? 'N/A' }}</td></tr>
                                <tr><th>Start Date</th><td>{{ $subscription->start_date }}</td></tr>
                                <tr><th>End Date</th><td>{{ $subscription->end_date }}</td></tr>
                                <tr><th>Status</th><td>
                                    @if($subscription->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-warning">{{ ucfirst($subscription->status) }}</span>
                                    @endif
                                </td></tr>
                            </table>
                        @else
                            <p class="text-muted">No active subscription found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
