<?php

namespace App\Modules\IdentidadeAcesso\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\IdentidadeAcesso\Perfil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Login com utilizadores de teste por perfil (decisão do grupo, 2026-11-18). */
class LoginController extends Controller
{
    public function mostrar(): View
    {
        return view('auth.login');
    }

    public function entrar(Request $request): RedirectResponse
    {
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credenciais)) {
            throw ValidationException::withMessages(['email' => 'Email ou palavra-passe incorretos.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(Auth::user()->perfil === Perfil::Voluntario ? '/voluntario' : '/portal');
    }

    public function sair(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
