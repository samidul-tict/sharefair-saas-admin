@extends('backend.layout.inner-app')
@section('title', 'Customer')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Tenant Details</h1>
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Tenant</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Details</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4>{{ $user->name }}</h4>
            
            {{-- USER INFO --}}
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-primary text-white">
                    <strong>Basic Information</strong>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4"><strong>Name:</strong></div>
                        <div class="col-md-8">{{ $user->name }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4"><strong>Email:</strong></div>
                        <div class="col-md-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4"><strong>Status:</strong></div>
                        <div class="col-md-8">
                            <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4"><strong>Created:</strong></div>
                        <div class="col-md-8">{{ $user->created_at?->format('d M Y H:i') ?? '—' }}</div>
                    </div>
                </div>
            </div>

            {{-- ROLE + TENANT --}}
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-info text-white">
                    <strong>Role & Tenant Mapping</strong>
                </div>
                <div class="card-body">
                    @if($user->userRoleMappings->count())
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Role</th>
                                        <th>Tenant</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->userRoleMappings as $index => $map)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $map->role->name ?? '—' }}</td>
                                            <td>{{ $map->tenant->name ?? '—' }}</td>
                                            <td>
                                                <span class="badge {{ $map->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $map->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No roles assigned.</p>
                    @endif
                </div>
            </div>

            {{-- SUBSCRIPTION HISTORY --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <strong>Subscription History</strong>
                </div>
                <div class="card-body">
                    @if($subscriptions->count())
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Plan</th>
                                        <th>Coupon</th>
                                        <th>Tax</th>
                                        <th>Total</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subscriptions as $i => $sub)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $sub->plan->name ?? '—' }}</td>
                                            <td>{{ $sub->coupon->code ?? '—' }}</td>
                                            <td>{{ $sub->tax_price ?? '0.00' }}</td>
                                            <td>{{ $sub->total_price ?? '0.00' }}</td>
                                            <td>{{ $sub->start_date ?? '—' }}</td>
                                            <td>{{ $sub->end_date ?? '—' }}</td>
                                            <td>
                                                <span class="badge {{ $sub->is_active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $sub->is_active ? 'Active' : 'Expired' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No subscription records found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
