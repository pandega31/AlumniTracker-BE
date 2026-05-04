<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Job;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'totalUsers' => User::count(),
            'totalJobs' => Job::count(),
            'totalWebinars' => Webinar::count(),
            'totalBookings' => Booking::count(),
        ]);
    }
}
