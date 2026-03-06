<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;

class StateController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $states = State::with('country')
            ->when($search, function ($query, $search) {
                $query->where('name', 'ILIKE', "%{$search}%")
                      ->orWhere('state_code', 'ILIKE', "%{$search}%");
            })
            ->orderBy('country_code', 'ASC')
            ->orderBy('name', 'ASC')
            ->paginate(10);
        
        return view('backend.states.index', compact('states', 'search'));
    }

    public function create()
    {
        $countries = Country::orderBy('name')->get();
        return view('backend.states.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:32',
            'state_code' => 'required|string|max:3',
            'country_id' => 'required|exists:countries,iso_alpha_2_code',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'required|boolean',
        ]);

        State::create([
            'name' => $request->name,
            'state_code' => $request->state_code,
            'country_code' => $request->country_id,
            'tax_percentage' => $request->tax_percentage,
            'is_active' => $request->is_active,
            'rolled_out' => $request->boolean('rolled_out'),
            'created_by' => Auth::id(),
            'created_date' => now(),
            'modified_by' => Auth::id(),
            'last_modified_date' => now(),
        ]);

        return redirect()->route('admin.states.index')->with('success', 'State created successfully!');
    }

    public function edit($id)
    {
        $state = State::findOrFail($id);
        $countries = Country::orderBy('name')->get();
        return view('backend.states.edit', compact('state', 'countries'));
    }

    public function update(Request $request, $id)
    {
        $state = State::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:32',
            'state_code' => 'required|string|max:3',
            'country_id' => 'required|exists:countries,iso_alpha_2_code',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'required|boolean',
        ]);

        $state->update([
            'name' => $request->name,
            'state_code' => $request->state_code,
            'country_code' => $request->country_id,
            'tax_percentage' => $request->tax_percentage,
            'is_active' => $request->is_active,
            'rolled_out' => $request->boolean('rolled_out'),
            'modified_by' => Auth::id(),
            'last_modified_date' => now(),
        ]);

        return redirect()->route('admin.states.index')->with('success', 'State updated successfully!');
    }

    public function destroy($id)
    {
        State::findOrFail($id)->delete();
        return Redirect::route('admin.states.index')->with('success', 'State deleted successfully!');
    }

    public function toggleStatus(State $state)
    {
        $state->is_active = !$state->is_active;
        $state->save();

        return response()->json(['success' => true, 'status' => $state->is_active]);
    }

    public function toggleRolledOut(State $state)
    {
        $state->rolled_out = ! $state->rolled_out;
        $state->save();

        return response()->json(['success' => true, 'rolled_out' => (bool) $state->rolled_out]);
    }
}
