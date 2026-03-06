<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\Story;
use Carbon\Carbon;

class DefaultController extends Controller
{
    public function dashboard()
    {
        // Total Enquiries
        
        return view('backend.default.dashboard');
    }
}
