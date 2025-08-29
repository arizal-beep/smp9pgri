<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleRedirectController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role;

        return match ($role) {
            'admin' => to_route('dashboard.admin'),
            'guru'  => to_route('dashboard.guru'),
            default => to_route('dashboard.murid'),
        };
    }
}

