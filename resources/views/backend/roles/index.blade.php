@extends('backend.layout.inner-app')
@section('title', 'Roles | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Roles</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Roles</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add New
        </a>
    </div>

    <div class="section-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.roles.index') }}" class="form-inline ml-auto">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search by name" value="{{ $search }}">
                    <button type="submit" class="btn btn-success mr-2">Filter</button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 5%">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created Date</th>
                                <th style="width: 15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $index => $role)
                                <tr>
                                    <td>{{ $roles->firstItem() + $index }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="name" value="{{ $role->name }}">
                                            <input type="hidden" name="is_active" value="{{ $role->is_active ? 0 : 1 }}">
                                            <button type="submit" class="btn btn-sm {{ $role->is_active ? 'btn-success' : 'btn-danger' }}">
                                                {{ $role->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>{{ $role->created_date ? \Carbon\Carbon::parse($role->created_date)->format('d M Y') : '—' }}</td>
                                    <td>
                                        <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure want to delete this role?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No roles found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($roles->hasPages())
                <div class="card-footer text-right">{{ $roles->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
