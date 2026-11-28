<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAdoptionRequestController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()->adoptionRequests()
            ->with('animal')
            ->latest()
            ->paginate(10);

        return view('user.adoptions.index', compact('applications'));
    }

    public function show(Request $request, int $adoptionRequest): View
    {
        $application = $request->user()->adoptionRequests()
            ->with('animal')
            ->findOrFail($adoptionRequest);

        return view('user.adoptions.show', compact('application'));
    }
}