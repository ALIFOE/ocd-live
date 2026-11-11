<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Auth\LoginCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(private readonly LoginCodeService $codes) {}

    public function show(Request $request): View
    {
        return view('auth.login', ['email' => $request->session()->get('login_email')]);
    }

    public function sendCode(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:190']], [], ['email' => 'e-mail']);
        $this->codes->send($data['email']);
        $request->session()->put('login_email', strtolower(trim($data['email'])));

        return redirect()->route('login')->with('status', 'Code envoyé à '.$data['email'].'. Pensez à vérifier les courriers indésirables.');
    }

    public function verify(Request $request): RedirectResponse
    {
        $email = $request->session()->get('login_email');
        if (! $email) {
            return redirect()->route('login');
        }

        $data = $request->validate(['code' => ['required', 'string', 'max:10']]);
        $user = $this->codes->verify($email, $data['code']);

        if (! $user) {
            return back()->withErrors(['code' => 'Code incorrect ou expiré.']);
        }

        Auth::login($user, remember: true);
        $request->session()->forget('login_email');
        $request->session()->regenerate();

        return redirect()->intended(route('account'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
