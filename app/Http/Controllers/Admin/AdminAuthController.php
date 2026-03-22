<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AdminAuthController extends Controller
{
    //
    public function ShowLoginForm(Request $request, Response $response) {
        return Inertia::render("admin/auth/login");
    }

    public function StoreLoginForm(Request $request, Response $response) {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'is_admin' => true])) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.login')->with('error', "Invalid Credentials");
    }

    public function ShowRegisterForm(Request $request, Response $response) {}

    public function StoreRegisterForm(Request $request, Response $response) {}

    public function LogoutAction(Request $request, Response $response) {
        Auth::guard('web');
        $request->session()->invalidate();
    }
}
