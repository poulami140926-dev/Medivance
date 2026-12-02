<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $enquiries = Enquiry::query()
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('enquiries'));
    }
}
