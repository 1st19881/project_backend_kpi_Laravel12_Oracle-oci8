<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\KpiUser;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (session()->has('admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = KpiUser::where('USERNAME', $request->username)
                       ->where('PASSWORD', $request->password)
                       ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
        }

        // Store user data in session
        session([
            'admin' => [
                'USER_ID'    => $user->user_id,
                'USERNAME'   => $user->username,
                'NAMETH'     => $user->nameth,
                'DEPT'       => $user->dept,
                'CODEMPID'   => $user->codempid,
                'USER_LEVEL' => $user->user_level,
            ],
        ]);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'เข้าสู่ระบบสำเร็จ');
    }

    /**
     * Handle logout request.
     */
    public function logout()
    {
        session()->forget('admin');
        session()->flush();

        return redirect()->route('login')
                         ->with('success', 'ออกจากระบบสำเร็จ');
    }
}
