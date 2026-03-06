<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $countries = Country::when($search, function ($query, $search) {
                $query->where('name', 'ILIKE', "%{$search}%")
                      ->orWhere('iso_alpha_2_code', 'ILIKE', "%{$search}%")
                      ->orWhere('intl_dial_code', 'ILIKE', "%{$search}%");
            })
            ->orderBy('name', 'ASC')
            ->paginate(10);

        return view('backend.countries.index', compact('countries', 'search'));
    }

    public function create()
    {
        return view('backend.countries.create');
    }

    public function store(Request $request)
    {
        // $request->validate([
        //     'name' => 'required|string|max:32|unique:countries,name',
        //     'iso_alpha_2_code' => 'required|string|max:3|unique:countries,iso_alpha_2_code',
        //     'intl_dial_code' => 'required|string|max:8',
        //     'is_active' => 'required|boolean',
        // ]);
        // dd($request->all());
        $data = [
            'name' => $request->name,
            'iso_alpha_2_code' => $request->iso_alpha_2_code,
            'intl_dial_code' => $request->intl_dial_code,
            'is_active' => $request->is_active,
            'created_by' => Auth::id(),
            'created_date' => Carbon::now(),
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ];
        if (Schema::hasColumn('countries', 'rolled_out')) {
            $data['rolled_out'] = $request->boolean('rolled_out');
        }
        Country::create($data);

        return Redirect::route('admin.countries.index')->with('success', 'Country created successfully!');
    }

    public function edit($id)
    {
        $country = Country::findOrFail($id);
        return view('backend.countries.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        // $request->validate([
        //     'name' => 'required|string|max:32|unique:countries,name,' . $country->id,
        //     'iso_alpha_2_code' => 'required|string|max:3|unique:countries,iso_alpha_2_code,' . $country->id,
        //     'intl_dial_code' => 'required|string|max:8|unique:countries,intl_dial_code,' . $country->id,
        //     'is_active' => 'required|boolean',
        // ]);

        $data = [
            'name' => $request->name,
            'iso_alpha_2_code' => $request->iso_alpha_2_code,
            'intl_dial_code' => $request->intl_dial_code,
            'is_active' => $request->is_active,
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ];
        if (Schema::hasColumn('countries', 'rolled_out')) {
            $data['rolled_out'] = $request->boolean('rolled_out');
        }
        $country->update($data);

        return Redirect::route('admin.countries.index')->with('success', 'Country updated successfully!');
    }

    public function destroy($id)
    {
        Country::findOrFail($id)->delete();
        return Redirect::route('admin.countries.index')->with('success', 'Country deleted successfully!');
    }

    public function toggleStatus(Country $country)
    {
        $country->is_active = !$country->is_active;
        $country->save();

        return response()->json(['success' => true, 'status' => $country->is_active]);
    }

    public function toggleRolledOut(Country $country)
    {
        if (! \Schema::hasColumn('countries', 'rolled_out')) {
            return response()->json(['success' => false], 400);
        }
        $country->rolled_out = ! $country->rolled_out;
        $country->save();

        return response()->json(['success' => true, 'rolled_out' => (bool) $country->rolled_out]);
    }
}
