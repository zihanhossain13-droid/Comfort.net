<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->is_admin) {
            return redirect('/admin');
        }

        return response()->view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string|max:190',
            'password' => 'required|string',
        ]);

        $identifier = trim($data['email']);
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL) === false) {
            $identifier = preg_replace('/[\s().-]+/', '', $identifier);
        }

        $user = User::where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (! $user || ! $user->is_admin || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Admin credentials are invalid.'])
                ->onlyInput('email');
        }

        Auth::guard('web')->logout();
        Auth::guard('admin')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function viewStorefront(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        abort_unless($admin && $admin->is_admin, 403);

        // Only this explicit action signs the authenticated admin into the web guard.
        Auth::guard('web')->login($admin);
        $request->session()->regenerate();

        return redirect('/');
    }
}
