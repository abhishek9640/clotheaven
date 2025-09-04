<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function dashboard()
    {
        Log::info('Admin dashboard');
        return view('admin.dashboard');
    }

    public function login(Request $request)
    {
        try {
            if ($request->isMethod('get')) {
                Log::info('Admin login');
                return view('admin.login');
            }

            if ($request->isMethod('post')) {
                Log::info('Admin login post');
                $credentials = $request->validate([
                    'email' => 'required',
                    'password' => 'required',
                ]);

                // login id (denji@gmail.com) and password (11111)
                if ($credentials['email'] == 'denji@gmail.com' && $credentials['password'] == '11111') {
                    return redirect()->route('admin.dashboard');
                } else {
                    return back()->with('error', 'Invalid credentials');
                }
            }
        } catch (\Throwable $th) {
            return back()->with('error', 'Invalid credentials');
        }
    }
}
