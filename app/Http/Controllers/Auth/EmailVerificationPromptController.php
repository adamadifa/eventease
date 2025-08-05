<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            if ($request->user()->is_admin) {
                return redirect()->intended(route('admin.dashboard', absolute: false));
            } else {
                Auth::logout();
                return redirect('/login')->with('error', 'Akun Anda belum memiliki akses admin.');
            }
        }
        return view('auth.verify-email');
    }
}
