<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ResidentDirectoryController extends Controller
{
    public function index()
    {
        $residents = User::query()
            ->with(['room', 'avatar'])
            ->where(function ($q) {
                $q->where('role', 'admin')
                    ->orWhere(fn ($q2) => $q2->where('role', 'resident')->where('approval_status', 'approved'));
            })
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('residents.index', [
            'residents' => $residents,
            'me' => Auth::user(),
        ]);
    }
}