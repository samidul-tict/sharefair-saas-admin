@extends('backend.layout.inner-app')
@section('title', 'States | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>States</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">States</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.states.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add New
        </a>
    </div>

    <div class="section-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.states.index') }}" class="form-inline ml-auto">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search by name or code" value="{{ $search }}">
                    <button type="submit" class="btn btn-success mr-2">Filter</button>
                    <a href="{{ route('admin.states.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Code</th>
                                <th scope="col">Country</th>
                                <th scope="col">Tax %</th>
                                <th scope="col">Rolled out</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($states as $index => $state)
                                <tr>
                                    <td>{{ $states->firstItem() + $index }}</td>
                                    <td>{{ $state->name }}</td>
                                    <td>{{ $state->state_code }}</td>
                                    <td>{{ $state->country_code ?? '-' }}</td>
                                    <td>{{ $state->tax_percentage }}</td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input toggle-rolled-out" data-id="{{ $state->id }}" {{ $state->rolled_out ? 'checked' : '' }} aria-label="Toggle rolled out for {{ $state->name }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input toggle-status" data-id="{{ $state->id }}" {{ $state->is_active ? 'checked' : '' }} aria-label="Toggle active status for {{ $state->name }}">
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.states.edit', $state->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.states.destroy', $state->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted">No states found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($states->hasPages())
                <div class="card-footer text-right">{{ $states->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.toggle-status').forEach(el => {
    el.addEventListener('change', function() {
        fetch(`/admin/states/${this.dataset.id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });
    });
});
document.querySelectorAll('.toggle-rolled-out').forEach(el => {
    el.addEventListener('change', function() {
        fetch(`/admin/states/${this.dataset.id}/toggle-rolled-out`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });
    });
});
</script>
@endsection
