<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRoleMapping;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\Plan; // subscription model
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the tenant with name and tenant.
     */
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $roleFilter = $request->input('role_id');
        $sortField  = $request->input('sort', 'users.name');
        $sortOrder  = $request->input('order', 'asc');

        // 🔹 Validate sortable fields
        $allowedSorts = ['users.name', 'users.email', 'roles.name'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'users.name';
        }

        // 🔹 Query users who have role_id = 8 (Tenant Admins)
        $users = User::select(
                'users.id',
                'users.name',
                'users.email',
                'roles.name as role_name',
                'users.is_active'
            )
            ->join('user_role_mapping as urm', 'users.id', '=', 'urm.user_id')
            ->join('data_element as roles', 'urm.role_value', '=', 'roles.value')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'ILIKE', "%{$search}%")
                      ->orWhere('users.email', 'ILIKE', "%{$search}%");
                });
            })
            ->when($roleFilter, function ($query, $roleFilter) {
                $query->where('roles.value', $roleFilter);
            })
            ->orderBy($sortField, $sortOrder)
            ->paginate(10);

        
        $roles = DB::table('data_element')
            ->whereIn('category_id', [1, 2])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view('backend.users.index', compact('users', 'roles', 'search', 'roleFilter', 'sortField', 'sortOrder'));
    }

    public function show($id)
    {
        $user = User::with([
            'userRoleMappings.role',
            'userRoleMappings.tenant',
        ])->findOrFail($id);

        $tenantIds = $user->userRoleMappings->pluck('tenant_id')->unique();

        $subscriptions = Subscription::with(['plan', 'coupon'])
            ->whereIn('tenant_id', $tenantIds)
            ->orderBy('id', 'desc')
            ->get();

        return view('backend.users.show', compact('user', 'subscriptions'));
    }

    // Edit: Show form
    public function edit($id)
    {
        // Fetch user with role mapping and related tenant if any
        $user = User::with(['userRoleMappings.role', 'userRoleMappings.tenant'])->findOrFail($id);
        
        // Get first (or main) role mapping for form display
        $mapping = $user->userRoleMappings->first();

        // Active roles list
        $roles = DB::table('data_element')
            ->whereIn('category_id', [1, 2])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('backend.users.edit', compact('user', 'roles', 'mapping'));
    }

    // Update: Save changes
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'role_id' => 'required|exists:data_element,value',
        ]);

        DB::beginTransaction();

        try {
            // ✅ Update user basic info
            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
                'is_active' => $user->is_active ?? true,
            ]);

            // ✅ Update password only if provided
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
                $user->save();
            }

            // ✅ Update or create user_role_mapping
            $mapping = DB::table('user_role_mapping')
                ->where('user_id', $user->id)
                ->first();

            if ($mapping) {
                DB::table('user_role_mapping')
                    ->where('user_id', $user->id)
                    ->update([
                        'role_value' => $request->role_id,
                        'modified_by' => Auth::id(),
                        'last_modified_date' => now(),
                    ]);
            } else {
                DB::table('user_role_mapping')->insert([
                    'user_id' => $user->id,
                    'role_value' => $request->role_id,
                    'created_by' => Auth::id(),
                    'created_date' => now(),
                    'modified_by' => Auth::id(),
                    'last_modified_date' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Update failed: ' . $e->getMessage()]);
        }
    }
}
