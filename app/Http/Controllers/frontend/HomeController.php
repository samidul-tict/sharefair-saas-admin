<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $stories = collect();
        if (Schema::hasTable('stories')) {
            $stories = DB::table('stories')->where('is_active', true)->where('soft_delete', false)->orderByDesc('upload_date')->orderByDesc('created_at')->get();
        }
        return view('frontend.site.index', compact('stories'));
    }
    public function about(){
        return view('frontend.site.about');
    }
    public function service(){
        return view('frontend.site.service');
    }
    public function contact(){
        return view('frontend.site.contact');
    }
    public function enquiry(){
        return view('frontend.site.enquiry');
    }
    public function privacyPolicy(){
        return view('frontend.site.privacy-policy');
    }
    public function termsOfUse(){
        return view('frontend.site.terms-of-use');
    }
    public function noticeOfPractices(){
        return view('frontend.site.notice-of-practices');
    }

    public function storeEnquiry(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName'  => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'required|string|max:32',
            'message'   => 'nullable|string',
        ]);
        if (! Schema::hasTable('enquiries')) {
            return back()->with('error', 'Enquiries are not available.');
        }
        DB::table('enquiries')->insert([
            'first_name' => $validated['firstName'],
            'last_name'  => $validated['lastName'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'message'    => $validated['message'] ?? null,
            'status'     => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Thank you. Your enquiry has been submitted.');
    }

    public function showStory($id)
    {
        if (! Schema::hasTable('stories')) {
            abort(404);
        }
        $story = DB::table('stories')->where('id', $id)->where('is_active', true)->where('soft_delete', false)->first();
        if (!$story) {
            abort(404);
        }
        return view('frontend.site.index', ['stories' => collect([$story]), 'singleStory' => $story]);
    }
}
