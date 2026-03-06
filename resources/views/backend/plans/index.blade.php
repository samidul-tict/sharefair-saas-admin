@extends('backend.layout.inner-app')
@section('title', 'Plans | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Plans</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Plans</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add New
        </a>
    </div>

    <div class="section-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.plans.index') }}" class="form-inline ml-auto">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search by name" value="{{ $search }}">
                    <button type="submit" class="btn btn-success mr-2">Filter</button>
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Base Price</th>
                                <th scope="col">Selling Price</th>
                                <th scope="col">Duration (Days)</th>
                                <th scope="col">Status</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($plans as $index => $plan)
                                <tr>
                                    <td>{{ $plans->firstItem() + $index }}</td>
                                    <td>{{ $plan->name }}</td>
                                    <td>{{ $plan->base_price }}</td>
                                    <td>{{ $plan->selling_price }}</td>
                                    <td>{{ $plan->duration_in_days }}</td>
                                    <td>
                                        @if($plan->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.plans.edit', $plan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.plans.destroy', $plan->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">No plans found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($plans->hasPages())
                <div class="card-footer text-right">{{ $plans->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
