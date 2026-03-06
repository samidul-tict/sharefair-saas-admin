<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RoleController extends Controller
{
    /**
     * Display a listing of roles with search and filters.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $query = Role::query();

        if ($request->filled('search')) {
            $query->where('name', 'ILIKE', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $roles = $query->orderBy('id', 'DESC')->paginate(10);

        return view('backend.roles.index', compact('roles', 'search'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        return view('backend.roles.create');
    }

    /**
     * Store a newly created role in DB.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:64|unique:roles,name',
            'is_active' => 'required|boolean',
        ]);

        DB::table('roles')->insert([
            'name' => $request->name,
            'is_active' => $request->is_active,
            'created_by' => Auth::id(),
            'created_date' => Carbon::now(),
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ]);

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully!');
    }

    /**
     * Show the edit form for a role.
     */
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('backend.roles.edit', compact('role'));
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => "required|string|max:64|unique:roles,name,{$id},id",
            'is_active' => 'required|boolean',
        ]);

        DB::table('roles')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'is_active' => $request->is_active,
                'modified_by' => Auth::id(),
                'last_modified_date' => Carbon::now(),
            ]);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully!');
    }

    /**
     * Delete a role.
     */
    public function destroy($id)
    {
        DB::table('roles')->where('id', $id)->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully!');
    }
}
