<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $plans = Plan::when($search, function ($query, $search) {
                $query->where('name', 'ILIKE', "%{$search}%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('backend.plans.index', compact('plans', 'search'));
    }

    public function create()
    {
        return view('backend.plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:500',
            'base_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'duration_in_days' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'policy' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        DB::table('plans')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'policy' => $request->policy,
            'base_price' => $request->base_price,
            'selling_price' => $request->selling_price,
            'duration_in_days' => $request->duration_in_days,
            'is_active' => $request->is_active,
            'soft_delete' => false,
            'created_by' => Auth::id(),
            'created_date' => Carbon::now(),
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created successfully!');
    }

    public function edit($id)
    {
        $plan = Plan::findOrFail($id);
        return view('backend.plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:500',
            'base_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'duration_in_days' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'policy' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $plan->update([
            'name' => $request->name,
            'description' => $request->description,
            'policy' => $request->policy,
            'base_price' => $request->base_price,
            'selling_price' => $request->selling_price,
            'duration_in_days' => $request->duration_in_days,
            'is_active' => $request->is_active,
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated successfully!');
    }

    public function destroy($id)
    {
        Plan::findOrFail($id)->delete();
        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted successfully!');
    }
}
