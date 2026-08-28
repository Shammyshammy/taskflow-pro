<?php

namespace App\Http\Controllers\Admin\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ForgotPasswordController extends Controller
{
    public function forgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendPasswordRequest(Request $request)
    {
        //
    }

    public function resetPassword($email)
    {
        return view('admin.auth.reset-password', compact('email'));
    }

    public function validateResetPasswordToken(Request $request)
    {
        //
    }
}
