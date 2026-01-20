<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
