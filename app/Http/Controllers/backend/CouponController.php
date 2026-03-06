<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $coupons = Coupon::when($search, function ($query, $search) {
                $query->where('code', 'ILIKE', "%{$search}%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('backend.coupons.index', compact('coupons', 'search'));
    }

    public function create()
    {
        return view('backend.coupons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:128|unique:coupons,code',
            'discount_type' => 'required|string',
            'discount' => 'required|numeric|min:0',
            'user_use_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'policy' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        DB::table('coupons')->insert([
            'code' => $request->code,
            'discount_type' => strtoupper($request->discount_type),
            'discount' => $request->discount,
            'user_use_limit' => $request->user_use_limit,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'policy' => $request->policy,
            'is_active' => $request->is_active,
            'created_by' => Auth::id(),
            'created_date' => Carbon::now(),
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully!');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('backend.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:128|unique:coupons,code,' . $coupon->id,
            'discount_type' => 'required|string',
            'discount' => 'required|numeric|min:0',
            'user_use_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'policy' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $coupon->update([
            'code' => $request->code,
            'discount_type' => $request->discount_type,
            'discount' => $request->discount,
            'user_use_limit' => $request->user_use_limit,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'policy' => $request->policy,
            'is_active' => $request->is_active,
            'modified_by' => Auth::id(),
            'last_modified_date' => Carbon::now(),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully!');
    }

    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();
        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully!');
    }
}
