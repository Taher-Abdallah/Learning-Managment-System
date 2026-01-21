<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        return view('front.pages.student-dashboard.index');
    }

    public function instructorDashboard()
    {
        return view('front.pages.instructor-dashboard.index');
    }
}
