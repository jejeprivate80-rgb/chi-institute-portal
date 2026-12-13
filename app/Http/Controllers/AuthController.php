<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'اكتب اسم المستخدم أو رقمك الجامعي.',
            'password.required' => 'اكتب كلمة المرور.',
        ]);

        $identifier = trim($data['username']);
        $user = User::where('username', $identifier)->orWhere('student_id', $identifier)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.']);
        }

        if (! $user->is_active) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'هذا الحساب موقوف. تواصل مع شؤون الطلاب.']);
        }

        if ($user->must_set_password && $user->setup_token) {
            return redirect()->route('setup.show', $user->setup_token);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended($this->homeFor($user));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function homeFor(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'doctor' => route('doctor.dashboard'),
            'assistant' => route('assistant.dashboard'),
            default => route('student.dashboard'),
        };
    }

    /** New account: the student sets their own password from the setup link. */
    public function showSetup(string $token)
    {
        $user = User::where('setup_token', $token)->first();
        if (! $user) {
            return view('auth.setup-invalid');
        }

        return view('auth.setup', ['token' => $token, 'user' => $user]);
    }

    public function storeSetup(Request $request, string $token)
    {
        $user = User::where('setup_token', $token)->first();
        if (! $user) {
            return view('auth.setup-invalid');
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'اكتب كلمة المرور الجديدة.',
            'password.min' => 'كلمة المرور لا تقل عن 8 أحرف.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
        ]);

        $user->forceFill([
            'password' => Hash::make($data['password']),
            'must_set_password' => false,
            'setup_token' => null,
            'setup_token_expires_at' => null,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->homeFor($user))
            ->with('ok', 'تم تعيين كلمة المرور. أهلاً بك في بوابة معهد القاهرة العالي.');
    }
}
