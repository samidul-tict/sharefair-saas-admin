@extends('backend.layout.inner-app')
@section('title', 'Users | Share Fair')
@section('proxima')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1>Tenants</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tenants</li>
                </ol>
            </nav>
        </div>
        {{-- <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add New
        </a> --}}
    </div>

    <div class="section-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.users.index') }}" class="form-inline ml-auto">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search by name or email" value="{{ $search }}">
                    <select name="role_id" class="form-control mr-2">
                        <option value="">-- Filter by Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $roleFilter == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-success mr-2">Filter</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">
                                    <a href="{{ route('admin.users.index', array_merge(request()->all(), ['sort' => 'users.name', 'order' => ($sortField == 'users.name' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}">
                                        Name {!! $sortField == 'users.name' ? ($sortOrder == 'asc' ? '↑' : '↓') : '' !!}
                                    </a>
                                </th>
                                <th scope="col">
                                    <a href="{{ route('admin.users.index', array_merge(request()->all(), ['sort' => 'users.email', 'order' => ($sortField == 'users.email' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}">
                                        Email {!! $sortField == 'users.email' ? ($sortOrder == 'asc' ? '↑' : '↓') : '' !!}
                                    </a>
                                </th>
                                <th scope="col">
                                    <a href="{{ route('admin.users.index', array_merge(request()->all(), ['sort' => 'roles.name', 'order' => ($sortField == 'roles.name' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}">
                                        Role {!! $sortField == 'roles.name' ? ($sortOrder == 'asc' ? '↑' : '↓') : '' !!}
                                    </a>
                                </th>
                                <th scope="col">Status</th>
                                <th scope="col" width="160">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="text-info"><b> {{ $user->name }} </b></a>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role_name }}</td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($users->hasPages())
                <div class="card-footer text-right">{{ $users->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
