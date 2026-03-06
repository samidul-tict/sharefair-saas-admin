@extends('backend.layout.inner-app')
@section('title', 'Tenants | Share Fair')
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
        <a href="{{ route('admin.tenants.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> Add New
        </a>
    </div>

    <div class="section-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.tenants.index') }}" class="form-inline ml-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name/email/domain" class="form-control mr-2">
                    <select name="status" class="form-control mr-2">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <select name="subscribed" class="form-control mr-2">
                        <option value="">All Subscription</option>
                        <option value="1" {{ request('subscribed') == '1' ? 'selected' : '' }}>Subscribed</option>
                        <option value="0" {{ request('subscribed') == '0' ? 'selected' : '' }}>Unsubscribed</option>
                    </select>
                    <button type="submit" class="btn btn-success mr-2">Filter</button>
                    <a href="{{ route('admin.tenants.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-3 py-2">
                                    <a href="{{ route('admin.tenants.index', array_merge(request()->query(), [
                                        'sort_by' => 'name',
                                        'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'
                                    ])) }}">
                                        Name
                                        @if(request('sort_by') === 'name')
                                            <i class="fas fa-sort-{{ request('sort_order') === 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th scope="col" class="px-3 py-2">EIN</th>
                                <th scope="col" class="px-3 py-2">Email</th>
                                <th scope="col" class="px-3 py-2">Phone</th>
                                <th scope="col" class="px-3 py-2">Domain</th>
                                <th scope="col" class="px-3 py-2">City</th>
                                <th scope="col" class="px-3 py-2">Active</th>
                                <th scope="col" class="px-3 py-2">Subscribed</th>
                                <th scope="col" class="px-3 py-2">
                                    <a href="{{ route('admin.tenants.index', array_merge(request()->query(), [
                                        'sort_by' => 'created_date',
                                        'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'
                                    ])) }}">
                                        Created Date
                                        @if(request('sort_by') === 'created_date')
                                            <i class="fas fa-sort-{{ request('sort_order') === 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th scope="col" width="160">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tenants as $tenant)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-3 py-2">
                                        <a href="{{ route('admin.tenants.show', $tenant->id) }}" class="text-success font-weight-bold">
                                            {{ $tenant->name }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-2">{{ $tenant->ein ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $tenant->email }}</td>
                                    <td class="px-3 py-2">{{ $tenant->phone_number ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $tenant->domain_url_alias }}</td>
                                    <td class="px-3 py-2">{{ $tenant->city ?? '-' }}</td>
                                    <td class="px-3 py-2">
                                        @if($tenant->is_active)
                                            <span class="text-green-600 font-semibold">Active</span>
                                        @else
                                            <span class="text-red-600 font-semibold">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        {{ $tenant->is_subscribed ? 'Yes' : 'No' }}
                                    </td>
                                    <td class="px-3 py-2">{{ \Carbon\Carbon::parse($tenant->created_date)->format('d-M-Y') }}</td>
                                    <td>
                                        {{-- <a href="{{ route('admin.tenants.edit', $tenant->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.tenants.destroy', $tenant->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-gray-500">No tenants found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($tenants->hasPages())
                <div class="card-footer text-right">{{ $tenants->appends(request()->except('page'))->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
