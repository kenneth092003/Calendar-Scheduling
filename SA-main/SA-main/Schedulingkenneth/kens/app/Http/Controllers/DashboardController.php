<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $user_name = session('user_name'); // kunin yung pangalan ng logged-in user
        return view('dashboard', compact('user_name'));
    }
}
