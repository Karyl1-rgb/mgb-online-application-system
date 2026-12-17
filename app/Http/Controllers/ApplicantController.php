<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    /**
     * Display all accepted applicants.
     */
    public function index(Request $request)
    {
        $applicants = Application::with([
                'jobPosting.position',
                'documents',
            ])
            ->where('status', 'Accepted')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tracking_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.applicants.index', compact('applicants'));
    }
}
