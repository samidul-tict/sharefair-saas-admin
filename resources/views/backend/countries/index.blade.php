@extends('backend.layout.inner-app')
@section('title', 'Countries | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Countries</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Countries</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add New
        </a>
    </div>

    <div class="section-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.countries.index') }}" class="form-inline ml-auto">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search by name, code, dial" value="{{ $search }}">
                    <button type="submit" class="btn btn-success mr-2">Filter</button>
                    <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">ISO Code</th>
                                <th scope="col">Dial Code</th>
                                <th scope="col">Rolled out</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($countries as $index => $country)
                                <tr>
                                    <td>{{ $countries->firstItem() + $index }}</td>
                                    <td>{{ $country->name }}</td>
                                    <td>{{ $country->iso_alpha_2_code }}</td>
                                    <td>{{ $country->intl_dial_code }}</td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input toggle-rolled-out" data-id="{{ $country->id }}" {{ (isset($country->rolled_out) && $country->rolled_out) ? 'checked' : '' }} aria-label="Toggle rolled out for {{ $country->name }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input toggle-status" data-id="{{ $country->id }}" {{ $country->is_active ? 'checked' : '' }} aria-label="Toggle active status for {{ $country->name }}">
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.countries.edit', $country->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.countries.destroy', $country->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">No countries found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($countries->hasPages())
                <div class="card-footer text-right">{{ $countries->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.toggle-status').forEach(el => {
    el.addEventListener('change', function() {
        fetch(`/admin/countries/${this.dataset.id}/toggle-status`, {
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
        fetch(`/admin/countries/${this.dataset.id}/toggle-rolled-out`, {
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
